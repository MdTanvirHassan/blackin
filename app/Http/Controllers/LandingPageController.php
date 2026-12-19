<?php

namespace App\Http\Controllers;

use App\Models\CarrierRangePrice;
use App\Models\Cart;
use App\Models\CombinedOrder;
use App\Models\GroupProduct;
use App\Models\LandingPage;
use App\Models\Product;
use App\Models\Zone;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class LandingPageController extends Controller
{
    protected function tableExists(): bool
    {
        try {
            return Schema::hasTable('landing_pages');
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function index(Request $request)
    {
        if (!$this->tableExists()) {
            $landing_pages = new LengthAwarePaginator([], 0, 15);
            $migrationPending = true;
            $productMap = collect();
            $groupProductMap = collect();
            $stats = ['total' => 0, 'published' => 0, 'multi_product' => 0, 'group_bundle' => 0];
            return view('backend.website_settings.landing_pages.index', compact('landing_pages', 'migrationPending', 'productMap', 'groupProductMap', 'stats'));
        }

        $query = LandingPage::with('product');

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('slug', 'like', '%' . $search . '%')
                  ->orWhere('offer_badge', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('status') && in_array($request->status, ['0', '1'], true)) {
            $query->where('status', (int) $request->status);
        }

        $hasMultiCols = Schema::hasColumn('landing_pages', 'product_ids_json')
            && Schema::hasColumn('landing_pages', 'group_product_ids_json');

        if ($request->filled('type') && $hasMultiCols) {
            $type = $request->type;
            if ($type === 'group') {
                $query->whereNotNull('group_product_ids_json')
                      ->where('group_product_ids_json', '!=', '[]')
                      ->where('group_product_ids_json', '!=', '');
            } elseif ($type === 'multi_product') {
                $query->whereNotNull('product_ids_json')
                      ->where('product_ids_json', '!=', '[]')
                      ->where('product_ids_json', '!=', '');
            } elseif ($type === 'single') {
                $query->whereNotNull('product_id')
                      ->where(function ($q) {
                          $q->whereNull('group_product_ids_json')
                            ->orWhere('group_product_ids_json', '[]')
                            ->orWhere('group_product_ids_json', '');
                      });
            }
        }

        $landing_pages = $query->latest()->paginate(15)->appends($request->query());

        $allProdIds = [];
        $allGroupIds = [];
        foreach ($landing_pages as $lp) {
            $allProdIds = array_merge($allProdIds, $lp->resolvedProductIds());
            $allGroupIds = array_merge($allGroupIds, $lp->resolvedGroupProductIds());
        }
        $productMap = !empty($allProdIds)
            ? Product::whereIn('id', array_unique($allProdIds))->get()->keyBy('id')
            : collect();
        $groupProductMap = (!empty($allGroupIds) && Schema::hasTable('group_products'))
            ? GroupProduct::whereIn('id', array_unique($allGroupIds))->get()->keyBy('id')
            : collect();

        $allForStats = LandingPage::all(['id', 'status', 'product_id', 'product_ids_json', 'group_product_ids_json']);
        $stats = [
            'total' => $allForStats->count(),
            'published' => $allForStats->where('status', 1)->count(),
            'multi_product' => $allForStats->filter(fn($lp) => count($lp->resolvedProductIds()) > 1)->count(),
            'group_bundle' => $allForStats->filter(fn($lp) => count($lp->resolvedGroupProductIds()) > 0)->count(),
        ];

        $migrationPending = false;
        return view('backend.website_settings.landing_pages.index', compact('landing_pages', 'migrationPending', 'productMap', 'groupProductMap', 'stats'));
    }

    public function create()
    {
        if (!$this->tableExists()) {
            flash(translate('Please run the pending Landing Pages migration from Database Migration Manager first.'))->warning();
            return redirect()->route('sql_update.index');
        }

        $products = Product::where('published', 1)->latest()->get(['id', 'name', 'unit_price']);
        $groupProducts = Schema::hasTable('group_products')
            ? GroupProduct::where('published', 1)->where('active', 1)->latest()->get(['id', 'name', 'bundle_price'])
            : collect();
        $landing_page = new LandingPage();
        return view('backend.website_settings.landing_pages.form', compact('landing_page', 'products', 'groupProducts'));
    }

    public function store(Request $request)
    {
        if (!$this->tableExists()) {
            flash(translate('Please run the pending Landing Pages migration from Database Migration Manager first.'))->warning();
            return redirect()->route('sql_update.index');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
        ]);

        $slug = $this->generateUniqueSlug($request->slug ?: $request->title);

        LandingPage::create($this->extractPayload($request, $slug));

        flash(translate('Landing page has been created successfully'))->success();
        return redirect()->route('landing_pages.index');
    }

    public function edit($id)
    {
        if (!$this->tableExists()) {
            flash(translate('Please run the pending Landing Pages migration from Database Migration Manager first.'))->warning();
            return redirect()->route('sql_update.index');
        }

        $landing_page = LandingPage::findOrFail($id);
        $products = Product::where('published', 1)->latest()->get(['id', 'name', 'unit_price']);
        $groupProducts = Schema::hasTable('group_products')
            ? GroupProduct::where('published', 1)->where('active', 1)->latest()->get(['id', 'name', 'bundle_price'])
            : collect();
        return view('backend.website_settings.landing_pages.form', compact('landing_page', 'products', 'groupProducts'));
    }

    public function update(Request $request, $id)
    {
        if (!$this->tableExists()) {
            flash(translate('Please run the pending Landing Pages migration from Database Migration Manager first.'))->warning();
            return redirect()->route('sql_update.index');
        }

        $landing_page = LandingPage::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
        ]);

        $slug = $this->generateUniqueSlug($request->slug ?: $request->title, $landing_page->id);

        $landing_page->update($this->extractPayload($request, $slug));

        flash(translate('Landing page has been updated successfully'))->success();
        return redirect()->route('landing_pages.index');
    }

    public function destroy($id)
    {
        if (!$this->tableExists()) {
            return redirect()->route('landing_pages.index');
        }

        $landing_page = LandingPage::findOrFail($id);
        $landing_page->delete();

        flash(translate('Landing page has been deleted successfully'))->success();
        return redirect()->route('landing_pages.index');
    }

    public function updateStatus(Request $request)
    {
        if (!$this->tableExists()) {
            return 0;
        }

        $landing_page = LandingPage::findOrFail($request->id);
        $landing_page->status = $request->status ? 1 : 0;
        $landing_page->save();
        return 1;
    }

    public function show($slug)
    {
        if (!$this->tableExists()) {
            abort(404);
        }

        $landing_page = LandingPage::with('product.stocks')
            ->where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        $productIds = $landing_page->resolvedProductIds();
        $lpProducts = !empty($productIds)
            ? Product::with('stocks')->whereIn('id', $productIds)->where('published', 1)->get()
                ->sortBy(fn ($p) => array_search((int) $p->id, $productIds, true))
                ->values()
            : collect();

        $groupIds = $landing_page->resolvedGroupProductIds();
        $lpGroupProducts = (!empty($groupIds) && Schema::hasTable('group_products'))
            ? GroupProduct::with(['slots.slotItems.product.stocks'])
                ->whereIn('id', $groupIds)
                ->where('published', 1)
                ->where('active', 1)
                ->get()
                ->sortBy(fn ($g) => array_search((int) $g->id, $groupIds, true))
                ->values()
            : collect();

        $detailedProduct = $lpProducts->first() ?: $landing_page->product;

        // Active delivery zones & their prices for in-page direct checkout
        $zones = Zone::where('status', 1)->get()->map(function ($zone) {
            $price = (float) (CarrierRangePrice::where('zone_id', $zone->id)->value('price') ?? 0);
            $zone->delivery_price = $price;
            return $zone;
        });

        $defaultAddress = null;
        if (Auth::check()) {
            $defaultAddress = Auth::user()->addresses->where('set_default', 1)->first();
        }

        return view('frontend.landing_page.show', compact(
            'landing_page',
            'detailedProduct',
            'lpProducts',
            'lpGroupProducts',
            'zones',
            'defaultAddress'
        ));
    }

    /**
     * Direct In-Page Order: places an order ONLY for the items selected on this landing page
     * without touching or mixing with the visitor's existing regular cart.
     */
    public function directOrder(Request $request, $slug)
    {
        if (!$this->tableExists()) {
            return response()->json(['success' => false, 'message' => translate('Landing page unavailable.')], 404);
        }

        $landing_page = LandingPage::where('slug', $slug)->where('status', 1)->firstOrFail();

        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'phone' => 'required|string|max:40',
            'address' => 'required|string|max:500',
            'deliveryOption' => 'required|string|max:100',
            'payment_option' => 'required|string|max:60',
            'selected_products' => 'nullable|array',
            'selected_groups' => 'nullable|array',
        ]);

        $selectedProducts = $request->input('selected_products', []);
        $selectedGroups = $request->input('selected_groups', []);

        if (empty($selectedProducts) && empty($selectedGroups)) {
            return response()->json([
                'success' => false,
                'message' => translate('Please select at least one product or bundle to order.'),
            ], 422);
        }

        // Identify cart owner (logged-in user or guest session temp_user_id)
        $userId = Auth::check() ? Auth::id() : null;
        $tempUserId = null;
        if (!$userId) {
            $tempUserId = $request->session()->get('temp_user_id');
            if (!$tempUserId) {
                $tempUserId = bin2hex(random_bytes(10));
                $request->session()->put('temp_user_id', $tempUserId);
            }
        }

        // Pause any pre-existing active cart items so ONLY landing page items are ordered
        $existingQuery = $userId
            ? Cart::where('user_id', $userId)->where('status', 1)
            : Cart::where('temp_user_id', $tempUserId)->where('status', 1);
        $pausedCartIds = $existingQuery->pluck('id')->all();
        if (!empty($pausedCartIds)) {
            Cart::whereIn('id', $pausedCartIds)->update(['status' => 0]);
        }

        $createdCartIds = [];
        $itemsSummary = [];

        try {
            // 1. Add selected regular products
            foreach ($selectedProducts as $pItem) {
                $productId = (int) ($pItem['product_id'] ?? 0);
                $qty = max(1, (int) ($pItem['quantity'] ?? 1));
                $product = Product::with('stocks')->where('id', $productId)->where('published', 1)->first();
                if (!$product) {
                    continue;
                }

                $variant = trim((string) ($pItem['variant'] ?? ''));
                $stock = $variant !== ''
                    ? $product->stocks->where('variant', $variant)->first()
                    : $product->stocks->first();

                if ($stock && $variant === '' && !empty($stock->variant)) {
                    $variant = $stock->variant;
                }

                if ($stock && $product->digital == 0 && $stock->qty < $qty) {
                    throw new \RuntimeException(translate('Requested quantity is not available for ') . $product->getTranslation('name'));
                }

                $unitPrice = $stock ? (float) $stock->price : (float) $product->unit_price;
                $discountApplicable = true;
                if ($product->discount_start_date != null) {
                    $now = strtotime(date('d-m-Y H:i:s'));
                    if ($now < $product->discount_start_date || $now > $product->discount_end_date) {
                        $discountApplicable = false;
                    }
                }
                if ($discountApplicable && $product->discount > 0) {
                    if ($product->discount_type === 'percent') {
                        $unitPrice -= ($unitPrice * $product->discount) / 100;
                    } elseif ($product->discount_type === 'amount') {
                        $unitPrice -= $product->discount;
                    }
                }
                $unitPrice = max(0, round($unitPrice, 2));

                $tax = 0;
                foreach ($product->taxes as $productTax) {
                    if ($productTax->tax_type === 'percent') {
                        $tax += ($unitPrice * $productTax->tax) / 100;
                    } elseif ($productTax->tax_type === 'amount') {
                        $tax += $productTax->tax;
                    }
                }

                $cart = Cart::create([
                    'owner_id' => $product->user_id,
                    'user_id' => $userId,
                    'temp_user_id' => $tempUserId,
                    'address_id' => 0,
                    'product_id' => $product->id,
                    'variation' => $variant,
                    'price' => $unitPrice,
                    'tax' => $tax,
                    'shipping_cost' => 0,
                    'shipping_type' => 'home_delivery',
                    'quantity' => $qty,
                    'status' => 1,
                    'group_product_id' => null,
                    'group_product_slot_id' => null,
                ]);
                $createdCartIds[] = $cart->id;
                $itemsSummary[] = [
                    'name' => $product->getTranslation('name'),
                    'variant' => $variant,
                    'image' => uploaded_asset($product->thumbnail_img),
                    'quantity' => $qty,
                    'subtotal' => round(($unitPrice + $tax) * $qty, 2),
                    'slot_items' => [],
                ];
            }

            // 2. Add selected Group Products (Bundles)
            $hasCombinationHash = Schema::hasColumn('carts', 'group_product_slot_combination_hash');
            foreach ($selectedGroups as $gItem) {
                $groupId = (int) ($gItem['group_product_id'] ?? 0);
                $bundleQty = max(1, (int) ($gItem['quantity'] ?? 1));
                $slotInputs = $gItem['slots'] ?? [];

                $groupProduct = GroupProduct::with(['slots.slotItems.product.stocks'])
                    ->where('id', $groupId)
                    ->where('published', 1)
                    ->where('active', 1)
                    ->first();
                if (!$groupProduct) {
                    continue;
                }

                $slotSelections = [];
                $paidTotal = 0;
                foreach ($groupProduct->slots as $slot) {
                    $sel = $slotInputs[$slot->id] ?? null;
                    $pid = (int) ($sel['product_id'] ?? 0);
                    $slotItem = $pid ? $slot->slotItems->firstWhere('product_id', $pid) : $slot->slotItems->first();
                    if (!$slotItem || !$slotItem->product) {
                        continue;
                    }
                    $prod = $slotItem->product;
                    $variant = trim((string) ($sel['variant'] ?? ''));
                    $stock = $variant !== ''
                        ? $prod->stocks->where('variant', $variant)->first()
                        : $prod->stocks->first();
                    if ($stock && $variant === '' && !empty($stock->variant)) {
                        $variant = $stock->variant;
                    }
                    $itemPrice = $slot->is_free ? 0 : ($stock ? (float) $stock->price : (float) $prod->unit_price);
                    if (!$slot->is_free) {
                        $paidTotal += $itemPrice;
                    }
                    $slotSelections[] = [
                        'slot' => $slot,
                        'product' => $prod,
                        'variant' => $variant,
                        'base_price' => $itemPrice,
                    ];
                }

                if (empty($slotSelections)) {
                    continue;
                }

                // Calculate bundle discount ratio if bundle_price or discount_amount applies
                $targetTotal = $paidTotal;
                if ($groupProduct->bundle_price && $groupProduct->bundle_price > 0) {
                    $targetTotal = (float) $groupProduct->bundle_price;
                } elseif ($groupProduct->has_discount && $groupProduct->discount_amount > 0) {
                    if ($groupProduct->discount_type === 'percentage') {
                        $targetTotal = max(0, $paidTotal - ($paidTotal * $groupProduct->discount_amount / 100));
                    } else {
                        $targetTotal = max(0, $paidTotal - $groupProduct->discount_amount);
                    }
                }
                $ratio = $paidTotal > 0 ? ($targetTotal / $paidTotal) : 1;
                $comboHash = md5($groupProduct->id . '|' . json_encode(array_map(fn ($s) => [$s['slot']->id, $s['product']->id, $s['variant']], $slotSelections)));

                foreach ($slotSelections as $sel) {
                    $finalUnit = $sel['slot']->is_free ? 0 : round($sel['base_price'] * $ratio, 2);
                    $cartData = [
                        'owner_id' => $sel['product']->user_id,
                        'user_id' => $userId,
                        'temp_user_id' => $tempUserId,
                        'address_id' => 0,
                        'product_id' => $sel['product']->id,
                        'variation' => $sel['variant'],
                        'price' => $finalUnit,
                        'tax' => 0,
                        'shipping_cost' => 0,
                        'shipping_type' => 'home_delivery',
                        'quantity' => $bundleQty,
                        'status' => 1,
                        'group_product_id' => $groupProduct->id,
                        'group_product_slot_id' => $sel['slot']->id,
                    ];
                    if ($hasCombinationHash) {
                        $cartData['group_product_slot_combination_hash'] = $comboHash;
                    }
                    $cart = Cart::create($cartData);
                    $createdCartIds[] = $cart->id;
                }

                $slotDetails = [];
                foreach ($slotSelections as $sel) {
                    $slotDetails[] = [
                        'name' => $sel['product']->getTranslation('name'),
                        'variant' => $sel['variant'],
                        'image' => uploaded_asset($sel['product']->thumbnail_img),
                        'is_free' => (bool) $sel['slot']->is_free,
                    ];
                }

                $itemsSummary[] = [
                    'name' => $groupProduct->name . ' (' . translate('Bundle') . ')',
                    'variant' => count($slotSelections) . ' ' . translate('items'),
                    'image' => uploaded_asset($groupProduct->thumbnail_img),
                    'quantity' => $bundleQty,
                    'subtotal' => round($targetTotal * $bundleQty, 2),
                    'slot_items' => $slotDetails,
                ];
            }

            if (empty($createdCartIds)) {
                throw new \RuntimeException(translate('No valid items were selected for ordering.'));
            }

            // 3. Apply shipping cost from selected delivery zone
            $deliveryOption = $validated['deliveryOption'];
            $shippingCost = 0;
            if (strpos($deliveryOption, 'zone_') === 0) {
                $zoneId = (int) str_replace('zone_', '', $deliveryOption);
                $shippingCost = (float) (CarrierRangePrice::leftJoin('zones', 'zones.id', 'carrier_range_prices.zone_id')
                    ->where('carrier_range_prices.zone_id', $zoneId)
                    ->where('zones.status', 1)
                    ->value('carrier_range_prices.price') ?? 0);
            }
            if ($shippingCost > 0) {
                $perItemShip = $shippingCost / count($createdCartIds);
                Cart::whereIn('id', $createdCartIds)->update([
                    'shipping_cost' => $perItemShip,
                    'shipping_type' => 'home_delivery',
                ]);
            }

            // 4. Create the actual Order using Blackin's standard OrderController::store()
            (new OrderController)->store($request);

            // Clean up landing page cart rows now that order is created
            Cart::whereIn('id', $createdCartIds)->delete();
            $createdCartIds = [];

            $combinedOrderId = $request->session()->get('combined_order_id');
            if (!$combinedOrderId) {
                throw new \RuntimeException(translate('Order could not be created. Please try again.'));
            }

            $combinedOrder = CombinedOrder::with('orders')->findOrFail($combinedOrderId);
            $firstOrder = $combinedOrder->orders->first();
            $orderCode = $firstOrder ? $firstOrder->code : ('#' . $combinedOrder->id);

            $paymentMethod = $validated['payment_option'];
            $request->session()->put('payment_type', 'cart_payment');
            $request->session()->put('payment_data', [
                'combined_order_id' => $combinedOrderId,
                'payment_method' => $paymentMethod,
            ]);

            if ($paymentMethod === 'cash_on_delivery') {
                return response()->json([
                    'success' => true,
                    'mode' => 'cod',
                    'order_code' => $orderCode,
                    'order_date' => date('d M Y, h:i A'),
                    'payment_method' => translate('Cash on Delivery'),
                    'combined_order_id' => $combinedOrder->id,
                    'subtotal' => single_price(max(0, $combinedOrder->grand_total - $shippingCost)),
                    'grand_total' => single_price($combinedOrder->grand_total),
                    'delivery_charge' => single_price($shippingCost),
                    'customer_name' => $validated['name'],
                    'phone' => $validated['phone'],
                    'address' => $validated['address'],
                    'items' => $itemsSummary,
                    'track_url' => route('orders.track') . '?order_code=' . urlencode($orderCode),
                ]);
            }

            // Online payment gateway flow
            $decorator = __NAMESPACE__ . '\\Payment\\' . str_replace(' ', '', ucwords(str_replace('_', ' ', $paymentMethod))) . 'Controller';
            if (class_exists($decorator)) {
                $response = (new $decorator)->pay($request);
                if (method_exists($response, 'getTargetUrl')) {
                    return response()->json([
                        'success' => true,
                        'mode' => 'redirect',
                        'redirect_url' => $response->getTargetUrl(),
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'mode' => 'cod',
                'order_code' => $orderCode,
                'combined_order_id' => $combinedOrder->id,
                'grand_total' => single_price($combinedOrder->grand_total),
                'delivery_charge' => single_price($shippingCost),
                'customer_name' => $validated['name'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'items' => $itemsSummary,
                'track_url' => route('orders.track') . '?order_code=' . urlencode($orderCode),
            ]);
        } catch (\Throwable $e) {
            if (!empty($createdCartIds)) {
                Cart::whereIn('id', $createdCartIds)->delete();
            }
            return response()->json([
                'success' => false,
                'message' => $e->getMessage() ?: translate('Could not place order. Please try again.'),
            ], 422);
        } finally {
            // Always restore the visitor's pre-existing cart items untouched
            if (!empty($pausedCartIds)) {
                Cart::whereIn('id', $pausedCartIds)->update(['status' => 1]);
            }
        }
    }

    protected function generateUniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'campaign';
        $slug = $base;
        $i = 2;

        while (
            LandingPage::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $i;
            $i++;
        }

        return $slug;
    }

    protected function extractPayload(Request $request, string $slug): array
    {
        $highlights = [];
        $hTitles = $request->input('highlight_titles', []);
        $hDescs = $request->input('highlight_descriptions', []);
        foreach ($hTitles as $idx => $hTitle) {
            $t = trim((string) $hTitle);
            $d = trim((string) ($hDescs[$idx] ?? ''));
            if ($t !== '' || $d !== '') {
                $highlights[] = ['title' => $t, 'description' => $d];
            }
        }

        $reviews = [];
        $rNames = $request->input('review_names', []);
        $rRatings = $request->input('review_ratings', []);
        $rComments = $request->input('review_comments', []);
        foreach ($rNames as $idx => $rName) {
            $n = trim((string) $rName);
            $c = trim((string) ($rComments[$idx] ?? ''));
            if ($n !== '' || $c !== '') {
                $reviews[] = [
                    'name' => $n ?: 'Verified Buyer',
                    'rating' => max(1, min(5, (int) ($rRatings[$idx] ?? 5))),
                    'comment' => $c,
                ];
            }
        }

        $videos = [];
        $vTitles = $request->input('video_titles', []);
        $vUrls = $request->input('video_urls', []);
        $vPositions = $request->input('video_positions', []);
        $allowedPositions = ['after_hero', 'before_order', 'after_order'];
        foreach ($vUrls as $idx => $vUrl) {
            $u = trim((string) $vUrl);
            if ($u === '') {
                continue;
            }
            $pos = (string) ($vPositions[$idx] ?? 'after_hero');
            if (!in_array($pos, $allowedPositions, true)) {
                $pos = 'after_hero';
            }
            $videos[] = [
                'title' => trim((string) ($vTitles[$idx] ?? '')),
                'url' => $u,
                'position' => $pos,
            ];
        }

        $productIds = array_values(array_unique(array_filter(array_map('intval', (array) $request->input('product_ids', [])))));
        $singleProductId = $request->product_id ? (int) $request->product_id : null;
        if ($singleProductId && !in_array($singleProductId, $productIds, true)) {
            array_unshift($productIds, $singleProductId);
        } elseif (!$singleProductId && !empty($productIds)) {
            $singleProductId = $productIds[0];
        }

        $groupProductIds = array_values(array_unique(array_filter(array_map('intval', (array) $request->input('group_product_ids', [])))));

        $payload = [
            'title' => $request->title,
            'slug' => $slug,
            'status' => $request->has('status') ? 1 : 0,
            'eyebrow' => $request->eyebrow,
            'hero_title' => $request->hero_title,
            'hero_subtitle' => $request->hero_subtitle,
            'hero_image' => $request->hero_image,
            'offer_badge' => $request->offer_badge,
            'cta_text' => $request->cta_text ?: 'Order Now',
            'product_id' => $singleProductId,
            'gallery_images' => $request->gallery_images,
            'highlights_json' => $highlights,
            'reviews_json' => $reviews,
            'custom_html' => $request->custom_html,
            'meta_title' => $request->meta_title ?: $request->title,
            'meta_description' => $request->meta_description,
        ];

        if (Schema::hasColumn('landing_pages', 'hero_video_url')) {
            $payload['hero_video_url'] = trim((string) $request->hero_video_url) ?: null;
        }
        if (Schema::hasColumn('landing_pages', 'videos_json')) {
            $payload['videos_json'] = $videos;
        }
        if (Schema::hasColumn('landing_pages', 'product_ids_json')) {
            $payload['product_ids_json'] = $productIds;
        }
        if (Schema::hasColumn('landing_pages', 'group_product_ids_json')) {
            $payload['group_product_ids_json'] = $groupProductIds;
        }

        return $payload;
    }
}
