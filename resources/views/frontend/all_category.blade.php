@extends('frontend.layouts.app')

@section('content')
<style>
    body:has(.blk-all-categories-page),
    .aiz-main-wrapper:has(.blk-all-categories-page) {
        background: #f4f0e8 !important;
    }

    .blk-all-categories-page {
        background: #f4f0e8;
        color: #121110;
        padding: clamp(2rem, 4vw, 3.25rem) 0 clamp(3.5rem, 6vw, 5.5rem);
        min-height: calc(100vh - 160px);
        overflow-x: clip;
    }

    .blk-ac-header {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem;
        padding-bottom: 1.5rem;
        margin-bottom: 2.25rem;
        border-bottom: 1px solid rgba(18, 17, 16, 0.16);
    }

    .blk-ac-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-family: 'IBM Plex Mono', ui-monospace, monospace;
        font-size: 10.5px;
        letter-spacing: 0.22em;
        text-transform: uppercase;
        color: #a8865b;
        margin-bottom: 0.5rem;
    }

    .blk-ac-eyebrow::after {
        content: "";
        width: 40px;
        height: 1px;
        background: #a8865b;
    }

    .blk-ac-header h1 {
        font-family: 'Cormorant Garamond', Georgia, serif !important;
        font-size: clamp(32px, 4.5vw, 54px) !important;
        font-weight: 500 !important;
        line-height: 1.04;
        color: #121110;
        margin: 0;
    }

    .blk-ac-count {
        font-family: 'IBM Plex Mono', ui-monospace, monospace;
        font-size: 11px;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: #6c655a;
    }

    .blk-ac-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1.5rem;
    }

    .blk-ac-card {
        display: flex;
        flex-direction: column;
        background: #ffffff;
        border: 1px solid rgba(18, 17, 16, 0.12);
        overflow: hidden;
        transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .blk-ac-card:hover {
        transform: translateY(-4px);
        border-color: rgba(168, 134, 91, 0.55);
        box-shadow: 0 20px 44px rgba(18, 17, 16, 0.08);
    }

    .blk-ac-card-link {
        display: block;
        text-decoration: none !important;
        color: inherit !important;
    }

    .blk-ac-media {
        position: relative;
        width: 100%;
        aspect-ratio: 4 / 5;
        background: #e9e2d5;
        overflow: hidden;
    }

    .blk-ac-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        display: block;
        transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .blk-ac-card:hover .blk-ac-media img {
        transform: scale(1.06);
    }

    .blk-ac-index {
        position: absolute;
        top: 12px;
        left: 12px;
        padding: 4px 9px;
        background: rgba(18, 17, 16, 0.78);
        color: #f0d084;
        font-family: 'IBM Plex Mono', ui-monospace, monospace;
        font-size: 10px;
        letter-spacing: 0.16em;
    }

    .blk-ac-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 1.15rem 1.25rem;
        background: #fbf8f2;
        border-top: 1px solid rgba(18, 17, 16, 0.08);
    }

    .blk-ac-title {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: clamp(20px, 1.8vw, 25px);
        font-weight: 600;
        line-height: 1.18;
        color: #121110;
        margin: 0;
        min-width: 0;
        overflow-wrap: break-word;
    }

    .blk-ac-arrow {
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        border: 1px solid rgba(18, 17, 16, 0.24);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #121110;
        transition: background 0.22s ease, color 0.22s ease, border-color 0.22s ease;
    }

    .blk-ac-card:hover .blk-ac-arrow {
        background: #121110;
        border-color: #121110;
        color: #fff;
    }

    .blk-ac-subs {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        padding: 0.85rem 1.25rem 1.1rem;
        background: #ffffff;
        border-top: 1px solid rgba(18, 17, 16, 0.08);
    }

    .blk-ac-sub-pill {
        font-size: 11.5px;
        padding: 4px 10px;
        background: #f4f0e8;
        border: 1px solid rgba(18, 17, 16, 0.12);
        color: #2b2824 !important;
        text-decoration: none !important;
        transition: background 0.2s ease, color 0.2s ease;
    }

    .blk-ac-sub-pill:hover {
        background: #121110;
        color: #fff !important;
    }

    @media (max-width: 991.98px) {
        .blk-ac-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }
    }

    @media (max-width: 575.98px) {
        .blk-ac-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem;
        }

        .blk-ac-foot {
            padding: 0.8rem 0.85rem;
        }

        .blk-ac-title {
            font-size: 17px;
        }

        .blk-ac-arrow {
            width: 28px;
            height: 28px;
            font-size: 12px;
        }

        .blk-ac-subs {
            padding: 0.65rem 0.85rem 0.85rem;
        }
    }
</style>

<div class="blk-editorial-page blk-all-categories-page">
    <div class="container">
        <div class="blk-ac-header">
            <div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('home') }}">{{ translate('Home') }}</a>
                    </li>
                    <li class="breadcrumb-item active">
                        {{ translate('All Categories') }}
                    </li>
                </ul>
                <span class="blk-ac-eyebrow">{{ translate('The Directory') }}</span>
                <h1>{{ translate('All Categories') }}</h1>
            </div>
            <span class="blk-ac-count">{{ count($categories) }} {{ translate('Collections') }}</span>
        </div>

        <div class="blk-ac-grid">
            @foreach ($categories as $key => $category)
                <article class="blk-ac-card">
                    <a href="{{ route('products.category', $category->slug) }}" class="blk-ac-card-link">
                        <div class="blk-ac-media">
                            <img src="{{ uploaded_asset($category->banner) }}"
                                 alt="{{ $category->getTranslation('name') }}"
                                 loading="lazy"
                                 onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                            <span class="blk-ac-index">{{ str_pad($key + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <div class="blk-ac-foot">
                            <h2 class="blk-ac-title">{{ $category->getTranslation('name') }}</h2>
                            <span class="blk-ac-arrow" aria-hidden="true">
                                <i class="las la-arrow-right"></i>
                            </span>
                        </div>
                    </a>

                    @if ($category->childrenCategories->count() > 0)
                        <div class="blk-ac-subs">
                            @foreach ($category->childrenCategories as $child_category)
                                <a href="{{ route('products.category', $child_category->slug) }}" class="blk-ac-sub-pill">
                                    {{ $child_category->getTranslation('name') }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</div>
@endsection
