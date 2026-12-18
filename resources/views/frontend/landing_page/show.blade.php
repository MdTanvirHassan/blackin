@extends('frontend.layouts.app')

@section('meta_title'){{ $landing_page->meta_title ?: $landing_page->title }}@stop
@section('meta_description'){{ $landing_page->meta_description ?: $landing_page->hero_subtitle }}@stop

@section('content')
@php
    $heroImg = $landing_page->hero_image
        ? uploaded_asset($landing_page->hero_image)
        : ($detailedProduct ? uploaded_asset($detailedProduct->thumbnail_img) : static_asset('assets/img/placeholder-rect.jpg'));

    $galleryIds = array_values(array_filter(array_map('trim', explode(',', (string) $landing_page->gallery_images))));
    $highlights = is_array($landing_page->highlights_json) ? $landing_page->highlights_json : [];
    $reviews = is_array($landing_page->reviews_json) ? $landing_page->reviews_json : [];

    // Optional Hero Video & Multi-Position Videos (render ONLY when added)
    $heroVideo = \App\Models\LandingPage::parseVideoUrl($landing_page->hero_video_url ?? null, true);
    $videosByPos = ['after_hero' => [], 'before_order' => [], 'after_order' => []];
    if (is_array($landing_page->videos_json)) {
        foreach ($landing_page->videos_json as $vItem) {
            $parsed = \App\Models\LandingPage::parseVideoUrl($vItem['url'] ?? null, true);
            if (!$parsed) {
                continue;
            }
            $pos = $vItem['position'] ?? 'after_hero';
            if (!isset($videosByPos[$pos])) {
                $pos = 'after_hero';
            }
            $videosByPos[$pos][] = [
                'title' => trim((string) ($vItem['title'] ?? '')),
                'parsed' => $parsed,
            ];
        }
    }

    // Build product gallery array for the Direct Order Studio
    $orderImages = [];
    if ($detailedProduct) {
        if ($detailedProduct->thumbnail_img) {
            $orderImages[] = uploaded_asset($detailedProduct->thumbnail_img);
        }
        $photoIds = array_values(array_filter(array_map('trim', explode(',', (string) $detailedProduct->photos))));
        foreach ($photoIds as $pid) {
            $url = uploaded_asset($pid);
            if ($url && !in_array($url, $orderImages, true)) {
                $orderImages[] = $url;
            }
        }
        foreach ($detailedProduct->stocks as $stock) {
            if (!empty($stock->image)) {
                $url = uploaded_asset($stock->image);
                if ($url && !in_array($url, $orderImages, true)) {
                    $orderImages[] = $url;
                }
            }
        }
    }
    if (empty($orderImages)) {
        $orderImages[] = $heroImg;
    }

    $totalQty = 0;
    if ($detailedProduct) {
        foreach ($detailedProduct->stocks as $stock) {
            $totalQty += (int) $stock->qty;
        }
    }
    $choiceOptions = ($detailedProduct && $detailedProduct->choice_options) ? json_decode($detailedProduct->choice_options) : [];
    $colorOptions = ($detailedProduct && $detailedProduct->colors) ? json_decode($detailedProduct->colors) : [];
    $reviewCount = $detailedProduct ? $detailedProduct->reviews->where('status', 1)->count() : count($reviews);
    $displayReviewCount = max($reviewCount, count($reviews));
@endphp

<style>
    html {
        scroll-behavior: smooth;
    }

    /* Keep high-converting landing pages free from distracting promo popups */
    .website-popup {
        display: none !important;
    }

    /* ===== CINEMA VIDEO SHOWCASE STYLES ===== */
    .blk-lp-hero-frame.is-video {
        background: #070707;
        aspect-ratio: 4 / 5;
    }

    .blk-lp-hero-frame.is-video.is-landscape-video {
        aspect-ratio: 16 / 10;
    }

    .blk-lp-hero-frame.is-video video,
    .blk-lp-hero-frame.is-video iframe {
        width: 100%;
        height: 100%;
        border: 0;
        display: block;
        object-fit: cover;
        pointer-events: none;
        transition: transform 0.35s ease;
    }

    .blk-lp-hero-frame.is-video:hover video,
    .blk-lp-hero-frame.is-video:hover iframe,
    .blk-lp-vid-stage:hover video,
    .blk-lp-vid-stage:hover iframe {
        pointer-events: auto;
    }

    .blk-lp-hero-visual:hover .blk-lp-float-card {
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.25s ease;
    }

    .blk-lp-hero-mute-btn {
        position: absolute;
        top: 16px;
        right: 16px;
        z-index: 6;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 13px;
        border-radius: 999px;
        border: 1px solid rgba(212, 168, 75, 0.55);
        background: rgba(10, 10, 10, 0.78);
        backdrop-filter: blur(8px);
        color: #f4d996;
        font-family: var(--lp-mono);
        font-size: 10px;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        cursor: pointer;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.25s ease, background 0.2s ease, color 0.2s ease;
    }

    .blk-lp-hero-frame.is-video iframe,
    .blk-lp-vid-stage iframe {
        transform: scale(1.14);
        transition: transform 0.35s ease;
    }

    .blk-lp-hero-frame.is-video:hover iframe,
    .blk-lp-vid-stage:hover iframe {
        transform: scale(1.02);
    }

    .blk-lp-vid-hover-bar {
        position: absolute;
        bottom: 14px;
        right: 14px;
        z-index: 6;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.25s ease;
    }

    .blk-lp-hero-frame.is-video:hover .blk-lp-vid-hover-bar,
    .blk-lp-vid-stage:hover .blk-lp-vid-hover-bar {
        opacity: 1;
        pointer-events: auto;
    }

    .blk-lp-vid-hover-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 7px 12px;
        border-radius: 999px;
        border: 1px solid rgba(212, 168, 75, 0.55);
        background: rgba(10, 10, 10, 0.82);
        backdrop-filter: blur(8px);
        color: #f4d996;
        font-family: var(--lp-mono);
        font-size: 10px;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        cursor: pointer;
    }

    .blk-lp-vid-hover-btn:hover {
        background: var(--lp-gold);
        color: #fff;
    }

    .blk-lp-hero-mute-btn:hover {
        background: var(--lp-gold);
        color: #fff;
    }

    .blk-lp-vid-card {
        background: #0d0c0b;
        border: 1px solid rgba(212, 168, 75, 0.3);
        overflow: hidden;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.22);
    }

    .blk-lp-vid-stage {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 9;
        background: #050505;
    }

    .blk-lp-vid-stage.is-vertical {
        aspect-ratio: 9 / 16;
    }

    .blk-lp-vid-stage iframe,
    .blk-lp-vid-stage video {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        border: 0;
        object-fit: cover;
        display: block;
        pointer-events: none;
    }

    .blk-lp-vid-cap {
        padding: 14px 18px;
        font-family: var(--lp-mono);
        font-size: 11px;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #e8cfa0;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
    }

    .blk-lp {
        --lp-ink: #0d0c0b;
        --lp-ink-2: #181614;
        --lp-canvas: #f4f0e8;
        --lp-panel: #fbf8f2;
        --lp-surface: #ffffff;
        --lp-muted: #6c655a;
        --lp-gold: #b8860b;
        --lp-gold-soft: #d4a84b;
        --lp-line: rgba(18, 17, 16, 0.12);
        --lp-line-dark: rgba(255, 255, 255, 0.12);
        --lp-serif: 'Cormorant Garamond', Georgia, 'Times New Roman', serif;
        --lp-sans: 'Jost', 'Public Sans', sans-serif;
        --lp-mono: 'IBM Plex Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
        background: var(--lp-canvas);
        color: var(--lp-ink);
        font-family: var(--lp-sans);
        position: relative;
        overflow-x: clip;
    }

    /* Top Scroll Progress Line */
    .blk-lp-progress {
        position: fixed;
        top: 0;
        left: 0;
        height: 2.5px;
        width: 0%;
        background: linear-gradient(90deg, var(--lp-gold), #f0d084);
        z-index: 10020;
        pointer-events: none;
    }

    /* ===== ACT I: CINEMATIC HERO ===== */
    .blk-lp-hero {
        position: relative;
        min-height: clamp(600px, 88vh, 860px);
        display: flex;
        align-items: center;
        background:
            radial-gradient(ellipse 68% 58% at 74% 22%, rgba(184, 134, 11, 0.24), transparent 58%),
            radial-gradient(ellipse 46% 42% at 12% 85%, rgba(184, 134, 11, 0.14), transparent 52%),
            linear-gradient(155deg, #050505 0%, #12110f 52%, #080807 100%);
        color: #f7f3ea;
        padding: clamp(3rem, 6vw, 5.25rem) 0 clamp(3.5rem, 6vw, 5.5rem);
        overflow: hidden;
    }

    .blk-lp-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
        background-size: 68px 68px;
        mask-image: radial-gradient(ellipse 75% 65% at 50% 40%, black, transparent 82%);
        pointer-events: none;
    }

    .blk-lp-hero-orb {
        position: absolute;
        right: -120px;
        top: -120px;
        width: 480px;
        height: 480px;
        border-radius: 50%;
        border: 1px solid rgba(212, 168, 75, 0.2);
        pointer-events: none;
        animation: lp-orbit 34s linear infinite;
    }

    @keyframes lp-orbit {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .blk-lp-hero-inner {
        position: relative;
        z-index: 2;
    }

    .blk-lp-status-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px 14px;
        margin-bottom: 1.35rem;
    }

    .blk-lp-live-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 5px 12px;
        border: 1px solid rgba(212, 168, 75, 0.4);
        background: rgba(184, 134, 11, 0.12);
        font-family: var(--lp-mono);
        font-size: 10px;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: #f0d084;
    }

    .blk-lp-live-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #52c41a;
        box-shadow: 0 0 0 0 rgba(82, 196, 26, 0.65);
        animation: lp-dot-pulse 1.8s ease-out infinite;
    }

    @keyframes lp-dot-pulse {
        0% { box-shadow: 0 0 0 0 rgba(82, 196, 26, 0.65); }
        70% { box-shadow: 0 0 0 9px transparent; }
        100% { box-shadow: 0 0 0 0 transparent; }
    }

    .blk-lp-eyebrow {
        font-family: var(--lp-mono);
        font-size: 10.5px;
        letter-spacing: 0.24em;
        text-transform: uppercase;
        color: rgba(247, 243, 234, 0.65);
    }

    .blk-lp-hero h1 {
        font-family: var(--lp-serif);
        font-size: clamp(40px, 5.6vw, 76px);
        font-weight: 500;
        line-height: 0.98;
        letter-spacing: -0.015em;
        color: #ffffff;
        margin: 0 0 1.25rem;
    }

    .blk-lp-hero-sub {
        font-size: clamp(15px, 1.2vw, 17px);
        line-height: 1.75;
        color: rgba(247, 243, 234, 0.76);
        max-width: 46ch;
        margin: 0 0 1.75rem;
    }

    .blk-lp-hero-price {
        display: flex;
        align-items: baseline;
        gap: 14px;
        margin-bottom: 1.85rem;
    }

    .blk-lp-price-now {
        font-family: var(--lp-serif);
        font-size: clamp(32px, 3.6vw, 44px);
        font-weight: 600;
        color: #f0d084;
        line-height: 1;
    }

    .blk-lp-price-old {
        font-size: 18px;
        color: rgba(255, 255, 255, 0.42);
        text-decoration: line-through;
    }

    .blk-lp-offer-tag {
        font-family: var(--lp-mono);
        font-size: 10px;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        padding: 4px 10px;
        background: var(--lp-gold);
        color: #fff;
    }

    .blk-lp-cta-row {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 2.25rem;
    }

    .blk-lp-btn-gold {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 15px 30px;
        background: var(--lp-gold);
        color: #fff !important;
        border: 1px solid var(--lp-gold);
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        text-decoration: none !important;
        cursor: pointer;
        transition: background 0.25s ease, transform 0.25s ease, box-shadow 0.25s ease;
    }

    .blk-lp-btn-gold:hover {
        background: var(--lp-gold-soft);
        border-color: var(--lp-gold-soft);
        transform: translateY(-2px);
        box-shadow: 0 14px 32px rgba(184, 134, 11, 0.35);
    }

    .blk-lp-btn-ghost {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 15px 26px;
        background: transparent;
        color: #f7f3ea !important;
        border: 1px solid rgba(255, 255, 255, 0.26);
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        text-decoration: none !important;
        transition: border-color 0.25s ease, color 0.25s ease, transform 0.25s ease;
    }

    .blk-lp-btn-ghost:hover {
        border-color: var(--lp-gold-soft);
        color: var(--lp-gold-soft) !important;
        transform: translateY(-2px);
    }

    .blk-lp-hero-metrics {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        padding-top: 1.5rem;
        border-top: 1px solid var(--lp-line-dark);
        max-width: 480px;
    }

    .blk-lp-metric strong {
        display: block;
        font-family: var(--lp-serif);
        font-size: 22px;
        font-weight: 600;
        color: #fff;
        line-height: 1.1;
    }

    .blk-lp-metric span {
        font-family: var(--lp-mono);
        font-size: 9.5px;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        color: rgba(247, 243, 234, 0.5);
    }

    /* Hero Framed Visual */
    .blk-lp-hero-visual {
        position: relative;
        max-width: 500px;
        margin-left: auto;
    }

    .blk-lp-hero-frame {
        position: relative;
        aspect-ratio: 4 / 5;
        overflow: hidden;
        border: 1px solid rgba(212, 168, 75, 0.32);
        background: #141311;
        box-shadow: 0 36px 90px rgba(0, 0, 0, 0.55);
    }

    .blk-lp-hero-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transform: scale(1.03);
        transition: transform 1.2s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .blk-lp-hero-frame:hover img {
        transform: scale(1.08);
    }

    .blk-lp-float-card {
        position: absolute;
        left: -24px;
        bottom: 26px;
        background: rgba(15, 14, 12, 0.86);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(212, 168, 75, 0.38);
        padding: 14px 18px;
        min-width: 215px;
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.4);
    }

    .blk-lp-float-card small {
        display: block;
        font-family: var(--lp-mono);
        font-size: 9px;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: #d4a84b;
        margin-bottom: 4px;
    }

    .blk-lp-float-card strong {
        display: block;
        font-family: var(--lp-serif);
        font-size: 19px;
        font-weight: 500;
        color: #fff;
        line-height: 1.2;
    }

    /* ===== ACT II: INFINITE MARQUEE RIBBON ===== */
    .blk-lp-marquee {
        background: #080807;
        border-top: 1px solid rgba(212, 168, 75, 0.25);
        border-bottom: 1px solid rgba(212, 168, 75, 0.25);
        padding: 14px 0;
        overflow: hidden;
        white-space: nowrap;
    }

    .blk-lp-marquee-track {
        display: inline-flex;
        align-items: center;
        gap: 36px;
        animation: lp-marquee 26s linear infinite;
    }

    .blk-lp-marquee:hover .blk-lp-marquee-track {
        animation-play-state: paused;
    }

    .blk-lp-marquee-item {
        font-family: var(--lp-mono);
        font-size: 11px;
        letter-spacing: 0.24em;
        text-transform: uppercase;
        color: #e6cca0;
        display: inline-flex;
        align-items: center;
        gap: 36px;
    }

    .blk-lp-marquee-item::after {
        content: "✦";
        color: var(--lp-gold);
        font-size: 10px;
    }

    @keyframes lp-marquee {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }

    /* ===== SHARED SECTION HEADING ===== */
    .blk-lp-sec {
        padding: clamp(3.5rem, 6.5vw, 6.25rem) 0;
        position: relative;
    }

    .blk-lp-sec--stone {
        background: rgba(18, 17, 16, 0.035);
        border-top: 1px solid var(--lp-line);
        border-bottom: 1px solid var(--lp-line);
    }

    .blk-lp-sec-head {
        position: relative;
        margin-bottom: clamp(2rem, 4vw, 3.25rem);
    }

    .blk-lp-sec-kicker {
        font-family: var(--lp-mono);
        font-size: 10.5px;
        letter-spacing: 0.24em;
        text-transform: uppercase;
        color: var(--lp-gold);
        display: inline-flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 0.75rem;
    }

    .blk-lp-sec-kicker::before {
        content: "";
        width: 34px;
        height: 1px;
        background: var(--lp-gold);
    }

    .blk-lp-sec-title {
        font-family: var(--lp-serif);
        font-size: clamp(32px, 4.4vw, 54px);
        font-weight: 500;
        line-height: 1.04;
        color: var(--lp-ink);
        margin: 0;
    }

    .blk-lp-sec-title em {
        font-style: italic;
        color: var(--lp-gold);
    }

    /* ===== ACT III: HIGHLIGHTS ===== */
    .blk-lp-hl-card {
        background: var(--lp-surface);
        border: 1px solid var(--lp-line);
        padding: 2rem 1.75rem;
        height: 100%;
        position: relative;
        transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.3s ease, box-shadow 0.35s ease;
    }

    .blk-lp-hl-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 0%;
        height: 2px;
        background: var(--lp-gold);
        transition: width 0.4s ease;
    }

    .blk-lp-hl-card:hover {
        transform: translateY(-6px);
        border-color: rgba(184, 134, 11, 0.45);
        box-shadow: 0 22px 48px rgba(18, 17, 16, 0.08);
    }

    .blk-lp-hl-card:hover::before {
        width: 100%;
    }

    .blk-lp-hl-num {
        font-family: var(--lp-mono);
        font-size: 11px;
        letter-spacing: 0.2em;
        color: var(--lp-gold);
        display: block;
        margin-bottom: 1.15rem;
    }

    .blk-lp-hl-card h3 {
        font-family: var(--lp-serif);
        font-size: 25px;
        font-weight: 600;
        color: var(--lp-ink);
        margin: 0 0 0.65rem;
        line-height: 1.15;
    }

    .blk-lp-hl-card p {
        font-size: 14px;
        line-height: 1.75;
        color: var(--lp-muted);
        margin: 0;
    }

    /* ===== ACT IV: LOOKBOOK GALLERY ===== */
    .blk-lp-look-card {
        position: relative;
        aspect-ratio: 3 / 4;
        overflow: hidden;
        border: 1px solid var(--lp-line);
        background: #141311;
        cursor: pointer;
    }

    .blk-lp-look-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .blk-lp-look-card:hover img {
        transform: scale(1.07);
    }

    .blk-lp-look-tag {
        position: absolute;
        left: 12px;
        bottom: 12px;
        padding: 5px 10px;
        background: rgba(13, 12, 11, 0.78);
        backdrop-filter: blur(6px);
        color: #f4f0e8;
        font-family: var(--lp-mono);
        font-size: 9.5px;
        letter-spacing: 0.18em;
        text-transform: uppercase;
    }

    /* ===== ACT V: STORY + SPECS + SIZE GUIDE ===== */
    .blk-lp-spec-card {
        background: var(--lp-surface);
        border: 1px solid var(--lp-line);
        padding: clamp(1.5rem, 3vw, 2.5rem);
        height: 100%;
    }

    .blk-lp-spec-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .blk-lp-spec-list li {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        padding: 13px 0;
        border-bottom: 1px solid var(--lp-line);
        font-size: 14px;
    }

    .blk-lp-spec-list li:last-child {
        border-bottom: none;
    }

    .blk-lp-spec-list span {
        font-family: var(--lp-mono);
        font-size: 10.5px;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: var(--lp-muted);
    }

    .blk-lp-spec-list strong {
        color: var(--lp-ink);
        font-weight: 600;
        text-align: right;
    }

    .blk-lp-size-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .blk-lp-size-table th,
    .blk-lp-size-table td {
        padding: 10px 12px;
        border-bottom: 1px solid var(--lp-line);
        text-align: center;
    }

    .blk-lp-size-table th {
        font-family: var(--lp-mono);
        font-size: 10px;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        background: var(--lp-panel);
        color: var(--lp-muted);
    }

    /* ===== ACT VI: ULTRA-FRIENDLY DIRECT ORDER STUDIO ===== */
    .blk-lp-order-studio {
        background: var(--lp-surface);
        border: 1px solid rgba(18, 17, 16, 0.16);
        border-top: 3px solid var(--lp-gold);
        box-shadow: 0 32px 80px rgba(18, 17, 16, 0.1);
        overflow: hidden;
    }

    .blk-lp-order-gallery {
        padding: clamp(1.25rem, 2.5vw, 2.25rem);
        background: var(--lp-panel);
        border-right: 1px solid var(--lp-line);
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .blk-lp-stage-main {
        position: relative;
        aspect-ratio: 4 / 5;
        background: #fff;
        border: 1px solid var(--lp-line);
        overflow: hidden;
        margin-bottom: 14px;
    }

    .blk-lp-stage-main img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: opacity 0.25s ease, transform 0.5s ease;
    }

    .blk-lp-stage-main:hover img {
        transform: scale(1.04);
    }

    .blk-lp-stage-badge {
        position: absolute;
        top: 14px;
        left: 14px;
        padding: 5px 12px;
        background: #0d0c0b;
        color: #f0d084;
        font-family: var(--lp-mono);
        font-size: 10px;
        letter-spacing: 0.18em;
        text-transform: uppercase;
    }

    .blk-lp-thumbs {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(64px, 1fr));
        gap: 10px;
    }

    .blk-lp-thumb {
        aspect-ratio: 1 / 1;
        border: 1.5px solid var(--lp-line);
        background: #fff;
        padding: 0;
        overflow: hidden;
        cursor: pointer;
        transition: border-color 0.2s ease, transform 0.2s ease;
    }

    .blk-lp-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .blk-lp-thumb.is-active,
    .blk-lp-thumb:hover {
        border-color: var(--lp-gold);
        transform: translateY(-2px);
    }

    .blk-lp-order-panel {
        padding: clamp(1.5rem, 3vw, 2.75rem);
    }

    .blk-lp-order-title {
        font-family: var(--lp-serif);
        font-size: clamp(28px, 3vw, 40px);
        font-weight: 500;
        line-height: 1.08;
        color: var(--lp-ink);
        margin: 0 0 0.65rem;
    }

    .blk-lp-order-rating {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 1.25rem;
        font-size: 13px;
        color: var(--lp-muted);
    }

    .blk-lp-order-rating .stars {
        color: var(--lp-gold);
        letter-spacing: 2px;
    }

    .blk-lp-order-price-box {
        display: flex;
        flex-wrap: wrap;
        align-items: baseline;
        gap: 12px;
        padding: 1rem 0;
        border-top: 1px solid var(--lp-line);
        border-bottom: 1px solid var(--lp-line);
        margin-bottom: 1.5rem;
    }

    .blk-lp-order-price {
        font-family: var(--lp-serif);
        font-size: 36px;
        font-weight: 600;
        color: var(--lp-ink);
        line-height: 1;
    }

    .blk-lp-step-label {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-family: var(--lp-mono);
        font-size: 10.5px;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: var(--lp-muted);
        margin-bottom: 0.65rem;
    }

    .blk-lp-variant-group {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-bottom: 1.35rem;
    }

    .blk-lp-variant-pill {
        position: relative;
        margin: 0;
        cursor: pointer;
    }

    .blk-lp-variant-pill input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .blk-lp-variant-pill span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 52px;
        height: 44px;
        padding: 0 16px;
        border: 1.5px solid rgba(18, 17, 16, 0.22);
        background: #fff;
        color: var(--lp-ink);
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 0.08em;
        transition: all 0.2s ease;
    }

    .blk-lp-variant-pill input:checked + span {
        background: var(--lp-ink);
        border-color: var(--lp-ink);
        color: #fff;
        box-shadow: 0 8px 18px rgba(18, 17, 16, 0.18);
    }

    .blk-lp-variant-pill:hover span {
        border-color: var(--lp-gold);
    }

    .blk-lp-color-pill span {
        min-width: 44px;
        padding: 5px;
    }

    .blk-lp-color-swatch {
        width: 28px;
        height: 28px;
        display: block;
        border: 1px solid rgba(0, 0, 0, 0.15);
    }

    .blk-lp-qty-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 14px;
        margin-bottom: 1.5rem;
    }

    .blk-lp-stepper {
        display: inline-flex;
        align-items: center;
        border: 1.5px solid rgba(18, 17, 16, 0.22);
        background: var(--lp-panel);
    }

    .blk-lp-stepper button {
        width: 42px;
        height: 44px;
        border: none;
        background: transparent;
        color: var(--lp-ink);
        font-size: 18px;
        cursor: pointer;
        transition: background 0.15s ease, color 0.15s ease;
    }

    .blk-lp-stepper button:hover {
        background: var(--lp-ink);
        color: #fff;
    }

    .blk-lp-stepper input {
        width: 52px;
        height: 44px;
        border: none;
        background: transparent;
        text-align: center;
        font-size: 15px;
        font-weight: 600;
        color: var(--lp-ink);
    }

    .blk-lp-order-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-bottom: 1.25rem;
    }

    .blk-lp-action-cart,
    .blk-lp-action-buy {
        height: 54px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        cursor: pointer;
        border-radius: 0;
        transition: all 0.25s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .blk-lp-action-cart {
        background: var(--lp-ink);
        color: #fff;
        border: 1.5px solid var(--lp-ink);
    }

    .blk-lp-action-cart:hover {
        background: var(--lp-gold);
        border-color: var(--lp-gold);
        transform: translateY(-2px);
    }

    .blk-lp-action-buy {
        background: var(--lp-gold);
        color: #fff;
        border: 1.5px solid var(--lp-gold);
    }

    .blk-lp-action-buy:hover {
        background: var(--lp-ink);
        border-color: var(--lp-ink);
        transform: translateY(-2px);
    }

    .blk-lp-reassure {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
        padding-top: 1rem;
        border-top: 1px solid var(--lp-line);
    }

    .blk-lp-reassure-item {
        font-size: 11.5px;
        color: var(--lp-muted);
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .blk-lp-reassure-item i {
        color: var(--lp-gold);
        font-size: 16px;
    }

    /* ===== ACT VII: REVIEWS & FAQ ===== */
    .blk-lp-review-card {
        background: var(--lp-surface);
        border: 1px solid var(--lp-line);
        padding: 1.85rem;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .blk-lp-faq-item {
        background: var(--lp-surface);
        border: 1px solid var(--lp-line);
        margin-bottom: 10px;
    }

    .blk-lp-faq-q {
        width: 100%;
        padding: 1.15rem 1.35rem;
        background: transparent;
        border: none;
        display: flex;
        align-items: center;
        justify-content: space-between;
        text-align: left;
        font-size: 15px;
        font-weight: 600;
        color: var(--lp-ink);
        cursor: pointer;
    }

    .blk-lp-faq-q i {
        color: var(--lp-gold);
        transition: transform 0.25s ease;
    }

    .blk-lp-faq-item.is-open .blk-lp-faq-q i {
        transform: rotate(45deg);
    }

    .blk-lp-faq-a {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
        padding: 0 1.35rem;
        font-size: 14px;
        line-height: 1.7;
        color: var(--lp-muted);
    }

    .blk-lp-faq-item.is-open .blk-lp-faq-a {
        max-height: 220px;
        padding-bottom: 1.15rem;
    }

    /* ===== STICKY BOTTOM QUICK-ORDER BAR ===== */
    .blk-lp-sticky-bar {
        position: fixed;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(13, 12, 11, 0.94);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-top: 1px solid rgba(212, 168, 75, 0.35);
        padding: 10px 0;
        z-index: 9980;
        transform: translateY(110%);
        transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .blk-lp-sticky-bar.is-visible {
        transform: translateY(0);
    }

    .blk-lp-sticky-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }

    .blk-lp-sticky-prod {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .blk-lp-sticky-prod img {
        width: 44px;
        height: 44px;
        object-fit: cover;
        border: 1px solid rgba(212, 168, 75, 0.4);
        flex-shrink: 0;
    }

    .blk-lp-sticky-name {
        color: #fff;
        font-family: var(--lp-serif);
        font-size: 19px;
        font-weight: 500;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .blk-lp-sticky-price {
        color: #f0d084;
        font-family: var(--lp-mono);
        font-size: 12px;
    }

    /* Lightbox */
    .blk-lp-lightbox {
        position: fixed;
        inset: 0;
        background: rgba(8, 8, 8, 0.9);
        backdrop-filter: blur(8px);
        z-index: 10070;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.25s ease, visibility 0.25s ease;
    }

    .blk-lp-lightbox.is-open {
        opacity: 1;
        visibility: visible;
    }

    .blk-lp-lightbox img {
        max-width: min(92vw, 760px);
        max-height: 86vh;
        object-fit: contain;
        border: 1px solid rgba(212, 168, 75, 0.35);
    }

    .blk-lp-lightbox-close {
        position: absolute;
        top: 20px;
        right: 24px;
        width: 42px;
        height: 42px;
        background: #0d0c0b;
        border: 1px solid rgba(255, 255, 255, 0.25);
        color: #fff;
        font-size: 24px;
        cursor: pointer;
    }

    /* Scroll reveal fallback (works seamlessly with & without GSAP) */
    .lp-reveal {
        opacity: 1;
        transform: none;
    }

    @media (max-width: 991.98px) {
        .blk-lp-hero-visual {
            margin: 2rem auto 0;
            max-width: 420px;
        }

        .blk-lp-float-card {
            left: 12px;
            bottom: 14px;
        }

        .blk-lp-order-gallery {
            border-right: none;
            border-bottom: 1px solid var(--lp-line);
        }
    }

    @media (max-width: 767.98px) {
        .blk-lp-order-actions {
            grid-template-columns: 1fr;
        }

        .blk-lp-reassure {
            grid-template-columns: 1fr;
        }

        .blk-lp-sticky-bar {
            bottom: 58px;
        }

        .blk-lp-cta-row a {
            width: 100%;
        }

        .blk-lp-hero-metrics {
            max-width: 100%;
        }
    }
</style>

<div class="blk-lp">
    <div class="blk-lp-progress" id="blk-lp-progress"></div>

    <!-- ACT I: CINEMATIC HERO -->
    <section class="blk-lp-hero" id="lp-hero">
        <div class="blk-lp-hero-orb" aria-hidden="true"></div>
        <div class="container blk-lp-hero-inner">
            <div class="row align-items-center">
                <div class="col-lg-6 pr-lg-5">
                    <div class="blk-lp-status-row lp-hero-stagger">
                        <span class="blk-lp-live-pill">
                            <span class="blk-lp-live-dot"></span>
                            {{ $totalQty > 0 ? translate('In Stock — Ready to Ship') : translate('Limited Release') }}
                        </span>
                        @if ($landing_page->eyebrow)
                            <span class="blk-lp-eyebrow">{{ $landing_page->eyebrow }}</span>
                        @endif
                    </div>

                    <h1 class="lp-hero-stagger">{{ $landing_page->hero_title ?: $landing_page->title }}</h1>

                    @if ($landing_page->hero_subtitle)
                        <p class="blk-lp-hero-sub lp-hero-stagger">{{ $landing_page->hero_subtitle }}</p>
                    @endif

                    @if ($detailedProduct)
                        <div class="blk-lp-hero-price lp-hero-stagger">
                            <span class="blk-lp-price-now">{{ home_discounted_price($detailedProduct) }}</span>
                            @if (home_price($detailedProduct) != home_discounted_price($detailedProduct))
                                <span class="blk-lp-price-old">{{ home_price($detailedProduct) }}</span>
                            @endif
                            @if ($landing_page->offer_badge)
                                <span class="blk-lp-offer-tag">{{ $landing_page->offer_badge }}</span>
                            @endif
                        </div>
                    @endif

                    <div class="blk-lp-cta-row lp-hero-stagger">
                        @if ($detailedProduct)
                            <a href="#lp-order-box" class="blk-lp-btn-gold">
                                <span>{{ $landing_page->cta_text ?: translate('Order Now') }}</span>
                                <i class="las la-arrow-down"></i>
                            </a>
                        @else
                            <a href="{{ route('search') }}" class="blk-lp-btn-gold">
                                <span>{{ $landing_page->cta_text ?: translate('Shop Collection') }}</span>
                                <i class="las la-arrow-right"></i>
                            </a>
                        @endif
                        <a href="#lp-highlights" class="blk-lp-btn-ghost">
                            <span>{{ translate('Explore Craft') }}</span>
                            <i class="las la-angle-right"></i>
                        </a>
                    </div>

                    <div class="blk-lp-hero-metrics lp-hero-stagger">
                        <div class="blk-lp-metric">
                            <strong>4.9 ★</strong>
                            <span>{{ $displayReviewCount }}+ {{ translate('Reviews') }}</span>
                        </div>
                        <div class="blk-lp-metric">
                            <strong>24–72h</strong>
                            <span>{{ translate('Delivery') }}</span>
                        </div>
                        <div class="blk-lp-metric">
                            <strong>7 Days</strong>
                            <span>{{ translate('Easy Exchange') }}</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="blk-lp-hero-visual lp-hero-visual">
                        @if ($heroVideo)
                            <div class="blk-lp-hero-frame is-video {{ $heroVideo['is_vertical'] ? '' : 'is-landscape-video' }}">
                                @if ($heroVideo['type'] === 'mp4')
                                    <video id="lp-hero-video" autoplay muted loop playsinline poster="{{ $heroImg }}"
                                           onmouseenter="this.controls=true" onmouseleave="this.controls=false">
                                        <source src="{{ $heroVideo['embed_url'] }}" type="video/mp4">
                                    </video>
                                    <button type="button" class="blk-lp-hero-mute-btn" onclick="(function(b){var v=document.getElementById('lp-hero-video'); if(!v) return; v.muted=!v.muted; b.innerHTML=v.muted ? '<i class=\'las la-volume-mute\'></i> Sound' : '<i class=\'las la-volume-up\'></i> Mute';})(this)">
                                        <i class="las la-volume-mute"></i> Sound
                                    </button>
                                @else
                                    <iframe src="{{ $heroVideo['embed_url'] }}"
                                            title="{{ $landing_page->title }}"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                            allowfullscreen></iframe>
                                    @if ($heroVideo['type'] === 'youtube')
                                        <div class="blk-lp-vid-hover-bar">
                                            <button type="button" class="blk-lp-vid-hover-btn" data-muted="1" onclick="blkLpToggleYtMute(this)">
                                                <i class="las la-volume-mute"></i> Sound
                                            </button>
                                            <button type="button" class="blk-lp-vid-hover-btn" data-paused="0" onclick="blkLpToggleYtPlay(this)">
                                                <i class="las la-pause"></i> Pause
                                            </button>
                                        </div>
                                    @endif
                                @endif
                            </div>
                        @else
                            <div class="blk-lp-hero-frame">
                                <img src="{{ $heroImg }}" alt="{{ $landing_page->title }}" id="lp-hero-parallax-img">
                            </div>
                        @endif
                        <div class="blk-lp-float-card">
                            <small>{{ translate('Blackin Studio Edition') }}</small>
                            <strong>{{ $detailedProduct ? $detailedProduct->getTranslation('name') : $landing_page->title }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ACT II: INFINITE MARQUEE -->
    <div class="blk-lp-marquee" aria-hidden="true">
        <div class="blk-lp-marquee-track">
            @for ($m = 0; $m < 2; $m++)
                <span class="blk-lp-marquee-item">{{ translate('Cash on Delivery Available') }}</span>
                <span class="blk-lp-marquee-item">{{ translate('7-Day Hassle-Free Size Exchange') }}</span>
                <span class="blk-lp-marquee-item">{{ translate('Small-Batch Precision Craft') }}</span>
                <span class="blk-lp-marquee-item">{{ translate('Nationwide Express Shipping') }}</span>
                <span class="blk-lp-marquee-item">{{ translate('Blackin Signature Fit') }}</span>
            @endfor
        </div>
    </div>

    <!-- OPTIONAL VIDEO SLOT 1: RIGHT BELOW HERO (SHOWCASE FILM) -->
    @include('frontend.landing_page.partials.video_section', [
        'slotVideos' => $videosByPos['after_hero'],
        'sectionId' => 'lp-video-showcase',
        'kicker' => translate('Campaign Film'),
        'headingMain' => translate('See It'),
        'headingEm' => translate('In Motion'),
        'darkTheme' => true,
        'posterImg' => $heroImg,
        'landingTitle' => $landing_page->title,
    ])

    <!-- ACT III: KEY HIGHLIGHTS -->
    @if (count($highlights) > 0)
        <section class="blk-lp-sec" id="lp-highlights">
            <div class="container">
                <div class="blk-lp-sec-head lp-reveal">
                    <span class="blk-lp-sec-kicker">01 / {{ translate('Craftsmanship') }}</span>
                    <h2 class="blk-lp-sec-title">{{ translate('Engineered in') }} <em>{{ translate('Every Stitch') }}</em></h2>
                </div>
                <div class="row">
                    @foreach ($highlights as $idx => $item)
                        <div class="col-sm-6 col-lg-3 mb-4 lp-reveal">
                            <div class="blk-lp-hl-card">
                                <span class="blk-lp-hl-num">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <h3>{{ $item['title'] ?? '' }}</h3>
                                <p>{{ $item['description'] ?? '' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- ACT IV: LOOKBOOK GALLERY -->
    @if (count($galleryIds) > 0)
        <section class="blk-lp-sec blk-lp-sec--stone" id="lp-lookbook">
            <div class="container">
                <div class="blk-lp-sec-head lp-reveal">
                    <span class="blk-lp-sec-kicker">02 / {{ translate('Lookbook') }}</span>
                    <h2 class="blk-lp-sec-title">{{ translate('Every Angle,') }} <em>{{ translate('Zero Compromise') }}</em></h2>
                </div>
                <div class="row">
                    @foreach ($galleryIds as $gIdx => $imgId)
                        @php $gUrl = uploaded_asset($imgId); @endphp
                        <div class="col-6 col-lg-3 mb-4 lp-reveal">
                            <div class="blk-lp-look-card" onclick="openLpLightbox('{{ $gUrl }}')">
                                <img src="{{ $gUrl }}" alt="{{ $landing_page->title }} — Look {{ $gIdx + 1 }}" loading="lazy">
                                <span class="blk-lp-look-tag">LOOK {{ str_pad($gIdx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- ACT V: STORY + GARMENT SPECIFICATIONS + SIZE GUIDE -->
    <section class="blk-lp-sec" id="lp-specs">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-4 mb-lg-0 lp-reveal">
                    <div class="blk-lp-spec-card">
                        <span class="blk-lp-sec-kicker">03 / {{ translate('The Story & Fit') }}</span>
                        @if (!empty($landing_page->custom_html))
                            <div class="mt-2">{!! $landing_page->custom_html !!}</div>
                        @elseif ($detailedProduct && $detailedProduct->getTranslation('description'))
                            <div class="mt-2">{!! $detailedProduct->getTranslation('description') !!}</div>
                        @endif

                        <div class="mt-4 pt-3 border-top">
                            <h5 style="font-family: var(--lp-mono); font-size: 11px; letter-spacing: 0.18em; text-transform: uppercase; color: var(--lp-gold); margin-bottom: 12px;">
                                {{ translate('Quick Size Guide (Inches)') }}
                            </h5>
                            <table class="blk-lp-size-table">
                                <thead>
                                    <tr>
                                        <th>{{ translate('Size') }}</th>
                                        <th>{{ translate('Chest') }}</th>
                                        <th>{{ translate('Length') }}</th>
                                        <th>{{ translate('Fit') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr><td><strong>M</strong></td><td>40"</td><td>27.5"</td><td>Regular</td></tr>
                                    <tr><td><strong>L</strong></td><td>42"</td><td>28.5"</td><td>Regular</td></tr>
                                    <tr><td><strong>XL</strong></td><td>44"</td><td>29.5"</td><td>Regular</td></tr>
                                    <tr><td><strong>XXL</strong></td><td>46"</td><td>30.5"</td><td>Relaxed</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 lp-reveal">
                    <div class="blk-lp-spec-card">
                        <span class="blk-lp-sec-kicker">{{ translate('Specifications & Delivery') }}</span>
                        <h3 style="font-family: var(--lp-serif); font-size: 30px; font-weight: 500; margin-bottom: 1.25rem;">
                            {{ translate('Everything You Need to Know') }}
                        </h3>
                        <ul class="blk-lp-spec-list">
                            <li><span>{{ translate('Brand') }}</span><strong>{{ env('APP_NAME', 'Blackin') }} Studio</strong></li>
                            <li><span>{{ translate('Availability') }}</span><strong>{{ $totalQty > 0 ? translate('In Stock') . ' (' . $totalQty . ' ' . translate('pcs') . ')' : translate('Limited Stock') }}</strong></li>
                            <li><span>{{ translate('Inside Dhaka') }}</span><strong>24 – 48 {{ translate('Hours') }}</strong></li>
                            <li><span>{{ translate('Outside Dhaka') }}</span><strong>48 – 72 {{ translate('Hours') }}</strong></li>
                            <li><span>{{ translate('Payment') }}</span><strong>{{ translate('Cash on Delivery / Online') }}</strong></li>
                            <li><span>{{ translate('Exchange Policy') }}</span><strong>{{ translate('7-Day Easy Size Exchange') }}</strong></li>
                            <li><span>{{ translate('Wash & Care') }}</span><strong>{{ translate('Cold Gentle Wash, Inside Out') }}</strong></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- OPTIONAL VIDEO SLOT 2: BEFORE DIRECT ORDER STUDIO (PRODUCT DEMO) -->
    @include('frontend.landing_page.partials.video_section', [
        'slotVideos' => $videosByPos['before_order'],
        'sectionId' => 'lp-video-demo',
        'kicker' => translate('Closer Look'),
        'headingMain' => translate('Fit &'),
        'headingEm' => translate('Details'),
        'darkTheme' => false,
        'posterImg' => $heroImg,
        'landingTitle' => $landing_page->title,
    ])

    <!-- ACT VI: ULTRA-FRIENDLY DIRECT ORDER STUDIO -->
    @if ($detailedProduct)
        <section class="blk-lp-sec blk-lp-sec--stone" id="lp-order-box">
            <div class="container">
                <div class="text-center blk-lp-sec-head lp-reveal">
                    <span class="blk-lp-sec-kicker">04 / {{ translate('Direct Order Studio') }}</span>
                    <h2 class="blk-lp-sec-title">{{ translate('Select Your Fit &') }} <em>{{ translate('Order in Seconds') }}</em></h2>
                </div>

                <div class="blk-lp-order-studio lp-reveal">
                    <div class="row no-gutters">
                        <!-- Left: Clean Interactive Gallery -->
                        <div class="col-lg-5">
                            <div class="blk-lp-order-gallery">
                                <div class="blk-lp-stage-main">
                                    <img src="{{ $orderImages[0] }}" alt="{{ $detailedProduct->getTranslation('name') }}" id="lp-order-main-img">
                                    @if ($landing_page->offer_badge)
                                        <span class="blk-lp-stage-badge">{{ $landing_page->offer_badge }}</span>
                                    @endif
                                </div>
                                @if (count($orderImages) > 1)
                                    <div class="blk-lp-thumbs">
                                        @foreach ($orderImages as $oIdx => $imgUrl)
                                            <button type="button"
                                                    class="blk-lp-thumb {{ $oIdx === 0 ? 'is-active' : '' }}"
                                                    onclick="switchLpOrderImage('{{ $imgUrl }}', this)">
                                                <img src="{{ $imgUrl }}" alt="Thumbnail {{ $oIdx + 1 }}">
                                            </button>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Right: Friendly Variant Selector + Instant Order -->
                        <div class="col-lg-7">
                            <div class="blk-lp-order-panel">
                                <h3 class="blk-lp-order-title">{{ $detailedProduct->getTranslation('name') }}</h3>

                                <div class="blk-lp-order-rating">
                                    <span class="stars">★★★★★</span>
                                    <span>({{ $displayReviewCount }} {{ translate('Verified Reviews') }})</span>
                                    <span>·</span>
                                    <span style="color: #2f855a; font-weight: 600;">{{ translate('In Stock') }}</span>
                                </div>

                                <div class="blk-lp-order-price-box">
                                    <span class="blk-lp-order-price" id="chosen_price">{{ home_discounted_price($detailedProduct) }}</span>
                                    @if (home_price($detailedProduct) != home_discounted_price($detailedProduct))
                                        <del style="color: var(--lp-muted); font-size: 18px;">{{ home_price($detailedProduct) }}</del>
                                    @endif
                                    <span id="chosen_price_div" class="d-none"></span>
                                </div>

                                <form id="option-choice-form">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $detailedProduct->id }}">

                                    @if ($detailedProduct->digital == 0)
                                        @if (!empty($choiceOptions))
                                            @foreach ($choiceOptions as $choice)
                                                <div class="blk-lp-step-label">
                                                    <span>{{ translate('Select') }} {{ get_single_attribute_name($choice->attribute_id) }}</span>
                                                    <a href="#lp-specs" style="color: var(--lp-gold); text-decoration: underline;">{{ translate('Size Guide') }}</a>
                                                </div>
                                                <div class="blk-lp-variant-group">
                                                    @foreach ($choice->values as $vIdx => $value)
                                                        <label class="blk-lp-variant-pill">
                                                            <input type="radio"
                                                                   name="attribute_id_{{ $choice->attribute_id }}"
                                                                   value="{{ $value }}"
                                                                   @if ($vIdx == 0) checked @endif>
                                                            <span>{{ $value }}</span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            @endforeach
                                        @endif

                                        @if (!empty($colorOptions) && count($colorOptions) > 0)
                                            <div class="blk-lp-step-label">
                                                <span>{{ translate('Select Color') }}</span>
                                            </div>
                                            <div class="blk-lp-variant-group">
                                                @foreach ($colorOptions as $cIdx => $color)
                                                    <label class="blk-lp-variant-pill blk-lp-color-pill" title="{{ get_single_color_name($color) }}">
                                                        <input type="radio"
                                                               name="color"
                                                               value="{{ get_single_color_name($color) }}"
                                                               @if ($cIdx == 0) checked @endif>
                                                        <span>
                                                            <span class="blk-lp-color-swatch" style="background: {{ $color }};"></span>
                                                        </span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        @endif

                                        <div class="blk-lp-step-label">
                                            <span>{{ translate('Quantity') }}</span>
                                            <span>(<span id="available-quantity">{{ $totalQty }}</span> {{ translate('available') }})</span>
                                        </div>
                                        <div class="blk-lp-qty-row">
                                            <div class="blk-lp-stepper aiz-plus-minus">
                                                <button type="button" data-type="minus" data-field="quantity" onclick="stepLpQty(-1)">−</button>
                                                <input type="number"
                                                       id="lp-qty-input"
                                                       name="quantity"
                                                       class="input-number"
                                                       value="{{ max(1, (int) $detailedProduct->min_qty) }}"
                                                       min="{{ max(1, (int) $detailedProduct->min_qty) }}"
                                                       max="{{ max(10, $totalQty) }}"
                                                       lang="en">
                                                <button type="button" data-type="plus" data-field="quantity" onclick="stepLpQty(1)">+</button>
                                            </div>
                                        </div>
                                    @else
                                        <input type="hidden" name="quantity" value="1">
                                    @endif
                                </form>

                                <div class="blk-lp-order-actions">
                                    <button type="button"
                                            class="blk-lp-action-cart add-to-cart"
                                            @if (Auth::check() || get_Setting('guest_checkout_activation') == 1) onclick="addToCart()" @else onclick="showLoginModal()" @endif>
                                        <i class="las la-shopping-bag fs-18"></i>
                                        <span>{{ translate('Add to Cart') }}</span>
                                    </button>
                                    <button type="button"
                                            class="blk-lp-action-buy buy-now"
                                            @if (Auth::check() || get_Setting('guest_checkout_activation') == 1) onclick="buyNow()" @else onclick="showLoginModal()" @endif>
                                        <i class="las la-bolt fs-18"></i>
                                        <span>{{ translate('Buy Now') }}</span>
                                    </button>
                                </div>
                                <button type="button" class="btn btn-secondary btn-block rounded-0 out-of-stock d-none mb-3" disabled>
                                    {{ translate('Out of Stock') }}
                                </button>

                                <div class="blk-lp-reassure">
                                    <div class="blk-lp-reassure-item"><i class="las la-check-circle"></i> {{ translate('Cash on Delivery') }}</div>
                                    <div class="blk-lp-reassure-item"><i class="las la-sync"></i> {{ translate('7-Day Exchange') }}</div>
                                    <div class="blk-lp-reassure-item"><i class="las la-shield-alt"></i> {{ translate('Quality Checked') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- OPTIONAL VIDEO SLOT 3: AFTER ORDER STUDIO (CUSTOMER REELS & UNBOXING) -->
    @include('frontend.landing_page.partials.video_section', [
        'slotVideos' => $videosByPos['after_order'],
        'sectionId' => 'lp-video-reels',
        'kicker' => translate('Real Lookbook'),
        'headingMain' => translate('Reviews &'),
        'headingEm' => translate('Reels'),
        'darkTheme' => true,
        'posterImg' => $heroImg,
        'landingTitle' => $landing_page->title,
    ])

    <!-- ACT VII: REVIEWS & FAQ -->
    <section class="blk-lp-sec" id="lp-reviews">
        <div class="container">
            @if (count($reviews) > 0)
                <div class="blk-lp-sec-head lp-reveal">
                    <span class="blk-lp-sec-kicker">05 / {{ translate('Verified Buyers') }}</span>
                    <h2 class="blk-lp-sec-title">{{ translate('Worn &') }} <em>{{ translate('Loved') }}</em></h2>
                </div>
                <div class="row mb-5">
                    @foreach ($reviews as $rev)
                        <div class="col-md-4 mb-4 lp-reveal">
                            <div class="blk-lp-review-card">
                                <div>
                                    <div style="color: var(--lp-gold); letter-spacing: 2px; margin-bottom: 10px;">
                                        @for ($i = 0; $i < (int) ($rev['rating'] ?? 5); $i++) ★ @endfor
                                    </div>
                                    <p style="font-size: 14.5px; line-height: 1.75; color: #2b2824; margin-bottom: 1.25rem;">
                                        “{{ $rev['comment'] ?? '' }}”
                                    </p>
                                </div>
                                <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                                    <strong style="font-family: var(--lp-mono); font-size: 11px; letter-spacing: 0.14em; text-transform: uppercase;">
                                        {{ $rev['name'] ?? translate('Verified Buyer') }}
                                    </strong>
                                    <span style="font-size: 11px; color: #2f855a;">✓ {{ translate('Verified') }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Quick FAQ Accordion -->
            <div class="row justify-content-center">
                <div class="col-lg-9 lp-reveal">
                    <div class="text-center mb-4">
                        <span class="blk-lp-sec-kicker">{{ translate('Questions') }}</span>
                        <h3 style="font-family: var(--lp-serif); font-size: 36px; font-weight: 500;">{{ translate('Frequently Asked') }}</h3>
                    </div>

                    <div class="blk-lp-faq-item is-open">
                        <button type="button" class="blk-lp-faq-q" onclick="this.parentElement.classList.toggle('is-open')">
                            <span>{{ translate('How long does delivery take?') }}</span>
                            <i class="las la-plus"></i>
                        </button>
                        <div class="blk-lp-faq-a">
                            {{ translate('Inside Dhaka delivery takes 24–48 hours. Outside Dhaka nationwide courier delivery takes 48–72 hours with full tracking.') }}
                        </div>
                    </div>

                    <div class="blk-lp-faq-item">
                        <button type="button" class="blk-lp-faq-q" onclick="this.parentElement.classList.toggle('is-open')">
                            <span>{{ translate('Can I pay Cash on Delivery?') }}</span>
                            <i class="las la-plus"></i>
                        </button>
                        <div class="blk-lp-faq-a">
                            {{ translate('Yes! You can inspect your parcel upon arrival and pay Cash on Delivery anywhere in Bangladesh, or pay securely online.') }}
                        </div>
                    </div>

                    <div class="blk-lp-faq-item">
                        <button type="button" class="blk-lp-faq-q" onclick="this.parentElement.classList.toggle('is-open')">
                            <span>{{ translate('What if my size does not fit?') }}</span>
                            <i class="las la-plus"></i>
                        </button>
                        <div class="blk-lp-faq-a">
                            {{ translate('We offer a hassle-free 7-day size exchange on all unworn garments with tags intact. Just contact our support team.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- STICKY QUICK-ORDER BAR -->
    @if ($detailedProduct)
        <div class="blk-lp-sticky-bar" id="blk-lp-sticky-bar">
            <div class="container">
                <div class="blk-lp-sticky-inner">
                    <div class="blk-lp-sticky-prod">
                        <img src="{{ $orderImages[0] }}" alt="{{ $detailedProduct->getTranslation('name') }}">
                        <div style="min-width: 0;">
                            <div class="blk-lp-sticky-name">{{ $detailedProduct->getTranslation('name') }}</div>
                            <div class="blk-lp-sticky-price">{{ home_discounted_price($detailedProduct) }} · {{ translate('In Stock') }}</div>
                        </div>
                    </div>
                    <a href="#lp-order-box" class="blk-lp-btn-gold" style="padding: 11px 22px; flex-shrink: 0;">
                        <span>{{ translate('Order Now') }}</span>
                        <i class="las la-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    @endif

    <!-- LIGHTBOX -->
    <div class="blk-lp-lightbox" id="blk-lp-lightbox" onclick="closeLpLightbox()">
        <button type="button" class="blk-lp-lightbox-close" onclick="closeLpLightbox()" aria-label="Close">&times;</button>
        <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="Preview" id="blk-lp-lightbox-img" onclick="event.stopPropagation()">
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
<script>
    function blkLpPostYt(btn, funcName) {
        var box = btn.closest('.blk-lp-hero-frame, .blk-lp-vid-stage');
        var frame = box ? box.querySelector('iframe') : null;
        if (frame && frame.contentWindow) {
            frame.contentWindow.postMessage(JSON.stringify({ event: 'command', func: funcName, args: [] }), '*');
        }
    }

    function blkLpToggleYtMute(btn) {
        var box = btn.closest('.blk-lp-hero-frame, .blk-lp-vid-stage');
        var muted = btn.getAttribute('data-muted') !== '0';
        blkLpPostYt(btn, muted ? 'unMute' : 'mute');
        btn.setAttribute('data-muted', muted ? '0' : '1');
        if (box) box.setAttribute('data-user-muted', muted ? '0' : '1');
        btn.innerHTML = muted ? '<i class="las la-volume-up"></i> Mute' : '<i class="las la-volume-mute"></i> Sound';
    }

    function blkLpToggleYtPlay(btn) {
        var paused = btn.getAttribute('data-paused') === '1';
        blkLpPostYt(btn, paused ? 'playVideo' : 'pauseVideo');
        btn.setAttribute('data-paused', paused ? '0' : '1');
        btn.innerHTML = paused ? '<i class="las la-pause"></i> Pause' : '<i class="las la-play"></i> Play';
    }

    // Active-section auto-sound: unmute whichever video is in view, mute all others (respects manual mute)
    (function() {
        var containers = Array.from(document.querySelectorAll('.blk-lp-hero-frame.is-video, .blk-lp-vid-stage'));
        if (!containers.length) return;

        var activeBox = null;

        function setBoxSound(box, unmute) {
            if (!box) return;
            if (unmute && box.getAttribute('data-user-muted') === '1') return;

            var vid = box.querySelector('video');
            var iframe = box.querySelector('iframe');
            var muteBtn = box.querySelector('[data-muted]');

            if (vid) {
                vid.muted = !unmute;
                if (unmute && vid.paused) {
                    vid.play().catch(function() { vid.muted = true; });
                }
            }
            if (iframe && iframe.contentWindow) {
                iframe.contentWindow.postMessage(JSON.stringify({
                    event: 'command',
                    func: unmute ? 'unMute' : 'mute',
                    args: []
                }), '*');
            }
            if (muteBtn) {
                muteBtn.setAttribute('data-muted', unmute ? '0' : '1');
                muteBtn.innerHTML = unmute
                    ? '<i class="las la-volume-up"></i> Mute'
                    : '<i class="las la-volume-mute"></i> Sound';
            }
        }

        function activateBox(target) {
            activeBox = target;
            containers.forEach(function(box) {
                setBoxSound(box, box === target);
            });
        }

        if ('IntersectionObserver' in window) {
            var io = new IntersectionObserver(function(entries) {
                var best = null;
                entries.forEach(function(entry) {
                    if (entry.isIntersecting && entry.intersectionRatio >= 0.45) {
                        if (!best || entry.intersectionRatio > best.intersectionRatio) {
                            best = entry;
                        }
                    }
                });
                if (best && best.target !== activeBox) {
                    activateBox(best.target);
                }
            }, { threshold: [0.25, 0.5, 0.75] });

            containers.forEach(function(box) { io.observe(box); });
        }

        // Browser autoplay policy: first user gesture unlocks sound for the currently visible video
        function unlockOnGesture() {
            if (activeBox) activateBox(activeBox);
            else if (containers[0]) activateBox(containers[0]);
            window.removeEventListener('pointerdown', unlockOnGesture);
            window.removeEventListener('keydown', unlockOnGesture);
        }
        window.addEventListener('pointerdown', unlockOnGesture, { once: true });
        window.addEventListener('keydown', unlockOnGesture, { once: true });
    })();

    function switchLpOrderImage(url, btn) {
        var main = document.getElementById('lp-order-main-img');
        if (!main) return;
        main.style.opacity = '0.35';
        setTimeout(function() {
            main.src = url;
            main.style.opacity = '1';
        }, 120);
        document.querySelectorAll('.blk-lp-thumb').forEach(function(el) {
            el.classList.remove('is-active');
        });
        if (btn) btn.classList.add('is-active');
    }

    function stepLpQty(delta) {
        var input = document.getElementById('lp-qty-input');
        if (!input) return;
        var min = parseInt(input.min, 10) || 1;
        var max = parseInt(input.max, 10) || 99;
        var cur = parseInt(input.value, 10) || min;
        var next = Math.max(min, Math.min(max, cur + delta));
        input.value = next;
        if (typeof getVariantPrice === 'function') {
            getVariantPrice();
        }
    }

    function openLpLightbox(url) {
        var box = document.getElementById('blk-lp-lightbox');
        var img = document.getElementById('blk-lp-lightbox-img');
        if (!box || !img) return;
        img.src = url;
        box.classList.add('is-open');
    }

    function closeLpLightbox() {
        var box = document.getElementById('blk-lp-lightbox');
        if (box) box.classList.remove('is-open');
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Trigger initial variant price check if product form exists
        if (typeof getVariantPrice === 'function' && document.getElementById('option-choice-form')) {
            getVariantPrice();
        }

        // Scroll progress bar & sticky quick-order bar
        var progressBar = document.getElementById('blk-lp-progress');
        var stickyBar = document.getElementById('blk-lp-sticky-bar');
        var heroEl = document.getElementById('lp-hero');
        var orderBox = document.getElementById('lp-order-box');

        function onScroll() {
            var docH = document.documentElement.scrollHeight - window.innerHeight;
            var pct = docH > 0 ? Math.min(100, Math.max(0, (window.scrollY / docH) * 100)) : 0;
            if (progressBar) progressBar.style.width = pct + '%';

            if (stickyBar && heroEl) {
                var heroBottom = heroEl.getBoundingClientRect().bottom;
                var orderInView = false;
                if (orderBox) {
                    var oRect = orderBox.getBoundingClientRect();
                    orderInView = oRect.top < window.innerHeight * 0.85 && oRect.bottom > 80;
                }
                stickyBar.classList.toggle('is-visible', heroBottom < 80 && !orderInView);
            }
        }
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();

        // GSAP Cinematic Choreography (respects reduced motion)
        var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (!prefersReduced && typeof gsap !== 'undefined') {
            if (typeof ScrollTrigger !== 'undefined') {
                gsap.registerPlugin(ScrollTrigger);
            }

            gsap.from('.lp-hero-stagger', {
                y: 34,
                opacity: 0,
                duration: 0.9,
                stagger: 0.11,
                ease: 'power3.out',
                clearProps: 'transform,opacity'
            });

            gsap.from('.lp-hero-visual', {
                y: 40,
                scale: 0.96,
                opacity: 0,
                duration: 1.05,
                delay: 0.18,
                ease: 'power3.out',
                clearProps: 'transform,opacity'
            });

            if (typeof ScrollTrigger !== 'undefined') {
                // Subtle parallax on hero image
                gsap.to('#lp-hero-parallax-img', {
                    yPercent: 10,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: '#lp-hero',
                        start: 'top top',
                        end: 'bottom top',
                        scrub: true
                    }
                });

                // Scroll reveals for every section element
                gsap.utils.toArray('.lp-reveal').forEach(function(el) {
                    gsap.from(el, {
                        y: 36,
                        opacity: 0,
                        duration: 0.8,
                        ease: 'power2.out',
                        clearProps: 'transform,opacity',
                        scrollTrigger: {
                            trigger: el,
                            start: 'top 88%',
                            once: true
                        }
                    });
                });
            }
        }
    });
</script>
@endsection
