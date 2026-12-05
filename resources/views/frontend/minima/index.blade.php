@extends('frontend.layouts.app')

@section('meta')
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,500&family=IBM+Plex+Mono:wght@400;500&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
@endsection

@section('content')
    <style>
        #section_featured .slick-slider .slick-list{
            background: #fff;
        }
        #flash_deal .slick-slider .slick-list .slick-slide,
        #section_featured .slick-slider .slick-list .slick-slide,
        #section_best_selling .slick-slider .slick-list .slick-slide,
        #section_newest .slick-slider .slick-list .slick-slide {
            margin-bottom: -5px;
        }
        .slider-card-section{
            filter: drop-shadow(0px 10px 30px rgba(0, 0, 0, 0.16));
        }
        .featured-category-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .featured-category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        .featured-category-image {
            transition: transform 0.5s ease;
        }
        .featured-category-card:hover .featured-category-image {
            transform: scale(1.05);
        }
        .featured-category-card .btn {
            transition: all 0.3s ease;
        }
        .featured-category-card .btn:hover {
            background-color: #000 !important;
            color: #fff !important;
            border-color: #000 !important;
        }

        /* Fade Up Animation */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Flash Sale Badge Animation */
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(1.2);
                opacity: 0.8;
            }
        }
        
        @keyframes shine {
            0% {
                left: -100%;
            }
            100% {
                left: 100%;
            }
        }
        
        @keyframes titlePulse {
            0%, 100% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(1.05);
                opacity: 0.9;
            }
        }
        
        @keyframes titleFade {
            0% {
                opacity: 0;
                transform: translateY(-10px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-80px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(80px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInBottom {
            from {
                opacity: 0;
                transform: translateY(80px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInTop {
            from {
                opacity: 0;
                transform: translateY(-80px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .featured-categories-title {
            animation: titleFade 1s ease-out, titlePulse 3s ease-in-out infinite;
            display: inline-block;
        }

        /* Home Slider Animation */
        .home-slider .carousel-box {
            animation: scaleIn 0.8s ease-out;
        }

        .home-slider img {
            transition: transform 0.5s ease;
        }

        .home-slider .carousel-box:hover img {
            transform: scale(1.05);
        }

        /* Featured & Bundle Categories Animation */
        .featured-category-card,
        .carousel-box {
            animation: fadeUp 0.8s ease-out;
            animation-fill-mode: both;
        }

        .featured-category-card:nth-child(1),
        .carousel-box:nth-child(1) {
            animation-delay: 0.1s;
        }

        .featured-category-card:nth-child(2),
        .carousel-box:nth-child(2) {
            animation-delay: 0.2s;
        }

        .featured-category-card:nth-child(3),
        .carousel-box:nth-child(3) {
            animation-delay: 0.3s;
        }

        .featured-category-card:nth-child(4),
        .carousel-box:nth-child(4) {
            animation-delay: 0.4s;
        }

        .featured-category-card:nth-child(5),
        .carousel-box:nth-child(5) {
            animation-delay: 0.5s;
        }

        .featured-category-card:nth-child(6),
        .carousel-box:nth-child(6) {
            animation-delay: 0.6s;
        }

        /* Banner Hover Effect */
        .banner-hover-effect {
            overflow: hidden;
            position: relative;
        }

        .banner-hover-effect img {
            transition: transform 0.5s ease;
        }

        .banner-hover-effect:hover img {
            transform: scale(1.1);
        }

        .banner-hover-effect::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            animation: shine 2s infinite;
            z-index: 1;
        }

        /* Stagger Animation for Sections */
        .section-animate {
            animation: fadeUp 0.8s ease-out;
        }

        .section-card-gradient {
            position: relative;
            overflow: hidden;
        }

        .section-card-gradient::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 0.5s ease;
        }

        .section-card-gradient:hover::after {
            left: 100%;
        }

        @media (max-width: 991px){
            #flash_deal .slick-slider .slick-list .slick-slide{
                margin-bottom: 0px;
            }
            .slider-card-section .container{
                min-width: auto !important;
            }
            .featured-category-image {
                height: 300px !important;
            }
        }
        @media (max-width: 575px){
            .featured-category-image {
                height: 250px !important;
            }
            .featured-category-card h3 {
                font-size: 1.25rem !important;
            }
        }
        @media (max-width: 575px){
            #section_featured .slick-slider .slick-list .slick-slide {
                margin-bottom: -4px;
            }
        }
        @media (min-width: 576px){
            #section_featured .sm-gutters-15 {
                margin-left: -16px;
            }
        }
        @media (min-width: 768px){
            .slider-card-section{
                position: absolute;
                bottom: 0;
                left: 0;
                width: 100%;
                z-index: 1;
            }
        }

        /* Scroll Animation - Bottom to Top */
        .scroll-animate-section {
            opacity: 0;
            transform: translateY(50px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .scroll-animate-section.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .scroll-animate-section.is-visible > * {
            animation: slideUpContent 0.6s ease-out;
        }

        /* Featured Category Directional Animations */
        .featured-category-card {
            opacity: 0;
            transform: translateX(-80px);
            transition: none;
        }

        .scroll-animate-section.is-visible .featured-category-card {
            opacity: 1;
            transform: translateX(0);
        }

        /* Left card - slide from left */
        .scroll-animate-section.is-visible .featured-category-card:nth-child(1) {
            animation: slideInLeft 0.8s ease-out forwards;
        }

        /* Middle card - slide from bottom */
        .scroll-animate-section.is-visible .featured-category-card:nth-child(2) {
            animation: slideInBottom 0.8s ease-out 0.2s forwards;
        }

        /* Right card - slide from right */
        .scroll-animate-section.is-visible .featured-category-card:nth-child(3) {
            animation: slideInRight 0.8s ease-out 0.4s forwards;
        }

        /* Additional cards pattern repeat */
        .scroll-animate-section.is-visible .featured-category-card:nth-child(4) {
            animation: slideInLeft 0.8s ease-out 0.1s forwards;
        }

        .scroll-animate-section.is-visible .featured-category-card:nth-child(5) {
            animation: slideInBottom 0.8s ease-out 0.3s forwards;
        }

        .scroll-animate-section.is-visible .featured-category-card:nth-child(6) {
            animation: slideInRight 0.8s ease-out 0.5s forwards;
        }

        @keyframes slideUpContent {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Stagger child elements */
        .scroll-animate-section.is-visible > *:nth-child(1) {
            animation-delay: 0.1s;
        }
        .scroll-animate-section.is-visible > *:nth-child(2) {
            animation-delay: 0.2s;
        }
        .scroll-animate-section.is-visible > *:nth-child(3) {
            animation-delay: 0.3s;
        }
        .scroll-animate-section.is-visible > *:nth-child(4) {
            animation-delay: 0.4s;
        }
        .scroll-animate-section.is-visible > *:nth-child(5) {
            animation-delay: 0.5s;
        }

        /* Modern Section Header Design */
        .modern-section-header {
            position: relative;
            padding: 3rem 0 2rem;
            text-align: center;
        }

        .modern-section-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #000 0%, #666 100%);
            border-radius: 2px;
        }

        .section-header-title {
            font-size: clamp(24px, 4vw, 42px);
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #111;
            margin: 0;
            position: relative;
            display: inline-block;
        }

        .section-header-subtitle {
            font-size: 14px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #888;
            margin-top: 0.5rem;
            font-weight: 400;
        }

        .section-header-line {
            width: 100%;
            height: 1px;
            background: linear-gradient(90deg, transparent 0%, #ddd 50%, transparent 100%);
            margin-top: 1.5rem;
        }

        /* Decorative Elements */
        .section-header-accent {
            display: inline-block;
            width: 8px;
            height: 8px;
            background: #000;
            border-radius: 50%;
            margin: 0 15px;
            vertical-align: middle;
            animation: pulse 2s infinite;
        }

        @media (max-width: 768px) {
            .modern-section-header {
                padding: 2rem 0 1.5rem;
            }
            .section-header-accent {
                width: 6px;
                height: 6px;
                margin: 0 10px;
            }
        }
        
        /* Mobile Home Slider - Cover Image */
        @media (max-width: 767px) {
            .home-slider .carousel-box img {
                object-fit: cover !important;
                width: 100% !important;
            }
            
            .home-slider .carousel-box > a > div {
                height: 50vh !important;
                min-height: 400px !important;
            }
            
            /* Reduce gap between home banner and featured categories */
            .home-banner-area {
                margin-bottom: 0.5rem !important;
            }
            
            .scroll-animate-section:first-of-type {
                margin-top: 0.5rem !important;
            }
        }
    </style>

    <div class="blk-home">
    <!-- Sliders -->
    <div class="home-banner-area mb-3 section-animate">
        <div class="p-0 position-relative">
            <!-- Sliders -->
            <div class="home-slider slider-full">
                @if (get_setting('home_slider_images', null, $lang) != null)
                    <div class="aiz-carousel dots-inside-bottom mobile-img-auto-height" data-autoplay="true" data-infinite="true" data-fade="true" data-autoplay-speed="3000">
                        @php
                            $decoded_slider_images = json_decode(get_setting('home_slider_images', null, $lang), true);
                            $sliders = get_slider_images($decoded_slider_images);
                            $home_slider_links = get_setting('home_slider_links', null, $lang);
                        @endphp
                        @foreach ($sliders as $key => $slider)
                            <div class="carousel-box">
                                <a href="{{ isset(json_decode($home_slider_links, true)[$key]) ? json_decode($home_slider_links, true)[$key] : '' }}" class="banner-hover-effect d-block">
                                    <!-- Image -->
                                    <div class="d-block mw-100 img-fit overflow-hidden h-180px h-md-320px h-lg-460px h-xl-553px h-xxl-800px overflow-hidden">
                                        <img class="img-fit h-100 m-auto has-transition ls-is-cached lazyloaded"
                                        src="{{ $slider ? my_asset($slider->file_name) : static_asset('assets/img/placeholder.jpg') }}"
                                        alt="{{ env('APP_NAME') }} promo"
                                        onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
            <div class="slider-card-section">
                <div class="pt-4 pb-lg-4">
                    <div class="container">
                        <div class="w-100 px-3 px-lg-0">
                            <div class="aiz-carousel gutters-16 overflow-hidden arrow-inactive-none arrow-dark arrow-x-15"
                                data-items="3" data-xxl-items="3"
                                data-xl-items="3" data-lg-items="2"
                                data-md-items="2" data-sm-items="1.5" data-xs-items="1" data-arrows="true"
                                data-dots="false">
                                <!-- New Products -->

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- Cinematic Product Showcase (category driven, configurable from Homepage Settings) -->
    @include('frontend.minima.partials.cinematic_showcase')

    <!-- Featured Categories -->
    <section class="blk-section section-animate scroll-animate-section" id="collections" aria-labelledby="blk-featured-title">
        <div class="container">
            <header class="blk-head">
                <span class="blk-ghost" aria-hidden="true">01</span>
                <div class="blk-head-meta">
                    <span class="blk-chapter">01</span>
                    <span class="blk-rule" aria-hidden="true"></span>
                    <span>The Collections</span>
                </div>
                <div class="blk-head-main">
                    <h2 class="blk-title" id="blk-featured-title">Featured <em>Categories</em></h2>
                    <p class="blk-lede">The pieces that define the season, sorted by mood. Start with the silhouette, then build the rest around it.</p>
                </div>
            </header>
            @if (count($featured_categories) > 0)
                <div class="row g-3 g-lg-4">
                    @foreach ($featured_categories as $key => $category)
                        @php
                            $category_name = $category->getTranslation('name');
                        @endphp
                        <div class="col-6 col-md-4">
                            <a href="{{ route('products.category', $category->slug) }}" class="blk-cat-card">
                                <div class="blk-cat-media">
                                    <img src="{{ isset($category->coverImage->file_name) ? my_asset($category->coverImage->file_name) : static_asset('assets/img/placeholder.jpg') }}"
                                        alt="{{ $category_name }}"
                                        loading="lazy" decoding="async"
                                        onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                    <span class="blk-cat-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    <div class="blk-cat-caption">
                                        <span class="blk-cat-label">Collection</span>
                                        <h3>{{ $category_name }}</h3>
                                    </div>
                                    <span class="blk-cat-arrow" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="square">
                                            <path d="M6 18 18 6"></path>
                                            <path d="M8 6h10v10"></path>
                                        </svg>
                                    </span>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- Bundle Product Categories -->
    <section class="blk-section blk-section--stone section-animate scroll-animate-section" id="bundles" aria-labelledby="blk-bundles-title">
        <div class="container">
            @php
                use App\Models\GroupProductCategoryStandalone;
                $group_product_categories = GroupProductCategoryStandalone::with(['coverImage', 'bannerImage', 'childrenCategories'])
                    ->where('parent_id', 0)
                    ->where('active', 1)
                    ->orderBy('order_level', 'desc')
                    ->limit(6)
                    ->get();
            @endphp
            <header class="blk-head">
                <span class="blk-ghost" aria-hidden="true">02</span>
                <div class="blk-head-meta">
                    <span class="blk-chapter">02</span>
                    <span class="blk-rule" aria-hidden="true"></span>
                    <span>The Edits</span>
                </div>
                <div class="blk-head-main">
                    <h2 class="blk-title" id="blk-bundles-title">Curated <em>Bundles</em></h2>
                    <p class="blk-lede">Complete looks, put together with intent. Fewer decisions, better mornings.</p>
                </div>
            </header>
            @if (count($group_product_categories) > 0)
                <div class="row g-3 g-lg-4">
                    @foreach ($group_product_categories as $key => $category)
                        @php
                            $category_name = $category->getTranslation('name');
                            $category_slug = $category->slug ?? \Illuminate\Support\Str::slug($category_name);
                            $cover_image = null;
                            if (isset($category->coverImage->file_name)) {
                                $cover_image = my_asset($category->coverImage->file_name);
                            } elseif (isset($category->bannerImage->file_name)) {
                                $cover_image = my_asset($category->bannerImage->file_name);
                            } else {
                                $cover_image = static_asset('assets/img/placeholder.jpg');
                            }
                        @endphp
                        <div class="{{ count($group_product_categories) === 1 ? 'col-12' : 'col-12 col-lg-6' }}">
                            <article class="blk-bundle-card{{ count($group_product_categories) === 1 ? ' blk-bundle-card--wide' : '' }}">
                                <a href="{{ route('group_products.category', ['category_slug' => $category_slug]) }}"
                                    class="blk-bundle-media" aria-label="{{ $category_name }}">
                                    <img src="{{ $cover_image }}"
                                        alt="{{ $category_name }}"
                                        loading="lazy" decoding="async"
                                        onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                </a>
                                <div class="blk-bundle-body">
                                    <span class="blk-bundle-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    <h3>
                                        <a href="{{ route('group_products.category', ['category_slug' => $category_slug]) }}">{{ $category_name }}</a>
                                    </h3>
                                    @if ($category->childrenCategories && $category->childrenCategories->count() > 0)
                                        <div class="blk-bundle-tags">
                                            @foreach ($category->childrenCategories->take(6) as $child_category)
                                                @php
                                                    $child_category_slug = $child_category->slug ?? \Illuminate\Support\Str::slug($child_category->getTranslation('name'));
                                                @endphp
                                                <a href="{{ route('group_products.category', ['category_slug' => $child_category_slug]) }}">
                                                    {{ $child_category->getTranslation('name') }}
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif
                                    <a href="{{ route('group_products.category', ['category_slug' => $category_slug]) }}" class="blk-bundle-cta">
                                        Explore bundle
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="square" aria-hidden="true">
                                            <path d="M4 12h15"></path>
                                            <path d="m13 6 6 6-6 6"></path>
                                        </svg>
                                    </a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- Banner section 1 -->
    @php $homeBanner1Images = get_setting('home_banner1_images', null, $lang);   @endphp
    @if ($homeBanner1Images != null)
        <div class="pb-2 pb-md-3 pt-2 pt-md-3 section-animate scroll-animate-section blk-banner-block" style="animation-delay: 0.3s;">
            <div class="container mb-2 mb-md-3">
                @php
                    $banner_1_imags = json_decode($homeBanner1Images);
                    $data_md = count($banner_1_imags) >= 2 ? 2 : 1;
                    $home_banner1_links = get_setting('home_banner1_links', null, $lang);
                @endphp
                <div class="w-100">
                    <div class="aiz-carousel gutters-16 overflow-hidden arrow-inactive-none arrow-dark arrow-x-15"
                        data-items="{{ count($banner_1_imags) }}" data-xxl-items="{{ count($banner_1_imags) }}"
                        data-xl-items="{{ count($banner_1_imags) }}" data-lg-items="{{ $data_md }}"
                        data-md-items="{{ $data_md }}" data-sm-items="1" data-xs-items="1" data-arrows="true"
                        data-dots="false">
                        @foreach ($banner_1_imags as $key => $value)
                            <div class="carousel-box overflow-hidden hov-scale-img banner-hover-effect">
                                <a href="{{ isset(json_decode($home_banner1_links, true)[$key]) ? json_decode($home_banner1_links, true)[$key] : '' }}"
                                    class="d-block text-reset overflow-hidden">
                                    <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                                        data-src="{{ uploaded_asset($value) }}" alt="{{ env('APP_NAME') }} promo"
                                        class="img-fluid lazyload w-100 has-transition"
                                        onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif



    <!-- Banner Section 2 -->
    @php $homeBanner2Images = get_setting('home_banner2_images', null, $lang);   @endphp
    @if ($homeBanner2Images != null)
        <div class="mb-2 mb-md-3 mt-2 mt-md-3 section-animate scroll-animate-section blk-banner-block" style="animation-delay: 0.4s;">
            <div class="container">
                @php
                    $banner_2_imags = json_decode($homeBanner2Images);
                    $data_md = count($banner_2_imags) >= 2 ? 2 : 1;
                    $home_banner2_links = get_setting('home_banner2_links', null, $lang);
                @endphp
                <div class="aiz-carousel gutters-16 overflow-hidden arrow-inactive-none arrow-dark arrow-x-15"
                    data-items="{{ count($banner_2_imags) }}" data-xxl-items="{{ count($banner_2_imags) }}"
                    data-xl-items="{{ count($banner_2_imags) }}" data-lg-items="{{ $data_md }}"
                    data-md-items="{{ $data_md }}" data-sm-items="1" data-xs-items="1" data-arrows="true"
                    data-dots="false">
                    @foreach ($banner_2_imags as $key => $value)
                        <div class="carousel-box overflow-hidden hov-scale-img banner-hover-effect">
                            <a href="{{ isset(json_decode($home_banner2_links, true)[$key]) ? json_decode($home_banner2_links, true)[$key] : '' }}"
                                class="d-block text-reset overflow-hidden">
                                <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                                    data-src="{{ uploaded_asset($value) }}" alt="{{ env('APP_NAME') }} promo"
                                    class="img-fluid lazyload w-100 has-transition"
                                    onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif


    <!-- Banner Section 3 -->
    @php $homeBanner3Images = get_setting('home_banner3_images', null, $lang);   @endphp
    @if (get_setting('home_banner3_images') != null)
        <div class="mb-2 mb-md-3 mt-2 mt-md-3 section-animate scroll-animate-section blk-banner-block" style="animation-delay: 0.5s;">
            <div class="container">
                @php
                    $banner_3_imags = json_decode(get_setting('home_banner3_images', null, $lang));
                    $data_md = count($banner_3_imags) >= 2 ? 2 : 1;
                    $home_banner3_links = get_setting('home_banner3_links', null, $lang);
                @endphp
                <div class="aiz-carousel gutters-16 overflow-hidden arrow-inactive-none arrow-dark arrow-x-15"
                    data-items="{{ count($banner_3_imags) }}" data-xxl-items="{{ count($banner_3_imags) }}"
                    data-xl-items="{{ count($banner_3_imags) }}" data-lg-items="{{ $data_md }}"
                    data-md-items="{{ $data_md }}" data-sm-items="1" data-xs-items="1" data-arrows="true"
                    data-dots="false">
                    @foreach ($banner_3_imags as $key => $value)
                        <div class="carousel-box overflow-hidden hov-scale-img banner-hover-effect">
                            <a href="{{ isset(json_decode($home_banner3_links, true)[$key]) ? json_decode($home_banner3_links, true)[$key] : '' }}"
                                class="d-block text-reset overflow-hidden">
                                <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                                    data-src="{{ uploaded_asset($value) }}" alt="{{ env('APP_NAME') }} promo"
                                    class="img-fluid lazyload w-100 has-transition"
                                    onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif




        



    <!-- Coupon -->
    @if (get_setting('coupon_system') == 1)
        <section class="blk-coupon-section section-animate scroll-animate-section" aria-labelledby="blk-coupon-title">
            <div class="container">
                <div class="blk-coupon" style="--blk-coupon-bg: {{ get_setting('cupon_background_color', '#161514') }};">
                    <div class="blk-coupon-inner">
                        <span class="blk-kicker">03 / The Invitation</span>
                        <h2 class="blk-coupon-title" id="blk-coupon-title">{{ translate(get_setting('cupon_title')) }}</h2>
                        <p class="blk-coupon-sub">{{ translate(get_setting('cupon_subtitle')) }}</p>
                        <a href="{{ route('coupons.all') }}" class="blk-btn">
                            View all coupons
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="square" aria-hidden="true">
                                <path d="M4 12h15"></path>
                                <path d="m13 6 6 6-6 6"></path>
                            </svg>
                        </a>
                    </div>
                    <svg class="blk-coupon-art" viewBox="0 0 320 320" fill="none" aria-hidden="true">
                        <circle cx="160" cy="160" r="142" stroke="currentColor" stroke-width="1" opacity=".45"></circle>
                        <circle cx="160" cy="160" r="118" stroke="currentColor" stroke-width="1" opacity=".3"></circle>
                        <path d="M18 160h284M160 18v284" stroke="currentColor" stroke-width="1" opacity=".22"></path>
                        <path d="M160 42a118 118 0 0 1 118 118" stroke="currentColor" stroke-width="8"></path>
                        <path d="M160 278a118 118 0 0 1-118-118" stroke="currentColor" stroke-width="1" opacity=".5"></path>
                        <circle cx="160" cy="160" r="5" fill="currentColor"></circle>
                    </svg>
                </div>
            </div>
        </section>
    @endif
    </div>

    @include('frontend.minima.partials.home_editorial')
@endsection

@section('script')
<script>
    // Intersection Observer for scroll animations
    document.addEventListener('DOMContentLoaded', function() {
        const isMobile = window.innerWidth <= 767;
        const mobilePermanentSections = new Set();
        
        const observerOptions = {
            root: null,
            rootMargin: '0px',
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    // Add visible class when section enters viewport
                    entry.target.classList.add('is-visible');
                } else {
                    // Don't remove class from mobile permanent sections (Featured Categories)
                    if (!mobilePermanentSections.has(entry.target)) {
                        entry.target.classList.remove('is-visible');
                    }
                }
            });
        }, observerOptions);

        // Observe all scroll-animate-section elements
        const animatedSections = document.querySelectorAll('.scroll-animate-section');
        animatedSections.forEach((section, index) => {
            // On mobile, make first section (Featured Categories) always visible
            if (isMobile && index === 0) {
                // Immediately add visible class for Featured Categories on mobile and keep it permanent
                section.classList.add('is-visible');
                mobilePermanentSections.add(section);
            } else {
                // Desktop or other sections - check if in viewport
                const rect = section.getBoundingClientRect();
                const isInViewport = rect.top < window.innerHeight && rect.bottom > 0;
                
                if (isInViewport) {
                    section.classList.add('is-visible');
                }
            }
            
            observer.observe(section);
        });
    });
</script>
@endsection

