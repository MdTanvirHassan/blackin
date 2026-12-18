<?php

namespace App\Http\Controllers;

use App\Models\LandingPage;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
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

    public function index()
    {
        if (!$this->tableExists()) {
            $landing_pages = new LengthAwarePaginator([], 0, 15);
            $migrationPending = true;
            return view('backend.website_settings.landing_pages.index', compact('landing_pages', 'migrationPending'));
        }

        $landing_pages = LandingPage::with('product')->latest()->paginate(15);
        $migrationPending = false;
        return view('backend.website_settings.landing_pages.index', compact('landing_pages', 'migrationPending'));
    }

    public function create()
    {
        if (!$this->tableExists()) {
            flash(translate('Please run the pending Landing Pages migration from Database Migration Manager first.'))->warning();
            return redirect()->route('sql_update.index');
        }

        $products = Product::where('published', 1)->latest()->get(['id', 'name', 'unit_price']);
        $landing_page = new LandingPage();
        return view('backend.website_settings.landing_pages.form', compact('landing_page', 'products'));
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
        return view('backend.website_settings.landing_pages.form', compact('landing_page', 'products'));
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

        $detailedProduct = $landing_page->product;

        return view('frontend.landing_page.show', compact('landing_page', 'detailedProduct'));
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
            'product_id' => $request->product_id ?: null,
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

        return $payload;
    }
}
