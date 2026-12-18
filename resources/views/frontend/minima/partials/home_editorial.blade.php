{{-- Homepage only. Editorial design layer for BLACKIN. Do not include on other pages. --}}
<style>
    .blk-home {
        --blk-canvas: #f4f0e8;
        --blk-panel: #fbf8f2;
        --blk-ink: #121110;
        --blk-muted: #6c655a;
        --blk-line: rgba(18, 17, 16, 0.14);
        --blk-line-strong: rgba(18, 17, 16, 0.28);
        --blk-gold: #a8865b;
        --blk-gold-soft: #c9a86a;
        --blk-serif: 'Cormorant Garamond', Georgia, 'Times New Roman', serif;
        --blk-sans: 'Jost', 'Public Sans', sans-serif;
        --blk-mono: 'IBM Plex Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
        position: relative;
        isolation: isolate;
        background: var(--blk-canvas);
        color: var(--blk-ink);
        font-family: var(--blk-sans);
        overflow-x: clip;
    }

    /* One fixed environment layer behind the whole homepage. */
    .blk-home::before {
        content: "";
        position: fixed;
        inset: 0;
        z-index: -1;
        pointer-events: none;
        background:
            radial-gradient(1100px 620px at 14% -4%, rgba(168, 134, 91, 0.16), transparent 62%),
            radial-gradient(900px 540px at 92% 24%, rgba(18, 17, 16, 0.055), transparent 60%);
    }

    .blk-home img {
        display: block;
    }

    .blk-home .home-banner-area {
        margin-bottom: 0 !important;
        padding-bottom: 0 !important;
    }

    /* Full-bleed hero: match the slider frame to the artwork on ALL viewports so zero canvas bands show. */
    .blk-home .home-slider .carousel-box .img-fit {
        height: auto !important;
        min-height: 0 !important;
        line-height: 0;
    }

    .blk-home .home-slider .carousel-box .img-fit img {
        width: 100% !important;
        height: auto !important;
        display: block !important;
        object-fit: cover !important;
    }

    @media (min-width: 768px) {
        .blk-home .home-slider .carousel-box .img-fit {
            aspect-ratio: 1500 / 804;
            max-height: 86vh;
        }

        .blk-home .home-slider .carousel-box .img-fit img {
            height: 100% !important;
        }
    }

    /* Empty legacy product strip: remove its shadow band on the homepage. */
    .blk-home .slider-card-section {
        display: none;
    }

    .blk-home .blk-section {
        position: relative;
        margin: 0 !important;
        padding: clamp(52px, 7vw, 104px) 0;
    }

    .blk-home .blk-section--stone {
        background: rgba(18, 17, 16, 0.035);
        border-top: 1px solid var(--blk-line);
        border-bottom: 1px solid var(--blk-line);
    }

    /* ---------- Section heads: the signature chapter rule ---------- */
    .blk-head {
        position: relative;
        margin-bottom: clamp(30px, 4.4vw, 56px);
        
    }

    .blk-ghost {
        position: absolute;
        top: -0.22em;
        left: 52.4%;
        font-family: var(--blk-serif);
        font-size: clamp(120px, 19vw, 260px);
        line-height: 0.8;
        font-weight: 500;
        color: transparent;
        -webkit-text-stroke: 1px rgba(18, 17, 16, 0.12);
        pointer-events: none;
        user-select: none;
        z-index: 0;
    }

    .blk-head-meta {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 14px;
        font-family: var(--blk-mono);
        font-size: 10px;
        letter-spacing: 0.22em;
        text-transform: uppercase;
        color: var(--blk-muted);
        margin-bottom: 18px;
    }

    .blk-head-meta .blk-chapter {
        color: var(--blk-gold);
    }

    .blk-head-meta .blk-rule {
        display: block;
        width: clamp(40px, 9vw, 120px);
        height: 1px;
        background: var(--blk-line-strong);
        transform: scaleX(0.35);
        transform-origin: left center;
        transition: transform 1.1s cubic-bezier(0.2, 0.7, 0.2, 1) 0.15s;
    }

    .blk-home .scroll-animate-section.is-visible .blk-rule {
        transform: scaleX(1);
    }

    .blk-head-main {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: clamp(20px, 5vw, 64px);
        padding-bottom: 24px;
        border-bottom: 1px solid var(--blk-line);
    }

    .blk-title {
        margin: 0;
        font-family: var(--blk-serif);
        font-weight: 500;
        font-size: clamp(38px, 5.6vw, 76px);
        line-height: 0.92;
        letter-spacing: -0.022em;
        color: var(--blk-ink);
    }

    .blk-title em {
        font-style: italic;
        font-weight: 500;
        color: var(--blk-gold);
    }

    .blk-lede {
        margin: 0;
        max-width: 36ch;
        font-size: 15px;
        line-height: 1.65;
        font-weight: 300;
        color: var(--blk-muted);
    }

    .blk-kicker {
        font-family: var(--blk-mono);
        font-size: 10px;
        letter-spacing: 0.24em;
        text-transform: uppercase;
        color: var(--blk-gold);
    }

    /* ---------- Featured category cards ---------- */
    .blk-home .blk-cat-card {
        display: block;
        color: inherit;
        text-decoration: none;
        position: relative;
    }

    .blk-cat-media {
        position: relative;
        aspect-ratio: 4 / 5;
        overflow: hidden;
        background: #e4ddd0;
        border: 1px solid var(--blk-line);
    }

    .blk-cat-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transform: scale(1.015);
        transition: transform 1.2s cubic-bezier(0.2, 0.7, 0.2, 1), filter 0.8s ease;
    }

    .blk-cat-media::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(10, 9, 8, 0) 38%, rgba(10, 9, 8, 0.74) 100%);
        opacity: 0.9;
        transition: opacity 0.6s ease;
        pointer-events: none;
    }

    .blk-cat-num {
        position: absolute;
        top: 14px;
        left: 14px;
        z-index: 2;
        padding: 7px 10px;
        background: rgba(244, 240, 232, 0.92);
        color: var(--blk-ink);
        font-family: var(--blk-mono);
        font-size: 10px;
        letter-spacing: 0.16em;
        line-height: 1;
        backdrop-filter: blur(6px);
    }

    .blk-cat-caption {
        position: absolute;
        left: 22px;
        right: 76px;
        bottom: 20px;
        z-index: 2;
        color: #f7f3ea;
    }

    .blk-cat-caption .blk-cat-label {
        display: block;
        font-family: var(--blk-mono);
        font-size: 9px;
        letter-spacing: 0.24em;
        text-transform: uppercase;
        color: var(--blk-gold-soft);
        margin-bottom: 8px;
    }

    .blk-cat-caption h3 {
        margin: 0;
        font-family: var(--blk-serif);
        font-weight: 500;
        font-size: clamp(26px, 2.5vw, 36px);
        line-height: 1.02;
        letter-spacing: -0.01em;
        color: #f7f3ea;
    }

    .blk-cat-arrow {
        position: absolute;
        right: 18px;
        bottom: 20px;
        z-index: 2;
        width: 44px;
        height: 44px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(247, 243, 234, 0.5);
        color: #f7f3ea;
        transition: background 0.45s ease, color 0.45s ease, border-color 0.45s ease, transform 0.45s ease;
    }

    .blk-cat-arrow svg {
        width: 17px;
        height: 17px;
    }

    @media (hover: hover) {
        .blk-cat-card:hover .blk-cat-media img {
            transform: scale(1.075);
            filter: saturate(1.04);
        }

        .blk-cat-card:hover .blk-cat-media::after {
            opacity: 1;
        }

        .blk-cat-card:hover .blk-cat-arrow {
            background: var(--blk-gold-soft);
            border-color: var(--blk-gold-soft);
            color: var(--blk-ink);
            transform: translate(2px, -2px);
        }

        .blk-cat-card:hover .blk-cat-caption h3 {
            color: #ffffff;
        }
    }

    /* ---------- Bundle rows: deliberately different skeleton ---------- */
    .blk-bundle-card {
        display: grid;
        grid-template-columns: minmax(0, 0.82fr) minmax(0, 1.18fr);
        height: 100%;
        background: var(--blk-panel);
        border: 1px solid var(--blk-line);
        transition: border-color 0.5s ease, transform 0.5s cubic-bezier(0.2, 0.7, 0.2, 1);
    }

    .blk-bundle-media {
        position: relative;
        display: block;
        overflow: hidden;
        min-height: 236px;
        background: #e4ddd0;
    }

    .blk-bundle-media img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 1.2s cubic-bezier(0.2, 0.7, 0.2, 1);
    }

    .blk-bundle-card--wide {
        grid-template-columns: minmax(0, 1.05fr) minmax(0, 0.95fr);
        min-height: 430px;
    }

    .blk-bundle-card--wide .blk-bundle-media {
        min-height: 430px;
    }

    .blk-bundle-card--wide .blk-bundle-body {
        justify-content: center;
        padding: clamp(30px, 4vw, 60px);
    }

    .blk-bundle-card--wide .blk-bundle-cta {
        margin-top: 26px;
    }

    .blk-bundle-body {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        padding: clamp(20px, 2.4vw, 32px);
        min-width: 0;
    }

    .blk-bundle-num {
        font-family: var(--blk-mono);
        font-size: 10px;
        letter-spacing: 0.2em;
        color: var(--blk-gold);
        margin-bottom: 10px;
    }

    .blk-bundle-body h3 {
        margin: 0 0 12px;
        font-family: var(--blk-serif);
        font-weight: 500;
        font-size: clamp(24px, 2.2vw, 32px);
        line-height: 1.02;
        letter-spacing: -0.01em;
    }

    .blk-bundle-body h3 a {
        color: var(--blk-ink);
        text-decoration: none;
    }

    .blk-bundle-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 6px 14px;
        margin-bottom: 20px;
    }

    .blk-bundle-tags a {
        font-family: var(--blk-mono);
        font-size: 9px;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: var(--blk-muted);
        text-decoration: none;
        border-bottom: 1px solid transparent;
        padding: 3px 0;
        transition: color 0.3s ease, border-color 0.3s ease;
    }

    .blk-bundle-tags a:hover {
        color: var(--blk-ink);
        border-bottom-color: var(--blk-gold);
    }

    .blk-bundle-cta {
        margin-top: auto;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 6px 0;
        font-family: var(--blk-mono);
        font-size: 10px;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: var(--blk-ink);
        text-decoration: none;
        border-bottom: 1px solid var(--blk-line-strong);
        transition: border-color 0.35s ease, color 0.35s ease;
    }

    .blk-bundle-cta svg {
        width: 15px;
        height: 15px;
        transition: transform 0.35s ease;
    }

    @media (hover: hover) {
        .blk-bundle-card:hover {
            border-color: var(--blk-line-strong);
            transform: translateY(-3px);
        }

        .blk-bundle-card:hover .blk-bundle-media img {
            transform: scale(1.06);
        }

        .blk-bundle-card:hover .blk-bundle-cta {
            border-bottom-color: var(--blk-gold);
            color: var(--blk-gold);
        }

        .blk-bundle-card:hover .blk-bundle-cta svg {
            transform: translateX(4px);
        }
    }

    /* ---------- Banners ---------- */
    .blk-home .blk-banner-block {
        padding-top: clamp(30px, 4.4vw, 64px);
        margin: 0 !important;
    }

    .blk-home .blk-banner-block .aiz-carousel .carousel-box {
        border: 1px solid var(--blk-line);
        background: #e9e2d5;
        overflow: hidden;
    }

    .blk-home .blk-banner-block .aiz-carousel img {
        transition: transform 1.3s cubic-bezier(0.2, 0.7, 0.2, 1);
    }

    @media (hover: hover) {
        .blk-home .blk-banner-block .aiz-carousel .carousel-box:hover img {
            transform: scale(1.035);
        }
    }

    /* ---------- Coupon band ---------- */
    .blk-home .blk-coupon-section {
        padding: clamp(48px, 6.5vw, 96px) 0 0;
        margin: 0 !important;
    }

    .blk-coupon {
        position: relative;
        overflow: hidden;
        background: var(--blk-coupon-bg, #161514);
        color: #f7f3ea;
        border: 1px solid rgba(247, 243, 234, 0.16);
        padding: clamp(34px, 5vw, 72px);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 32px;
    }

    .blk-coupon::after {
        content: "";
        position: absolute;
        inset: 12px;
        border: 1px solid rgba(247, 243, 234, 0.12);
        pointer-events: none;
    }

    .blk-coupon-inner {
        position: relative;
        z-index: 2;
        max-width: 640px;
    }

    .blk-coupon .blk-kicker {
        display: block;
        margin-bottom: 18px;
        color: var(--blk-gold-soft);
    }

    .blk-coupon-title {
        margin: 0 0 12px;
        font-family: var(--blk-serif);
        font-weight: 500;
        font-size: clamp(32px, 4.6vw, 60px);
        line-height: 0.98;
        letter-spacing: -0.02em;
        color: #f7f3ea;
    }

    .blk-coupon-sub {
        margin: 0;
        font-weight: 300;
        font-size: 15px;
        line-height: 1.6;
        color: rgba(247, 243, 234, 0.72);
        max-width: 44ch;
    }

    .blk-btn {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        margin-top: 28px;
        padding: 14px 26px;
        min-height: 48px;
        border: 1px solid rgba(247, 243, 234, 0.4);
        background: transparent;
        color: #f7f3ea;
        font-family: var(--blk-mono);
        font-size: 10px;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        text-decoration: none;
        transition: background 0.4s ease, color 0.4s ease, border-color 0.4s ease;
    }

    .blk-btn svg {
        width: 16px;
        height: 16px;
    }

    .blk-btn:hover,
    .blk-btn:focus {
        background: var(--blk-gold-soft);
        border-color: var(--blk-gold-soft);
        color: var(--blk-ink);
    }

    .blk-coupon-art {
        position: relative;
        z-index: 1;
        flex: 0 0 auto;
        width: clamp(140px, 18vw, 260px);
        height: auto;
        color: var(--blk-gold-soft);
        opacity: 0.55;
    }

    /* ---------- Cinematic section typography harmony ---------- */
    .blk-home .cs-heading,
    .blk-home .cs-cat-title,
    .blk-home .cs-count {
        font-family: var(--blk-serif);
    }

    /* ---------- Focus and touch ---------- */
    .blk-home a:focus-visible,
    .blk-home button:focus-visible {
        outline: 2px solid var(--blk-gold);
        outline-offset: 4px;
    }

    @media (pointer: coarse) {
        .blk-home .blk-cat-arrow {
            width: 44px;
            height: 44px;
        }

        .blk-home .blk-bundle-tags a,
        .blk-home .blk-bundle-cta {
            min-height: 44px;
            display: inline-flex;
            align-items: center;
        }
    }

    /* ---------- Responsive ---------- */
    @media (max-width: 1199.98px) {
        .blk-ghost {
            display: none;
        }
    }

    @media (max-width: 991.98px) {
        .blk-head-main {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
        }

        .blk-lede {
            max-width: 52ch;
        }

        .blk-ghost {
            font-size: clamp(110px, 22vw, 190px);
            opacity: 0.8;
        }
    }

    @media (max-width: 767.98px) {
        .blk-home::before {
            position: absolute;
        }

        .blk-home .blk-section {
            padding: 46px 0;
        }

        .blk-ghost {
            display: none;
        }

        .blk-head {
            margin-bottom: 26px;
        }

        .blk-head-main {
            padding-bottom: 18px;
        }

        .blk-title {
            font-size: clamp(36px, 10vw, 52px);
        }

        .blk-lede {
            font-size: 14px;
        }

        .blk-cat-media {
            aspect-ratio: 3 / 4;
        }

        .blk-cat-caption {
            left: 18px;
            right: 70px;
            bottom: 18px;
        }

        .blk-cat-caption h3 {
            font-size: 30px;
        }

        .blk-cat-arrow {
            right: 14px;
            bottom: 16px;
        }

        .blk-bundle-card,
        .blk-bundle-card--wide {
            grid-template-columns: 1fr;
            min-height: 0;
        }

        .blk-bundle-card--wide .blk-bundle-body {
            justify-content: flex-start;
            padding: clamp(20px, 2.4vw, 32px);
        }

        .blk-bundle-card--wide .blk-bundle-media {
            min-height: 0;
            aspect-ratio: 16 / 10;
        }

        .blk-bundle-media {
            min-height: 0;
            aspect-ratio: 16 / 10;
        }

        .blk-coupon {
            flex-direction: column;
            align-items: flex-start;
            padding: 34px 26px;
        }

        .blk-coupon-art {
            position: absolute;
            right: -24px;
            bottom: -30px;
            width: 190px;
            opacity: 0.28;
        }

        .blk-coupon-inner {
            max-width: 100%;
        }

        .blk-btn {
            min-height: 48px;
        }
    }

    @media (max-width: 575.98px) {
        .blk-cat-caption {
            left: 12px;
            right: 48px;
            bottom: 12px;
        }

        .blk-cat-caption .blk-cat-label {
            display: none;
        }

        .blk-cat-caption h3 {
            font-size: 21px;
            line-height: 1.04;
        }

        .blk-cat-num {
            top: 10px;
            left: 10px;
            padding: 5px 7px;
            font-size: 9px;
        }

        .blk-cat-arrow {
            right: 10px;
            bottom: 12px;
            width: 34px;
            height: 34px;
        }

        .blk-cat-arrow svg {
            width: 13px;
            height: 13px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .blk-home *,
        .blk-home *::before,
        .blk-home *::after {
            animation-duration: 0.001ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.001ms !important;
            scroll-behavior: auto !important;
        }

        .blk-home .scroll-animate-section {
            opacity: 1 !important;
            transform: none !important;
        }

        .blk-home .blk-rule {
            transform: scaleX(1) !important;
        }
    }
</style>
