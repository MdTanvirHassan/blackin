@php
    $cs_active = get_setting('cinematic_showcase_active');
    $cs_head_eyebrow = trim((string) get_setting('cinematic_showcase_eyebrow'));
    $cs_head_title = trim((string) get_setting('cinematic_showcase_title'));
    $cs_head_subtitle = trim((string) get_setting('cinematic_showcase_subtitle'));
    $cs_head_description = trim((string) get_setting('cinematic_showcase_description'));
    $cs_head_cta_text = trim((string) get_setting('cinematic_showcase_cta_text'));
    $cs_head_cta_url = trim((string) get_setting('cinematic_showcase_cta_url'));
    if ($cs_head_cta_url === '') {
        $cs_head_cta_url = url('/categories');
    }
    $cs_blocks = collect();

    if ($cs_active == 1 && \Illuminate\Support\Facades\Schema::hasTable('cinematic_showcases')) {
        $cs_rows = \App\Models\CinematicShowcase::with(['category.coverImage', 'category.bannerImage', 'imageUpload'])
            ->where('selected', 1)
            ->where('status', 1)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        foreach ($cs_rows as $cs_row) {
            $cs_category = $cs_row->category;

            if (!$cs_category) {
                continue;
            }

            $cs_products = \Illuminate\Support\Facades\Cache::remember(
                'cinematic_showcase_products_' . $cs_category->id,
                900,
                function () use ($cs_category) {
                    return filter_products(\App\Models\Product::where('category_id', $cs_category->id))
                        ->latest()
                        ->get();
                }
            );

            if (count($cs_products)) {
                $cs_blocks->push((object) [
                    'row'      => $cs_row,
                    'category' => $cs_category,
                    'products' => $cs_products,
                ]);
            }
        }
    }
@endphp

@if ($cs_blocks->count())
    <script>
        document.documentElement.classList.add('cs-js');
    </script>

    <style>
        #cinematic-showcase {
            position: relative;
            background: #08080a;
            color: #f5f1e8;
            padding: clamp(44px, 6.5vw, 92px) 0 clamp(34px, 5vw, 72px);
            overflow: hidden;
            isolation: isolate;
        }

        #cinematic-showcase::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(1100px 520px at 10% -12%, rgba(201, 168, 106, 0.16), transparent 62%),
                radial-gradient(900px 480px at 94% 4%, rgba(86, 104, 142, 0.20), transparent 66%);
            pointer-events: none;
            z-index: 0;
        }

        #cinematic-showcase::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.045) 1px, transparent 1px);
            background-size: 3px 3px;
            opacity: 0.35;
            pointer-events: none;
            z-index: 0;
        }

        #cinematic-showcase .cs-container {
            position: relative;
            z-index: 1;
        }

        /* Section header */
        .cs-head {
            max-width: 780px;
            margin: 0 auto clamp(30px, 4.5vw, 58px);
            text-align: center;
        }

        .cs-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            font-size: 10px;
            letter-spacing: 0.34em;
            text-transform: uppercase;
            color: #c9a86a;
        }

        .cs-eyebrow::before,
        .cs-eyebrow::after {
            content: '';
            width: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, #c9a86a);
            transition: width 1.2s cubic-bezier(0.16, 1, 0.3, 1) 0.15s;
        }

        .cs-eyebrow::after {
            background: linear-gradient(90deg, #c9a86a, transparent);
        }

        .cs-head.cs-in .cs-eyebrow::before,
        .cs-head.cs-in .cs-eyebrow::after {
            width: 44px;
        }

        .cs-heading {
            font-family: Georgia, 'Times New Roman', serif;
            font-weight: 400;
            font-size: clamp(30px, 5.2vw, 62px);
            line-height: 1.03;
            letter-spacing: -0.015em;
            margin: 16px 0 14px;
            color: #f7f3ea;
        }

        .cs-lede {
            margin: 0 auto;
            max-width: 590px;
            font-size: clamp(13px, 1.1vw, 15px);
            line-height: 1.8;
            color: #a9a49b;
        }

        .cs-head-subtitle {
            margin: 0 0 12px;
            font-size: clamp(11px, 1vw, 12px);
            letter-spacing: 0.24em;
            text-transform: uppercase;
            color: #d8c39b;
        }

        .cs-head-actions {
            display: flex;
            justify-content: center;
            margin-top: 24px;
        }

        .cs-head-actions .cs-cta {
            min-height: 48px;
        }

        /* Category editorial block */
        .cs-cat + .cs-cat {
            margin-top: clamp(46px, 6vw, 88px);
            padding-top: clamp(40px, 5.5vw, 76px);
            border-top: 1px solid rgba(255, 255, 255, 0.07);
        }

        .cs-cat-grid {
            display: grid;
            grid-template-columns: 1.08fr 0.92fr;
            gap: clamp(20px, 3.2vw, 52px);
            align-items: center;
        }

        .cs-cat--flip .cs-media {
            order: 2;
        }

        .cs-cat--flip .cs-copy {
            order: 1;
        }

        .cs-media {
            position: relative;
            overflow: hidden;
            border-radius: 6px;
            aspect-ratio: 16 / 11;
            background: #121216;
        }

        .cs-media img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scale(1.12);
            will-change: transform;
            filter: saturate(0.92) contrast(1.05);
        }

        .cs-media::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(8, 8, 10, 0.02) 40%, rgba(8, 8, 10, 0.62));
            pointer-events: none;
        }

        .cs-media-tag {
            position: absolute;
            left: 20px;
            bottom: 18px;
            z-index: 2;
            display: flex;
            align-items: baseline;
            gap: 10px;
        }

        .cs-count {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 32px;
            line-height: 1;
            color: #f7f3ea;
        }

        .cs-count-label {
            font-size: 9px;
            letter-spacing: 0.30em;
            text-transform: uppercase;
            color: rgba(247, 243, 234, 0.72);
        }

        .cs-media-badge {
            position: absolute;
            top: 18px;
            left: 18px;
            z-index: 2;
            padding: 6px 12px;
            border-radius: 999px;
            border: 1px solid rgba(201, 168, 106, 0.55);
            background: rgba(10, 10, 12, 0.55);
            backdrop-filter: blur(6px);
            color: #e8d6b0;
            font-size: 9px;
            letter-spacing: 0.24em;
            text-transform: uppercase;
        }

        .cs-kicker {
            display: inline-block;
            font-size: 10px;
            letter-spacing: 0.32em;
            text-transform: uppercase;
            color: #c9a86a;
        }

        .cs-cat-title {
            font-family: Georgia, 'Times New Roman', serif;
            font-weight: 400;
            font-size: clamp(26px, 3.4vw, 44px);
            line-height: 1.1;
            letter-spacing: -0.01em;
            margin: 12px 0 14px;
            color: #f7f3ea;
        }

        .cs-cat-desc {
            max-width: 44ch;
            margin: 0 0 20px;
            font-size: 14px;
            line-height: 1.8;
            color: #a9a49b;
        }

        .cs-cat-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
            font-size: 10px;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: #8d887e;
        }

        .cs-dot {
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background: #c9a86a;
        }

        .cs-cta {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            padding: 14px 26px;
            border: 1px solid rgba(201, 168, 106, 0.55);
            border-radius: 999px;
            background: rgba(201, 168, 106, 0.06);
            color: #f7f3ea;
            font-size: 11px;
            letter-spacing: 0.20em;
            text-transform: uppercase;
            text-decoration: none;
            transition: background 0.4s ease, color 0.4s ease, border-color 0.4s ease;
        }

        .cs-cta svg {
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .cs-cta:hover,
        .cs-cta:focus {
            background: #c9a86a;
            border-color: #c9a86a;
            color: #0a0a0c;
            text-decoration: none;
        }

        .cs-cta:hover svg {
            transform: translateX(5px);
        }

        /* Product rail */
        .cs-rail-wrap {
            position: relative;
            margin-top: clamp(20px, 2.6vw, 34px);
            max-width: 100%;
        }

        .cs-rail {
            display: flex;
            gap: 16px;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            padding: 4px 2px 16px;
            scrollbar-width: none;
            -ms-overflow-style: none;
            max-width: 100%;
            overscroll-behavior-x: contain;
            -webkit-overflow-scrolling: touch;
        }

        .cs-rail::-webkit-scrollbar {
            display: none;
        }

        .cs-card {
            position: relative;
            flex: 0 0 calc(25% - 12px);
            scroll-snap-align: start;
            background: #101014;
            border: 1px solid rgba(255, 255, 255, 0.07);
            border-radius: 6px;
            overflow: hidden;
            transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.5s ease;
        }

        .cs-card:hover,
        .cs-card:focus-within {
            transform: translateY(-4px);
            border-color: rgba(201, 168, 106, 0.5);
        }

        .cs-card-media {
            position: relative;
            display: block;
            aspect-ratio: 3 / 4;
            overflow: hidden;
            background: #16161b;
        }

        .cs-card-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.94;
            transition: transform 0.9s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.5s ease;
        }

        .cs-card:hover .cs-card-media img,
        .cs-card:focus-within .cs-card-media img {
            transform: scale(1.06);
            opacity: 1;
        }

        .cs-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            z-index: 2;
            padding: 4px 8px;
            border-radius: 2px;
            background: #c9a86a;
            color: #0a0a0c;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.10em;
        }

        .cs-card-body {
            padding: 14px 14px 18px;
            transition: padding-bottom 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .cs-card:hover .cs-card-body,
        .cs-card:focus-within .cs-card-body {
            padding-bottom: 54px;
        }

        .cs-card-body h4 {
            margin: 0 0 6px;
            font-size: 13px;
            font-weight: 500;
            line-height: 1.45;
            color: #eae6dd;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .cs-card-body h4 a {
            color: inherit;
            text-decoration: none;
        }

        .cs-card-body h4 a:hover {
            color: #c9a86a;
        }

        .cs-price {
            display: flex;
            align-items: baseline;
            gap: 8px;
            font-size: 13px;
            color: #c9a86a;
        }

        .cs-price del {
            font-size: 12px;
            color: #77726a;
        }

        .cs-add {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            padding: 12px;
            border: 0;
            background: rgba(9, 9, 11, 0.94);
            color: #f7f3ea;
            font-size: 10px;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            cursor: pointer;
            opacity: 0;
            transform: translateY(100%);
            transition: opacity 0.4s ease, transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), background 0.3s ease;
        }

        .cs-add:hover {
            background: #c9a86a;
            color: #0a0a0c;
        }

        .cs-card:hover .cs-add,
        .cs-card:focus-within .cs-add {
            opacity: 1;
            transform: translateY(0);
        }

        .cs-rail-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .cs-expand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 0;
            border: 0;
            background: transparent;
            color: #c9a86a;
            font-size: 10px;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            cursor: pointer;
        }

        .cs-expand i {
            transition: transform 0.4s ease;
        }

        .cs-rail-wrap.is-expanded .cs-expand i {
            transform: rotate(180deg);
        }

        .cs-rail-nav {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .cs-nav {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.18);
            background: transparent;
            color: #f7f3ea;
            cursor: pointer;
            transition: background 0.3s ease, color 0.3s ease, border-color 0.3s ease, opacity 0.3s ease;
        }

        .cs-nav:hover {
            background: #c9a86a;
            border-color: #c9a86a;
            color: #0a0a0c;
        }

        .cs-nav.is-disabled {
            opacity: 0.25;
            pointer-events: none;
        }

        /* Expanded grid - shows every product at once */
        .cs-rail-wrap.is-expanded .cs-rail {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            overflow: visible;
            scroll-snap-type: none;
            padding-bottom: 8px;
        }

        .cs-rail-wrap.is-expanded .cs-card {
            flex: none;
        }

        .cs-rail-wrap.is-expanded .cs-rail-nav {
            display: none;
        }

        /* Reveal animation */
        .cs-js .cs-reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.9s cubic-bezier(0.16, 1, 0.3, 1), transform 0.9s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .cs-js .cs-reveal.cs-in {
            opacity: 1;
            transform: translateY(0);
        }

        .cs-js .cs-rail .cs-card:nth-child(2) {
            transition-delay: 0.06s;
        }

        .cs-js .cs-rail .cs-card:nth-child(3) {
            transition-delay: 0.12s;
        }

        .cs-js .cs-rail .cs-card:nth-child(4) {
            transition-delay: 0.18s;
        }

        .cs-js .cs-rail .cs-card:nth-child(5) {
            transition-delay: 0.24s;
        }

        @media (max-width: 1199px) {
            .cs-card {
                flex-basis: calc(33.333% - 11px);
            }

            .cs-rail-wrap.is-expanded .cs-rail {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 991px) {
            .cs-cat-grid {
                grid-template-columns: 1fr;
            }

            .cs-cat--flip .cs-media,
            .cs-cat--flip .cs-copy {
                order: 0;
            }

            .cs-media {
                aspect-ratio: 16 / 10;
            }

            .cs-card {
                flex-basis: calc(50% - 8px);
            }

            .cs-rail-wrap.is-expanded .cs-rail {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 767px) {
            #cinematic-showcase {
                padding: 36px 0 28px;
                margin-top: 0;
            }

            /* Remove the empty promo strip that left a white band between the hero slider and this section */
            .home-banner-area .slider-card-section {
                display: none;
            }

            .home-banner-area {
                margin-bottom: 0 !important;
            }

            #cinematic-showcase .cs-container {
                padding-left: 16px;
                padding-right: 16px;
            }

            .cs-head {
                margin-bottom: 28px;
                text-align: center;
            }

            .cs-heading {
                font-size: clamp(26px, 8.2vw, 36px);
                margin: 12px 0 10px;
            }

            .cs-head-subtitle {
                font-size: 10px;
                letter-spacing: 0.20em;
                margin-bottom: 10px;
            }

            .cs-lede {
                font-size: 13.5px;
                line-height: 1.75;
                max-width: 42ch;
            }

            .cs-head-actions {
                margin-top: 18px;
            }

            .cs-head-actions .cs-cta {
                width: 100%;
            }

            .cs-cat + .cs-cat {
                margin-top: 38px;
                padding-top: 34px;
            }

            .cs-cat-grid {
                gap: 18px;
                text-align: center;
            }

            .cs-copy {
                text-align: center;
            }

            .cs-kicker {
                font-size: 9px;
                letter-spacing: 0.24em;
            }

            .cs-cat-title {
                font-size: clamp(24px, 7.2vw, 32px);
                margin: 10px 0 12px;
            }

            .cs-cat-desc {
                margin: 0 auto 16px;
                font-size: 13.5px;
                line-height: 1.75;
                max-width: 38ch;
            }

            .cs-cat-meta {
                justify-content: center;
                gap: 10px;
                margin-bottom: 18px;
                font-size: 9px;
                letter-spacing: 0.16em;
            }

            .cs-cta {
                width: 100%;
                min-height: 48px;
                justify-content: center;
                padding: 13px 20px;
            }

            .cs-media {
                aspect-ratio: 4 / 3;
                border-radius: 5px;
            }

            .cs-media-badge {
                top: 12px;
                left: 12px;
                padding: 5px 10px;
                font-size: 8px;
                letter-spacing: 0.20em;
            }

            .cs-media-tag {
                left: 14px;
                bottom: 12px;
            }

            .cs-count {
                font-size: 26px;
            }

            .cs-count-label {
                font-size: 8px;
            }

            .cs-rail-wrap {
                margin-top: 20px;
            }

            .cs-rail {
                gap: 12px;
                padding-bottom: 12px;
            }

            /* Two product cards per view on phones */
            .cs-card {
                flex: 0 0 calc(50% - 6px);
                border-radius: 5px;
            }

            .cs-card-body {
                padding: 10px 10px 12px;
            }

            .cs-card-body h4 {
                font-size: 12px;
                line-height: 1.4;
            }

            .cs-price {
                font-size: 12px;
                gap: 6px;
            }

            .cs-price del {
                font-size: 11px;
            }

            .cs-add {
                min-height: 44px;
                padding: 11px 10px;
                font-size: 9px;
                letter-spacing: 0.16em;
            }

            .cs-card-body {
                text-align: center;
            }

            .cs-price {
                justify-content: center;
            }

            /* No sticky hover states on touch screens */
            .cs-card:hover,
            .cs-card:focus-within {
                transform: none;
                border-color: rgba(255, 255, 255, 0.07);
            }

            .cs-card:hover .cs-card-media img,
            .cs-card:focus-within .cs-card-media img {
                transform: none;
                opacity: 0.94;
            }

            .cs-rail-foot {
                flex-direction: column;
                align-items: stretch;
                gap: 8px;
            }

            .cs-expand {
                justify-content: center;
                width: 100%;
                min-height: 44px;
                padding: 12px 16px;
                border: 1px solid rgba(201, 168, 106, 0.45);
                border-radius: 999px;
            }

            .cs-rail-nav {
                display: none;
            }

            .cs-rail-wrap.is-expanded .cs-rail {
                gap: 12px;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            /* Keep small screens calm: no scroll reveal or parallax motion */
            .cs-js .cs-reveal {
                opacity: 1;
                transform: none;
                transition: none;
            }

            .cs-media img {
                transform: none;
            }

            .cs-card:hover .cs-card-body,
            .cs-card:focus-within .cs-card-body {
                padding-bottom: 12px;
            }
        }

        @media (max-width: 400px) {
            .cs-card {
                flex: 0 0 calc(50% - 5px);
            }

            .cs-rail {
                gap: 10px;
            }

            .cs-card-body {
                padding: 9px 9px 11px;
            }

            .cs-card-body h4 {
                font-size: 11.5px;
            }
        }

        @media (hover: none) {
            .cs-add {
                position: static;
                transform: none;
                opacity: 1;
                background: transparent;
                border-top: 1px solid rgba(255, 255, 255, 0.07);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .cs-js .cs-reveal {
                opacity: 1;
                transform: none;
                transition: none;
            }

            .cs-media img {
                transform: scale(1.02) !important;
            }

            .cs-card,
            .cs-card-media img,
            .cs-add,
            .cs-cta,
            .cs-cta svg,
            .cs-nav,
            .cs-expand i,
            .cs-eyebrow::before,
            .cs-eyebrow::after {
                transition: none;
            }
        }
    </style>

    <section id="cinematic-showcase" aria-label="{{ translate('Cinematic product showcase') }}">
        <div class="cs-container container">
            <div class="cs-head cs-reveal">
                @if ($cs_head_eyebrow !== '')
                    <span class="cs-eyebrow">{{ $cs_head_eyebrow }}</span>
                @endif
                @if ($cs_head_title !== '')
                    <h2 class="cs-heading">{{ $cs_head_title }}</h2>
                @endif
                @if ($cs_head_subtitle !== '')
                    <p class="cs-head-subtitle">{{ $cs_head_subtitle }}</p>
                @endif
                @if ($cs_head_description !== '')
                    <p class="cs-lede">{{ $cs_head_description }}</p>
                @endif
                @if ($cs_head_cta_text !== '')
                    <div class="cs-head-actions">
                        <a href="{{ $cs_head_cta_url }}" class="cs-cta">
                            <span>{{ $cs_head_cta_text }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="12" viewBox="0 0 16 12" fill="none" aria-hidden="true">
                                <path d="M1 6h13M9.5 1.5 14 6l-4.5 4.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                @endif
            </div>

            @php $cs_index = 0; @endphp
            @foreach ($cs_blocks as $cs_block)
                @php
                    $cs_row = $cs_block->row;
                    $cs_category = $cs_block->category;
                    $cs_products = $cs_block->products;
                    $cs_category_name = $cs_category->getTranslation('name');

                    $cs_title = trim((string) $cs_row->title) !== '' ? $cs_row->title : $cs_category_name;
                    $cs_heading = trim((string) $cs_row->heading) !== '' ? $cs_row->heading : translate('Featured Collection');
                    $cs_subtitle = trim((string) $cs_row->subtitle);
                    $cs_badge = trim((string) $cs_row->badge);
                    $cs_description = trim(strip_tags((string) $cs_row->description));
                    if ($cs_description === '') {
                        $cs_description = trim(strip_tags((string) $cs_category->meta_description));
                    }
                    if ($cs_description === '') {
                        $cs_description = translate('A considered selection from the') . ' ' . $cs_category_name . ' ' . translate('collection, curated for the season.');
                    }

                    $cs_cta_text = trim((string) $cs_row->cta_text) !== '' ? $cs_row->cta_text : translate('Explore the Collection');
                    $cs_cta_url = trim((string) $cs_row->cta_url) !== '' ? $cs_row->cta_url : route('products.category', $cs_category->slug);

                    $cs_image = isset($cs_row->imageUpload->file_name) && $cs_row->imageUpload->file_name
                        ? my_asset($cs_row->imageUpload->file_name)
                        : (isset($cs_category->coverImage->file_name)
                            ? my_asset($cs_category->coverImage->file_name)
                            : (isset($cs_category->bannerImage->file_name)
                                ? my_asset($cs_category->bannerImage->file_name)
                                : static_asset('assets/img/placeholder-rect.jpg')));
                    $cs_product_count = $cs_products->count();
                @endphp

                <article class="cs-cat {{ $cs_index % 2 ? 'cs-cat--flip' : '' }}">
                    <div class="cs-cat-grid">
                        <div class="cs-media cs-reveal" data-cs-parallax>
                            <img src="{{ $cs_image }}"
                                alt="{{ $cs_title }}"
                                width="1200" height="825"
                                loading="{{ $cs_index === 0 ? 'eager' : 'lazy' }}"
                                decoding="async"
                                onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                            @if ($cs_badge !== '')
                                <span class="cs-media-badge">{{ $cs_badge }}</span>
                            @endif
                            <span class="cs-media-tag">
                                <span class="cs-count">{{ sprintf('%02d', $cs_index + 1) }}</span>
                                <span class="cs-count-label">{{ translate('Collection') }}</span>
                            </span>
                        </div>

                        <div class="cs-copy cs-reveal">
                            <span class="cs-kicker">{{ $cs_heading }}</span>
                            <h3 class="cs-cat-title">{{ $cs_title }}</h3>
                            <p class="cs-cat-desc">{{ \Illuminate\Support\Str::limit($cs_description, 200) }}</p>
                            <div class="cs-cat-meta">
                                <span>{{ $cs_product_count }} {{ translate('Pieces') }}</span>
                                @if ($cs_subtitle !== '')
                                    <span class="cs-dot"></span>
                                    <span>{{ $cs_subtitle }}</span>
                                @endif
                            </div>
                            <a href="{{ $cs_cta_url }}" class="cs-cta">
                                <span>{{ $cs_cta_text }}</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="12" viewBox="0 0 16 12" fill="none" aria-hidden="true">
                                    <path d="M1 6h13M9.5 1.5 14 6l-4.5 4.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <div class="cs-rail-wrap" data-cs-rail-wrap>
                        <div class="cs-rail" data-cs-rail>
                            @foreach ($cs_products as $cs_product)
                                @php
                                    $cs_product_url = $cs_product->auction_product == 1
                                        ? route('auction-product', $cs_product->slug)
                                        : route('product', $cs_product->slug);
                                    $cs_discount = discount_in_percentage($cs_product);
                                @endphp
                                <div class="cs-card cs-reveal">
                                    <a href="{{ $cs_product_url }}" class="cs-card-media" aria-label="{{ $cs_product->getTranslation('name') }}">
                                        <img src="{{ get_image($cs_product->thumbnail) }}"
                                            alt="{{ $cs_product->getTranslation('name') }}"
                                            width="600" height="800"
                                            loading="lazy"
                                            decoding="async"
                                            onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                        @if ($cs_discount > 0)
                                            <span class="cs-badge">-{{ $cs_discount }}%</span>
                                        @endif
                                    </a>
                                    <div class="cs-card-body">
                                        <h4><a href="{{ $cs_product_url }}">{{ $cs_product->getTranslation('name') }}</a></h4>
                                        <div class="cs-price">
                                            @if (home_base_price($cs_product) != home_discounted_base_price($cs_product))
                                                <del>{{ home_base_price($cs_product) }}</del>
                                            @endif
                                            <span>{{ home_discounted_base_price($cs_product) }}</span>
                                        </div>
                                    </div>
                                    @if ($cs_product->auction_product == 0)
                                        <button type="button" class="cs-add" onclick="showAddToCartModal({{ $cs_product->id }})">
                                            {{ translate('Add to Bag') }}
                                        </button>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <div class="cs-rail-foot">
                            @if ($cs_product_count > 4)
                                <button type="button" class="cs-expand" data-cs-expand>
                                    <i class="las la-angle-down"></i>
                                    <span data-cs-expand-label>{{ translate('View all') }} {{ $cs_product_count }} {{ translate('pieces') }}</span>
                                </button>
                            @else
                                <span></span>
                            @endif

                            <div class="cs-rail-nav">
                                <button type="button" class="cs-nav" data-cs-prev aria-label="{{ translate('Previous products') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="12" viewBox="0 0 16 12" fill="none" aria-hidden="true">
                                        <path d="M15 6H2M6.5 1.5 2 6l4.5 4.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                                <button type="button" class="cs-nav" data-cs-next aria-label="{{ translate('Next products') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="12" viewBox="0 0 16 12" fill="none" aria-hidden="true">
                                        <path d="M1 6h13M9.5 1.5 14 6l-4.5 4.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </article>

                @php $cs_index++; @endphp
            @endforeach
        </div>
    </section>

    <script>
        (function () {
            var section = document.getElementById('cinematic-showcase');
            if (!section) {
                return;
            }

            var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var isSmallScreen = window.innerWidth <= 767;
            var revealItems = section.querySelectorAll('.cs-reveal');

            if ('IntersectionObserver' in window && !reduceMotion && !isSmallScreen) {
                var revealObserver = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('cs-in');
                            revealObserver.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });

                revealItems.forEach(function (item) {
                    revealObserver.observe(item);
                });
            } else {
                revealItems.forEach(function (item) {
                    item.classList.add('cs-in');
                });
            }

            // Lightweight parallax on category imagery (large screens only)
            if (!reduceMotion && window.innerWidth >= 992) {
                var mediaItems = Array.prototype.slice.call(section.querySelectorAll('[data-cs-parallax]'));
                var ticking = false;

                var updateParallax = function () {
                    ticking = false;
                    var viewport = window.innerHeight || document.documentElement.clientHeight;

                    mediaItems.forEach(function (media) {
                        var rect = media.getBoundingClientRect();
                        if (rect.bottom < -120 || rect.top > viewport + 120) {
                            return;
                        }
                        var progress = (rect.top + rect.height / 2 - viewport / 2) / viewport;
                        var image = media.querySelector('img');
                        if (image) {
                            image.style.transform = 'translate3d(0,' + (progress * -26).toFixed(1) + 'px,0) scale(1.12)';
                        }
                    });
                };

                var requestParallax = function () {
                    if (!ticking) {
                        ticking = true;
                        window.requestAnimationFrame(updateParallax);
                    }
                };

                window.addEventListener('scroll', requestParallax, { passive: true });
                window.addEventListener('resize', requestParallax);
                updateParallax();
            }

            // Horizontal product rails + expandable grid for large collections
            section.querySelectorAll('[data-cs-rail-wrap]').forEach(function (wrap) {
                var rail = wrap.querySelector('[data-cs-rail]');
                var prev = wrap.querySelector('[data-cs-prev]');
                var next = wrap.querySelector('[data-cs-next]');
                var expand = wrap.querySelector('[data-cs-expand]');
                var expandLabel = wrap.querySelector('[data-cs-expand-label]');

                if (!rail) {
                    return;
                }

                var scrollByStep = function (direction) {
                    var step = Math.max(rail.clientWidth * 0.8, 260);
                    rail.scrollBy({ left: direction * step, behavior: reduceMotion ? 'auto' : 'smooth' });
                };

                if (prev) {
                    prev.addEventListener('click', function () {
                        scrollByStep(-1);
                    });
                }

                if (next) {
                    next.addEventListener('click', function () {
                        scrollByStep(1);
                    });
                }

                var updateNav = function () {
                    var maxScroll = rail.scrollWidth - rail.clientWidth - 2;
                    if (prev) {
                        prev.classList.toggle('is-disabled', rail.scrollLeft <= 2);
                    }
                    if (next) {
                        next.classList.toggle('is-disabled', rail.scrollLeft >= maxScroll);
                    }
                };

                rail.addEventListener('scroll', updateNav, { passive: true });
                window.addEventListener('resize', updateNav);
                updateNav();

                if (expand) {
                    var expandedLabel = expandLabel ? expandLabel.textContent : '';

                    expand.addEventListener('click', function () {
                        wrap.classList.toggle('is-expanded');
                        var isExpanded = wrap.classList.contains('is-expanded');

                        if (expandLabel) {
                            expandLabel.textContent = isExpanded ? expand.getAttribute('data-collapse-label') : expandedLabel;
                        }

                        expand.setAttribute('aria-expanded', isExpanded ? 'true' : 'false');

                        if (!isExpanded) {
                            updateNav();
                        }
                    });

                    expand.setAttribute('data-collapse-label', '{{ translate('Show less') }}');
                    expand.setAttribute('aria-expanded', 'false');
                }
            });
        })();
    </script>
@endif
