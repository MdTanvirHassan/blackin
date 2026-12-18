{{-- Blackin Luxury Concierge Voice Assistant (Natural Bangla/English MP3 TTS + Guided Order Spotlight) --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600&display=swap" rel="stylesheet">

<button type="button"
        id="blk-voice-fab"
        class="blk-voice-fab"
        onclick="blkVoice.togglePanel()"
        aria-label="{{ translate('Voice Shopping Guide') }}"
        title="{{ translate('Blackin Voice Concierge') }}">
    <span class="blk-voice-fab-glow"></span>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/>
        <path d="M19 10v2a7 7 0 0 1-14 0v-2"/>
        <line x1="12" y1="19" x2="12" y2="22"/>
        <line x1="8" y1="22" x2="16" y2="22"/>
    </svg>
    <span class="blk-voice-fab-label">Voice</span>
</button>

<aside id="blk-voice-overlay" class="blk-vc-modal" role="dialog" aria-label="{{ translate('Blackin Voice Concierge') }}" aria-hidden="true">
    <div class="blk-vc-handle" aria-hidden="true"><span></span></div>

    <!-- Header -->
    <header class="blk-vc-header">
        <div class="blk-vc-brand">
            <span class="blk-vc-status-dot" id="blk-vd-dot"></span>
            <div class="blk-vc-brand-text">
                <span class="blk-vc-title">BLACKIN CONCIERGE</span>
                <span class="blk-vc-subtitle" id="blk-voice-status">ট্যাপ করে বাংলায় কথা বলুন</span>
            </div>
        </div>

        <div class="blk-vc-controls">
            <div class="blk-vc-lang-pill" role="group" aria-label="Language">
                <button type="button" class="blk-voice-lang is-active" data-lang="bn-BD" onclick="blkVoice.setLang('bn-BD')">বাংলা</button>
                <button type="button" class="blk-voice-lang" data-lang="en-US" onclick="blkVoice.setLang('en-US')">EN</button>
            </div>
            <button type="button" class="blk-vc-icon-btn is-on" id="blk-vd-tts-btn" onclick="blkVoice.toggleSpeak()" title="Voice Audio On/Off" aria-label="Toggle Voice Audio">
                <i class="las la-volume-up"></i>
            </button>
            <button type="button" class="blk-vc-icon-btn" onclick="blkVoice.close()" aria-label="Close">
                <i class="las la-times"></i>
            </button>
        </div>
    </header>

    <!-- Center Voice Orb Stage -->
    <div class="blk-vc-orb-stage">
        <button type="button" id="blk-voice-mic-btn" class="blk-vc-orb" onclick="blkVoice.toggleListen()" aria-label="Start or Stop Microphone">
            <span class="blk-vc-ring blk-vc-ring-1"></span>
            <span class="blk-vc-ring blk-vc-ring-2"></span>
            <span class="blk-vc-ring blk-vc-ring-3"></span>
            <span class="blk-vc-orb-core">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/>
                    <path d="M19 10v2a7 7 0 0 1-14 0v-2"/>
                    <line x1="12" y1="19" x2="12" y2="22"/>
                    <line x1="8" y1="22" x2="16" y2="22"/>
                </svg>
            </span>
        </button>

        <div class="blk-vc-wave" id="blk-voice-wave" aria-hidden="true">
            <span></span><span></span><span></span><span></span><span></span><span></span><span></span>
        </div>

        <p id="blk-voice-transcript" class="blk-vc-transcript"></p>
    </div>

    <!-- Assistant Editorial Guide Card -->
    <div class="blk-vc-card" id="blk-vd-reply-box">
        <div class="blk-vc-card-meta" id="blk-vd-meta-row" style="display:none;">
            <span class="blk-vc-step-pill" id="blk-vd-step-badge"></span>
            <div class="blk-vc-dots" id="blk-vd-step-dots"></div>
        </div>

        <p class="blk-vc-message" id="blk-vd-reply-text">
            আসসালামু আলাইকুম। আমি আপনার শপিং অ্যাসিস্ট্যান্ট। অর্ডার করতে চাইলে “অর্ডার গাইড” ট্যাপ করুন, অথবা বলুন — “প্রোডাক্টটা কার্টে অ্যাড করো”।
        </p>

        <div class="blk-vc-step-nav" id="blk-vd-step-nav" style="display:none;">
            <button type="button" class="blk-vc-nav-btn" onclick="blkVoice.prevGuideStep()">
                <i class="las la-arrow-left"></i>
                <span id="blk-vd-prev-txt">আগের ধাপ</span>
            </button>
            <button type="button" class="blk-vc-nav-btn is-primary" onclick="blkVoice.nextGuideStep()">
                <span id="blk-vd-next-txt">পরের ধাপ</span>
                <i class="las la-arrow-right"></i>
            </button>
        </div>
    </div>

    <!-- Minimal 3-Action Bar -->
    <div class="blk-vc-actions">
        <button type="button" class="blk-vc-action-pill is-featured" onclick="blkVoice.startOrderGuide()">
            <i class="las la-compass"></i>
            <span id="blk-vd-guide-label">অর্ডার গাইড</span>
        </button>
        <button type="button" class="blk-vc-action-pill" onclick="blkVoice.runCommand('প্রোডাক্টটা কার্টে অ্যাড করো')">
            <i class="las la-shopping-bag"></i>
            <span id="blk-vd-cart-label">কার্টে অ্যাড</span>
        </button>
        <button type="button" class="blk-vc-action-pill" onclick="blkVoice.runCommand('চেকআউট')">
            <i class="las la-check-circle"></i>
            <span id="blk-vd-checkout-label">চেকআউট</span>
        </button>
    </div>

    <!-- Sleek Pill Input Bar -->
    <form class="blk-vc-composer" onsubmit="event.preventDefault(); blkVoice.submitTyped();">
        <input type="text" id="blk-vd-text-input" placeholder="লিখেও নির্দেশ দিন (যেমন: সাইজ L, কোয়ান্টিটি ২)..." autocomplete="off">
        <button type="submit" aria-label="Send">
            <i class="las la-arrow-up"></i>
        </button>
    </form>
</aside>

<style>
    /* Floating Trigger Pill */
    .blk-voice-fab {
        position: fixed;
        right: 22px;
        bottom: 88px;
        height: 46px;
        padding: 0 18px 0 14px;
        border-radius: 999px;
        border: 1px solid rgba(212, 175, 106, 0.55);
        background: rgba(14, 13, 12, 0.94);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        color: #ebd096;
        display: inline-flex;
        align-items: center;
        gap: 9px;
        cursor: pointer;
        z-index: 9992;
        box-shadow: 0 14px 36px rgba(0, 0, 0, 0.34);
        transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), background 0.25s ease, border-color 0.25s ease, color 0.25s ease;
    }

    .blk-voice-fab svg {
        width: 18px;
        height: 18px;
        position: relative;
        z-index: 2;
    }

    .blk-voice-fab-label {
        font-family: var(--blk-mono, 'IBM Plex Mono', monospace);
        font-size: 11px;
        font-weight: 500;
        letter-spacing: 0.16em;
        text-transform: uppercase;
    }

    .blk-voice-fab-glow {
        position: absolute;
        inset: -3px;
        border-radius: 999px;
        border: 1px solid rgba(212, 175, 106, 0.22);
        pointer-events: none;
    }

    .blk-voice-fab:hover {
        background: #b8892c;
        border-color: #d4af6a;
        color: #fff;
        transform: translateY(-2px);
    }

    /* Luxury Concierge Floating Modal */
    .blk-vc-modal {
        position: fixed;
        right: 22px;
        bottom: 86px;
        width: min(392px, calc(100vw - 28px));
        max-height: calc(100vh - 108px);
        overflow-y: auto;
        border-radius: 22px;
        background:
            radial-gradient(280px 180px at 50% 0%, rgba(212, 175, 106, 0.16), transparent 70%),
            rgba(14, 13, 12, 0.96);
        backdrop-filter: blur(24px);
        -webkit-backdrop-filter: blur(24px);
        color: #f5f1e8;
        border: 1px solid rgba(212, 175, 106, 0.26);
        box-shadow: 0 32px 90px rgba(0, 0, 0, 0.62), inset 0 1px 0 rgba(255, 255, 255, 0.06);
        font-family: 'Hind Siliguri', var(--blk-sans, 'Jost', sans-serif);
        z-index: 10060;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transform: translateY(20px) scale(0.96);
        transition: opacity 0.28s ease, transform 0.32s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.28s ease;
    }

    .blk-vc-modal.is-open {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        transform: translateY(0) scale(1);
    }

    .blk-vc-handle {
        display: none;
        justify-content: center;
        padding-top: 10px;
    }

    .blk-vc-handle span {
        width: 38px;
        height: 4px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.2);
    }

    /* Header */
    .blk-vc-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 16px 18px 14px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.07);
    }

    .blk-vc-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .blk-vc-status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #c9a255;
        flex-shrink: 0;
        transition: background 0.25s ease, box-shadow 0.25s ease;
    }

    .blk-vc-status-dot.is-live {
        background: #4ade80;
        box-shadow: 0 0 0 5px rgba(74, 222, 128, 0.2);
    }

    .blk-vc-status-dot.is-speaking {
        background: #f0cf85;
        box-shadow: 0 0 0 5px rgba(240, 207, 133, 0.25);
    }

    .blk-vc-brand-text {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .blk-vc-title {
        font-family: var(--blk-mono, 'IBM Plex Mono', monospace);
        font-size: 10px;
        font-weight: 600;
        letter-spacing: 0.2em;
        color: #dfc182;
        line-height: 1.2;
    }

    .blk-vc-subtitle {
        font-size: 12px;
        color: rgba(245, 241, 232, 0.6);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 175px;
        margin-top: 2px;
    }

    .blk-vc-controls {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-shrink: 0;
    }

    .blk-vc-lang-pill {
        display: inline-flex;
        padding: 2px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.09);
    }

    .blk-voice-lang {
        border: none;
        border-radius: 999px;
        background: transparent;
        color: rgba(245, 241, 232, 0.62);
        font-family: 'Hind Siliguri', sans-serif;
        font-size: 11.5px;
        font-weight: 500;
        padding: 3px 10px;
        cursor: pointer;
        transition: background 0.2s ease, color 0.2s ease;
    }

    .blk-voice-lang.is-active {
        background: linear-gradient(135deg, #c99e48, #a97d26);
        color: #fff;
    }

    .blk-vc-icon-btn {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, 0.1);
        background: rgba(255, 255, 255, 0.04);
        color: rgba(245, 241, 232, 0.72);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 14px;
        transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease;
    }

    .blk-vc-icon-btn.is-on {
        color: #ebd096;
        border-color: rgba(212, 175, 106, 0.35);
    }

    .blk-vc-icon-btn:hover {
        background: rgba(212, 175, 106, 0.22);
        color: #fff;
        border-color: rgba(212, 175, 106, 0.5);
    }

    /* Center Sculpted Voice Orb */
    .blk-vc-orb-stage {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 22px 20px 14px;
        text-align: center;
    }

    .blk-vc-orb {
        position: relative;
        width: 76px;
        height: 76px;
        border: none;
        padding: 0;
        border-radius: 50%;
        background: transparent;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        outline: none;
    }

    .blk-vc-orb-core {
        position: relative;
        z-index: 3;
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: linear-gradient(145deg, #24201b, #141210);
        border: 1.5px solid rgba(212, 175, 106, 0.65);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.5), inset 0 1px 1px rgba(255, 255, 255, 0.14);
        color: #ebd096;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.25s ease, background 0.25s ease, box-shadow 0.25s ease, color 0.25s ease;
    }

    .blk-vc-orb-core svg {
        width: 26px;
        height: 26px;
    }

    .blk-vc-orb:hover .blk-vc-orb-core {
        transform: scale(1.04);
        border-color: #ebd096;
    }

    .blk-vc-orb.is-listening .blk-vc-orb-core {
        background: linear-gradient(145deg, #cfa44e, #9c711c);
        border-color: #f6e0aa;
        color: #fff;
        box-shadow: 0 0 36px rgba(201, 158, 72, 0.55);
    }

    .blk-vc-orb.is-speaking .blk-vc-orb-core {
        border-color: #f0cf85;
        box-shadow: 0 0 32px rgba(212, 175, 106, 0.42);
    }

    .blk-vc-ring {
        position: absolute;
        inset: -4px;
        border-radius: 50%;
        border: 1px solid rgba(212, 175, 106, 0.45);
        opacity: 0;
        pointer-events: none;
    }

    .blk-vc-orb.is-listening .blk-vc-ring-1 { animation: blk-orb-ripple 1.8s ease-out infinite; }
    .blk-vc-orb.is-listening .blk-vc-ring-2 { animation: blk-orb-ripple 1.8s ease-out 0.6s infinite; }
    .blk-vc-orb.is-listening .blk-vc-ring-3 { animation: blk-orb-ripple 1.8s ease-out 1.2s infinite; }

    .blk-vc-orb.is-speaking .blk-vc-ring-1 {
        animation: blk-orb-breathe 1.6s ease-in-out infinite;
    }

    @keyframes blk-orb-ripple {
        0% { transform: scale(0.95); opacity: 0.7; }
        100% { transform: scale(1.75); opacity: 0; }
    }

    @keyframes blk-orb-breathe {
        0%, 100% { transform: scale(1.04); opacity: 0.25; }
        50% { transform: scale(1.26); opacity: 0.65; }
    }

    .blk-vc-wave {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        height: 16px;
        margin-top: 14px;
        opacity: 0.25;
        transition: opacity 0.25s ease;
    }

    .blk-vc-wave.is-active {
        opacity: 1;
    }

    .blk-vc-wave span {
        width: 3px;
        height: 4px;
        border-radius: 999px;
        background: #dfc182;
    }

    .blk-vc-wave.is-active span {
        animation: blk-vc-eq 0.72s ease-in-out infinite;
    }

    .blk-vc-wave.is-active span:nth-child(2) { animation-delay: 0.08s; }
    .blk-vc-wave.is-active span:nth-child(3) { animation-delay: 0.16s; }
    .blk-vc-wave.is-active span:nth-child(4) { animation-delay: 0.24s; }
    .blk-vc-wave.is-active span:nth-child(5) { animation-delay: 0.16s; }
    .blk-vc-wave.is-active span:nth-child(6) { animation-delay: 0.08s; }
    .blk-vc-wave.is-active span:nth-child(7) { animation-delay: 0s; }

    @keyframes blk-vc-eq {
        0%, 100% { height: 4px; }
        50% { height: 16px; }
    }

    .blk-vc-transcript {
        margin: 6px 0 0;
        min-height: 18px;
        font-size: 13px;
        font-style: italic;
        color: #ebd096;
        max-width: 100%;
        word-break: break-word;
    }

    /* Editorial Guide Card */
    .blk-vc-card {
        margin: 4px 18px 14px;
        padding: 15px 16px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.045);
        border: 1px solid rgba(255, 255, 255, 0.08);
    }

    .blk-vc-card-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .blk-vc-step-pill {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.06em;
        color: #ebd096;
        background: rgba(212, 175, 106, 0.14);
        border: 1px solid rgba(212, 175, 106, 0.3);
        padding: 2px 10px;
        border-radius: 999px;
    }

    .blk-vc-dots {
        display: flex;
        gap: 5px;
    }

    .blk-vc-dots span {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.18);
        transition: background 0.2s ease, width 0.2s ease;
    }

    .blk-vc-dots span.is-active {
        width: 16px;
        border-radius: 999px;
        background: #dfc182;
    }

    .blk-vc-message {
        margin: 0;
        font-size: 14.5px;
        font-weight: 400;
        line-height: 1.68;
        color: #f6f2ea;
    }

    .blk-vc-step-nav {
        display: flex;
        gap: 8px;
        margin-top: 13px;
    }

    .blk-vc-nav-btn {
        flex: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 12px;
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.14);
        background: rgba(255, 255, 255, 0.04);
        color: #f5f1e8;
        font-family: 'Hind Siliguri', sans-serif;
        font-size: 12.5px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.2s ease, border-color 0.2s ease;
    }

    .blk-vc-nav-btn:hover {
        background: rgba(255, 255, 255, 0.1);
    }

    .blk-vc-nav-btn.is-primary {
        background: linear-gradient(135deg, #c99e48, #a97d26);
        border-color: transparent;
        color: #fff;
    }

    /* Minimal 3-Action Row */
    .blk-vc-actions {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
        padding: 0 18px 14px;
    }

    .blk-vc-action-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 8px 8px;
        border-radius: 11px;
        border: 1px solid rgba(255, 255, 255, 0.09);
        background: rgba(255, 255, 255, 0.035);
        color: rgba(245, 241, 232, 0.86);
        font-family: 'Hind Siliguri', sans-serif;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        white-space: nowrap;
        transition: background 0.2s ease, border-color 0.2s ease, color 0.2s ease;
    }

    .blk-vc-action-pill i {
        font-size: 14px;
        color: #dfc182;
    }

    .blk-vc-action-pill.is-featured {
        border-color: rgba(212, 175, 106, 0.34);
        background: rgba(212, 175, 106, 0.1);
        color: #f3dcab;
    }

    .blk-vc-action-pill:hover {
        background: rgba(212, 175, 106, 0.2);
        border-color: rgba(212, 175, 106, 0.5);
        color: #fff;
    }

    /* Sleek Pill Composer */
    .blk-vc-composer {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0 18px 18px;
        padding: 5px 6px 5px 15px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.055);
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: border-color 0.2s ease;
    }

    .blk-vc-composer:focus-within {
        border-color: rgba(212, 175, 106, 0.55);
    }

    .blk-vc-composer input {
        flex: 1;
        border: none;
        background: transparent;
        color: #f5f1e8;
        font-family: 'Hind Siliguri', sans-serif;
        font-size: 13px;
        outline: none;
        min-width: 0;
    }

    .blk-vc-composer input::placeholder {
        color: rgba(245, 241, 232, 0.42);
    }

    .blk-vc-composer button {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: none;
        background: linear-gradient(135deg, #c99e48, #a97d26);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
        font-size: 14px;
        transition: transform 0.2s ease;
    }

    .blk-vc-composer button:hover {
        transform: scale(1.06);
    }

    /* Page Spotlight Highlight */
    .blk-voice-spotlight {
        outline: 2.5px solid #d4af6a !important;
        outline-offset: 5px;
        box-shadow: 0 0 0 8px rgba(212, 175, 106, 0.2) !important;
        border-radius: 6px;
        transition: outline 0.25s ease, box-shadow 0.25s ease;
        position: relative;
        z-index: 5;
    }

    .blk-search-mic-btn {
        background: transparent !important;
        border: none !important;
        color: #dfc182 !important;
        padding: 0 12px !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .blk-search-mic-btn:hover {
        color: #fff !important;
    }

    @media (max-width: 767.98px) {
        .blk-voice-fab {
            right: 14px;
            bottom: 132px;
            height: 44px;
            padding: 0 14px 0 12px;
        }

        .blk-vc-modal {
            right: 8px;
            left: 8px;
            bottom: 66px;
            width: auto;
            border-radius: 22px 22px 18px 18px;
            max-height: calc(100vh - 96px);
        }

        .blk-vc-handle {
            display: flex;
        }

        .blk-vc-orb-stage {
            padding: 14px 16px 10px;
        }

        .blk-vc-orb,
        .blk-vc-orb-core {
            width: 64px;
            height: 64px;
        }
    }
</style>

<script>
(function() {
    const SpeechRecognitionAPI = window.SpeechRecognition || window.webkitSpeechRecognition || null;
    const routes = {
        tts: @json(route('voice.tts')),
        search: @json(route('search')),
        home: @json(route('home')),
        categories: @json(route('categories.all')),
        checkout: @json(route('checkout.single_page_checkout')),
        contact: @json(route('custom-pages.show_custom_page', 'contact-us'))
    };

    const state = {
        recognition: null,
        audio: null,
        isListening: false,
        isSpeaking: false,
        lang: localStorage.getItem('blk_voice_lang') || 'bn-BD',
        speakEnabled: localStorage.getItem('blk_voice_tts') !== '0',
        guideSteps: [],
        guideIndex: -1,
        spotlightEl: null,
        restartTimer: null
    };

    function isBn() {
        return state.lang === 'bn-BD';
    }

    function els() {
        return {
            modal: document.getElementById('blk-voice-overlay'),
            micBtn: document.getElementById('blk-voice-mic-btn'),
            wave: document.getElementById('blk-voice-wave'),
            dot: document.getElementById('blk-vd-dot'),
            status: document.getElementById('blk-voice-status'),
            transcript: document.getElementById('blk-voice-transcript'),
            replyText: document.getElementById('blk-vd-reply-text'),
            metaRow: document.getElementById('blk-vd-meta-row'),
            stepBadge: document.getElementById('blk-vd-step-badge'),
            stepDots: document.getElementById('blk-vd-step-dots'),
            stepNav: document.getElementById('blk-vd-step-nav'),
            ttsBtn: document.getElementById('blk-vd-tts-btn'),
            input: document.getElementById('blk-vd-text-input'),
            guideLabel: document.getElementById('blk-vd-guide-label'),
            cartLabel: document.getElementById('blk-vd-cart-label'),
            checkoutLabel: document.getElementById('blk-vd-checkout-label'),
            prevTxt: document.getElementById('blk-vd-prev-txt'),
            nextTxt: document.getElementById('blk-vd-next-txt')
        };
    }

    function clearSpotlight() {
        if (state.spotlightEl) {
            state.spotlightEl.classList.remove('blk-voice-spotlight');
            state.spotlightEl = null;
        }
    }

    function highlightElement(el) {
        clearSpotlight();
        if (!el) return;
        state.spotlightEl = el;
        el.classList.add('blk-voice-spotlight');
        try {
            el.scrollIntoView({ behavior: 'smooth', block: 'center' });
        } catch (e) {}
    }

    function setSpeakingUI(active) {
        const e = els();
        state.isSpeaking = active;
        if (e.micBtn) e.micBtn.classList.toggle('is-speaking', active);
        if (e.dot) e.dot.classList.toggle('is-speaking', active);
        if (e.wave && !state.isListening) e.wave.classList.toggle('is-active', active);
        if (e.status && !state.isListening) {
            e.status.textContent = active
                ? (isBn() ? 'অ্যাসিস্ট্যান্ট বলছে...' : 'Assistant speaking...')
                : (isBn() ? 'ট্যাপ করে বাংলায় কথা বলুন' : 'Tap the orb to speak');
        }
    }

    function stopSpeaking() {
        if (state.audio) {
            try {
                state.audio.pause();
                state.audio.currentTime = 0;
                state.audio.onended = null;
                state.audio.onerror = null;
            } catch (e) {}
            state.audio = null;
        }
        if ('speechSynthesis' in window) {
            try { window.speechSynthesis.cancel(); } catch (e) {}
        }
        setSpeakingUI(false);
    }

    // Crystal-clear Natural Bangla/English MP3 Audio via backend cacheable TTS endpoint
    function speak(text) {
        stopSpeaking();
        if (!state.speakEnabled || !text) return;

        const cleanText = text.replace(/[“”"']/g, '').trim();
        if (!cleanText) return;

        const tl = isBn() ? 'bn' : 'en';
        const url = routes.tts + '?lang=' + encodeURIComponent(tl) + '&text=' + encodeURIComponent(cleanText);

        try {
            const audio = new Audio(url);
            audio.preload = 'auto';
            audio.onplay = function() { setSpeakingUI(true); };
            audio.onended = function() { setSpeakingUI(false); };
            audio.onerror = function() {
                setSpeakingUI(false);
                fallbackBrowserTts(cleanText, tl);
            };
            state.audio = audio;
            const playPromise = audio.play();
            if (playPromise && typeof playPromise.catch === 'function') {
                playPromise.catch(function() {
                    setSpeakingUI(false);
                });
            }
        } catch (err) {
            fallbackBrowserTts(cleanText, tl);
        }
    }

    // Only use browser speechSynthesis fallback if a REAL native matching voice exists (never let English voice butcher Bangla!)
    function fallbackBrowserTts(text, tl) {
        if (!('speechSynthesis' in window)) return;
        try {
            const voices = window.speechSynthesis.getVoices() || [];
            const matchingVoice = voices.find(v => (v.lang || '').toLowerCase().startsWith(tl));
            if (!matchingVoice) return;
            window.speechSynthesis.cancel();
            const utter = new SpeechSynthesisUtterance(text);
            utter.voice = matchingVoice;
            utter.lang = isBn() ? 'bn-BD' : 'en-US';
            utter.rate = 0.96;
            utter.onstart = function() { setSpeakingUI(true); };
            utter.onend = function() { setSpeakingUI(false); };
            window.speechSynthesis.speak(utter);
        } catch (e) {}
    }

    function reply(bnMsg, enMsg, stepMeta) {
        const e = els();
        const msg = isBn() ? bnMsg : (enMsg || bnMsg);
        if (e.replyText) e.replyText.textContent = msg;

        if (e.metaRow && e.stepBadge && e.stepDots) {
            if (stepMeta && stepMeta.total > 0) {
                e.metaRow.style.display = 'flex';
                e.stepBadge.textContent = (isBn() ? 'ধাপ ' : 'Step ') + (stepMeta.index + 1) + ' / ' + stepMeta.total;
                let dotsHtml = '';
                for (let i = 0; i < stepMeta.total; i++) {
                    dotsHtml += '<span class="' + (i === stepMeta.index ? 'is-active' : '') + '"></span>';
                }
                e.stepDots.innerHTML = dotsHtml;
            } else {
                e.metaRow.style.display = 'none';
            }
        }
        speak(msg);
    }

    function setListeningUI(active, statusMsg) {
        const e = els();
        state.isListening = active;
        if (e.micBtn) e.micBtn.classList.toggle('is-listening', active);
        if (e.wave) e.wave.classList.toggle('is-active', active || state.isSpeaking);
        if (e.dot) e.dot.classList.toggle('is-live', active);
        if (statusMsg && e.status) e.status.textContent = statusMsg;
    }

    function syncUI() {
        const e = els();
        document.querySelectorAll('.blk-voice-lang').forEach(btn => {
            btn.classList.toggle('is-active', btn.getAttribute('data-lang') === state.lang);
        });
        if (e.ttsBtn) {
            e.ttsBtn.classList.toggle('is-on', state.speakEnabled);
            e.ttsBtn.innerHTML = state.speakEnabled ? '<i class="las la-volume-up"></i>' : '<i class="las la-volume-mute"></i>';
        }
        if (e.guideLabel) e.guideLabel.textContent = isBn() ? 'অর্ডার গাইড' : 'Order Guide';
        if (e.cartLabel) e.cartLabel.textContent = isBn() ? 'কার্টে অ্যাড' : 'Add to Cart';
        if (e.checkoutLabel) e.checkoutLabel.textContent = isBn() ? 'চেকআউট' : 'Checkout';
        if (e.prevTxt) e.prevTxt.textContent = isBn() ? 'আগের ধাপ' : 'Previous';
        if (e.nextTxt) e.nextTxt.textContent = isBn() ? 'পরের ধাপ' : 'Next Step';
        if (e.input) {
            e.input.placeholder = isBn()
                ? 'লিখেও নির্দেশ দিন (যেমন: সাইজ L, কোয়ান্টিটি ২)...'
                : 'Or type a command (e.g. size L, add to cart)...';
        }
        if (!state.isListening && !state.isSpeaking && e.status) {
            e.status.textContent = isBn()
                ? 'ট্যাপ করে বাংলায় কথা বলুন'
                : 'Tap the orb to speak';
        }
    }

    // ===== NUMBER & VARIANT PARSERS =====
    function parseNumber(text) {
        const bnDigits = { '০': '0', '১': '1', '২': '2', '৩': '3', '৪': '4', '৫': '5', '৬': '6', '৭': '7', '৮': '8', '৯': '9' };
        const normalized = text.replace(/[০-৯]/g, d => bnDigits[d]);
        const numMatch = normalized.match(/\b(\d{1,2})\b/);
        if (numMatch) return parseInt(numMatch[1], 10);

        const words = {
            'এক': 1, 'একটা': 1, 'ek': 1, 'ekta': 1, 'one': 1,
            'দুই': 2, 'দুটো': 2, 'দুইটা': 2, 'dui': 2, 'duta': 2, 'two': 2,
            'তিন': 3, 'তিনটা': 3, 'tin': 3, 'tinta': 3, 'three': 3,
            'চার': 4, 'চারটা': 4, 'char': 4, 'four': 4,
            'পাঁচ': 5, 'পাঁচটা': 5, 'pach': 5, 'five': 5,
            'ছয়': 6, 'six': 6, 'সাত': 7, 'seven': 7, 'আট': 8, 'eight': 8, 'নয়': 9, 'nine': 9, 'দশ': 10, 'ten': 10
        };
        const lower = normalized.toLowerCase();
        for (const [k, v] of Object.entries(words)) {
            if (lower.includes(k)) return v;
        }
        return null;
    }

    function selectRadioMatching(selector, candidateTokens) {
        const radios = Array.from(document.querySelectorAll(selector));
        if (!radios.length) return null;
        for (const token of candidateTokens) {
            const t = token.toLowerCase();
            const found = radios.find(r => {
                const val = (r.value || '').toLowerCase();
                const title = (r.closest('label')?.getAttribute('title') || r.closest('label')?.getAttribute('data-title') || '').toLowerCase();
                return val === t || val.includes(t) || title.includes(t);
            });
            if (found) {
                found.checked = true;
                found.dispatchEvent(new Event('change', { bubbles: true }));
                if (typeof getVariantPrice === 'function') getVariantPrice();
                highlightElement(found.closest('label') || found);
                return found.value;
            }
        }
        return null;
    }

    // ===== STEP-BY-STEP GUIDED ORDER ENGINE (Short, Crisp, Natural Spoken Bangla!) =====
    function buildGuideSteps() {
        const steps = [];
        const orderForm = document.getElementById('option-choice-form');
        const checkoutName = document.querySelector('input[name="name"]#name');

        if (orderForm) {
            const colorGroup = orderForm.querySelector('input[name="color"]')?.closest('.blk-lp-variant-group, .row');
            const attrGroup = orderForm.querySelector('input[name^="attribute_id_"]')?.closest('.blk-lp-variant-group, .row');
            const qtyGroup = orderForm.querySelector('input[name="quantity"]')?.closest('.blk-lp-qty-row, .product-quantity, .row');
            const addBtn = document.querySelector('#lp-order-box .blk-lp-action-cart, .add-to-cart');

            if (colorGroup) {
                steps.push({
                    el: colorGroup,
                    bn: 'প্রথমে আপনার পছন্দের কালার সিলেক্ট করুন। আপনি মুখেও বলতে পারেন, কালার ব্ল্যাক।',
                    en: 'First, select your preferred color, or simply say black color.'
                });
            }
            if (attrGroup) {
                steps.push({
                    el: attrGroup,
                    bn: 'এবার আপনার সঠিক সাইজ সিলেক্ট করুন। যেমন, সাইজ এম, এল, অথবা এক্স এল।',
                    en: 'Next, pick your size such as M, L, or XL.'
                });
            }
            if (qtyGroup) {
                steps.push({
                    el: qtyGroup,
                    bn: 'কয়টি প্রোডাক্ট নিতে চান, তা সিলেক্ট করুন। মুখে বলতে পারেন, কোয়ান্টিটি ২ করো।',
                    en: 'Choose your quantity, or say quantity 2.'
                });
            }
            steps.push({
                el: addBtn || orderForm,
                bn: 'সব ঠিক থাকলে বলুন, প্রোডাক্টটা কার্টে অ্যাড করো। অথবা সরাসরি অর্ডার করতে বলুন, অর্ডার করো।',
                en: 'When ready, say add to cart, or say buy now to go straight to checkout.'
            });
            steps.push({
                el: addBtn || orderForm,
                bn: 'শেষ ধাপে চেকআউট পেজে গিয়ে আপনার নাম, ফোন নম্বর এবং ডেলিভারি ঠিকানা দিয়ে অর্ডার কনফার্ম করুন।',
                en: 'Finally, enter your name, phone number, and delivery address at checkout to confirm.'
            });
        } else if (checkoutName) {
            const phoneEl = document.querySelector('input[name="phone"]#phone');
            const addrEl = document.querySelector('textarea[name="address"]#address');
            steps.push({
                el: checkoutName,
                bn: 'প্রথমে আপনার পূর্ণ নাম লিখুন। অথবা মুখে বলুন, আমার নাম করিম।',
                en: 'First enter your full name, or say my name is Karim.'
            });
            if (phoneEl) {
                steps.push({
                    el: phoneEl,
                    bn: 'এবার আপনার সচল মোবাইল নম্বর দিন। অথবা বলুন, ফোন ০১৭।',
                    en: 'Next enter your active phone number, or speak it aloud.'
                });
            }
            if (addrEl) {
                steps.push({
                    el: addrEl,
                    bn: 'সবশেষে আপনার সম্পূর্ণ ডেলিভারি ঠিকানা লিখে নিচের অর্ডার কনফার্ম বাটনে ক্লিক করুন।',
                    en: 'Finally enter your full delivery address and click confirm order below.'
                });
            }
        } else {
            steps.push({
                el: null,
                bn: 'অর্ডার করতে প্রথমে পছন্দের প্রোডাক্টের নাম বলুন, যেমন ব্ল্যাক হুডি। তারপর কালার, সাইজ ও কোয়ান্টিটি সিলেক্ট করে অর্ডার কনফার্ম করুন।',
                en: 'To order, first say a product name like Black Hoodie, then select color, size, quantity, and checkout.'
            });
        }

        return steps;
    }

    function showGuideStep(idx) {
        const e = els();
        if (!state.guideSteps.length) return;
        state.guideIndex = Math.max(0, Math.min(state.guideSteps.length - 1, idx));
        const step = state.guideSteps[state.guideIndex];
        highlightElement(step.el);
        reply(step.bn, step.en, { index: state.guideIndex, total: state.guideSteps.length });
        if (e.stepNav) {
            e.stepNav.style.display = state.guideSteps.length > 1 ? 'flex' : 'none';
        }
    }

    // ===== BILINGUAL INTENT & ACTION ENGINE =====
    function handleCommand(rawText) {
        const text = (rawText || '').trim();
        if (!text) return;

        const e = els();
        if (e.transcript) e.transcript.textContent = '“' + text + '”';
        if (e.stepNav) e.stepNav.style.display = 'none';

        const lower = text.toLowerCase();

        // 1. Order Guide
        if (
            /\b(guide|help|how to order|instruction|step|next step)\b/.test(lower) ||
            text.includes('গাইড') || text.includes('কিভাবে অর্ডার') || text.includes('কীভাবে অর্ডার') ||
            text.includes('অর্ডার করবো কিভাবে') || text.includes('নিয়ম') || text.includes('বুঝিয়ে বলো') || text.includes('পরের ধাপ')
        ) {
            if (text.includes('পরের ধাপ') || lower.includes('next step')) {
                if (state.guideSteps.length && state.guideIndex < state.guideSteps.length - 1) {
                    showGuideStep(state.guideIndex + 1);
                    return;
                }
            }
            window.blkVoice.startOrderGuide();
            return;
        }

        // 2. Add to Cart
        if (
            /\b(add to cart|add cart|cart e add|carte add|add this|add product|add to bag)\b/.test(lower) ||
            (lower.includes('cart') && (lower.includes('add') || lower.includes('rakh') || lower.includes('dao') || lower.includes('koro'))) ||
            text.includes('কার্টে অ্যাড') || text.includes('কার্টে এড') || text.includes('কার্টে যোগ') ||
            text.includes('কার্টে রাখ') || text.includes('কার্ট এ অ্যাড') || text.includes('ব্যাগে যোগ') || text.includes('ব্যাগে রাখ')
        ) {
            const form = document.getElementById('option-choice-form');
            const bundleForm = document.getElementById('bundle-action-type');
            if (form && typeof addToCart === 'function') {
                const addBtn = document.querySelector('#lp-order-box .blk-lp-action-cart, .add-to-cart');
                highlightElement(addBtn || form);
                addToCart();
                reply(
                    'প্রোডাক্টটি আপনার কার্টে যোগ করা হয়েছে। অর্ডার কনফার্ম করতে বলুন, চেকআউট।',
                    'Product added to your cart. Say checkout whenever you are ready to order.'
                );
            } else if (bundleForm) {
                const btn = document.querySelector('.bundle-action-trigger[data-action="add_to_cart"]');
                if (btn) btn.click();
                reply('বান্ডেলটি আপনার কার্টে যোগ করা হচ্ছে।', 'Adding this bundle to your cart.');
            } else {
                reply(
                    'এখানে কোনো নির্দিষ্ট প্রোডাক্ট ওপেন নেই। আগে পছন্দের প্রোডাক্টের নাম বলুন, যেমন ব্ল্যাক হুডি।',
                    'No product is open on this page. First say a product name like Black Hoodie.'
                );
            }
            return;
        }

        // 3. Buy Now / Order
        if (
            /\b(buy now|order now|order koro|ekhon order|confirm order|place order)\b/.test(lower) ||
            text.includes('এখন অর্ডার') || text.includes('অর্ডার করো') || text.includes('অর্ডার করতে চাই') || text.includes('কিনতে চাই')
        ) {
            const form = document.getElementById('option-choice-form');
            if (form && typeof buyNow === 'function') {
                reply(
                    'আপনার অর্ডারটি নিয়ে সরাসরি চেকআউট পেজে যাচ্ছি। সেখানে নাম, ফোন ও ঠিকানা দিন।',
                    'Taking your selection directly to checkout.'
                );
                setTimeout(function() { buyNow(); }, 900);
                return;
            }
            reply('চেকআউট পেজে যাচ্ছি।', 'Going to checkout.');
            setTimeout(function() { window.location.href = routes.checkout; }, 700);
            return;
        }

        // 4. Select Size
        if (/\b(size|saiz|small|medium|large|xl|xxl|xxxl)\b/.test(lower) || text.includes('সাইজ') || text.includes('মিডিয়াম') || text.includes('লার্জ')) {
            const sizeMap = [
                { keys: ['xxxl', '3xl', 'থ্রি এক্স'], val: 'XXXL' },
                { keys: ['xxl', '2xl', 'ডাবল এক্স', 'টু এক্স'], val: 'XXL' },
                { keys: ['xl', 'এক্সএল', 'এক্স এল'], val: 'XL' },
                { keys: ['xs', 'এক্সএস'], val: 'XS' },
                { keys: ['medium', 'মিডিয়াম', 'এম', ' m'], val: 'M' },
                { keys: ['large', 'লার্জ', 'এল', ' l'], val: 'L' },
                { keys: ['small', 'স্মল', 'এস', ' s'], val: 'S' }
            ];
            let targetSize = null;
            for (const entry of sizeMap) {
                if (entry.keys.some(k => lower.includes(k) || text.includes(k))) {
                    targetSize = entry.val;
                    break;
                }
            }
            if (targetSize) {
                const picked = selectRadioMatching('#option-choice-form input[name^="attribute_id_"]', [targetSize]);
                if (picked) {
                    reply(
                        'সাইজ ' + picked + ' সিলেক্ট করা হয়েছে। এবার কোয়ান্টিটি বলুন অথবা বলুন, কার্টে অ্যাড করো।',
                        'Size ' + picked + ' selected. Now pick quantity or say add to cart.'
                    );
                    return;
                }
            }
            const attrGroup = document.querySelector('#option-choice-form input[name^="attribute_id_"]')?.closest('.blk-lp-variant-group, .row');
            if (attrGroup) {
                highlightElement(attrGroup);
                reply('কোন সাইজ নিতে চান বলুন। যেমন, সাইজ এম, এল, অথবা এক্স এল।', 'Please say which size you want, like M, L, or XL.');
                return;
            }
        }

        // 5. Select Color
        if (/\b(color|colour|kalar)\b/.test(lower) || text.includes('কালার') || text.includes('রং') || text.includes('রঙ')) {
            const colorAliases = {
                'কালো': 'black', 'ব্ল্যাক': 'black', 'সাদা': 'white', 'হোয়াইট': 'white',
                'লাল': 'red', 'নীল': 'blue', 'সবুজ': 'green', 'হলুদ': 'yellow',
                'ধূসর': 'grey', 'গ্রে': 'grey', 'চারকোল': 'charcoal', 'কফি': 'coffee', 'বেইজ': 'beige'
            };
            const tokens = [];
            for (const [bn, en] of Object.entries(colorAliases)) {
                if (text.includes(bn)) tokens.push(en);
            }
            lower.split(/\s+/).forEach(w => {
                if (w.length > 2 && !['color', 'colour', 'select', 'koro', 'kalar'].includes(w)) tokens.push(w);
            });
            const picked = selectRadioMatching('#option-choice-form input[name="color"]', tokens);
            if (picked) {
                reply(
                    'কালার ' + picked + ' সিলেক্ট করা হয়েছে। এবার সাইজ বলুন বা কার্টে অ্যাড করো বলুন।',
                    'Color ' + picked + ' selected. Now pick size or say add to cart.'
                );
                return;
            }
            const colorGroup = document.querySelector('#option-choice-form input[name="color"]')?.closest('.blk-lp-variant-group, .row');
            if (colorGroup) {
                highlightElement(colorGroup);
                reply('হাইলাইট করা অংশ থেকে আপনার পছন্দের কালার সিলেক্ট করুন।', 'Select your color from the highlighted swatches.');
                return;
            }
            reply('এই প্রোডাক্টে একটি সিগনেচার কালার রয়েছে। সরাসরি সাইজ সিলেক্ট করুন।', 'This item comes in one signature colorway. Please select your size.');
            return;
        }

        // 6. Quantity
        if (/\b(quantity|qty|piece|pieces|pcs)\b/.test(lower) || text.includes('কোয়ান্টিটি') || text.includes('পিস') || text.includes('টা দাও') || text.includes('টি দাও')) {
            const qtyInput = document.querySelector('#option-choice-form input[name="quantity"]');
            const num = parseNumber(text);
            if (qtyInput && num && num >= 1) {
                const max = parseInt(qtyInput.max, 10) || 20;
                const finalQty = Math.min(max, Math.max(1, num));
                qtyInput.value = finalQty;
                qtyInput.dispatchEvent(new Event('change', { bubbles: true }));
                if (typeof getVariantPrice === 'function') getVariantPrice();
                highlightElement(qtyInput.closest('.blk-lp-stepper, .aiz-plus-minus') || qtyInput);
                reply(
                    'কোয়ান্টিটি ' + finalQty + ' সেট করা হয়েছে। এবার বলুন, কার্টে অ্যাড করো।',
                    'Quantity set to ' + finalQty + '. Now say add to cart or buy now.'
                );
                return;
            }
        }

        // 7. Checkout Voice Form Fill
        const nameInput = document.querySelector('input[name="name"]#name');
        const phoneInput = document.querySelector('input[name="phone"]#phone');
        const addrInput = document.querySelector('textarea[name="address"]#address');

        if (nameInput && (text.includes('আমার নাম') || /\b(my name is|name is)\b/.test(lower))) {
            const val = text.replace(/^(আমার নাম|my name is|name is)\s*/i, '').trim();
            if (val) {
                nameInput.value = val;
                highlightElement(nameInput);
                reply('নাম ' + val + ' লেখা হয়েছে। এবার আপনার ফোন নম্বর বলুন।', 'Name set to ' + val + '. Now say your phone number.');
                return;
            }
        }
        if (phoneInput && (text.includes('ফোন') || text.includes('নম্বর') || /\b(phone|number|mobile)\b/.test(lower))) {
            const bnDigits = { '০': '0', '১': '1', '২': '2', '৩': '3', '৪': '4', '৫': '5', '৬': '6', '৭': '7', '৮': '8', '৯': '9' };
            const digits = text.replace(/[০-৯]/g, d => bnDigits[d]).replace(/[^\d+]/g, '');
            if (digits.length >= 6) {
                phoneInput.value = digits;
                highlightElement(phoneInput);
                reply('ফোন নম্বর লেখা হয়েছে। এবার আপনার ডেলিভারি ঠিকানা বলুন।', 'Phone number saved. Now say your delivery address.');
                return;
            }
        }
        if (addrInput && (text.includes('ঠিকানা') || /\b(address|delivery address)\b/.test(lower))) {
            const val = text.replace(/^(আমার ঠিকানা|ঠিকানা|delivery address|address)\s*/i, '').trim();
            if (val) {
                addrInput.value = val;
                highlightElement(addrInput);
                reply('আপনার ঠিকানা পূরণ করা হয়েছে। এখন নিচে অর্ডার কনফার্ম বাটনে ক্লিক করুন।', 'Address filled. Click confirm order below to complete.');
                return;
            }
        }

        // 8. Cart Drawer
        if (/\b(open|show|view|my)\s+(cart|bag)\b/.test(lower) || lower === 'cart' || text.includes('কার্ট খোল') || text.includes('কার্ট দেখা') || text.includes('ব্যাগ দেখা')) {
            if (typeof openCartDrawer === 'function') openCartDrawer();
            reply('আপনার কার্ট ওপেন করা হয়েছে। অর্ডার করতে বলুন, চেকআউট।', 'Your cart is open. Say checkout to place your order.');
            return;
        }
        if (/\bclose\s+(cart|bag)\b/.test(lower) || text.includes('কার্ট বন্ধ')) {
            if (typeof closeCartDrawer === 'function') closeCartDrawer();
            reply('কার্ট বন্ধ করা হয়েছে।', 'Cart closed.');
            return;
        }

        // 9. Navigation
        if (/\b(checkout|check out)\b/.test(lower) || text.includes('চেকআউট')) {
            reply('চেকআউট পেজে নিয়ে যাচ্ছি।', 'Going to checkout.');
            setTimeout(function() { window.location.href = routes.checkout; }, 750);
            return;
        }
        if (/\b(go home|home page|homepage)\b/.test(lower) || lower === 'home' || text.includes('হোম')) {
            window.location.href = routes.home;
            return;
        }
        if (/\b(categories|all categories)\b/.test(lower) || text.includes('ক্যাটাগরি')) {
            window.location.href = routes.categories;
            return;
        }
        if (/\b(contact|contact us|support)\b/.test(lower) || text.includes('যোগাযোগ')) {
            window.location.href = routes.contact;
            return;
        }

        // 10. Search Fallback
        const cleaned = text
            .replace(/^(search for|search|find me|find|show me|show|i want|খুঁজো|খোঁজো|দেখাও)\s+/i, '')
            .replace(/[?.!।]+$/, '')
            .trim();
        const query = cleaned || text;
        reply(query + ' খুঁজে দেখাচ্ছি।', 'Searching for ' + query + '.');
        setTimeout(function() {
            window.location.href = routes.search + '?keyword=' + encodeURIComponent(query);
        }, 850);
    }

    function stopListening() {
        clearTimeout(state.restartTimer);
        if (state.recognition) {
            try {
                state.recognition.onend = null;
                state.recognition.onerror = null;
                state.recognition.abort();
            } catch (e) {}
            state.recognition = null;
        }
        setListeningUI(false);
    }

    function startListening() {
        const e = els();
        if (!SpeechRecognitionAPI) {
            setListeningUI(false, isBn() ? 'এই ব্রাউজারে মাইক সাপোর্ট নেই' : 'Speech API unsupported');
            reply(
                'এই ব্রাউজারে সরাসরি মাইক সাপোর্ট নেই। নিচের বক্সে লিখে বা অর্ডার গাইড বাটনে ট্যাপ করে ব্যবহার করতে পারবেন।',
                'Direct mic is unsupported in this browser. You can type below or use Order Guide.'
            );
            return;
        }

        stopSpeaking();
        stopListening();

        state.restartTimer = setTimeout(function() {
            try {
                const rec = new SpeechRecognitionAPI();
                rec.lang = state.lang;
                rec.interimResults = true;
                rec.continuous = false;
                rec.maxAlternatives = 1;

                let finalTranscript = '';

                rec.onstart = function() {
                    if (e.transcript) e.transcript.textContent = '';
                    setListeningUI(true, isBn() ? 'শুনছি... এখন বাংলায় বলুন' : 'Listening... speak now');
                };

                rec.onresult = function(event) {
                    let interim = '';
                    for (let i = event.resultIndex; i < event.results.length; i++) {
                        const part = event.results[i][0].transcript;
                        if (event.results[i].isFinal) finalTranscript += part;
                        else interim += part;
                    }
                    const preview = (finalTranscript || interim).trim();
                    if (e.transcript && preview) e.transcript.textContent = '“' + preview + '”';
                };

                rec.onerror = function(event) {
                    let bnErr = 'ভয়েস স্পষ্ট শোনা যায়নি। আবার মাইকে ট্যাপ করে বলুন।';
                    let enErr = 'Could not hear clearly. Tap the orb and try again.';
                    if (event.error === 'not-allowed' || event.error === 'service-not-allowed') {
                        bnErr = 'মাইক্রোফোন পারমিশন বন্ধ আছে। ব্রাউজারের অ্যাড্রেস বার থেকে Microphone Allow করে আবার ট্যাপ করুন।';
                        enErr = 'Microphone permission is blocked. Allow microphone in your browser settings and retry.';
                    } else if (event.error === 'audio-capture') {
                        bnErr = 'কোনো মাইক্রোফোন পাওয়া যায়নি। নিচের বক্সে লিখেও নির্দেশ দিতে পারবেন।';
                        enErr = 'No microphone detected. You can type commands below.';
                    }
                    setListeningUI(false, isBn() ? 'আবার চেষ্টা করুন' : 'Tap orb to retry');
                    if (e.replyText) e.replyText.textContent = isBn() ? bnErr : enErr;
                };

                rec.onend = function() {
                    setListeningUI(false, isBn() ? 'ট্যাপ করে বাংলায় কথা বলুন' : 'Tap the orb to speak');
                    if (finalTranscript.trim()) {
                        handleCommand(finalTranscript.trim());
                    }
                };

                state.recognition = rec;
                rec.start();
            } catch (err) {
                setListeningUI(false, isBn() ? 'আবার ট্যাপ করুন' : 'Tap to start');
            }
        }, 120);
    }

    window.blkVoice = {
        open: function() {
            const e = els();
            if (!e.modal) return;
            const searchModal = document.getElementById('searchModal');
            if (searchModal && searchModal.style.display === 'block') searchModal.style.display = 'none';
            syncUI();
            e.modal.classList.add('is-open');
            e.modal.setAttribute('aria-hidden', 'false');
        },
        togglePanel: function() {
            const e = els();
            if (e.modal && e.modal.classList.contains('is-open')) this.close();
            else this.open();
        },
        openAndListen: function() {
            this.open();
            startListening();
        },
        close: function() {
            stopListening();
            stopSpeaking();
            clearSpotlight();
            const e = els();
            if (!e.modal) return;
            e.modal.classList.remove('is-open');
            e.modal.setAttribute('aria-hidden', 'true');
        },
        toggleListen: function() {
            if (state.isListening) {
                stopListening();
                syncUI();
            } else {
                startListening();
            }
        },
        setLang: function(langCode) {
            state.lang = langCode;
            localStorage.setItem('blk_voice_lang', langCode);
            const wasListening = state.isListening;
            stopListening();
            syncUI();
            reply(
                'বাংলা ভয়েস মোড চালু হয়েছে। এখন বাংলায় বলুন, অথবা অর্ডার গাইড ট্যাপ করুন।',
                'English voice mode is active. Speak naturally or tap Order Guide.'
            );
            if (wasListening) setTimeout(startListening, 350);
        },
        toggleSpeak: function() {
            state.speakEnabled = !state.speakEnabled;
            localStorage.setItem('blk_voice_tts', state.speakEnabled ? '1' : '0');
            if (!state.speakEnabled) stopSpeaking();
            syncUI();
        },
        startOrderGuide: function() {
            this.open();
            stopListening();
            state.guideSteps = buildGuideSteps();
            showGuideStep(0);
        },
        nextGuideStep: function() {
            if (state.guideIndex < state.guideSteps.length - 1) {
                showGuideStep(state.guideIndex + 1);
            } else {
                clearSpotlight();
                reply(
                    'অর্ডার গাইড সম্পন্ন হয়েছে। এখন বলুন, প্রোডাক্টটা কার্টে অ্যাড করো।',
                    'Order guide complete. Say add to cart whenever you are ready.'
                );
            }
        },
        prevGuideStep: function() {
            if (state.guideIndex > 0) showGuideStep(state.guideIndex - 1);
        },
        runCommand: function(text) {
            this.open();
            stopListening();
            handleCommand(text);
        },
        submitTyped: function() {
            const e = els();
            if (!e.input || !e.input.value.trim()) return;
            const val = e.input.value.trim();
            e.input.value = '';
            handleCommand(val);
        }
    };

    document.addEventListener('DOMContentLoaded', syncUI);
    document.addEventListener('keydown', function(ev) {
        if (ev.key === 'Escape') {
            const e = els();
            if (e.modal && e.modal.classList.contains('is-open')) window.blkVoice.close();
        }
    });
})();
</script>
