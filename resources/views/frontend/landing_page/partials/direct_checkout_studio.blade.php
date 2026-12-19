@php
    $hasRegular = isset($lpProducts) && $lpProducts->count() > 0;
    $hasGroups = isset($lpGroupProducts) && $lpGroupProducts->count() > 0;
    $hasAnyItem = $hasRegular || $hasGroups;
    $currencySym = currency_symbol();
@endphp

@if ($hasAnyItem)
<style>
    .blk-dco-shell {
        background: #ffffff;
        border: 1px solid rgba(18, 17, 16, 0.1);
        border-radius: 20px;
        box-shadow: 0 30px 80px rgba(18, 17, 16, 0.08);
        padding: clamp(1.25rem, 3vw, 2.5rem);
    }

    .blk-dco-step-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.15rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid rgba(18, 17, 16, 0.1);
    }

    .blk-dco-step-label {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        font-family: var(--lp-mono, monospace);
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: #121110;
    }

    .blk-dco-step-num {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #121110;
        color: #f0d084;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
    }

    .blk-dco-count-pill {
        font-family: var(--lp-mono, monospace);
        font-size: 10.5px;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        padding: 4px 10px;
        border-radius: 999px;
        background: rgba(184, 134, 11, 0.12);
        color: #9a6f07;
        font-weight: 600;
    }

    .blk-dco-item {
        border: 1.5px solid rgba(18, 17, 16, 0.11);
        border-radius: 14px;
        background: #fbf9f5;
        padding: 1.1rem;
        margin-bottom: 1rem;
        transition: border-color 0.22s ease, background 0.22s ease, box-shadow 0.22s ease;
    }

    .blk-dco-item.is-selected {
        border-color: #b8860b;
        background: #ffffff;
        box-shadow: 0 12px 30px rgba(184, 134, 11, 0.1);
    }

    .blk-dco-item-top {
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }

    .blk-dco-check {
        width: 20px;
        height: 20px;
        margin-top: 4px;
        accent-color: #b8860b;
        cursor: pointer;
        flex-shrink: 0;
    }

    .blk-dco-thumb {
        width: 82px;
        height: 100px;
        object-fit: cover;
        object-position: center top;
        border-radius: 10px;
        border: 1px solid rgba(18, 17, 16, 0.08);
        flex-shrink: 0;
        background: #eee;
    }

    .blk-dco-meta {
        flex: 1;
        min-width: 0;
    }

    .blk-dco-badge {
        display: inline-block;
        font-family: var(--lp-mono, monospace);
        font-size: 9.5px;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        padding: 3px 9px;
        border-radius: 999px;
        background: #121110;
        color: #f0d084;
        margin-bottom: 6px;
    }

    .blk-dco-name {
        font-family: var(--lp-serif, Georgia, serif);
        font-size: 21px;
        font-weight: 600;
        line-height: 1.2;
        color: #121110;
        margin-bottom: 4px;
    }

    .blk-dco-price {
        font-family: var(--lp-mono, monospace);
        font-size: 14.5px;
        font-weight: 600;
        color: #a97b08;
    }

    .blk-dco-controls {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 12px;
        align-items: center;
    }

    .blk-dco-select {
        flex: 1;
        min-width: 170px;
        height: 40px;
        padding: 0 12px;
        border-radius: 10px;
        border: 1px solid rgba(18, 17, 16, 0.18);
        background: #fff;
        font-size: 13px;
        font-weight: 500;
        color: #121110;
        outline: none;
    }

    .blk-dco-select:focus {
        border-color: #b8860b;
    }

    .blk-dco-qty {
        display: inline-flex;
        align-items: center;
        border: 1px solid rgba(18, 17, 16, 0.18);
        border-radius: 10px;
        background: #fff;
        height: 40px;
        overflow: hidden;
    }

    .blk-dco-qty button {
        width: 34px;
        height: 100%;
        border: none;
        background: transparent;
        font-size: 16px;
        cursor: pointer;
        color: #121110;
    }

    .blk-dco-qty button:hover {
        background: #f4f0e8;
    }

    .blk-dco-qty input {
        width: 38px;
        text-align: center;
        border: none;
        font-family: var(--lp-mono, monospace);
        font-size: 13.5px;
        font-weight: 600;
        outline: none;
    }

    .blk-dco-slot-box {
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px dashed rgba(18, 17, 16, 0.14);
    }

    .blk-dco-slot-row {
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        gap: 8px;
        margin-bottom: 10px;
    }

    .blk-dco-slot-label {
        grid-column: 1 / -1;
        font-size: 11.5px;
        font-weight: 600;
        color: #4a453e;
    }

    /* Trust & Assurance Box under items (fills space purposefully, builds buyer confidence) */
    .blk-dco-trust-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        margin-top: 1.25rem;
    }

    .blk-dco-trust-card {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 12px 14px;
        border-radius: 12px;
        background: #f8f5ef;
        border: 1px solid rgba(18, 17, 16, 0.08);
    }

    .blk-dco-trust-card i {
        font-size: 20px;
        color: #b8860b;
        margin-top: 1px;
        flex-shrink: 0;
    }

    .blk-dco-trust-card strong {
        display: block;
        font-size: 12.5px;
        color: #121110;
        line-height: 1.25;
    }

    .blk-dco-trust-card span {
        font-size: 11.5px;
        color: #6c655a;
    }

    /* Right Panel: Obsidian Concierge Checkout */
    .blk-dco-form-panel {
        position: sticky;
        top: 24px;
        background: linear-gradient(165deg, #121110 0%, #191715 100%);
        color: #f4f0e8;
        padding: 1.65rem;
        border-radius: 16px;
        border: 1px solid rgba(212, 168, 75, 0.28);
        border-top: 3px solid #c99e48;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.24);
    }

    .blk-dco-form-panel .blk-dco-step-head {
        border-bottom-color: rgba(255, 255, 255, 0.1);
    }

    .blk-dco-form-panel .blk-dco-step-label {
        color: #f4f0e8;
    }

    .blk-dco-form-panel .blk-dco-step-num {
        background: #c99e48;
        color: #121110;
    }

    .blk-dco-field-label {
        font-family: var(--lp-mono, monospace);
        font-size: 10px;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: #dfc182;
        margin-bottom: 6px;
        display: block;
    }

    .blk-dco-input {
        width: 100%;
        padding: 11px 13px;
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.15);
        background: rgba(255, 255, 255, 0.055);
        color: #fff;
        font-size: 13.5px;
        margin-bottom: 13px;
        outline: none;
        transition: border-color 0.2s ease, background 0.2s ease;
    }

    .blk-dco-input:focus {
        border-color: #d4a84b;
        background: rgba(255, 255, 255, 0.09);
    }

    .blk-dco-zone-grid {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 14px;
    }

    .blk-dco-radio-card {
        display: flex !important;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 11px 13px;
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.14);
        background: rgba(255, 255, 255, 0.035);
        cursor: pointer;
        font-size: 13px;
        color: #f4f0e8;
        margin-bottom: 0 !important;
        transition: border-color 0.2s ease, background 0.2s ease;
    }

    .blk-dco-radio-left {
        display: inline-flex;
        align-items: center;
        gap: 9px;
    }

    .blk-dco-radio-card input {
        accent-color: #d4a84b;
        margin: 0;
        width: 15px;
        height: 15px;
    }

    .blk-dco-radio-card strong {
        font-family: var(--lp-mono, monospace);
        font-size: 12.5px;
        color: #f0d084;
    }

    .blk-dco-radio-card.is-active {
        border-color: #d4a84b;
        background: rgba(184, 134, 11, 0.16);
    }

    .blk-dco-summary {
        border-top: 1px solid rgba(255, 255, 255, 0.11);
        border-bottom: 1px solid rgba(255, 255, 255, 0.11);
        padding: 13px 0;
        margin: 14px 0 16px;
        font-size: 13.5px;
    }

    .blk-dco-sum-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 6px;
        color: rgba(244, 240, 232, 0.78);
    }

    .blk-dco-sum-total {
        display: flex;
        justify-content: space-between;
        font-size: 18px;
        font-weight: 700;
        color: #f0d084;
        margin-top: 9px;
        padding-top: 9px;
        border-top: 1px dashed rgba(255, 255, 255, 0.14);
    }

    .blk-dco-submit {
        width: 100%;
        padding: 14px 20px;
        border: none;
        border-radius: 11px;
        background: linear-gradient(135deg, #cfa44e, #a97d26);
        color: #fff;
        font-family: var(--lp-mono, monospace);
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        cursor: pointer;
        box-shadow: 0 12px 28px rgba(184, 134, 11, 0.32);
        transition: opacity 0.2s ease, transform 0.2s ease;
    }

    .blk-dco-submit:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    .blk-dco-submit:disabled {
        opacity: 0.55;
        cursor: not-allowed;
    }

    .blk-dco-error {
        background: rgba(220, 53, 69, 0.18);
        border: 1px solid rgba(220, 53, 69, 0.55);
        border-radius: 10px;
        color: #ffb8bf;
        padding: 9px 12px;
        font-size: 12.5px;
        margin-bottom: 12px;
        display: none;
    }

    /* Order Success Receipt Modal */
    .blk-dco-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(10, 10, 10, 0.8);
        backdrop-filter: blur(8px);
        z-index: 10080;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }

    .blk-dco-modal-backdrop.is-open {
        display: flex;
    }

    .blk-dco-modal {
        width: min(500px, 100%);
        background: #0f0e0d;
        color: #f4f0e8;
        border-radius: 18px;
        border: 1px solid rgba(212, 168, 75, 0.45);
        border-top: 4px solid #b8860b;
        padding: 28px 24px;
        max-height: 90vh;
        overflow-y: auto;
    }

    .blk-dco-modal-icon {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: rgba(74, 222, 128, 0.16);
        border: 1px solid rgba(74, 222, 128, 0.5);
        color: #4ade80;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        margin: 0 auto 14px;
    }

    @media (max-width: 575.98px) {
        .blk-dco-slot-row,
        .blk-dco-trust-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<section class="blk-lp-sec blk-lp-sec--stone" id="lp-order-box">
    <div class="container">
        <div class="text-center blk-lp-sec-head lp-reveal">
            <span class="blk-lp-sec-kicker">04 / {{ translate('Direct Order Studio') }}</span>
            <h2 class="blk-lp-sec-title">{{ translate('Select &') }} <em>{{ translate('Order Directly') }}</em></h2>
        </div>

        <div class="blk-dco-shell lp-reveal">
            <div class="row">
                <!-- LEFT: Product & Group Product Selector -->
                <div class="col-lg-7 mb-4 mb-lg-0">
                    <div class="blk-dco-step-head">
                        <span class="blk-dco-step-label">
                            <span class="blk-dco-step-num">1</span>
                            {{ translate('Choose Your Items') }}
                        </span>
                        <span class="blk-dco-count-pill" id="blk-dco-selected-count">1 {{ translate('Selected') }}</span>
                    </div>

                    @php $firstCheckedDone = false; @endphp

                    {{-- Regular Products --}}
                    @if ($hasRegular)
                        @foreach ($lpProducts as $prod)
                            @php
                                $checked = !$firstCheckedDone;
                                $firstCheckedDone = true;
                                $stocks = $prod->stocks;
                                $firstStock = $stocks->firstWhere('qty', '>', 0) ?: $stocks->first();
                                $initPrice = $firstStock ? (float) $firstStock->price : (float) $prod->unit_price;
                                if ($prod->discount > 0) {
                                    if ($prod->discount_type === 'percent') $initPrice -= ($initPrice * $prod->discount) / 100;
                                    elseif ($prod->discount_type === 'amount') $initPrice -= $prod->discount;
                                }
                                $initPrice = max(0, round($initPrice, 2));
                                $hasVariants = $stocks->count() > 1 || ($stocks->count() === 1 && !empty($stocks->first()->variant));
                            @endphp
                            <div class="blk-dco-item blk-dco-prod-card {{ $checked ? 'is-selected' : '' }}" data-product-id="{{ $prod->id }}">
                                <div class="blk-dco-item-top">
                                    <input type="checkbox" class="blk-dco-check blk-dco-prod-check" {{ $checked ? 'checked' : '' }} onchange="blkDcoRecalc()">
                                    <img class="blk-dco-thumb" src="{{ uploaded_asset($prod->thumbnail_img) }}" alt="{{ $prod->getTranslation('name') }}">
                                    <div class="blk-dco-meta">
                                        <div class="blk-dco-name">{{ $prod->getTranslation('name') }}</div>
                                        <div class="blk-dco-price" data-unit-price="{{ $initPrice }}">
                                            {{ $currencySym }}<span class="blk-dco-price-val">{{ number_format($initPrice, 2) }}</span>
                                        </div>

                                        <div class="blk-dco-controls">
                                            @if ($hasVariants)
                                                <select class="blk-dco-select blk-dco-variant" onchange="blkDcoVariantChanged(this)">
                                                    @foreach ($stocks as $st)
                                                        @php
                                                            $stPrice = (float) $st->price;
                                                            if ($prod->discount > 0) {
                                                                if ($prod->discount_type === 'percent') $stPrice -= ($stPrice * $prod->discount) / 100;
                                                                elseif ($prod->discount_type === 'amount') $stPrice -= $prod->discount;
                                                            }
                                                            $stPrice = max(0, round($stPrice, 2));
                                                        @endphp
                                                        <option value="{{ $st->variant }}" data-price="{{ $stPrice }}" {{ $st->qty <= 0 ? 'disabled' : '' }}>
                                                            {{ $st->variant ?: translate('Standard') }} — {{ $currencySym }}{{ number_format($stPrice, 2) }}{{ $st->qty <= 0 ? ' (Out of stock)' : '' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            @else
                                                <input type="hidden" class="blk-dco-variant" value="{{ $stocks->first()->variant ?? '' }}">
                                            @endif

                                            <div class="blk-dco-qty">
                                                <button type="button" onclick="blkDcoStepQty(this, -1)">−</button>
                                                <input type="number" class="blk-dco-qty-input" value="1" min="1" max="50" onchange="blkDcoRecalc()">
                                                <button type="button" onclick="blkDcoStepQty(this, 1)">+</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif

                    {{-- Group Products / Bundles --}}
                    @if ($hasGroups)
                        @foreach ($lpGroupProducts as $gp)
                            @php
                                $checked = !$firstCheckedDone;
                                $firstCheckedDone = true;
                                $gpPrice = (float) ($gp->bundle_price ?: 0);
                                if ($gpPrice <= 0) {
                                    foreach ($gp->slots as $sl) {
                                        if (!$sl->is_free && $sl->slotItems->first() && $sl->slotItems->first()->product) {
                                            $gpPrice += (float) $sl->slotItems->first()->product->unit_price;
                                        }
                                    }
                                    if ($gp->has_discount && $gp->discount_amount > 0) {
                                        $gpPrice = $gp->discount_type === 'percentage'
                                            ? max(0, $gpPrice - ($gpPrice * $gp->discount_amount / 100))
                                            : max(0, $gpPrice - $gp->discount_amount);
                                    }
                                }
                            @endphp
                            <div class="blk-dco-item blk-dco-group-card {{ $checked ? 'is-selected' : '' }}" data-group-id="{{ $gp->id }}" data-bundle-price="{{ round($gpPrice, 2) }}">
                                <div class="blk-dco-item-top">
                                    <input type="checkbox" class="blk-dco-check blk-dco-group-check" {{ $checked ? 'checked' : '' }} onchange="blkDcoRecalc()">
                                    <img class="blk-dco-thumb" src="{{ uploaded_asset($gp->thumbnail_img) }}" alt="{{ $gp->name }}" onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                    <div class="blk-dco-meta">
                                        <span class="blk-dco-badge">{{ translate('Bundle Package') }}</span>
                                        <div class="blk-dco-name">{{ $gp->name }}</div>
                                        <div class="blk-dco-price">
                                            {{ $currencySym }}<span class="blk-dco-price-val">{{ number_format($gpPrice, 2) }}</span>
                                        </div>

                                        <div class="blk-dco-controls">
                                            <div class="blk-dco-qty">
                                                <button type="button" onclick="blkDcoStepQty(this, -1)">−</button>
                                                <input type="number" class="blk-dco-qty-input" value="1" min="1" max="20" onchange="blkDcoRecalc()">
                                                <button type="button" onclick="blkDcoStepQty(this, 1)">+</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @if ($gp->slots->count() > 0)
                                    <div class="blk-dco-slot-box">
                                        @foreach ($gp->slots as $slot)
                                            @php
                                                $firstSlotProd = $slot->slotItems->first()?->product;
                                                $firstSlotImg = $firstSlotProd ? uploaded_asset($firstSlotProd->thumbnail_img) : static_asset('assets/img/placeholder.jpg');
                                            @endphp
                                            <div class="blk-dco-slot-row" data-slot-id="{{ $slot->id }}">
                                                <div class="blk-dco-slot-label">
                                                    {{ $slot->name ?: translate('Bundle Item') }}
                                                    @if ($slot->is_free)
                                                        <span style="color:#2f855a;">({{ translate('Free') }})</span>
                                                    @endif
                                                </div>
                                                <div class="d-flex align-items-center" style="gap:10px; grid-column: 1 / -1;">
                                                    <img src="{{ $firstSlotImg }}"
                                                         alt="Selected item"
                                                         class="blk-dco-slot-thumb"
                                                         style="width:46px; height:54px; object-fit:cover; border-radius:8px; border:1px solid rgba(184,137,44,0.35); flex-shrink:0; background:#f4f0e8;">
                                                    <select class="blk-dco-select blk-dco-slot-prod" style="flex:1.4;" onchange="blkDcoPopulateSlotVariants(this)">
                                                        @foreach ($slot->slotItems as $si)
                                                            @if ($si->product)
                                                                @php
                                                                    $sVariants = $si->product->stocks->map(fn($st) => $st->variant)->filter()->values()->all();
                                                                    $sImg = uploaded_asset($si->product->thumbnail_img);
                                                                @endphp
                                                                <option value="{{ $si->product->id }}" data-variants='@json($sVariants)' data-img="{{ $sImg }}">
                                                                    {{ $si->product->getTranslation('name') }}
                                                                </option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                    <select class="blk-dco-select blk-dco-slot-variant" style="flex:1;"></select>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    @endif

                    <!-- Trust & Guarantee Cards -->
                    <div class="blk-dco-trust-grid">
                        <div class="blk-dco-trust-card">
                            <i class="las la-truck"></i>
                            <div>
                                <strong>{{ translate('Fast Nationwide Delivery') }}</strong>
                                <span>{{ translate('24–48h Dhaka · 48–72h Nationwide') }}</span>
                            </div>
                        </div>
                        <div class="blk-dco-trust-card">
                            <i class="las la-hand-holding-usd"></i>
                            <div>
                                <strong>{{ translate('Cash on Delivery') }}</strong>
                                <span>{{ translate('Inspect before you pay') }}</span>
                            </div>
                        </div>
                        <div class="blk-dco-trust-card">
                            <i class="las la-sync"></i>
                            <div>
                                <strong>{{ translate('7-Day Size Exchange') }}</strong>
                                <span>{{ translate('Hassle-free fit guarantee') }}</span>
                            </div>
                        </div>
                        <div class="blk-dco-trust-card">
                            <i class="las la-shield-alt"></i>
                            <div>
                                <strong>{{ translate('100% Authentic Craft') }}</strong>
                                <span>{{ translate('Quality-checked Blackin Studio') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: Direct In-Page Checkout Form -->
                <div class="col-lg-5">
                    <form id="blk-dco-form" class="blk-dco-form-panel" onsubmit="event.preventDefault(); blkDcoSubmitOrder();">
                        <div class="blk-dco-step-head">
                            <span class="blk-dco-step-label">
                                <span class="blk-dco-step-num">2</span>
                                {{ translate('Direct Order Details') }}
                            </span>
                        </div>

                        <div id="blk-dco-error" class="blk-dco-error"></div>

                        <label class="blk-dco-field-label" for="blk-dco-name">{{ translate('Full Name') }} *</label>
                        <input type="text" id="blk-dco-name" name="name" class="blk-dco-input"
                               value="{{ $defaultAddress->name ?? (Auth::check() ? Auth::user()->name : '') }}"
                               placeholder="{{ translate('Enter your full name') }}" required>

                        <label class="blk-dco-field-label" for="blk-dco-phone">{{ translate('Mobile Number') }} *</label>
                        <input type="tel" id="blk-dco-phone" name="phone" class="blk-dco-input"
                               value="{{ $defaultAddress->phone ?? (Auth::check() ? Auth::user()->phone : '') }}"
                               placeholder="01XXXXXXXXX" required>

                        <label class="blk-dco-field-label" for="blk-dco-address">{{ translate('Delivery Address') }} *</label>
                        <textarea id="blk-dco-address" name="address" rows="2" class="blk-dco-input"
                                  placeholder="{{ translate('House, Road, Area, District') }}" required>{{ $defaultAddress->address ?? '' }}</textarea>

                        <label class="blk-dco-field-label">{{ translate('Delivery Option') }} *</label>
                        <div class="blk-dco-zone-grid">
                            @forelse ($zones as $zIdx => $zone)
                                <label class="blk-dco-radio-card {{ $zIdx === 0 ? 'is-active' : '' }}" onclick="blkDcoSelectCard(this, 'deliveryOption')">
                                    <span class="blk-dco-radio-left">
                                        <input type="radio" name="deliveryOption" value="zone_{{ $zone->id }}" data-shipping="{{ $zone->delivery_price }}" {{ $zIdx === 0 ? 'checked' : '' }} onchange="blkDcoRecalc()">
                                        <span>{{ $zone->name }}</span>
                                    </span>
                                    <strong>{{ $currencySym }}{{ number_format($zone->delivery_price, 0) }}</strong>
                                </label>
                            @empty
                                <label class="blk-dco-radio-card is-active">
                                    <span class="blk-dco-radio-left">
                                        <input type="radio" name="deliveryOption" value="insideDhaka" data-shipping="0" checked onchange="blkDcoRecalc()">
                                        <span>{{ translate('Standard Home Delivery') }}</span>
                                    </span>
                                    <strong>{{ translate('Free') }}</strong>
                                </label>
                            @endforelse
                        </div>

                        <label class="blk-dco-field-label">{{ translate('Payment Method') }} *</label>
                        <div class="blk-dco-zone-grid">
                            <label class="blk-dco-radio-card is-active" onclick="blkDcoSelectCard(this, 'payment_option')">
                                <span class="blk-dco-radio-left">
                                    <input type="radio" name="payment_option" value="cash_on_delivery" checked>
                                    <span>{{ translate('Cash on Delivery') }}</span>
                                </span>
                                <i class="las la-money-bill-wave" style="color:#d4a84b; font-size:18px;"></i>
                            </label>
                            @if (get_setting('bkash') == 1)
                                <label class="blk-dco-radio-card" onclick="blkDcoSelectCard(this, 'payment_option')">
                                    <span class="blk-dco-radio-left"><input type="radio" name="payment_option" value="bkash"><span>bKash</span></span>
                                </label>
                            @endif
                            @if (get_setting('nagad') == 1)
                                <label class="blk-dco-radio-card" onclick="blkDcoSelectCard(this, 'payment_option')">
                                    <span class="blk-dco-radio-left"><input type="radio" name="payment_option" value="nagad"><span>Nagad</span></span>
                                </label>
                            @endif
                            @if (get_setting('sslcommerz_payment') == 1)
                                <label class="blk-dco-radio-card" onclick="blkDcoSelectCard(this, 'payment_option')">
                                    <span class="blk-dco-radio-left"><input type="radio" name="payment_option" value="sslcommerz"><span>SSLCommerz</span></span>
                                </label>
                            @endif
                            @if (get_setting('aamarpay') == 1)
                                <label class="blk-dco-radio-card" onclick="blkDcoSelectCard(this, 'payment_option')">
                                    <span class="blk-dco-radio-left"><input type="radio" name="payment_option" value="aamarpay"><span>aamarPay</span></span>
                                </label>
                            @endif
                        </div>

                        <div class="blk-dco-summary">
                            <div class="blk-dco-sum-row">
                                <span>{{ translate('Items Subtotal') }}</span>
                                <span id="blk-dco-subtotal">{{ $currencySym }}0.00</span>
                            </div>
                            <div class="blk-dco-sum-row">
                                <span>{{ translate('Delivery Charge') }}</span>
                                <span id="blk-dco-shipping">{{ $currencySym }}0.00</span>
                            </div>
                            <div class="blk-dco-sum-total">
                                <span>{{ translate('Total Payable') }}</span>
                                <span id="blk-dco-grandtotal">{{ $currencySym }}0.00</span>
                            </div>
                        </div>

                        <button type="submit" id="blk-dco-submit-btn" class="blk-dco-submit">
                            {{ translate('Confirm Order') }} →
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- IN-PAGE ORDER SUCCESS RECEIPT MODAL -->
<div id="blk-dco-success-modal" class="blk-dco-modal-backdrop" role="dialog" aria-modal="true" aria-hidden="true">
    <div class="blk-dco-modal">
        <div class="blk-dco-modal-icon"><i class="las la-check"></i></div>
        <div class="text-center mb-3">
            <div style="font-family:var(--lp-mono,monospace); font-size:10px; letter-spacing:0.2em; text-transform:uppercase; color:#d4a84b;">
                {{ translate('Order Confirmed') }}
            </div>
            <h3 style="font-family:var(--lp-serif,Georgia,serif); font-size:30px; margin:4px 0 6px; color:#fff;">
                {{ translate('Thank You For Your Order!') }}
            </h3>
            <div style="font-size:13px; color:rgba(244,240,232,0.75);">
                {{ translate('Order Code') }}: <strong id="blk-dco-res-code" style="color:#f0d084;"></strong>
            </div>
        </div>

        <div style="background:rgba(255,255,255,0.05); border-radius:12px; padding:14px; font-size:13px; margin-bottom:16px; border:1px solid rgba(255,255,255,0.08); max-height:52vh; overflow-y:auto;">
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:6px 12px; margin-bottom:10px;">
                <div><strong>{{ translate('Name') }}:</strong> <span id="blk-dco-res-name"></span></div>
                <div><strong>{{ translate('Phone') }}:</strong> <span id="blk-dco-res-phone"></span></div>
                <div><strong>{{ translate('Date') }}:</strong> <span id="blk-dco-res-date"></span></div>
                <div><strong>{{ translate('Payment') }}:</strong> <span id="blk-dco-res-payment"></span></div>
                <div style="grid-column:1 / -1;"><strong>{{ translate('Address') }}:</strong> <span id="blk-dco-res-address"></span></div>
            </div>
            <div id="blk-dco-res-items" style="border-top:1px dashed rgba(255,255,255,0.16); padding-top:10px; margin-top:8px;"></div>
            <div style="border-top:1px solid rgba(255,255,255,0.12); margin-top:10px; padding-top:8px; font-size:12.5px; color:rgba(244,240,232,0.8);">
                <div style="display:flex; justify-content:space-between; margin-bottom:4px;">
                    <span>{{ translate('Items Subtotal') }}</span>
                    <span id="blk-dco-res-subtotal"></span>
                </div>
                <div style="display:flex; justify-content:space-between; margin-bottom:6px;">
                    <span>{{ translate('Delivery Charge') }}</span>
                    <span id="blk-dco-res-shipping"></span>
                </div>
            </div>
            <div style="display:flex; justify-content:space-between; padding-top:8px; border-top:1px solid rgba(255,255,255,0.18); font-size:15px; font-weight:700; color:#f0d084;">
                <span>{{ translate('Total Payable') }}</span>
                <span id="blk-dco-res-total"></span>
            </div>
        </div>

        <div class="d-flex" style="gap:10px;">
            <a id="blk-dco-res-track" href="{{ route('orders.track') }}" class="blk-dco-submit text-center" style="text-decoration:none;">
                {{ translate('Track Order') }}
            </a>
            <button type="button" onclick="document.getElementById('blk-dco-success-modal').classList.remove('is-open')" style="padding:14px 18px; border-radius:11px; border:1px solid rgba(255,255,255,0.22); background:transparent; color:#fff; cursor:pointer;">
                {{ translate('Close') }}
            </button>
        </div>
    </div>
</div>

<script>
(function() {
    const sym = @json($currencySym);
    const directOrderUrl = @json(route('landing_pages.direct_order', $landing_page->slug));
    const csrfToken = @json(csrf_token());

    window.blkDcoSelectCard = function(labelEl, radioName) {
        document.querySelectorAll('input[name="' + radioName + '"]').forEach(function(inp) {
            const card = inp.closest('.blk-dco-radio-card');
            if (card) card.classList.toggle('is-active', card === labelEl);
        });
    };

    window.blkDcoStepQty = function(btn, delta) {
        const inp = btn.parentElement.querySelector('input');
        if (!inp) return;
        const min = parseInt(inp.min, 10) || 1;
        const max = parseInt(inp.max, 10) || 50;
        inp.value = Math.max(min, Math.min(max, (parseInt(inp.value, 10) || 1) + delta));
        blkDcoRecalc();
    };

    window.blkDcoVariantChanged = function(sel) {
        const opt = sel.options[sel.selectedIndex];
        const card = sel.closest('.blk-dco-prod-card');
        if (opt && card) {
            const p = parseFloat(opt.getAttribute('data-price') || '0');
            const priceBox = card.querySelector('.blk-dco-price');
            const priceVal = card.querySelector('.blk-dco-price-val');
            if (priceBox) priceBox.setAttribute('data-unit-price', p);
            if (priceVal) priceVal.textContent = p.toFixed(2);
        }
        blkDcoRecalc();
    };

    window.blkDcoPopulateSlotVariants = function(prodSel) {
        const row = prodSel.closest('.blk-dco-slot-row');
        const varSel = row ? row.querySelector('.blk-dco-slot-variant') : null;
        if (!varSel) return;
        const opt = prodSel.options[prodSel.selectedIndex];
        const thumb = row ? row.querySelector('.blk-dco-slot-thumb') : null;
        if (thumb && opt && opt.getAttribute('data-img')) {
            thumb.src = opt.getAttribute('data-img');
        }
        let variants = [];
        try { variants = JSON.parse(opt.getAttribute('data-variants') || '[]'); } catch (e) {}
        varSel.innerHTML = '';
        if (!variants.length) {
            varSel.style.display = 'none';
            const o = document.createElement('option');
            o.value = '';
            o.textContent = 'Standard';
            varSel.appendChild(o);
        } else {
            varSel.style.display = '';
            variants.forEach(function(v) {
                const o = document.createElement('option');
                o.value = v;
                o.textContent = v;
                varSel.appendChild(o);
            });
        }
    };

    window.blkDcoRecalc = function() {
        let subtotal = 0;
        let selectedCount = 0;

        document.querySelectorAll('.blk-dco-prod-card').forEach(function(card) {
            const chk = card.querySelector('.blk-dco-prod-check');
            const active = chk && chk.checked;
            card.classList.toggle('is-selected', active);
            if (!active) return;
            selectedCount++;
            const price = parseFloat(card.querySelector('.blk-dco-price')?.getAttribute('data-unit-price') || '0');
            const qty = Math.max(1, parseInt(card.querySelector('.blk-dco-qty-input')?.value || '1', 10));
            subtotal += price * qty;
        });

        document.querySelectorAll('.blk-dco-group-card').forEach(function(card) {
            const chk = card.querySelector('.blk-dco-group-check');
            const active = chk && chk.checked;
            card.classList.toggle('is-selected', active);
            if (!active) return;
            selectedCount++;
            const price = parseFloat(card.getAttribute('data-bundle-price') || '0');
            const qty = Math.max(1, parseInt(card.querySelector('.blk-dco-qty-input')?.value || '1', 10));
            subtotal += price * qty;
        });

        const delRadio = document.querySelector('input[name="deliveryOption"]:checked');
        const shipping = selectedCount > 0 && delRadio ? parseFloat(delRadio.getAttribute('data-shipping') || '0') : 0;
        const grand = subtotal + shipping;

        const cntEl = document.getElementById('blk-dco-selected-count');
        const subEl = document.getElementById('blk-dco-subtotal');
        const shipEl = document.getElementById('blk-dco-shipping');
        const grandEl = document.getElementById('blk-dco-grandtotal');
        if (cntEl) cntEl.textContent = selectedCount + ' {{ translate('Selected') }}';
        if (subEl) subEl.textContent = sym + subtotal.toFixed(2);
        if (shipEl) shipEl.textContent = sym + shipping.toFixed(2);
        if (grandEl) grandEl.textContent = sym + grand.toFixed(2);
    };

    window.blkDcoSubmitOrder = function() {
        const errBox = document.getElementById('blk-dco-error');
        const btn = document.getElementById('blk-dco-submit-btn');
        errBox.style.display = 'none';

        const selectedProducts = [];
        document.querySelectorAll('.blk-dco-prod-card').forEach(function(card) {
            if (!card.querySelector('.blk-dco-prod-check')?.checked) return;
            selectedProducts.push({
                product_id: parseInt(card.getAttribute('data-product-id'), 10),
                variant: card.querySelector('.blk-dco-variant')?.value || '',
                quantity: Math.max(1, parseInt(card.querySelector('.blk-dco-qty-input')?.value || '1', 10))
            });
        });

        const selectedGroups = [];
        document.querySelectorAll('.blk-dco-group-card').forEach(function(card) {
            if (!card.querySelector('.blk-dco-group-check')?.checked) return;
            const slots = {};
            card.querySelectorAll('.blk-dco-slot-row').forEach(function(row) {
                const sid = row.getAttribute('data-slot-id');
                slots[sid] = {
                    product_id: parseInt(row.querySelector('.blk-dco-slot-prod')?.value || '0', 10),
                    variant: row.querySelector('.blk-dco-slot-variant')?.value || ''
                };
            });
            selectedGroups.push({
                group_product_id: parseInt(card.getAttribute('data-group-id'), 10),
                quantity: Math.max(1, parseInt(card.querySelector('.blk-dco-qty-input')?.value || '1', 10)),
                slots: slots
            });
        });

        if (!selectedProducts.length && !selectedGroups.length) {
            errBox.textContent = '{{ translate('Please select at least one product or bundle.') }}';
            errBox.style.display = 'block';
            return;
        }

        const payload = {
            _token: csrfToken,
            name: document.getElementById('blk-dco-name').value.trim(),
            phone: document.getElementById('blk-dco-phone').value.trim(),
            address: document.getElementById('blk-dco-address').value.trim(),
            deliveryOption: document.querySelector('input[name="deliveryOption"]:checked')?.value || 'insideDhaka',
            payment_option: document.querySelector('input[name="payment_option"]:checked')?.value || 'cash_on_delivery',
            selected_products: selectedProducts,
            selected_groups: selectedGroups
        };

        btn.disabled = true;
        const origText = btn.textContent;
        btn.textContent = '{{ translate('Placing Order...') }}';

        fetch(directOrderUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(payload)
        })
        .then(async function(res) {
            const data = await res.json();
            if (!res.ok || !data.success) {
                throw new Error(data.message || '{{ translate('Order failed. Please check your details.') }}');
            }
            if (data.mode === 'redirect' && data.redirect_url) {
                window.location.href = data.redirect_url;
                return;
            }
            document.getElementById('blk-dco-res-code').textContent = data.order_code || '';
            document.getElementById('blk-dco-res-name').textContent = data.customer_name || '';
            document.getElementById('blk-dco-res-phone').textContent = data.phone || '';
            document.getElementById('blk-dco-res-address').textContent = data.address || '';
            document.getElementById('blk-dco-res-date').textContent = data.order_date || '';
            document.getElementById('blk-dco-res-payment').textContent = data.payment_method || '';
            document.getElementById('blk-dco-res-subtotal').textContent = data.subtotal || '';
            document.getElementById('blk-dco-res-shipping').textContent = data.delivery_charge || '';
            document.getElementById('blk-dco-res-total').textContent = data.grand_total || '';
            if (data.track_url) document.getElementById('blk-dco-res-track').href = data.track_url;

            const itemsBox = document.getElementById('blk-dco-res-items');
            itemsBox.innerHTML = (data.items || []).map(function(it) {
                const imgHtml = it.image
                    ? '<img src="' + it.image + '" alt="" style="width:46px;height:54px;object-fit:cover;border-radius:8px;border:1px solid rgba(212,175,106,0.35);flex-shrink:0;">'
                    : '';
                let slotsHtml = '';
                if (Array.isArray(it.slot_items) && it.slot_items.length) {
                    slotsHtml = '<div style="margin-top:8px;padding-top:8px;border-top:1px dashed rgba(255,255,255,0.12);display:flex;flex-direction:column;gap:6px;">' +
                        it.slot_items.map(function(s) {
                            const sImg = s.image
                                ? '<img src="' + s.image + '" alt="" style="width:32px;height:38px;object-fit:cover;border-radius:6px;border:1px solid rgba(255,255,255,0.15);flex-shrink:0;">'
                                : '';
                            const freeTag = s.is_free
                                ? ' <span style="background:rgba(47,133,90,0.28);color:#68d391;font-size:10px;padding:1px 6px;border-radius:999px;font-weight:600;">FREE</span>'
                                : '';
                            return '<div style="display:flex;align-items:center;gap:8px;font-size:12px;color:rgba(244,240,232,0.88);">' +
                                sImg +
                                '<div><div>' + s.name + freeTag + '</div>' +
                                (s.variant ? '<div style="font-size:11px;color:rgba(244,240,232,0.6);">Size/Variant: ' + s.variant + '</div>' : '') +
                                '</div></div>';
                        }).join('') +
                    '</div>';
                }
                return '<div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:10px;padding:10px;margin-bottom:8px;">' +
                    '<div style="display:flex;align-items:center;justify-content:space-between;gap:10px;">' +
                        '<div style="display:flex;align-items:center;gap:10px;">' +
                            imgHtml +
                            '<div>' +
                                '<div style="font-weight:600;color:#fff;">' + it.name + '</div>' +
                                '<div style="font-size:11.5px;color:rgba(244,240,232,0.68);">' +
                                    (it.variant ? it.variant + ' · ' : '') + 'Qty: ' + it.quantity +
                                '</div>' +
                            '</div>' +
                        '</div>' +
                        '<div style="font-weight:600;color:#f0d084;white-space:nowrap;">' + sym + Number(it.subtotal).toFixed(2) + '</div>' +
                    '</div>' +
                    slotsHtml +
                '</div>';
            }).join('');

            document.getElementById('blk-dco-success-modal').classList.add('is-open');
        })
        .catch(function(err) {
            errBox.textContent = err.message || '{{ translate('Something went wrong.') }}';
            errBox.style.display = 'block';
        })
        .finally(function() {
            btn.disabled = false;
            btn.textContent = origText;
        });
    };

    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.blk-dco-slot-prod').forEach(blkDcoPopulateSlotVariants);
        blkDcoRecalc();
    });
})();
</script>
@endif
