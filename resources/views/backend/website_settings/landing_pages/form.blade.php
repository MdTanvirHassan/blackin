@extends('backend.layouts.app')

@section('content')
@php
    $isEdit = $landing_page->exists;
    $rawHighlights = is_string($landing_page->highlights_json) ? json_decode($landing_page->highlights_json, true) : $landing_page->highlights_json;
    $highlights = (is_array($rawHighlights) && count($rawHighlights) > 0) ? $rawHighlights : [
        ['title' => '', 'description' => ''],
        ['title' => '', 'description' => ''],
    ];
    $rawVideos = is_string($landing_page->videos_json) ? json_decode($landing_page->videos_json, true) : $landing_page->videos_json;
    $videos = is_array($rawVideos) ? $rawVideos : [];
    $rawReviews = is_string($landing_page->reviews_json) ? json_decode($landing_page->reviews_json, true) : $landing_page->reviews_json;
    $reviews = (is_array($rawReviews) && count($rawReviews) > 0) ? $rawReviews : [
        ['name' => '', 'rating' => 5, 'comment' => ''],
    ];
@endphp

<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="h3">{{ $isEdit ? translate('Edit Landing Page') : translate('Create Landing Page') }}</h1>
        </div>
        <div class="col-md-6 text-md-right">
            <a href="{{ route('landing_pages.index') }}" class="btn btn-soft-secondary">
                <i class="las la-arrow-left mr-1"></i> {{ translate('Back to List') }}
            </a>
        </div>
    </div>
</div>

<form action="{{ $isEdit ? route('landing_pages.update', $landing_page->id) : route('landing_pages.store') }}" method="POST">
    @csrf

    <div class="row gutters-10">
        <div class="col-lg-8">
            <!-- Basic & Hero Section -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0 h6">{{ translate('Hero & Campaign Content') }}</h5>
                </div>
                <div class="card-body">
                    <div class="form-group row">
                        <label class="col-md-3 col-from-label">{{ translate('Page Title') }} <span class="text-danger">*</span></label>
                        <div class="col-md-9">
                            <input type="text" name="title" class="form-control" value="{{ old('title', $landing_page->title) }}" placeholder="e.g. Heavyweight Hoodie Drop" required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 col-from-label">{{ translate('URL Slug') }}</label>
                        <div class="col-md-9">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text fs-12">{{ url('/landing') }}/</span>
                                </div>
                                <input type="text" name="slug" class="form-control" value="{{ old('slug', $landing_page->slug) }}" placeholder="auto-generated-from-title">
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 col-from-label">{{ translate('Eyebrow Label') }}</label>
                        <div class="col-md-9">
                            <input type="text" name="eyebrow" class="form-control" value="{{ old('eyebrow', $landing_page->eyebrow) }}" placeholder="e.g. Limited Edition / Winter Capsule">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 col-from-label">{{ translate('Hero Headline') }}</label>
                        <div class="col-md-9">
                            <input type="text" name="hero_title" class="form-control" value="{{ old('hero_title', $landing_page->hero_title) }}" placeholder="Big editorial headline">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 col-from-label">{{ translate('Hero Subtitle') }}</label>
                        <div class="col-md-9">
                            <textarea name="hero_subtitle" rows="3" class="form-control" placeholder="Short compelling description">{{ old('hero_subtitle', $landing_page->hero_subtitle) }}</textarea>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 col-from-label">{{ translate('Offer Badge') }}</label>
                        <div class="col-md-4">
                            <input type="text" name="offer_badge" class="form-control" value="{{ old('offer_badge', $landing_page->offer_badge) }}" placeholder="e.g. Save 25% Today">
                        </div>
                        <label class="col-md-2 col-from-label text-md-right">{{ translate('CTA Text') }}</label>
                        <div class="col-md-3">
                            <input type="text" name="cta_text" class="form-control" value="{{ old('cta_text', $landing_page->cta_text ?: 'Order Now') }}" placeholder="Order Now">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 col-from-label">{{ translate('Hero Banner Image') }}</label>
                        <div class="col-md-9">
                            <div class="input-group" data-toggle="aizuploader" data-type="image">
                                <div class="input-group-prepend">
                                    <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse') }}</div>
                                </div>
                                <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                                <input type="hidden" name="hero_image" value="{{ old('hero_image', $landing_page->hero_image) }}" class="selected-files">
                            </div>
                            <div class="file-preview box sm"></div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 col-from-label">{{ translate('Main Hero Video (Optional)') }}</label>
                        <div class="col-md-9">
                            <input type="text" name="hero_video_url" class="form-control" value="{{ old('hero_video_url', $landing_page->hero_video_url) }}" placeholder="YouTube, YouTube Shorts, Vimeo, or direct .mp4 URL">
                            <small class="text-muted">{{ translate('Shown prominently above the fold as soon as the page opens. Leave blank to display the Hero Banner Image instead.') }}</small>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 col-from-label">{{ translate('Lookbook Gallery') }}</label>
                        <div class="col-md-9">
                            <div class="input-group" data-toggle="aizuploader" data-type="image" data-multiple="true">
                                <div class="input-group-prepend">
                                    <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse') }}</div>
                                </div>
                                <div class="form-control file-amount">{{ translate('Choose Files') }}</div>
                                <input type="hidden" name="gallery_images" value="{{ old('gallery_images', $landing_page->gallery_images) }}" class="selected-files">
                            </div>
                            <div class="file-preview box sm"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Videos Repeater (Multiple Placements, Optional) -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0 h6">{{ translate('Additional Videos / Reels (Optional)') }}</h5>
                        <small class="text-muted">{{ translate('Add videos anywhere on the page — sections only appear when a video is added.') }}</small>
                    </div>
                    <button type="button" class="btn btn-sm btn-soft-primary" onclick="addVideoRow()">
                        <i class="las la-plus"></i> {{ translate('Add Video') }}
                    </button>
                </div>
                <div class="card-body" id="videos-container">
                    @forelse ($videos as $v)
                        <div class="row gutters-5 mb-2 video-row">
                            <div class="col-md-3">
                                <input type="text" name="video_titles[]" class="form-control" value="{{ $v['title'] ?? '' }}" placeholder="{{ translate('Video Title (optional)') }}">
                            </div>
                            <div class="col-md-5">
                                <input type="text" name="video_urls[]" class="form-control" value="{{ $v['url'] ?? '' }}" placeholder="YouTube / Shorts / Vimeo / .mp4 URL">
                            </div>
                            <div class="col-md-3">
                                <select name="video_positions[]" class="form-control">
                                    <option value="after_hero" {{ ($v['position'] ?? '') === 'after_hero' ? 'selected' : '' }}>{{ translate('Below Hero (Showcase)') }}</option>
                                    <option value="before_order" {{ ($v['position'] ?? '') === 'before_order' ? 'selected' : '' }}>{{ translate('Before Order Box') }}</option>
                                    <option value="after_order" {{ ($v['position'] ?? '') === 'after_order' ? 'selected' : '' }}>{{ translate('After Order Box (Reels)') }}</option>
                                </select>
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-icon btn-sm btn-soft-danger" onclick="this.closest('.video-row').remove()">
                                    <i class="las la-times"></i>
                                </button>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted fs-12 mb-0" id="videos-empty-note">{{ translate('No extra videos added yet. Click "+ Add Video" to place videos below the hero, before the order box, or after reviews.') }}</p>
                    @endforelse
                </div>
            </div>

            <!-- Highlights Repeater -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 h6">{{ translate('Key Highlights / Features') }}</h5>
                    <button type="button" class="btn btn-sm btn-soft-primary" onclick="addHighlightRow()">
                        <i class="las la-plus"></i> {{ translate('Add Highlight') }}
                    </button>
                </div>
                <div class="card-body" id="highlights-container">
                    @foreach ($highlights as $h)
                        <div class="row gutters-5 mb-2 highlight-row">
                            <div class="col-md-4">
                                <input type="text" name="highlight_titles[]" class="form-control" value="{{ $h['title'] ?? '' }}" placeholder="{{ translate('Highlight Title (e.g. 420 GSM Cotton)') }}">
                            </div>
                            <div class="col-md-7">
                                <input type="text" name="highlight_descriptions[]" class="form-control" value="{{ $h['description'] ?? '' }}" placeholder="{{ translate('Short description') }}">
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-icon btn-sm btn-soft-danger" onclick="this.closest('.highlight-row').remove()">
                                    <i class="las la-times"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Customer Reviews Repeater -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 h6">{{ translate('Featured Customer Reviews') }}</h5>
                    <button type="button" class="btn btn-sm btn-soft-primary" onclick="addReviewRow()">
                        <i class="las la-plus"></i> {{ translate('Add Review') }}
                    </button>
                </div>
                <div class="card-body" id="reviews-container">
                    @foreach ($reviews as $r)
                        <div class="row gutters-5 mb-2 review-row">
                            <div class="col-md-3">
                                <input type="text" name="review_names[]" class="form-control" value="{{ $r['name'] ?? '' }}" placeholder="{{ translate('Customer Name') }}">
                            </div>
                            <div class="col-md-2">
                                <select name="review_ratings[]" class="form-control">
                                    @for ($s = 5; $s >= 1; $s--)
                                        <option value="{{ $s }}" {{ (int)($r['rating'] ?? 5) === $s ? 'selected' : '' }}>{{ $s }} ★</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-6">
                                <input type="text" name="review_comments[]" class="form-control" value="{{ $r['comment'] ?? '' }}" placeholder="{{ translate('Review quote...') }}">
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-icon btn-sm btn-soft-danger" onclick="this.closest('.review-row').remove()">
                                    <i class="las la-times"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Custom Story / HTML -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0 h6">{{ translate('Additional Details / Story (Optional)') }}</h5>
                </div>
                <div class="card-body">
                    <textarea name="custom_html" class="aiz-text-editor form-control" rows="5">{{ old('custom_html', $landing_page->custom_html) }}</textarea>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Linked Product & Publish -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0 h6">{{ translate('Product & Publish') }}</h5>
                </div>
                <div class="card-body">
                    @php
                        $selectedProductIds = old('product_ids', $landing_page->resolvedProductIds());
                        $selectedGroupIds = old('group_product_ids', $landing_page->resolvedGroupProductIds());
                    @endphp
                    <div class="form-group">
                        <label>{{ translate('Products (Single or Multiple)') }}</label>
                        <select name="product_ids[]" class="form-control aiz-selectpicker" data-live-search="true" multiple data-actions-box="true" data-selected-text-format="count > 2" title="{{ translate('Select one or more products...') }}">
                            @foreach ($products as $prod)
                                <option value="{{ $prod->id }}" {{ in_array((int) $prod->id, array_map('intval', (array) $selectedProductIds), true) ? 'selected' : '' }}>
                                    {{ $prod->name }} ({{ single_price($prod->unit_price) }})
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">{{ translate('Select 1 product for single-product mode, or multiple products so visitors can pick and order directly on the landing page.') }}</small>
                    </div>

                    <div class="form-group">
                        <label>{{ translate('Group Products / Bundles (Single or Multiple)') }}</label>
                        <select name="group_product_ids[]" class="form-control aiz-selectpicker" data-live-search="true" multiple data-actions-box="true" data-selected-text-format="count > 2" title="{{ translate('Select one or more bundles...') }}">
                            @foreach ($groupProducts ?? [] as $gp)
                                <option value="{{ $gp->id }}" {{ in_array((int) $gp->id, array_map('intval', (array) $selectedGroupIds), true) ? 'selected' : '' }}>
                                    {{ $gp->name }} @if($gp->bundle_price) ({{ single_price($gp->bundle_price) }}) @endif
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">{{ translate('Can be used alone or combined with regular products above.') }}</small>
                    </div>

                    <div class="form-group d-flex align-items-center justify-content-between pt-2 border-top">
                        <label class="mb-0">{{ translate('Published') }}</label>
                        <label class="aiz-switch aiz-switch-success mb-0">
                            <input type="checkbox" name="status" value="1" {{ old('status', $isEdit ? $landing_page->status : 1) ? 'checked' : '' }}>
                            <span class="slider round"></span>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block mt-3">
                        {{ $isEdit ? translate('Update Landing Page') : translate('Publish Landing Page') }}
                    </button>
                </div>
            </div>

            <!-- SEO -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0 h6">{{ translate('SEO Meta') }}</h5>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label>{{ translate('Meta Title') }}</label>
                        <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $landing_page->meta_title) }}">
                    </div>
                    <div class="form-group">
                        <label>{{ translate('Meta Description') }}</label>
                        <textarea name="meta_description" rows="3" class="form-control">{{ old('meta_description', $landing_page->meta_description) }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@section('script')
<script>
    function addVideoRow() {
        $('#videos-empty-note').remove();
        var html = '<div class="row gutters-5 mb-2 video-row">' +
            '<div class="col-md-3"><input type="text" name="video_titles[]" class="form-control" placeholder="{{ translate('Video Title (optional)') }}"></div>' +
            '<div class="col-md-5"><input type="text" name="video_urls[]" class="form-control" placeholder="YouTube / Shorts / Vimeo / .mp4 URL"></div>' +
            '<div class="col-md-3"><select name="video_positions[]" class="form-control">' +
                '<option value="after_hero">{{ translate('Below Hero (Showcase)') }}</option>' +
                '<option value="before_order">{{ translate('Before Order Box') }}</option>' +
                '<option value="after_order">{{ translate('After Order Box (Reels)') }}</option>' +
            '</select></div>' +
            '<div class="col-md-1"><button type="button" class="btn btn-icon btn-sm btn-soft-danger" onclick="this.closest(\'.video-row\').remove()"><i class="las la-times"></i></button></div>' +
            '</div>';
        $('#videos-container').append(html);
    }

    function addHighlightRow() {
        var html = '<div class="row gutters-5 mb-2 highlight-row">' +
            '<div class="col-md-4"><input type="text" name="highlight_titles[]" class="form-control" placeholder="{{ translate('Highlight Title') }}"></div>' +
            '<div class="col-md-7"><input type="text" name="highlight_descriptions[]" class="form-control" placeholder="{{ translate('Short description') }}"></div>' +
            '<div class="col-md-1"><button type="button" class="btn btn-icon btn-sm btn-soft-danger" onclick="this.closest(\'.highlight-row\').remove()"><i class="las la-times"></i></button></div>' +
            '</div>';
        $('#highlights-container').append(html);
    }

    function addReviewRow() {
        var html = '<div class="row gutters-5 mb-2 review-row">' +
            '<div class="col-md-3"><input type="text" name="review_names[]" class="form-control" placeholder="{{ translate('Customer Name') }}"></div>' +
            '<div class="col-md-2"><select name="review_ratings[]" class="form-control"><option value="5">5 ★</option><option value="4">4 ★</option><option value="3">3 ★</option><option value="2">2 ★</option><option value="1">1 ★</option></select></div>' +
            '<div class="col-md-6"><input type="text" name="review_comments[]" class="form-control" placeholder="{{ translate('Review quote...') }}"></div>' +
            '<div class="col-md-1"><button type="button" class="btn btn-icon btn-sm btn-soft-danger" onclick="this.closest(\'.review-row\').remove()"><i class="las la-times"></i></button></div>' +
            '</div>';
        $('#reviews-container').append(html);
    }
</script>
@endsection
