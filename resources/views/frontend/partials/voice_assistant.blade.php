{{-- Global Voice Recognition Assistant (Web Speech API: Product Voice Search + Smart Store Commands) --}}
<button type="button"
        id="blk-voice-fab"
        class="blk-voice-fab"
        onclick="blkVoice.openAndListen()"
        aria-label="{{ translate('Voice Search & Commands') }}"
        title="{{ translate('Voice Search (EN / বাংলা)') }}">
    <span class="blk-voice-fab-ring"></span>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/>
        <path d="M19 10v2a7 7 0 0 1-14 0v-2"/>
        <line x1="12" y1="19" x2="12" y2="22"/>
        <line x1="8" y1="22" x2="16" y2="22"/>
    </svg>
</button>

<div id="blk-voice-overlay" class="blk-voice-overlay" role="dialog" aria-modal="true" aria-label="{{ translate('Voice Assistant') }}" aria-hidden="true">
    <div class="blk-voice-backdrop" onclick="blkVoice.close()"></div>
    <div class="blk-voice-card">
        <button type="button" class="blk-voice-close" onclick="blkVoice.close()" aria-label="{{ translate('Close') }}">&times;</button>

        <div class="blk-voice-top">
            <span class="blk-voice-eyebrow">{{ translate('Blackin Voice') }}</span>
            <div class="blk-voice-langs" role="group" aria-label="{{ translate('Voice Language') }}">
                <button type="button" class="blk-voice-lang is-active" data-lang="en-US" onclick="blkVoice.setLang('en-US')">EN</button>
                <button type="button" class="blk-voice-lang" data-lang="bn-BD" onclick="blkVoice.setLang('bn-BD')">বাংলা</button>
            </div>
        </div>

        <div class="blk-voice-stage">
            <button type="button" id="blk-voice-mic-btn" class="blk-voice-mic" onclick="blkVoice.toggleListen()" aria-label="{{ translate('Toggle Microphone') }}">
                <span class="blk-voice-pulse blk-voice-pulse-1"></span>
                <span class="blk-voice-pulse blk-voice-pulse-2"></span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/>
                    <path d="M19 10v2a7 7 0 0 1-14 0v-2"/>
                    <line x1="12" y1="19" x2="12" y2="22"/>
                    <line x1="8" y1="22" x2="16" y2="22"/>
                </svg>
            </button>

            <div class="blk-voice-wave" id="blk-voice-wave" aria-hidden="true">
                <span></span><span></span><span></span><span></span><span></span><span></span><span></span>
            </div>

            <div id="blk-voice-status" class="blk-voice-status">{{ translate('Tap the mic & speak...') }}</div>
            <div id="blk-voice-transcript" class="blk-voice-transcript"></div>
        </div>

        <div class="blk-voice-hints">
            <span class="blk-voice-hints-label">{{ translate('Try saying') }}</span>
            <div class="blk-voice-chips">
                <button type="button" onclick="blkVoice.runCommand('Black Hoodie')">“Black Hoodie”</button>
                <button type="button" onclick="blkVoice.runCommand('Solid Regular Fit Tee')">“Solid Regular Fit Tee”</button>
                <button type="button" onclick="blkVoice.runCommand('Open Cart')">“Open Cart”</button>
                <button type="button" onclick="blkVoice.runCommand('Checkout')">“Checkout”</button>
            </div>
        </div>
    </div>
</div>

<style>
    .blk-voice-fab {
        position: fixed;
        right: 22px;
        bottom: 92px;
        width: 52px;
        height: 52px;
        border-radius: 50%;
        border: 1px solid rgba(201, 168, 106, 0.55);
        background: #0a0a0a;
        color: #d4a84b;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 9990;
        box-shadow: 0 14px 34px rgba(0, 0, 0, 0.28);
        transition: transform 0.25s ease, background 0.25s ease, color 0.25s ease, border-color 0.25s ease;
    }

    .blk-voice-fab svg {
        width: 21px;
        height: 21px;
        position: relative;
        z-index: 2;
    }

    .blk-voice-fab-ring {
        position: absolute;
        inset: -5px;
        border-radius: 50%;
        border: 1px solid rgba(201, 168, 106, 0.3);
        pointer-events: none;
        transition: transform 0.3s ease, opacity 0.3s ease;
    }

    .blk-voice-fab:hover {
        background: #b8860b;
        color: #fff;
        border-color: #b8860b;
        transform: translateY(-3px) scale(1.04);
    }

    .blk-voice-fab:hover .blk-voice-fab-ring {
        transform: scale(1.18);
        opacity: 0.8;
    }

    .blk-voice-overlay {
        position: fixed;
        inset: 0;
        z-index: 10060;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 0.28s ease, visibility 0.28s ease;
    }

    .blk-voice-overlay.is-open {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    .blk-voice-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(8, 8, 8, 0.72);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
    }

    .blk-voice-card {
        position: relative;
        z-index: 2;
        width: min(460px, 100%);
        background: linear-gradient(165deg, #0d0d0d 0%, #161513 100%);
        color: #f4f0e8;
        border: 1px solid rgba(201, 168, 106, 0.35);
        border-top: 3px solid #b8860b;
        padding: 1.75rem 1.75rem 1.5rem;
        box-shadow: 0 32px 80px rgba(0, 0, 0, 0.55);
        transform: translateY(16px) scale(0.97);
        transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .blk-voice-overlay.is-open .blk-voice-card {
        transform: translateY(0) scale(1);
    }

    .blk-voice-close {
        position: absolute;
        top: 12px;
        right: 12px;
        width: 34px;
        height: 34px;
        border: 1px solid rgba(255, 255, 255, 0.16);
        background: transparent;
        color: #f4f0e8;
        font-size: 22px;
        line-height: 1;
        cursor: pointer;
        transition: background 0.2s ease, border-color 0.2s ease;
    }

    .blk-voice-close:hover {
        background: #b8860b;
        border-color: #b8860b;
    }

    .blk-voice-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-right: 42px;
        margin-bottom: 1.5rem;
    }

    .blk-voice-eyebrow {
        font-family: var(--blk-mono, monospace);
        font-size: 10.5px;
        letter-spacing: 0.24em;
        text-transform: uppercase;
        color: #c9a86a;
    }

    .blk-voice-langs {
        display: inline-flex;
        border: 1px solid rgba(201, 168, 106, 0.35);
    }

    .blk-voice-lang {
        border: none;
        background: transparent;
        color: rgba(244, 240, 232, 0.65);
        font-size: 11px;
        font-weight: 600;
        padding: 4px 10px;
        cursor: pointer;
        transition: background 0.2s ease, color 0.2s ease;
    }

    .blk-voice-lang.is-active {
        background: #b8860b;
        color: #fff;
    }

    .blk-voice-stage {
        text-align: center;
        padding: 1rem 0 1.35rem;
    }

    .blk-voice-mic {
        position: relative;
        width: 82px;
        height: 82px;
        border-radius: 50%;
        border: 1.5px solid #c9a86a;
        background: rgba(184, 134, 11, 0.14);
        color: #e6cca0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        margin-bottom: 1.25rem;
        transition: background 0.25s ease, transform 0.2s ease;
    }

    .blk-voice-mic svg {
        width: 30px;
        height: 30px;
        position: relative;
        z-index: 2;
    }

    .blk-voice-mic.is-listening {
        background: #b8860b;
        color: #fff;
        box-shadow: 0 0 36px rgba(184, 134, 11, 0.55);
    }

    .blk-voice-pulse {
        position: absolute;
        inset: -8px;
        border-radius: 50%;
        border: 1px solid rgba(201, 168, 106, 0.55);
        opacity: 0;
        pointer-events: none;
    }

    .blk-voice-mic.is-listening .blk-voice-pulse-1 {
        animation: blk-v-pulse 1.6s ease-out infinite;
    }

    .blk-voice-mic.is-listening .blk-voice-pulse-2 {
        animation: blk-v-pulse 1.6s ease-out 0.8s infinite;
    }

    @keyframes blk-v-pulse {
        0% { transform: scale(0.95); opacity: 0.75; }
        100% { transform: scale(1.75); opacity: 0; }
    }

    .blk-voice-wave {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        height: 22px;
        margin-bottom: 0.9rem;
        opacity: 0.35;
        transition: opacity 0.2s ease;
    }

    .blk-voice-wave.is-active {
        opacity: 1;
    }

    .blk-voice-wave span {
        width: 3px;
        height: 6px;
        background: #c9a86a;
        border-radius: 2px;
    }

    .blk-voice-wave.is-active span {
        animation: blk-v-bar 0.85s ease-in-out infinite;
    }

    .blk-voice-wave.is-active span:nth-child(2) { animation-delay: 0.1s; }
    .blk-voice-wave.is-active span:nth-child(3) { animation-delay: 0.22s; }
    .blk-voice-wave.is-active span:nth-child(4) { animation-delay: 0.34s; }
    .blk-voice-wave.is-active span:nth-child(5) { animation-delay: 0.2s; }
    .blk-voice-wave.is-active span:nth-child(6) { animation-delay: 0.12s; }
    .blk-voice-wave.is-active span:nth-child(7) { animation-delay: 0.28s; }

    @keyframes blk-v-bar {
        0%, 100% { height: 6px; }
        50% { height: 22px; }
    }

    .blk-voice-status {
        font-size: 13px;
        color: rgba(244, 240, 232, 0.65);
        letter-spacing: 0.04em;
        margin-bottom: 0.45rem;
    }

    .blk-voice-transcript {
        min-height: 30px;
        font-family: var(--blk-serif, Georgia, serif);
        font-size: 24px;
        font-weight: 500;
        color: #fff;
        line-height: 1.25;
    }

    .blk-voice-hints {
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        padding-top: 1rem;
        text-align: center;
    }

    .blk-voice-hints-label {
        display: block;
        font-family: var(--blk-mono, monospace);
        font-size: 9.5px;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: rgba(244, 240, 232, 0.45);
        margin-bottom: 0.65rem;
    }

    .blk-voice-chips {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 6px;
    }

    .blk-voice-chips button {
        border: 1px solid rgba(201, 168, 106, 0.3);
        background: rgba(255, 255, 255, 0.04);
        color: #e6cca0;
        font-size: 11.5px;
        padding: 5px 11px;
        cursor: pointer;
        transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease;
    }

    .blk-voice-chips button:hover {
        background: #b8860b;
        border-color: #b8860b;
        color: #fff;
    }

    /* Search Modal inline Mic button */
    .blk-search-mic-btn {
        background: transparent !important;
        border: none !important;
        color: #d4a84b !important;
        padding: 0 12px !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: color 0.2s ease, transform 0.2s ease;
    }

    .blk-search-mic-btn:hover {
        color: #fff !important;
        transform: scale(1.1);
    }

    @media (max-width: 767.98px) {
        .blk-voice-fab {
            right: 16px;
            bottom: 132px;
            width: 46px;
            height: 46px;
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
            lang: localStorage.getItem('blk_voice_lang') || 'en-US'
        };

        function getEls() {
            return {
                overlay: document.getElementById('blk-voice-overlay'),
                micBtn: document.getElementById('blk-voice-mic-btn'),
                wave: document.getElementById('blk-voice-wave'),
                status: document.getElementById('blk-voice-status'),
                transcript: document.getElementById('blk-voice-transcript')
            };
        }

        function setListeningUI(active, statusText) {
            const els = getEls();
            if (!els.micBtn) return;
            state.isListening = active;
            els.micBtn.classList.toggle('is-listening', active);
            if (els.wave) els.wave.classList.toggle('is-active', active);
            if (statusText && els.status) els.status.textContent = statusText;
        }

        function syncLangButtons() {
            document.querySelectorAll('.blk-voice-lang').forEach(function(btn) {
                btn.classList.toggle('is-active', btn.getAttribute('data-lang') === state.lang);
            });
        }

        function handleCommand(rawText) {
            const text = (rawText || '').trim();
            if (!text) return;

            const els = getEls();
            if (els.transcript) els.transcript.textContent = '“' + text + '”';

            const lower = text.toLowerCase();

            // 1. Open Cart Sidenav
            if (/\b(open|show|view|my)\s+(cart|bag)\b/.test(lower) || lower === 'cart' || text.includes('কার্ট খোল') || text.includes('কার্ট দেখা')) {
                if (els.status) els.status.textContent = '{{ translate('Opening your cart...') }}';
                setTimeout(function() {
                    window.blkVoice.close();
                    if (typeof openCartDrawer === 'function') openCartDrawer();
                }, 420);
                return;
            }

            // 2. Close Cart Sidenav
            if (/\bclose\s+(cart|bag)\b/.test(lower) || text.includes('কার্ট বন্ধ')) {
                window.blkVoice.close();
                if (typeof closeCartDrawer === 'function') closeCartDrawer();
                return;
            }

            // 3. Order Now / Checkout
            if (/\b(order now|select fit)\b/.test(lower) && document.getElementById('lp-order-box')) {
                if (els.status) els.status.textContent = '{{ translate('Jumping to order box...') }}';
                setTimeout(function() {
                    window.blkVoice.close();
                    document.getElementById('lp-order-box').scrollIntoView({ behavior: 'smooth', block: 'start' });
                }, 400);
                return;
            }

            if (/\b(checkout|check out|place order|buy now)\b/.test(lower) || text.includes('চেকআউট') || text.includes('অর্ডার')) {
                if (els.status) els.status.textContent = '{{ translate('Going to checkout...') }}';
                setTimeout(function() { window.location.href = routes.checkout; }, 450);
                return;
            }

            // 4. Direct Navigation
            if (/\b(go home|home page|homepage)\b/.test(lower) || lower === 'home' || text.includes('হোম')) {
                window.location.href = routes.home;
                return;
            }

            if (/\b(categories|all categories|show categories)\b/.test(lower) || text.includes('ক্যাটাগরি')) {
                window.location.href = routes.categories;
                return;
            }

            if (/\b(contact|contact us|support)\b/.test(lower) || text.includes('যোগাযোগ')) {
                window.location.href = routes.contact;
                return;
            }

            if (/\bscroll down\b/.test(lower)) {
                window.blkVoice.close();
                window.scrollBy({ top: window.innerHeight * 0.75, behavior: 'smooth' });
                return;
            }

            if (/\b(scroll up|go to top|back to top)\b/.test(lower)) {
                window.blkVoice.close();
                window.scrollTo({ top: 0, behavior: 'smooth' });
                return;
            }

            // 5. Smart Product Search (strip filler words)
            const cleaned = text
                .replace(/^(search for|search|find me|find|show me|show|i want|looking for)\s+/i, '')
                .replace(/[?.!]+$/, '')
                .trim();

            const query = cleaned || text;
            if (els.status) els.status.textContent = '{{ translate('Searching for') }} “' + query + '”...';

            // Populate search modal input too if present
            const searchInput = document.querySelector('#searchModal input[name="keyword"]');
            if (searchInput) searchInput.value = query;

            setTimeout(function() {
                window.location.href = routes.search + '?keyword=' + encodeURIComponent(query);
            }, 520);
        }

        function stopListening() {
            if (state.recognition) {
                try { state.recognition.stop(); } catch (e) {}
            }
            setListeningUI(false);
        }

        function startListening() {
            const els = getEls();
            if (!SpeechRecognitionAPI) {
                setListeningUI(false, '{{ translate('Voice recognition is not supported in this browser. Try Chrome or Edge, or tap a quick command below.') }}');
                return;
            }

            stopListening();

            const rec = new SpeechRecognitionAPI();
            rec.lang = state.lang;
            rec.interimResults = true;
            rec.continuous = false;
            rec.maxAlternatives = 1;

            let finalTranscript = '';

            rec.onstart = function() {
                if (els.transcript) els.transcript.textContent = '';
                setListeningUI(true, state.lang === 'bn-BD' ? 'শুনছি... কথা বলুন' : '{{ translate('Listening... speak now') }}');
            };

            rec.onresult = function(event) {
                let interim = '';
                for (let i = event.resultIndex; i < event.results.length; i++) {
                    const part = event.results[i][0].transcript;
                    if (event.results[i].isFinal) {
                        finalTranscript += part;
                    } else {
                        interim += part;
                    }
                }
                const preview = (finalTranscript || interim).trim();
                if (els.transcript && preview) {
                    els.transcript.textContent = '“' + preview + '”';
                }
            };

            rec.onerror = function(event) {
                let msg = '{{ translate('Could not hear clearly. Tap mic to retry.') }}';
                if (event.error === 'not-allowed' || event.error === 'service-not-allowed') {
                    msg = '{{ translate('Microphone permission denied. Please allow mic access in browser settings.') }}';
                } else if (event.error === 'no-speech') {
                    msg = '{{ translate('No speech detected. Tap mic and try again.') }}';
                }
                setListeningUI(false, msg);
            };

            rec.onend = function() {
                setListeningUI(false);
                if (finalTranscript.trim()) {
                    handleCommand(finalTranscript.trim());
                }
            };

            state.recognition = rec;
            try {
                rec.start();
            } catch (e) {
                setListeningUI(false, '{{ translate('Tap the mic button to start listening.') }}');
            }
        }

        window.blkVoice = {
            open: function() {
                const els = getEls();
                if (!els.overlay) return;
                // Close header search modal if open
                const searchModal = document.getElementById('searchModal');
                if (searchModal && searchModal.style.display === 'block') {
                    searchModal.style.display = 'none';
                }
                syncLangButtons();
                els.overlay.classList.add('is-open');
                els.overlay.setAttribute('aria-hidden', 'false');
            },
            openAndListen: function() {
                this.open();
                startListening();
            },
            close: function() {
                stopListening();
                const els = getEls();
                if (!els.overlay) return;
                els.overlay.classList.remove('is-open');
                els.overlay.setAttribute('aria-hidden', 'true');
            },
            toggleListen: function() {
                if (state.isListening) {
                    stopListening();
                    const els = getEls();
                    if (els.status) els.status.textContent = '{{ translate('Tap the mic & speak...') }}';
                } else {
                    startListening();
                }
            },
            setLang: function(langCode) {
                state.lang = langCode;
                localStorage.setItem('blk_voice_lang', langCode);
                syncLangButtons();
                if (state.isListening) {
                    startListening();
                }
            },
            runCommand: function(text) {
                stopListening();
                handleCommand(text);
            }
        };

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const els = getEls();
                if (els.overlay && els.overlay.classList.contains('is-open')) {
                    window.blkVoice.close();
                }
            }
        });
    })();
</script>
