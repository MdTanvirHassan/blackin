@php
    $total = 0;
    if (isset($group_carts)) {
        $carts = $group_carts;
    } else {
        $carts = get_user_cart();
    }

    if (is_object($carts) && method_exists($carts, 'count')) {
        $cartsArray = [];
        foreach ($carts as $cart) {
            if (is_object($cart)) {
                $cartsArray[] = [
                    'id' => $cart->id,
                    'product_id' => $cart->product_id,
                    'quantity' => $cart->quantity,
                    'price' => $cart->price,
                    'variation' => $cart->variation ?? '',
                    'group_product_id' => $cart->group_product_id ?? null,
                    'group_product_slot_id' => $cart->group_product_slot_id ?? null,
                    'group_product_slot_combination_hash' => $cart->group_product_slot_combination_hash ?? null,
                ];
            } else {
                $cartsArray[] = $cart;
            }
        }
        $carts = $cartsArray;
    }

    if (!is_array($carts)) {
        $carts = [];
    }

    $groupedCarts = [];
    $ungroupedCarts = [];

    foreach ($carts as $cartItem) {
        $groupId = is_array($cartItem) ? ($cartItem['group_product_id'] ?? null) : ($cartItem->group_product_id ?? null);
        $slotHash = is_array($cartItem) ? ($cartItem['group_product_slot_combination_hash'] ?? null) : ($cartItem->group_product_slot_combination_hash ?? null);

        if ($groupId) {
            $groupKey = $slotHash ? ($groupId . '_' . $slotHash) : $groupId;
            if (!isset($groupedCarts[$groupKey])) {
                $groupedCarts[$groupKey] = [
                    'group_product_id' => $groupId,
                    'slot_combination_hash' => $slotHash,
                    'items' => [],
                    'total_price' => 0,
                    'quantity' => 0,
                ];
            }
            $itemPrice = is_array($cartItem) ? ($cartItem['price'] ?? 0) : ($cartItem->price ?? 0);
            $itemQuantity = is_array($cartItem) ? ($cartItem['quantity'] ?? 0) : ($cartItem->quantity ?? 0);
            $groupedCarts[$groupKey]['items'][] = $cartItem;
            $groupedCarts[$groupKey]['total_price'] += $itemPrice * $itemQuantity;
            $groupedCarts[$groupKey]['quantity'] = max($groupedCarts[$groupKey]['quantity'], $itemQuantity);
        } else {
            $ungroupedCarts[] = $cartItem;
        }
    }

    foreach ($carts as $cartItem) {
        $productId = is_array($cartItem) ? ($cartItem['product_id'] ?? null) : ($cartItem->product_id ?? null);
        if ($productId) {
            $product = get_single_product($productId);
            if ($product) {
                $itemPrice = is_array($cartItem) ? ($cartItem['price'] ?? cart_product_price($cartItem, $product, false)) : ($cartItem->price ?? cart_product_price($cartItem, $product, false));
                $itemQuantity = is_array($cartItem) ? ($cartItem['quantity'] ?? 0) : ($cartItem->quantity ?? 0);
                $total += ($itemPrice * $itemQuantity);
            }
        }
    }

    $totalItemEntries = count($groupedCarts) + count($ungroupedCarts);
@endphp

<div class="blk-cart-drawer-payload" data-cart-count="{{ count($carts) }}">
    <div class="blk-drawer-header">
        <div class="blk-drawer-title-group">
            <span class="blk-drawer-eyebrow">{{ translate('Shopping Bag') }}</span>
            <h3 class="blk-drawer-title">
                {{ translate('Your Cart') }}
                <span class="blk-drawer-badge">{{ count($carts) }}</span>
            </h3>
        </div>
        <button type="button" class="blk-drawer-close" onclick="closeCartDrawer()" aria-label="{{ translate('Close') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="square">
                <path d="M18 6 6 18M6 6l12 12"/>
            </svg>
        </button>
    </div>

    @if ($totalItemEntries > 0)
        <div class="blk-drawer-body c-scrollbar-light">
            {{-- Group Products (Bundles) --}}
            @foreach ($groupedCarts as $groupKey => $groupData)
                @php
                    $groupId = $groupData['group_product_id'];
                    $groupProduct = \App\Models\GroupProduct::find($groupId);
                    $firstItem = $groupData['items'][0] ?? null;
                    $firstItemId = $firstItem ? (is_array($firstItem) ? ($firstItem['id'] ?? null) : ($firstItem->id ?? null)) : null;
                    $bundleQty = max(1, (int) $groupData['quantity']);
                @endphp
                @if ($groupProduct)
                    <div class="blk-drawer-item blk-drawer-item--bundle">
                        <div class="blk-drawer-item-top">
                            <div class="blk-drawer-thumb">
                                <img src="{{ uploaded_asset($groupProduct->thumbnail_img) }}"
                                     alt="{{ $groupProduct->name }}"
                                     onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                            </div>
                            <div class="blk-drawer-info">
                                <div class="blk-drawer-info-head">
                                    <div>
                                        <span class="blk-bundle-pill">{{ translate('Bundle') }}</span>
                                        <h4 class="blk-drawer-name">{{ $groupProduct->name }}</h4>
                                    </div>
                                    <button type="button"
                                            class="blk-drawer-remove"
                                            onclick="removeGroupProductFromCart('{{ $groupKey }}')"
                                            title="{{ translate('Remove') }}">
                                        <i class="las la-trash-alt"></i>
                                    </button>
                                </div>

                                <div class="blk-drawer-controls">
                                    @if ($firstItemId)
                                        <div class="blk-qty-stepper">
                                            <button type="button"
                                                    class="blk-qty-btn"
                                                    onclick="{{ $bundleQty <= 1 ? "removeGroupProductFromCart('{$groupKey}')" : "updateDrawerCartQty({$firstItemId}, " . ($bundleQty - 1) . ")" }}"
                                                    aria-label="{{ translate('Decrease quantity') }}">−</button>
                                            <span class="blk-qty-val">{{ $bundleQty }}</span>
                                            <button type="button"
                                                    class="blk-qty-btn"
                                                    onclick="updateDrawerCartQty({{ $firstItemId }}, {{ $bundleQty + 1 }})"
                                                    aria-label="{{ translate('Increase quantity') }}">+</button>
                                        </div>
                                    @else
                                        <span class="blk-drawer-meta">{{ translate('Qty') }}: {{ $bundleQty }}</span>
                                    @endif
                                    <span class="blk-drawer-price">{{ single_price($groupData['total_price']) }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="blk-bundle-subitems">
                            @foreach ($groupData['items'] as $cartItem)
                                @php
                                    $itemProductId = is_array($cartItem) ? ($cartItem['product_id'] ?? null) : ($cartItem->product_id ?? null);
                                    $itemProduct = $itemProductId ? get_single_product($itemProductId) : null;
                                    $variationDisplay = '';
                                    $rawVariation = is_array($cartItem) ? ($cartItem['variation'] ?? '') : ($cartItem->variation ?? '');
                                    if ($rawVariation && $itemProduct) {
                                        $choiceOptions = json_decode($itemProduct->choice_options ?? '[]', true) ?? [];
                                        $variationParts = array_values(array_filter(array_map('trim', preg_split('/[\s\-\/|,·]+/', $rawVariation))));
                                        $colorValue = '';
                                        $sizeValue = '';
                                        foreach ($choiceOptions as $idx => $choice) {
                                            $label = strtolower($choice['title'] ?? '');
                                            $val = trim($variationParts[$idx] ?? '');
                                            if ($val && (stripos($label, 'color') !== false || stripos($label, 'colour') !== false)) {
                                                $colorValue = $val;
                                            } elseif ($val && stripos($label, 'size') !== false) {
                                                $sizeValue = $val;
                                            }
                                        }
                                        if (!$colorValue && !$sizeValue && count($variationParts) >= 2) {
                                            $colorValue = $variationParts[0];
                                            $sizeValue = $variationParts[1];
                                        } elseif (!$colorValue && !$sizeValue && count($variationParts) === 1) {
                                            if (preg_match('/^(XS|S|M|L|XL|XXL|XXXL|\d+)$/i', $variationParts[0])) {
                                                $sizeValue = $variationParts[0];
                                            } else {
                                                $colorValue = $variationParts[0];
                                            }
                                        }
                                        $parts = [];
                                        if ($colorValue) $parts[] = translate('Color') . ': ' . $colorValue;
                                        if ($sizeValue) $parts[] = translate('Size') . ': ' . $sizeValue;
                                        $variationDisplay = empty($parts) ? $rawVariation : implode(' · ', $parts);
                                    }
                                    $subPrice = (is_array($cartItem) ? ($cartItem['price'] ?? 0) : ($cartItem->price ?? 0)) * (is_array($cartItem) ? ($cartItem['quantity'] ?? 0) : ($cartItem->quantity ?? 0));
                                @endphp
                                @if ($itemProduct)
                                    <div class="blk-bundle-subitem">
                                        <img src="{{ uploaded_asset($itemProduct->thumbnail_img) }}"
                                             alt="{{ $itemProduct->getTranslation('name') }}"
                                             onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                        <div class="blk-bundle-subitem-info">
                                            <div class="blk-bundle-subitem-name">{{ $itemProduct->getTranslation('name') }}</div>
                                            @if ($variationDisplay)
                                                <div class="blk-bundle-subitem-var">{{ $variationDisplay }}</div>
                                            @endif
                                        </div>
                                        <div class="blk-bundle-subitem-price">{{ single_price($subPrice) }}</div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach

            {{-- Regular Products --}}
            @foreach ($ungroupedCarts as $cartItem)
                @php
                    $itemId = is_array($cartItem) ? ($cartItem['id'] ?? null) : ($cartItem->id ?? null);
                    $productId = is_array($cartItem) ? ($cartItem['product_id'] ?? null) : ($cartItem->product_id ?? null);
                    $product = $productId ? get_single_product($productId) : null;
                @endphp
                @if ($product != null)
                    @php
                        $itemQty = max(1, (int) (is_array($cartItem) ? ($cartItem['quantity'] ?? 1) : ($cartItem->quantity ?? 1)));
                        $unitPrice = is_array($cartItem) ? ($cartItem['price'] ?? cart_product_price($cartItem, $product, false)) : ($cartItem->price ?? cart_product_price($cartItem, $product, false));
                        $variation = is_array($cartItem) ? ($cartItem['variation'] ?? '') : ($cartItem->variation ?? '');
                        $minQty = max(1, (int) ($product->min_qty ?? 1));
                    @endphp
                    <div class="blk-drawer-item">
                        <div class="blk-drawer-item-top">
                            <a href="{{ route('product', $product->slug) }}" class="blk-drawer-thumb">
                                <img src="{{ uploaded_asset($product->thumbnail_img) }}"
                                     alt="{{ $product->getTranslation('name') }}"
                                     onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                            </a>
                            <div class="blk-drawer-info">
                                <div class="blk-drawer-info-head">
                                    <div>
                                        <a href="{{ route('product', $product->slug) }}" class="blk-drawer-name">
                                            {{ $product->getTranslation('name') }}
                                        </a>
                                        @if ($variation)
                                            <div class="blk-drawer-var">{{ $variation }}</div>
                                        @endif
                                    </div>
                                    <button type="button"
                                            class="blk-drawer-remove"
                                            onclick="removeFromCart({{ $itemId }})"
                                            title="{{ translate('Remove') }}">
                                        <i class="las la-trash-alt"></i>
                                    </button>
                                </div>

                                <div class="blk-drawer-controls">
                                    <div class="blk-qty-stepper">
                                        <button type="button"
                                                class="blk-qty-btn"
                                                onclick="{{ $itemQty <= $minQty ? "removeFromCart({$itemId})" : "updateDrawerCartQty({$itemId}, " . ($itemQty - 1) . ")" }}"
                                                aria-label="{{ translate('Decrease quantity') }}">−</button>
                                        <span class="blk-qty-val">{{ $itemQty }}</span>
                                        <button type="button"
                                                class="blk-qty-btn"
                                                onclick="updateDrawerCartQty({{ $itemId }}, {{ $itemQty + 1 }})"
                                                aria-label="{{ translate('Increase quantity') }}">+</button>
                                    </div>
                                    <div class="blk-drawer-price-col">
                                        <span class="blk-drawer-price">{{ single_price($unitPrice * $itemQty) }}</span>
                                        @if ($itemQty > 1)
                                            <span class="blk-drawer-unit">{{ single_price($unitPrice) }} {{ translate('each') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        <div class="blk-drawer-footer">
            <div class="blk-drawer-subtotal-row">
                <span class="blk-drawer-subtotal-label">{{ translate('Subtotal') }}</span>
                <span class="blk-drawer-subtotal-val">{{ single_price($total) }}</span>
            </div>
            <p class="blk-drawer-shipping-note">{{ translate('Shipping & discounts calculated at checkout.') }}</p>
            <a href="{{ route('checkout.single_page_checkout') }}" class="blk-drawer-checkout-btn">
                <span>{{ translate('Proceed to Checkout') }}</span>
                <i class="las la-arrow-right"></i>
            </a>
            <button type="button" class="blk-drawer-continue-btn" onclick="closeCartDrawer()">
                {{ translate('Continue Shopping') }}
            </button>
        </div>
    @else
        <div class="blk-drawer-empty">
            <div class="blk-drawer-empty-icon">
                <i class="las la-shopping-bag"></i>
            </div>
            <h4>{{ translate('Your Cart is empty') }}</h4>
            <p>{{ translate('Looks like you haven’t added anything to your bag yet.') }}</p>
            <button type="button" class="blk-drawer-checkout-btn" onclick="closeCartDrawer()">
                <span>{{ translate('Explore Collection') }}</span>
                <i class="las la-arrow-right"></i>
            </button>
        </div>
    @endif
</div>
