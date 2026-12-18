    function variantRadios(selector) {
        return Array.from(document.querySelectorAll(selector));
    }

    function optionLabel(radio) {
        const label = radio.closest('label');
        return (label && (label.getAttribute('title') || label.getAttribute('data-title') || label.textContent) || radio.value || '').trim();
    }

    function orderButton() {
        return document.querySelector('#checkout-form button[onclick*="submitOrder"], button[onclick*="submitOrder"]');
    }

    function suggestion(labelBn, labelEn, keys, act) {
        return { labelBn: labelBn, labelEn: labelEn, keys: keys, act: act || function() { return true; } };
    }

    function buildGuideSteps() {
        const steps = [];
        const orderForm = document.getElementById('option-choice-form');
        const checkoutName = document.querySelector('#checkout-form input[name="name"], input[name="name"]#name');

        if (orderForm) {
            const sizes = variantRadios('#option-choice-form input[name^="attribute_id_"]');
            const colors = variantRadios('#option-choice-form input[name="color"]');
            const sizeGroup = sizes[0] ? sizes[0].closest('.blk-lp-variant-group, .row, .aiz-radio-inline') : null;
            const colorGroup = colors[0] ? colors[0].closest('.blk-lp-variant-group, .row') : null;
            const addBtn = document.querySelector('#lp-order-box .blk-lp-action-cart, .add-to-cart');

            if (sizes.length) {
                steps.push({
                    el: sizeGroup || sizes[0],
                    bn: 'প্রোডাক্টটি পছন্দ হলে প্রথমে সাইজ সিলেক্ট করুন।',
                    en: 'If you like this product, first select your size.',
                    suggestions: sizes.map(function(radio) {
                        const name = (radio.value || optionLabel(radio)).toUpperCase();
                        return suggestion('সাইজ ' + name, 'Size ' + name, ['সাইজ ' + name, 'size ' + name, name], function() {
                            return !!selectRadioMatching('#option-choice-form input[name^="attribute_id_"]', [name]);
                        });
                    })
                });
            }

            if (colors.length) {
                steps.push({
                    el: colorGroup || colors[0],
                    bn: 'এবার কালার সিলেক্ট করুন।',
                    en: 'Now select your color.',
                    suggestions: colors.map(function(radio) {
                        const name = optionLabel(radio) || radio.value;
                        return suggestion(name, name, [name, radio.value], function() {
                            return !!selectRadioMatching('#option-choice-form input[name="color"]', [name, radio.value]);
                        });
                    })
                });
            }

            steps.push({
                el: addBtn || orderForm,
                bn: 'এখন কার্টে অ্যাড করুন।',
                en: 'Now add it to your cart.',
                suggestions: [
                    suggestion('কার্টে অ্যাড করুন', 'Add to cart', ['কার্টে অ্যাড', 'add to cart', 'add'], function() {
                        if (typeof addToCart === 'function') {
                            addToCart();
                            return true;
                        }
                        const bundle = document.querySelector('.bundle-action-trigger[data-action="add_to_cart"]');
                        if (bundle) { bundle.click(); return true; }
                        return false;
                    })
                ]
            });

            steps.push({
                el: addBtn || orderForm,
                bn: 'এখন চেকআউটে গিয়ে ঠিকানা ফিলআপ করুন।',
                en: 'Now go to checkout and fill in your address.',
                suggestions: [
                    suggestion('চেকআউট', 'Checkout', ['চেকআউট', 'checkout'], function() {
                        window.location.href = routes.checkout;
                        return false;
                    })
                ]
            });
        } else if (checkoutName) {
            const phoneEl = document.querySelector('#checkout-form input[name="phone"], input[name="phone"]#phone');
            const addrEl = document.querySelector('#checkout-form textarea[name="address"], textarea[name="address"]#address');
            const submitBtn = orderButton();
            steps.push({
                el: checkoutName,
                bn: 'আপনার নাম লিখুন। লেখা হয়ে গেলে পরের ধাপ চাপুন।',
                en: 'Type your name. When it is done, tap the next suggestion.',
                suggestions: [suggestion('পরের ধাপ', 'Next', ['পরের ধাপ', 'next'], function() { return true; })]
            });
            if (phoneEl) {
                steps.push({
                    el: phoneEl,
                    bn: 'এবার ফোন নম্বর লিখুন।',
                    en: 'Now type your phone number.',
                    suggestions: [suggestion('পরের ধাপ', 'Next', ['পরের ধাপ', 'next'], function() { return true; })]
                });
            }
            if (addrEl) {
                steps.push({
                    el: addrEl,
                    bn: 'ঠিকানা ফিলআপ করুন।',
                    en: 'Fill in your delivery address.',
                    suggestions: [suggestion('ঠিকানা হয়ে গেছে', 'Address done', ['ঠিকানা', 'address', 'done'], function() { return true; })]
                });
            }
            steps.push({
                el: submitBtn || checkoutName,
                bn: 'সব ঠিক থাকলে অর্ডার বাটন প্রেস করুন।',
                en: 'If everything is correct, press the order button.',
                suggestions: [suggestion('অর্ডার বাটন দেখান', 'Show order button', ['অর্ডার', 'order'], function() {
                    if (submitBtn) highlightElement(submitBtn);
                    return false;
                })]
            });
        } else {
            steps.push({
                el: document.querySelector('.blk-home, .product-box, main') || document.body,
                bn: 'পছন্দের প্রোডাক্ট খুলুন। তারপর আমি সাইজ, কালার, কার্ট, ঠিকানা আর অর্ডার পর্যন্ত গাইড করব।',
                en: 'Open the product you like. Then I will guide you through size, color, cart, address, and order.',
                suggestions: []
            });
        }

        return steps;
    }

    function renderSuggestions(step) {
        const box = document.getElementById('blk-vd-suggestions');
        if (!box) return;
        box.innerHTML = '';
        (step.suggestions || []).forEach(function(item, index) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'blk-vc-action-pill' + (index === 0 ? ' is-featured' : '');
            btn.textContent = isBn() ? item.labelBn : item.labelEn;
            btn.addEventListener('click', function() { runSuggestion(item); });
            box.appendChild(btn);
        });
    }

    function showGuideStep(idx) {
        const e = els();
        if (!state.guideSteps.length) state.guideSteps = buildGuideSteps();
        state.guideIndex = Math.max(0, Math.min(state.guideSteps.length - 1, idx));
        const step = state.guideSteps[state.guideIndex];
        highlightElement(step.el);
        renderSuggestions(step);
        reply(step.bn, step.en, { index: state.guideIndex, total: state.guideSteps.length });
        if (e.stepNav) e.stepNav.style.display = state.guideSteps.length > 1 ? 'flex' : 'none';
    }

    function runSuggestion(item) {
        const ok = item.act ? item.act() !== false : true;
        if (!ok) return;
        if (state.guideIndex < state.guideSteps.length - 1) showGuideStep(state.guideIndex + 1);
    }

    function matchSuggestion(text) {
        const step = state.guideSteps[state.guideIndex];
        if (!step || !step.suggestions) return null;
        const heard = (' ' + text.toLowerCase() + ' ').replace(/\s+/g, ' ');
        const ranked = step.suggestions.slice().sort(function(a, b) {
            const len = function(s) { return Math.max.apply(null, s.keys.map(function(k) { return k.length; }).concat([0])); };
            return len(b) - len(a);
        });
        return ranked.find(function(item) {
            return item.keys.some(function(key) {
                return heard.indexOf(String(key).toLowerCase()) !== -1;
            });
        }) || null;
    }

    function handleHeard(rawText) {
        const text = (rawText || '').trim();
        if (!text) return;
        const e = els();
        if (e.transcript) e.transcript.textContent = '“' + text + '”';
        const hit = matchSuggestion(text);
        if (hit) {
            runSuggestion(hit);
            return;
        }
        const step = state.guideSteps[state.guideIndex];
        if (step) reply(step.bn, step.en, { index: state.guideIndex, total: state.guideSteps.length });
    }

    function permissionMessage(err) {
        state.voiceOn = false;
        syncUI();
        const name = err && (err.name || err.message) || '';
        if (name === 'NotAllowedError' || name === 'PermissionDeniedError') {
            reply(
                'মাইক্রোফোন অ্যালাউ করুন। ব্রাউজারের Allow চাপুন, তারপর আবার বাংলা বা English চাপুন।',
                'Allow the microphone in the browser prompt, then tap Bangla or English again.'
            );
            return;
        }
        if (name === 'NotFoundError') {
            reply('মাইক্রোফোন পাওয়া যায়নি। নিচের সাজেশন বাটন দিয়ে গাইড চালিয়ে যান।', 'No microphone was found. Continue with the suggestion buttons.');
            return;
        }
        reply('মাইক পারমিশন চাওয়া যায়নি। বাংলা বা English আবার চাপুন।', 'Microphone permission could not be requested. Tap Bangla or English again.');
    }

    function enableVoiceAndGuide() {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            permissionMessage({ name: 'unsupported' });
            return;
        }
        const ask = navigator.mediaDevices.getUserMedia({ audio: true });
        ask.then(function(stream) {
            stream.getTracks().forEach(function(track) { track.stop(); });
            state.micGranted = true;
            state.voiceOn = true;
            state.speakEnabled = true;
            window.blkVoice.open();
            syncUI();
            state.guideSteps = buildGuideSteps();
            const index = state.guideIndex < 0 ? 0 : state.guideIndex;
            showGuideStep(index);
        }).catch(permissionMessage);
    }

    function disableVoice() {
        state.voiceOn = false;
        state.speakEnabled = false;
        stopListening();
        stopSpeaking();
        syncUI();
        const e = els();
        if (e.status) e.status.textContent = isBn() ? 'ভয়েস বন্ধ' : 'Voice is off';
        if (e.replyText) {
            e.replyText.textContent = isBn()
                ? 'ভয়েস বন্ধ আছে। চালু করতে বাংলা বা English চাপুন।'
                : 'Voice is off. Tap Bangla or English to turn it on.';
        }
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
        if (!state.voiceOn) return;
        const e = els();
        if (!SpeechRecognitionAPI) {
            setListeningUI(false, isBn() ? 'এই ব্রাউজারে মাইক সাপোর্ট নেই' : 'This browser has no microphone support');
            return;
        }
        stopListening();
        state.restartTimer = setTimeout(function() {
            if (!state.voiceOn) return;
            try {
                const rec = new SpeechRecognitionAPI();
                rec.lang = state.lang;
                rec.interimResults = false;
                rec.continuous = false;
                rec.maxAlternatives = 1;
                let finalTranscript = '';
                rec.onstart = function() {
                    setListeningUI(true, isBn() ? 'সাজেশন বলুন' : 'Say a suggestion');
                };
                rec.onresult = function(event) {
                    for (let i = event.resultIndex; i < event.results.length; i++) {
                        if (event.results[i].isFinal) finalTranscript += event.results[i][0].transcript;
                    }
                };
                rec.onerror = function(event) {
                    setListeningUI(false);
                    if (event.error === 'not-allowed' || event.error === 'service-not-allowed') {
                        permissionMessage({ name: 'NotAllowedError' });
                    }
                };
                rec.onend = function() {
                    setListeningUI(false, isBn() ? 'গাইড চলছে' : 'Guide is on');
                    if (finalTranscript.trim()) handleHeard(finalTranscript.trim());
                    else if (state.voiceOn && !state.isSpeaking) startListening();
                };
                state.recognition = rec;
                rec.start();
            } catch (err) {
                setListeningUI(false);
            }
        }, 180);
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
            if (!state.guideSteps.length) {
                state.guideSteps = buildGuideSteps();
                renderSuggestions(state.guideSteps[0] || { suggestions: [] });
            }
        },
        togglePanel: function() {
            const e = els();
            if (e.modal && e.modal.classList.contains('is-open')) this.close();
            else this.open();
        },
        openAndListen: function() {
            this.open();
            enableVoiceAndGuide();
        },
        close: function() {
            disableVoice();
            clearSpotlight();
            const e = els();
            if (!e.modal) return;
            e.modal.classList.remove('is-open');
            e.modal.setAttribute('aria-hidden', 'true');
        },
        toggleListen: function() {
            if (state.voiceOn) disableVoice();
            else enableVoiceAndGuide();
        },
        setLang: function(langCode) {
            state.lang = langCode;
            localStorage.setItem('blk_voice_lang', langCode);
            syncUI();
            enableVoiceAndGuide();
        },
        toggleSpeak: function() {
            if (state.voiceOn) disableVoice();
            else enableVoiceAndGuide();
        },
        startOrderGuide: function() {
            this.open();
            enableVoiceAndGuide();
        },
        nextGuideStep: function() {
            if (!state.guideSteps.length) state.guideSteps = buildGuideSteps();
            if (state.guideIndex < state.guideSteps.length - 1) showGuideStep(state.guideIndex + 1);
        },
        prevGuideStep: function() {
            if (state.guideIndex > 0) showGuideStep(state.guideIndex - 1);
        },
        runCommand: function() {},
        submitTyped: function() {}
    };

