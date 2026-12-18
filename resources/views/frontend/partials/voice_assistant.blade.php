{{-- Guided Bilingual Voice Shopping Assistant (100% Free Runtime: Web Speech API STT + SpeechSynthesis TTS + Page Action & Guided Order Engine) --}}
<button type="button"
        id="blk-voice-fab"
        class="blk-voice-fab"
        onclick="blkVoice.togglePanel()"
        aria-label="{{ translate('Voice Shopping Guide') }}"
        title="{{ translate('Voice Assistant (বাংলা / EN)') }}">
    <span class="blk-voice-fab-ring"></span>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/>
        <path d="M19 10v2a7 7 0 0 1-14 0v-2"/>
        <line x1="12" y1="19" x2="12" y2="22"/>
        <line x1="8" y1="22" x2="16" y2="22"/>
    </svg>
    <span class="blk-voice-fab-label">Voice</span>
</button>

<aside id="blk-voice-overlay" class="blk-voice-dock" role="dialog" aria-label="{{ translate('Blackin Voice Shopping Guide') }}" aria-hidden="true">
    <div class="blk-vd-head">
        <div class="blk-vd-brand">
            <span class="blk-vd-dot" id="blk-vd-dot"></span>
            <div>
                <div class="blk-vd-eyebrow">BLACKIN VOICE GUIDE</div>
                <div class="blk-vd-sub" id="blk-voice-status">মাইকে ট্যাপ করে বলুন বা গাইড শুরু করুন</div>
            </div>
        </div>
        <div class="blk-vd-head-actions">
            <button type="button" class="blk-vd-icon-btn is-on" id="blk-vd-tts-btn" onclick="blkVoice.toggleSpeak()" title="Voice Reply On/Off">
                <i class="las la-volume-up"></i>
            </button>
            <button type="button" class="blk-vd-icon-btn" onclick="blkVoice.close()" aria-label="Close">
                <i class="las la-times"></i>
            </button>
        </div>
    </div>

    <!-- Language & Mode Bar -->
    <div class="blk-vd-toolbar">
        <div class="blk-voice-langs" role="group" aria-label="Language">
            <button type="button" class="blk-voice-lang is-active" data-lang="bn-BD" onclick="blkVoice.setLang('bn-BD')">বাংলা</button>
            <button type="button" class="blk-voice-lang" data-lang="en-US" onclick="blkVoice.setLang('en-US')">English</button>
        </div>
        <button type="button" class="blk-vd-guide-btn" onclick="blkVoice.startOrderGuide()">
            <i class="las la-compass"></i>
            <span id="blk-vd-guide-label">অর্ডার গাইড</span>
        </button>
    </div>

    <!-- Assistant Speech Bubble (Detailed Instructions Always Visible) -->
    <div class="blk-vd-reply-box" id="blk-vd-reply-box">
        <div class="blk-vd-step-badge" id="blk-vd-step-badge" style="display:none;"></div>
        <div class="blk-vd-reply-text" id="blk-vd-reply-text">
            আসসালামু আলাইকুম! আমি আপনার শপিং অ্যাসিস্ট্যান্ট। বলুন — “প্রোডাক্টটা কার্টে অ্যাড করো”, “সাইজ L সিলেক্ট করো”, অথবা “কিভাবে অর্ডার করবো”।
        </div>
        <div class="blk-vd-step-nav" id="blk-vd-step-nav" style="display:none;">
            <button type="button" onclick="blkVoice.prevGuideStep()">← <span id="blk-vd-prev-txt">আগের ধাপ</span></button>
            <button type="button" class="is-primary" onclick="blkVoice.nextGuideStep()"><span id="blk-vd-next-txt">পরের ধাপ</span> →</button>
        </div>
    </div>

    <!-- Mic Stage -->
    <div class="blk-vd-mic-row">
        <button type="button" id="blk-voice-mic-btn" class="blk-voice-mic" onclick="blkVoice.toggleListen()" aria-label="Start or Stop Microphone">
            <span class="blk-voice-pulse blk-voice-pulse-1"></span>
            <span class="blk-voice-pulse blk-voice-pulse-2"></span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/>
                <path d="M19 10v2a7 7 0 0 1-14 0v-2"/>
                <line x1="12" y1="19" x2="12" y2="22"/>
                <line x1="8" y1="22" x2="16" y2="22"/>
            </svg>
        </button>

        <div class="blk-vd-live-col">
            <div class="blk-voice-wave" id="blk-voice-wave" aria-hidden="true">
                <span></span><span></span><span></span><span></span><span></span><span></span>
            </div>
            <div id="blk-voice-transcript" class="blk-voice-transcript"></div>
        </div>
    </div>

    <!-- Fallback Command Input (Works even without mic) -->
    <form class="blk-vd-input-form" onsubmit="event.preventDefault(); blkVoice.submitTyped();">
        <input type="text" id="blk-vd-text-input" placeholder="লিখেও নির্দেশ দিন (যেমন: কার্টে অ্যাড করো / সাইজ L)..." autocomplete="off">
        <button type="submit" aria-label="Send"><i class="las la-paper-plane"></i></button>
    </form>

    <!-- Context Quick Chips -->
    <div class="blk-vd-chips" id="blk-vd-chips">
        <button type="button" onclick="blkVoice.runCommand('প্রোডাক্টটা কার্টে অ্যাড করো')">কার্টে অ্যাড করো</button>
        <button type="button" onclick="blkVoice.runCommand('কিভাবে অর্ডার করবো')">কিভাবে অর্ডার করবো</button>
        <button type="button" onclick="blkVoice.runCommand('সাইজ L সিলেক্ট করো')">সাইজ L</button>
        <button type="button" onclick="blkVoice.runCommand('কোয়ান্টিটি ২ করো')">কোয়ান্টিটি ২</button>
        <button type="button" onclick="blkVoice.runCommand('কার্ট দেখাও')">কার্ট দেখাও</button>
        <button type="button" onclick="blkVoice.runCommand('চেকআউট')">চেকআউট</button>
    </div>
</aside>

<style>
    .blk-voice-fab {
        position: fixed;
        right: 20px;
        bottom: 88px;
        height: 48px;
        padding: 0 16px 0 13px;
        border-radius: 999px;
        border: 1px solid rgba(212, 168, 75, 0.65);
        background: #0a0a0a;
        color: #f0d084;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        z-index: 9992;
        box-shadow: 0 14px 34px rgba(0, 0, 0, 0.32);
        transition: transform 0.25s ease, background 0.25s ease, color 0.25s ease;
    }

    .blk-voice-fab svg {
        width: 19px;
        height: 19px;
        position: relative;
        z-index: 2;
    }

    .blk-voice-fab-label {
        font-family: var(--blk-mono, monospace);
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.14em;
        text-transform: uppercase;
    }

    .blk-voice-fab-ring {
        position: absolute;
        inset: -4px;
        border-radius: 999px;
        border: 1px solid rgba(212, 168, 75, 0.3);
        pointer-events: none;
    }

    .blk-voice-fab:hover {
        background: #b8860b;
        color: #fff;
        border-color: #b8860b;
        transform: translateY(-2px);
    }

    /* Non-blocking Floating Dock Panel so users can SEE highlighted Color/Size/Qty/Address live */
    .blk-voice-dock {
        position: fixed;
        right: 20px;
        bottom: 88px;
        width: min(390px, calc(100vw - 24px));
        max-height: calc(100vh - 110px);
        overflow-y: auto;
        background: linear-gradient(165deg, #0d0c0b 0%, #171513 100%);
        color: #f4f0e8;
        border: 1px solid rgba(212, 168, 75, 0.42);
        border-top: 3px solid #b8860b;
        box-shadow: 0 28px 75px rgba(0, 0, 0, 0.55);
        z-index: 10060;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transform: translateY(18px) scale(0.97);
        transition: opacity 0.26s ease, transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.26s ease;
    }

    .blk-voice-dock.is-open {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        transform: translateY(0) scale(1);
    }

    .blk-vd-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 13px 15px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.09);
        gap: 10px;
    }

    .blk-vd-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .blk-vd-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: #b8860b;
        flex-shrink: 0;
    }

    .blk-vd-dot.is-live {
        background: #52c41a;
        box-shadow: 0 0 0 5px rgba(82, 196, 26, 0.25);
    }

    .blk-vd-eyebrow {
        font-family: var(--blk-mono, monospace);
        font-size: 10px;
        letter-spacing: 0.2em;
        color: #d4a84b;
        font-weight: 600;
    }

    .blk-vd-sub {
        font-size: 11.5px;
        color: rgba(244, 240, 232, 0.65);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 230px;
    }

    .blk-vd-head-actions {
        display: flex;
        gap: 6px;
        flex-shrink: 0;
    }

    .blk-vd-icon-btn {
        width: 30px;
        height: 30px;
        border: 1px solid rgba(255, 255, 255, 0.16);
        background: transparent;
        color: #f4f0e8;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 15px;
        transition: background 0.2s ease, border-color 0.2s ease;
    }

    .blk-vd-icon-btn.is-on {
        border-color: rgba(212, 168, 75, 0.5);
        color: #f0d084;
    }

    .blk-vd-icon-btn:hover {
        background: #b8860b;
        border-color: #b8860b;
        color: #fff;
    }

    .blk-vd-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 15px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        gap: 8px;
    }

    .blk-voice-langs {
        display: inline-flex;
        border: 1px solid rgba(212, 168, 75, 0.4);
    }

    .blk-voice-lang {
        border: none;
        background: transparent;
        color: rgba(244, 240, 232, 0.7);
        font-size: 11.5px;
        font-weight: 600;
        padding: 5px 11px;
        cursor: pointer;
        transition: background 0.2s ease, color 0.2s ease;
    }

    .blk-voice-lang.is-active {
        background: #b8860b;
        color: #fff;
    }

    .blk-vd-guide-btn {
        border: 1px solid rgba(212, 168, 75, 0.55);
        background: rgba(184, 134, 11, 0.16);
        color: #f0d084;
        font-size: 11.5px;
        font-weight: 600;
        padding: 5px 11px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: background 0.2s ease, color 0.2s ease;
    }

    .blk-vd-guide-btn:hover {
        background: #b8860b;
        color: #fff;
    }

    .blk-vd-reply-box {
        margin: 12px 15px 10px;
        padding: 12px 13px;
        background: rgba(255, 255, 255, 0.05);
        border-left: 3px solid #d4a84b;
    }

    .blk-vd-step-badge {
        display: inline-block;
        font-family: var(--blk-mono, monospace);
        font-size: 9.5px;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: #0d0c0b;
        background: #f0d084;
        padding: 2px 8px;
        margin-bottom: 6px;
        font-weight: 700;
    }

    .blk-vd-reply-text {
        font-size: 13.5px;
        line-height: 1.65;
        color: #f7f3ea;
    }

    .blk-vd-step-nav {
        display: flex;
        justify-content: space-between;
        gap: 8px;
        margin-top: 10px;
    }

    .blk-vd-step-nav button {
        flex: 1;
        padding: 6px 10px;
        font-size: 11.5px;
        font-weight: 600;
        border: 1px solid rgba(255, 255, 255, 0.2);
        background: transparent;
        color: #f4f0e8;
        cursor: pointer;
    }

    .blk-vd-step-nav button.is-primary {
        background: #b8860b;
        border-color: #b8860b;
        color: #fff;
    }

    .blk-vd-mic-row {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 8px 15px 12px;
    }

    .blk-voice-mic {
        position: relative;
        width: 58px;
        height: 58px;
        border-radius: 50%;
        border: 1.5px solid #d4a84b;
        background: rgba(184, 134, 11, 0.16);
        color: #f0d084;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
        transition: background 0.22s ease, transform 0.2s ease;
    }

    .blk-voice-mic svg {
        width: 24px;
        height: 24px;
        position: relative;
        z-index: 2;
    }

    .blk-voice-mic.is-listening {
        background: #b8860b;
        color: #fff;
        box-shadow: 0 0 28px rgba(184, 134, 11, 0.65);
    }

    .blk-voice-pulse {
        position: absolute;
        inset: -6px;
        border-radius: 50%;
        border: 1px solid rgba(212, 168, 75, 0.6);
        opacity: 0;
        pointer-events: none;
    }

    .blk-voice-mic.is-listening .blk-voice-pulse-1 {
        animation: blk-v-pulse 1.5s ease-out infinite;
    }

    .blk-voice-mic.is-listening .blk-voice-pulse-2 {
        animation: blk-v-pulse 1.5s ease-out 0.75s infinite;
    }

    @keyframes blk-v-pulse {
        0% { transform: scale(0.95); opacity: 0.8; }
        100% { transform: scale(1.65); opacity: 0; }
    }

    .blk-vd-live-col {
        flex: 1;
        min-width: 0;
    }

    .blk-voice-wave {
        display: flex;
        align-items: center;
        gap: 4px;
        height: 18px;
        margin-bottom: 4px;
        opacity: 0.35;
    }

    .blk-voice-wave.is-active {
        opacity: 1;
    }

    .blk-voice-wave span {
        width: 3px;
        height: 5px;
        background: #d4a84b;
        border-radius: 2px;
    }

    .blk-voice-wave.is-active span {
        animation: blk-v-bar 0.75s ease-in-out infinite;
    }

    .blk-voice-wave.is-active span:nth-child(2) { animation-delay: 0.1s; }
    .blk-voice-wave.is-active span:nth-child(3) { animation-delay: 0.2s; }
    .blk-voice-wave.is-active span:nth-child(4) { animation-delay: 0.3s; }
    .blk-voice-wave.is-active span:nth-child(5) { animation-delay: 0.18s; }
    .blk-voice-wave.is-active span:nth-child(6) { animation-delay: 0.08s; }

    @keyframes blk-v-bar {
        0%, 100% { height: 5px; }
        50% { height: 18px; }
    }

    .blk-voice-transcript {
        font-size: 13px;
        color: #fff;
        min-height: 20px;
        word-break: break-word;
    }

    .blk-vd-input-form {
        display: flex;
        margin: 0 15px 10px;
        border: 1px solid rgba(255, 255, 255, 0.18);
        background: rgba(255, 255, 255, 0.05);
    }

    .blk-vd-input-form input {
        flex: 1;
        border: none;
        background: transparent;
        color: #fff;
        font-size: 12.5px;
        padding: 8px 10px;
        outline: none;
    }

    .blk-vd-input-form input::placeholder {
        color: rgba(244, 240, 232, 0.45);
    }

    .blk-vd-input-form button {
        border: none;
        background: #b8860b;
        color: #fff;
        width: 38px;
        cursor: pointer;
    }

    .blk-vd-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        padding: 0 15px 14px;
    }

    .blk-vd-chips button {
        border: 1px solid rgba(212, 168, 75, 0.3);
        background: rgba(255, 255, 255, 0.04);
        color: #e6cca0;
        font-size: 11px;
        padding: 4px 9px;
        cursor: pointer;
        transition: background 0.18s ease, color 0.18s ease;
    }

    .blk-vd-chips button:hover {
        background: #b8860b;
        border-color: #b8860b;
        color: #fff;
    }

    /* Live Spotlight Ring on Page Elements during Guided Order */
    .blk-voice-spotlight {
        outline: 3px solid #d4a84b !important;
        outline-offset: 4px;
        box-shadow: 0 0 0 8px rgba(212, 168, 75, 0.22) !important;
        transition: outline 0.25s ease, box-shadow 0.25s ease;
        position: relative;
        z-index: 5;
    }

    .blk-search-mic-btn {
        background: transparent !important;
        border: none !important;
        color: #d4a84b !important;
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
            right: 12px;
            bottom: 132px;
            height: 44px;
            padding: 0 13px 0 11px;
        }

        .blk-voice-dock {
            right: 12px;
            left: 12px;
            width: auto;
            bottom: 72px;
        }
    }
</style>

<script>
(function() {
    const SpeechRecognitionAPI = window.SpeechRecognition || window.webkitSpeechRecognition || null;
    const routes = {
        search: @json(route('search')),
        home: @json(route('home')),
        categories: @json(route('categories.all')),
        checkout: @json(route('checkout.single_page_checkout')),
        contact: @json(route('custom-pages.show_custom_page', 'contact-us'))
    };

    const state = {
        recognition: null,
        isListening: false,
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
            dock: document.getElementById('blk-voice-overlay'),
            micBtn: document.getElementById('blk-voice-mic-btn'),
            wave: document.getElementById('blk-voice-wave'),
            dot: document.getElementById('blk-vd-dot'),
            status: document.getElementById('blk-voice-status'),
            transcript: document.getElementById('blk-voice-transcript'),
            replyText: document.getElementById('blk-vd-reply-text'),
            stepBadge: document.getElementById('blk-vd-step-badge'),
            stepNav: document.getElementById('blk-vd-step-nav'),
            ttsBtn: document.getElementById('blk-vd-tts-btn'),
            input: document.getElementById('blk-vd-text-input'),
            guideLabel: document.getElementById('blk-vd-guide-label'),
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

    function speak(text) {
        if (!state.speakEnabled || !('speechSynthesis' in window) || !text) return;
        try {
            window.speechSynthesis.cancel();
            const utter = new SpeechSynthesisUtterance(text);
            utter.lang = state.lang;
            utter.rate = 0.98;
            const voices = window.speechSynthesis.getVoices() || [];
            const prefix = isBn() ? 'bn' : 'en';
            const match = voices.find(v => (v.lang || '').toLowerCase().startsWith(prefix));
            if (match) utter.voice = match;
            window.speechSynthesis.speak(utter);
        } catch (e) {}
    }

    function reply(bnMsg, enMsg, stepLabel) {
        const e = els();
        const msg = isBn() ? bnMsg : (enMsg || bnMsg);
        if (e.replyText) e.replyText.textContent = msg;
        if (e.stepBadge) {
            if (stepLabel) {
                e.stepBadge.style.display = 'inline-block';
                e.stepBadge.textContent = stepLabel;
            } else {
                e.stepBadge.style.display = 'none';
            }
        }
        speak(msg);
    }

    function setListeningUI(active, statusMsg) {
        const e = els();
        state.isListening = active;
        if (e.micBtn) e.micBtn.classList.toggle('is-listening', active);
        if (e.wave) e.wave.classList.toggle('is-active', active);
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
        if (e.prevTxt) e.prevTxt.textContent = isBn() ? 'আগের ধাপ' : 'Previous';
        if (e.nextTxt) e.nextTxt.textContent = isBn() ? 'পরের ধাপ' : 'Next Step';
        if (e.input) {
            e.input.placeholder = isBn()
                ? 'লিখেও নির্দেশ দিন (যেমন: কার্টে অ্যাড করো / সাইজ L)...'
                : 'Or type a command (e.g. add to cart, size L)...';
        }
        if (!state.isListening && e.status) {
            e.status.textContent = isBn()
                ? 'মাইকে ট্যাপ করে বাংলায় কথা বলুন'
                : 'Tap the mic and speak in English';
        }
    }

    // ===== NUMBER & VARIANT PARSERS (Bangla + Banglish + English) =====
    function parseNumber(text) {
        const bnDigits = { '০': '0', '১': '1', '২': '2', '৩': '3', '৪': '4', '৫': '5', '৬': '6', '৭': '7', '৮': '8', '৯': '9' };
        let normalized = text.replace(/[০-৯]/g, d => bnDigits[d]);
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

    // ===== STEP-BY-STEP GUIDED ORDER ENGINE =====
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
                    bn: 'ধাপ ১: প্রথমে আপনার পছন্দের কালার সিলেক্ট করুন। আপনি মুখেও বলতে পারেন — যেমন "কালার ব্ল্যাক সিলেক্ট করো"।',
                    en: 'Step 1: First select your preferred color, or say the color name like "select black color".'
                });
            }
            if (attrGroup) {
                steps.push({
                    el: attrGroup,
                    bn: 'ধাপ ' + (steps.length + 1) + ': এবার আপনার সঠিক সাইজ সিলেক্ট করুন (যেমন M, L, XL)। আপনি মুখেও বলতে পারেন — "সাইজ এল সিলেক্ট করো"।',
                    en: 'Step ' + (steps.length + 1) + ': Choose your size (M, L, XL), or say "select size L".'
                });
            }
            if (qtyGroup) {
                steps.push({
                    el: qtyGroup,
                    bn: 'ধাপ ' + (steps.length + 1) + ': কয়টি প্রোডাক্ট অর্ডার করবেন তা সিলেক্ট করুন। মুখে বলতে পারেন — "কোয়ান্টিটি ২ করো"।',
                    en: 'Step ' + (steps.length + 1) + ': Choose how many pieces you want, or say "quantity 2".'
                });
            }
            steps.push({
                el: addBtn || orderForm,
                bn: 'ধাপ ' + (steps.length + 1) + ': সব ঠিক থাকলে "প্রোডাক্টটা কার্টে অ্যাড করো" বলুন অথবা সরাসরি "অর্ডার করো" বললে আমি চেকআউট পেজে নিয়ে যাবো!',
                en: 'Step ' + (steps.length + 1) + ': Say "add to cart" to put it in your bag, or say "buy now" to jump straight to checkout!'
            });
            steps.push({
                el: addBtn || orderForm,
                bn: 'শেষ ধাপ: চেকআউট পেজে গিয়ে আপনার নাম, মোবাইল নম্বর এবং ডেলিভারি ঠিকানা দিয়ে অর্ডার কনফার্ম করুন। ক্যাশ অন ডেলিভারি সুবিধা আছে!',
                en: 'Final Step: On checkout, enter your name, phone number, and delivery address to confirm your order. Cash on Delivery is available!'
            });
        } else if (checkoutName) {
            const phoneEl = document.querySelector('input[name="phone"]#phone');
            const addrEl = document.querySelector('textarea[name="address"]#address');
            steps.push({
                el: checkoutName,
                bn: 'ধাপ ১: আপনার পূর্ণ নাম লিখুন, অথবা মুখে বলুন — "আমার নাম করিম"।',
                en: 'Step 1: Enter your full name, or say "my name is Karim".'
            });
            if (phoneEl) {
                steps.push({
                    el: phoneEl,
                    bn: 'ধাপ ২: আপনার সচল মোবাইল নম্বর দিন, অথবা বলুন — "ফোন 017..."।',
                    en: 'Step 2: Enter your active mobile number, or say "phone 017...".'
                });
            }
            if (addrEl) {
                steps.push({
                    el: addrEl,
                    bn: 'ধাপ ৩: আপনার সম্পূর্ণ ডেলিভারি ঠিকানা লিখুন, অথবা বলুন — "ঠিকানা ধানমন্ডি, ঢাকা"। এরপর নিচে Confirm Order বাটনে ক্লিক করুন।',
                    en: 'Step 3: Enter your full delivery address, or say "address Dhanmondi Dhaka", then click Confirm Order.'
                });
            }
        } else {
            steps.push({
                el: null,
                bn: 'অর্ডার করার নিয়ম: ১) পছন্দের প্রোডাক্টের নাম বলুন (যেমন "ব্ল্যাক হুডি") ২) প্রোডাক্ট পেজে কালার, সাইজ ও কোয়ান্টিটি সিলেক্ট করুন ৩) "কার্টে অ্যাড করো" বা "অর্ডার করো" বলুন ৪) চেকআউটে ঠিকানা দিয়ে অর্ডার কনফার্ম করুন!',
                en: 'How to order: 1) Say a product name (like "Black Hoodie") 2) Select Color, Size & Quantity 3) Say "Add to cart" or "Buy now" 4) Fill your delivery address on checkout!'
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
        const badge = (isBn() ? 'গাইড ধাপ ' : 'GUIDE STEP ') + (state.guideIndex + 1) + '/' + state.guideSteps.length;
        reply(step.bn, step.en, badge);
        if (e.stepNav) {
            e.stepNav.style.display = state.guideSteps.length > 1 ? 'flex' : 'none';
        }
    }

    // ===== SMART BILINGUAL INTENT & ACTION HANDLER =====
    function handleCommand(rawText) {
        const text = (rawText || '').trim();
        if (!text) return;

        const e = els();
        if (e.transcript) e.transcript.textContent = '“' + text + '”';
        if (e.stepNav) e.stepNav.style.display = 'none';

        const lower = text.toLowerCase();

        // 1. Step-by-step Order Guide Request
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

        // 2. Add to Cart (Bangla + Banglish + English!)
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
                    'প্রোডাক্টটি আপনার কার্টে যোগ করা হয়েছে! অর্ডার কনফার্ম করতে বলুন "চেকআউট" অথবা ডানপাশের কার্ট থেকে Proceed to Checkout-এ ক্লিক করুন।',
                    'Product added to your cart! Say "checkout" or click Proceed to Checkout in your cart drawer.'
                );
            } else if (bundleForm) {
                const btn = document.querySelector('.bundle-action-trigger[data-action="add_to_cart"]');
                if (btn) btn.click();
                reply('বান্ডেলটি কার্টে যোগ করা হচ্ছে!', 'Adding this bundle to your cart!');
            } else {
                reply(
                    'এই পেজে কোনো নির্দিষ্ট প্রোডাক্ট ওপেন নেই। আগে পছন্দের প্রোডাক্টের নাম বলুন (যেমন "ব্ল্যাক হুডি"), তারপর বলুন "কার্টে অ্যাড করো"।',
                    'No product is selected on this page. First say a product name like "Black Hoodie", then say "add to cart".'
                );
            }
            return;
        }

        // 3. Buy Now / Direct Order
        if (
            /\b(buy now|order now|order koro|ekhon order|confirm order|place order)\b/.test(lower) ||
            text.includes('এখন অর্ডার') || text.includes('অর্ডার করো') || text.includes('অর্ডার করতে চাই') || text.includes('কিনতে চাই')
        ) {
            const form = document.getElementById('option-choice-form');
            if (form && typeof buyNow === 'function') {
                reply(
                    'আপনার অর্ডারটি নিয়ে সরাসরি চেকআউট পেজে যাচ্ছি — সেখানে নাম, ফোন ও ঠিকানা দিয়ে কনফার্ম করুন।',
                    'Taking your selection straight to checkout — enter your name, phone, and address there.'
                );
                setTimeout(function() { buyNow(); }, 700);
                return;
            }
            reply('চেকআউট পেজে যাচ্ছি...', 'Going to checkout...');
            setTimeout(function() { window.location.href = routes.checkout; }, 500);
            return;
        }

        // 4. Select Size (Bangla + Banglish + English)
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
                        'সাইজ ' + picked + ' সিলেক্ট করা হয়েছে! এবার কোয়ান্টিটি বলুন অথবা বলুন "প্রোডাক্টটা কার্টে অ্যাড করো"।',
                        'Size ' + picked + ' selected! Now say quantity or say "add to cart".'
                    );
                    return;
                }
            }
            const attrGroup = document.querySelector('#option-choice-form input[name^="attribute_id_"]')?.closest('.blk-lp-variant-group, .row');
            if (attrGroup) {
                highlightElement(attrGroup);
                reply('কোন সাইজ নিতে চান বলুন — যেমন "সাইজ M", "সাইজ L", অথবা "সাইজ XL"।', 'Please say which size you want — like "size M", "size L", or "size XL".');
                return;
            }
        }

        // 5. Select Color (Bangla + Banglish + English)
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
                    'কালার ' + picked + ' সিলেক্ট করা হয়েছে! এবার সাইজ বা কোয়ান্টিটি বলুন, অথবা বলুন "কার্টে অ্যাড করো"।',
                    'Color ' + picked + ' selected! Now pick size or say "add to cart".'
                );
                return;
            }
            const colorGroup = document.querySelector('#option-choice-form input[name="color"]')?.closest('.blk-lp-variant-group, .row');
            if (colorGroup) {
                highlightElement(colorGroup);
                reply('হাইলাইট করা অংশ থেকে পছন্দের কালার সিলেক্ট করুন।', 'Select your preferred color from the highlighted swatches.');
                return;
            } else {
                reply('এই প্রোডাক্টে আলাদা কালার অপশন নেই — সরাসরি সাইজ ও কোয়ান্টিটি সিলেক্ট করে "কার্টে অ্যাড করো" বলুন।', 'This product comes in one signature colorway — pick your size and say "add to cart".');
                return;
            }
        }

        // 6. Set Quantity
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
                    'কোয়ান্টিটি ' + finalQty + ' সেট করা হয়েছে! এবার বলুন "প্রোডাক্টটা কার্টে অ্যাড করো" অথবা "অর্ডার করো"।',
                    'Quantity set to ' + finalQty + '! Now say "add to cart" or "buy now".'
                );
                return;
            }
        }

        // 7. Voice Checkout Form Fill (Name / Phone / Address)
        const nameInput = document.querySelector('input[name="name"]#name');
        const phoneInput = document.querySelector('input[name="phone"]#phone');
        const addrInput = document.querySelector('textarea[name="address"]#address');

        if (nameInput && (text.includes('আমার নাম') || /\b(my name is|name is)\b/.test(lower))) {
            const val = text.replace(/^(আমার নাম|my name is|name is)\s*/i, '').trim();
            if (val) {
                nameInput.value = val;
                highlightElement(nameInput);
                reply('নাম "' + val + '" লেখা হয়েছে। এবার বলুন আপনার ফোন নম্বর — যেমন "ফোন 017..."।', 'Name set to "' + val + '". Now say your phone number.');
                return;
            }
        }
        if (phoneInput && (text.includes('ফোন') || text.includes('নম্বর') || /\b(phone|number|mobile)\b/.test(lower))) {
            const bnDigits = { '০': '0', '১': '1', '২': '2', '৩': '3', '৪': '4', '৫': '5', '৬': '6', '৭': '7', '৮': '8', '৯': '9' };
            const digits = text.replace(/[০-৯]/g, d => bnDigits[d]).replace(/[^\d+]/g, '');
            if (digits.length >= 6) {
                phoneInput.value = digits;
                highlightElement(phoneInput);
                reply('ফোন নম্বর ' + digits + ' লেখা হয়েছে। এবার আপনার ঠিকানা বলুন — যেমন "ঠিকানা ধানমন্ডি, ঢাকা"।', 'Phone set to ' + digits + '. Now say your delivery address.');
                return;
            }
        }
        if (addrInput && (text.includes('ঠিকানা') || /\b(address|delivery address)\b/.test(lower))) {
            const val = text.replace(/^(আমার ঠিকানা|ঠিকানা|delivery address|address)\s*/i, '').trim();
            if (val) {
                addrInput.value = val;
                highlightElement(addrInput);
                reply('ঠিকানা "' + val + '" পূরণ করা হয়েছে! এখন নিচে Confirm Order বাটনে ক্লিক করে অর্ডার সম্পন্ন করুন।', 'Address filled! Click Confirm Order below to complete.');
                return;
            }
        }

        // 8. Open / Close Cart Sidenav
        if (/\b(open|show|view|my)\s+(cart|bag)\b/.test(lower) || lower === 'cart' || text.includes('কার্ট খোল') || text.includes('কার্ট দেখা') || text.includes('ব্যাগ দেখা')) {
            if (typeof openCartDrawer === 'function') openCartDrawer();
            reply('আপনার কার্ট ওপেন করা হয়েছে! অর্ডার করতে "চেকআউট" বলুন।', 'Your cart is open! Say "checkout" to place your order.');
            return;
        }
        if (/\bclose\s+(cart|bag)\b/.test(lower) || text.includes('কার্ট বন্ধ')) {
            if (typeof closeCartDrawer === 'function') closeCartDrawer();
            reply('কার্ট বন্ধ করা হয়েছে।', 'Cart closed.');
            return;
        }

        // 9. Checkout / Home / Categories / Contact
        if (/\b(checkout|check out)\b/.test(lower) || text.includes('চেকআউট')) {
            reply('চেকআউট পেজে নিয়ে যাচ্ছি...', 'Going to checkout...');
            setTimeout(function() { window.location.href = routes.checkout; }, 550);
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

        // 10. Default: Smart Product Search
        const cleaned = text
            .replace(/^(search for|search|find me|find|show me|show|i want|খুঁজো|খোঁজো|দেখাও)\s+/i, '')
            .replace(/[?.!।]+$/, '')
            .trim();
        const query = cleaned || text;
        reply('“' + query + '” খুঁজে দেখাচ্ছি...', 'Searching for “' + query + '”...');
        setTimeout(function() {
            window.location.href = routes.search + '?keyword=' + encodeURIComponent(query);
        }, 650);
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
            setListeningUI(false, isBn() ? 'এই ব্রাউজারে মাইক সাপোর্ট নেই (Chrome ব্যবহার করুন)' : 'Speech API unsupported (use Chrome/Edge)');
            reply(
                'আপনার ব্রাউজারে সরাসরি মাইক রিকগনিশন সাপোর্ট নেই — তবে নিচের বক্সে লিখে বা কুইক বাটনে ট্যাপ করে পুরো অর্ডার গাইড ও কন্ট্রোল ব্যবহার করতে পারবেন!',
                'Browser speech recognition is unavailable — you can still type commands or tap the Order Guide & quick buttons below!'
            );
            return;
        }

        stopListening();

        // Cancel TTS before listening so mic does not hear its own voice
        if ('speechSynthesis' in window) {
            try { window.speechSynthesis.cancel(); } catch (err) {}
        }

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
                    let bnErr = 'ভয়েস শোনা যায়নি — আবার মাইকে ট্যাপ করে বলুন।';
                    let enErr = 'Could not hear clearly — tap mic and try again.';
                    if (event.error === 'not-allowed' || event.error === 'service-not-allowed') {
                        bnErr = 'মাইক্রোফোন পারমিশন ব্লক করা আছে। ব্রাউজারের অ্যাড্রেস বারের লক আইকন থেকে Microphone Allow করে আবার ট্যাপ করুন।';
                        enErr = 'Microphone permission denied. Please allow Microphone access in your browser address bar and retry.';
                    } else if (event.error === 'audio-capture') {
                        bnErr = 'কোনো মাইক্রোফোন পাওয়া যায়নি। নিচের বক্সে লিখেও কমান্ড দিতে পারবেন।';
                        enErr = 'No microphone detected. You can also type commands below.';
                    } else if (event.error === 'network') {
                        bnErr = 'ভয়েস সার্ভারে নেটওয়ার্ক সমস্যা হয়েছে। ইন্টারনেট চেক করুন বা নিচে লিখে নির্দেশ দিন।';
                        enErr = 'Speech service network error. Check internet or type below.';
                    }
                    setListeningUI(false, isBn() ? 'আবার চেষ্টা করুন' : 'Tap mic to retry');
                    if (e.replyText) e.replyText.textContent = isBn() ? bnErr : enErr;
                };

                rec.onend = function() {
                    setListeningUI(false, isBn() ? 'মাইকে ট্যাপ করে বলুন' : 'Tap mic to speak');
                    if (finalTranscript.trim()) {
                        handleCommand(finalTranscript.trim());
                    }
                };

                state.recognition = rec;
                rec.start();
            } catch (err) {
                setListeningUI(false, isBn() ? 'মাইকে আবার ট্যাপ করুন' : 'Tap mic to start');
            }
        }, 120);
    }

    window.blkVoice = {
        open: function() {
            const e = els();
            if (!e.dock) return;
            const searchModal = document.getElementById('searchModal');
            if (searchModal && searchModal.style.display === 'block') searchModal.style.display = 'none';
            syncUI();
            e.dock.classList.add('is-open');
            e.dock.setAttribute('aria-hidden', 'false');
        },
        togglePanel: function() {
            const e = els();
            if (e.dock && e.dock.classList.contains('is-open')) {
                this.close();
            } else {
                this.open();
            }
        },
        openAndListen: function() {
            this.open();
            startListening();
        },
        close: function() {
            stopListening();
            clearSpotlight();
            if ('speechSynthesis' in window) {
                try { window.speechSynthesis.cancel(); } catch (err) {}
            }
            const e = els();
            if (!e.dock) return;
            e.dock.classList.remove('is-open');
            e.dock.setAttribute('aria-hidden', 'true');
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
                'বাংলা ভয়েস মোড চালু হয়েছে! এখন বাংলায় বলুন — যেমন "প্রোডাক্টটা কার্টে অ্যাড করো", "সাইজ এল", অথবা "কিভাবে অর্ডার করবো"।',
                'English voice mode active! Say "add to cart", "select size L", "quantity 2", or "guide me".'
            );
            if (wasListening) {
                setTimeout(startListening, 350);
            }
        },
        toggleSpeak: function() {
            state.speakEnabled = !state.speakEnabled;
            localStorage.setItem('blk_voice_tts', state.speakEnabled ? '1' : '0');
            if (!state.speakEnabled && 'speechSynthesis' in window) {
                try { window.speechSynthesis.cancel(); } catch (e) {}
            }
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
                    'অর্ডার গাইড সম্পন্ন হয়েছে! এখন "প্রোডাক্টটা কার্টে অ্যাড করো" অথবা "অর্ডার করো" বললেই হয়ে যাবে।',
                    'Order guide complete! Say "add to cart" or "buy now" whenever you are ready.'
                );
            }
        },
        prevGuideStep: function() {
            if (state.guideIndex > 0) {
                showGuideStep(state.guideIndex - 1);
            }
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
            if (e.dock && e.dock.classList.contains('is-open')) window.blkVoice.close();
        }
    });
})();
</script>
