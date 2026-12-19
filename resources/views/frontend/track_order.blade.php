@extends('frontend.layouts.app')

@section('content')
<style>
    .blk-track-page {
        background: #f4f0e8;
        min-height: calc(100vh - 140px);
        padding: 44px 0 72px;
        color: #161412;
    }
    .blk-track-hero {
        text-align: center;
        max-width: 680px;
        margin: 0 auto 32px;
    }
    .blk-track-eyebrow {
        display: inline-block;
        font-family: var(--blk-mono, 'IBM Plex Mono', monospace);
        font-size: 11px;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: #9e7422;
        margin-bottom: 10px;
    }
    .blk-track-title {
        font-family: var(--blk-serif, 'Cormorant Garamond', Georgia, serif);
        font-size: clamp(32px, 4.5vw, 46px);
        font-weight: 500;
        color: #11100f;
        margin: 0 0 10px;
        line-height: 1.1;
    }
    .blk-track-sub {
        font-size: 14px;
        color: #6b6358;
        margin: 0;
    }

    /* Search Card */
    .blk-track-search-card {
        max-width: 680px;
        margin: 0 auto 36px;
        background: #ffffff;
        border: 1px solid rgba(17, 16, 15, 0.1);
        border-radius: 16px;
        padding: 10px;
        box-shadow: 0 14px 36px rgba(17, 16, 15, 0.06);
    }
    .blk-track-search-form {
        display: flex;
        gap: 10px;
        align-items: center;
    }
    .blk-track-input-wrap {
        flex: 1;
        position: relative;
        display: flex;
        align-items: center;
    }
    .blk-track-input-wrap i {
        position: absolute;
        left: 16px;
        font-size: 18px;
        color: #9e7422;
    }
    .blk-track-input {
        width: 100%;
        border: 1px solid transparent;
        background: #faf8f4;
        border-radius: 11px;
        padding: 13px 16px 13px 44px;
        font-size: 14px;
        color: #11100f;
        outline: none;
        transition: border-color 0.2s ease, background 0.2s ease;
    }
    .blk-track-input:focus {
        border-color: #b8892c;
        background: #ffffff;
    }
    .blk-track-btn {
        background: #11100f;
        color: #ebd096;
        border: 1px solid #11100f;
        border-radius: 11px;
        padding: 13px 26px;
        font-family: var(--blk-mono, 'IBM Plex Mono', monospace);
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        cursor: pointer;
        white-space: nowrap;
        transition: all 0.2s ease;
    }
    .blk-track-btn:hover {
        background: #b8892c;
        border-color: #b8892c;
        color: #ffffff;
    }

    /* Main Result Card */
    .blk-track-shell {
        max-width: 980px;
        margin: 0 auto;
    }
    .blk-track-banner {
        background: #11100f;
        color: #f5f1e8;
        border-radius: 18px 18px 0 0;
        padding: 24px 28px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        border-bottom: 2px solid #b8892c;
    }
    .blk-track-code-label {
        font-family: var(--blk-mono, 'IBM Plex Mono', monospace);
        font-size: 10px;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: rgba(245, 241, 232, 0.6);
        margin-bottom: 4px;
    }
    .blk-track-code-val {
        font-family: var(--blk-mono, 'IBM Plex Mono', monospace);
        font-size: 20px;
        font-weight: 600;
        color: #f0d084;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .blk-track-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        background: rgba(212, 175, 106, 0.18);
        color: #f0d084;
        border: 1px solid rgba(212, 175, 106, 0.45);
    }
    .blk-track-status-pill.is-delivered {
        background: rgba(47, 133, 90, 0.22);
        color: #68d391;
        border-color: rgba(104, 211, 145, 0.45);
    }
    .blk-track-status-pill.is-cancelled {
        background: rgba(229, 62, 62, 0.2);
        color: #fc8181;
        border-color: rgba(252, 129, 129, 0.45);
    }

    /* Progress Stepper */
    .blk-track-stepper-card {
        background: #ffffff;
        padding: 28px 28px 24px;
        border-left: 1px solid rgba(17, 16, 15, 0.08);
        border-right: 1px solid rgba(17, 16, 15, 0.08);
        border-bottom: 1px solid rgba(17, 16, 15, 0.08);
    }
    .blk-track-steps {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        position: relative;
    }
    .blk-track-step {
        text-align: center;
        position: relative;
        z-index: 2;
    }
    .blk-track-step-circle {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        margin: 0 auto 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        background: #f4f0e8;
        color: #9b9286;
        border: 2px solid #e4ddd0;
        transition: all 0.25s ease;
    }
    .blk-track-step.is-done .blk-track-step-circle {
        background: #11100f;
        color: #f0d084;
        border-color: #11100f;
    }
    .blk-track-step.is-current .blk-track-step-circle {
        background: #b8892c;
        color: #ffffff;
        border-color: #b8892c;
        box-shadow: 0 0 0 6px rgba(184, 137, 44, 0.18);
    }
    .blk-track-step-label {
        font-size: 13px;
        font-weight: 600;
        color: #8c8377;
    }
    .blk-track-step.is-done .blk-track-step-label,
    .blk-track-step.is-current .blk-track-step-label {
        color: #11100f;
    }

    /* Info Grid */
    .blk-track-info-grid {
        background: #ffffff;
        border: 1px solid rgba(17, 16, 15, 0.08);
        border-top: 0;
        border-radius: 0 0 18px 18px;
        padding: 24px 28px;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px 32px;
        margin-bottom: 24px;
        box-shadow: 0 14px 36px rgba(17, 16, 15, 0.05);
    }
    .blk-track-info-block h6 {
        font-family: var(--blk-mono, 'IBM Plex Mono', monospace);
        font-size: 11px;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: #9e7422;
        margin-bottom: 12px;
    }
    .blk-track-kv {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 7px 0;
        border-bottom: 1px dashed rgba(17, 16, 15, 0.08);
        font-size: 13.5px;
    }
    .blk-track-kv:last-child { border-bottom: 0; }
    .blk-track-kv span { color: #6b6358; }
    .blk-track-kv strong { color: #11100f; text-align: right; font-weight: 600; }

    /* Product & Bundle Cards */
    .blk-track-section-head {
        font-family: var(--blk-mono, 'IBM Plex Mono', monospace);
        font-size: 11px;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: #6b6358;
        margin: 0 0 12px 4px;
    }
    .blk-track-item-card {
        background: #ffffff;
        border: 1px solid rgba(17, 16, 15, 0.09);
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 16px;
        box-shadow: 0 8px 24px rgba(17, 16, 15, 0.04);
    }
    .blk-track-prod-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }
    .blk-track-prod-left {
        display: flex;
        align-items: center;
        gap: 16px;
        min-width: 0;
    }
    .blk-track-thumb {
        width: 72px;
        height: 86px;
        border-radius: 10px;
        object-fit: cover;
        background: #f4f0e8;
        border: 1px solid rgba(17, 16, 15, 0.08);
        flex-shrink: 0;
    }
    .blk-track-bundle-badge {
        display: inline-block;
        background: #11100f;
        color: #f0d084;
        font-family: var(--blk-mono, 'IBM Plex Mono', monospace);
        font-size: 10px;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        padding: 3px 9px;
        border-radius: 999px;
        margin-bottom: 6px;
    }
    .blk-track-prod-name {
        font-size: 16px;
        font-weight: 600;
        color: #11100f;
        margin: 0 0 4px;
    }
    .blk-track-prod-meta {
        font-size: 13px;
        color: #6b6358;
    }
    .blk-track-price {
        font-family: var(--blk-mono, 'IBM Plex Mono', monospace);
        font-size: 16px;
        font-weight: 600;
        color: #11100f;
        white-space: nowrap;
    }
    .blk-track-slots {
        margin-top: 16px;
        padding-top: 14px;
        border-top: 1px dashed rgba(17, 16, 15, 0.12);
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }
    .blk-track-slot-item {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #faf8f4;
        border: 1px solid rgba(17, 16, 15, 0.06);
        border-radius: 11px;
        padding: 10px 12px;
    }
    .blk-track-slot-thumb {
        width: 46px;
        height: 56px;
        border-radius: 8px;
        object-fit: cover;
        flex-shrink: 0;
        background: #eee7da;
    }
    .blk-track-free-pill {
        display: inline-block;
        background: rgba(47, 133, 90, 0.14);
        color: #2f855a;
        font-size: 10px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 999px;
        margin-left: 6px;
        text-transform: uppercase;
    }

    /* Not Found */
    .blk-track-empty {
        max-width: 580px;
        margin: 0 auto;
        background: #ffffff;
        border: 1px solid rgba(17, 16, 15, 0.08);
        border-radius: 16px;
        padding: 36px 24px;
        text-align: center;
    }

    @media (max-width: 767px) {
        .blk-track-page { padding: 28px 0 56px; }
        .blk-track-search-form { flex-direction: column; }
        .blk-track-btn { width: 100%; }
        .blk-track-banner { padding: 20px; }
        .blk-track-info-grid { grid-template-columns: 1fr; padding: 20px; }
        .blk-track-steps { grid-template-columns: repeat(2, 1fr); gap: 18px 10px; }
        .blk-track-slots { grid-template-columns: 1fr; }
        .blk-track-prod-row { flex-direction: column; align-items: flex-start; }
    }
</style>

<section class="blk-track-page">
    <div class="container">
        <!-- Hero Header -->
        <div class="blk-track-hero">
            <span class="blk-track-eyebrow">{{ translate('Blackin Concierge · Live Order Tracking') }}</span>
            <h1 class="blk-track-title">{{ translate('Track Your Order') }}</h1>
            <p class="blk-track-sub">{{ translate('Enter your Order Code to view live delivery progress, ordered items, and shipping details.') }}</p>
        </div>

        <!-- Search Form -->
        <div class="blk-track-search-card">
            <form class="blk-track-search-form" action="{{ route('orders.track') }}" method="GET">
                <div class="blk-track-input-wrap">
                    <i class="las la-search"></i>
                    <input type="text"
                           class="blk-track-input"
                           placeholder="{{ translate('Enter Order Code (e.g. 20261219-16062199)') }}"
                           name="order_code"
                           value="{{ request('order_code') }}"
                           required>
                </div>
                <button type="submit" class="blk-track-btn">
                    {{ translate('Track Order') }} →
                </button>
            </form>
        </div>

        @isset($order)
            @php
                $shipping_address = json_decode($order->shipping_address);
                $status = strtolower((string) $order->delivery_status);
                $stepIndex = 0;
                if (in_array($status, ['confirmed'])) $stepIndex = 1;
                elseif (in_array($status, ['picked_up', 'on_the_way'])) $stepIndex = 2;
                elseif ($status === 'delivered') $stepIndex = 3;
                $isCancelled = ($status === 'cancelled');

                $itemsSubtotal = $order->orderDetails->sum('price') + $order->orderDetails->sum('tax');
                $shippingTotal = $order->orderDetails->sum('shipping_cost');

                // Group order details by combo_id + combination hash
                $groupedDetails = [];
                $ungroupedDetails = [];
                if ($order->orderDetails && $order->orderDetails->count() > 0) {
                    $itemsByCombo = [];
                    foreach ($order->orderDetails as $orderDetail) {
                        $comboId = $orderDetail->combo_id ?? null;
                        if ($comboId != null) {
                            $itemsByCombo[$comboId][] = $orderDetail;
                        } else {
                            $ungroupedDetails[] = $orderDetail;
                        }
                    }
                    foreach ($itemsByCombo as $comboId => $items) {
                        $groupProduct = null;
                        try { $groupProduct = \App\Models\GroupProduct::find($comboId); } catch (\Exception $e) {}
                        $itemsByHash = [];
                        foreach ($items as $item) {
                            $hashKey = !empty($item->group_product_slot_combination_hash) ? $item->group_product_slot_combination_hash : 'no_hash';
                            $itemsByHash[$hashKey][] = $item;
                        }
                        foreach ($itemsByHash as $hashKey => $hashItems) {
                            $groupedDetails[$comboId . '_' . $hashKey] = [
                                'group_product' => $groupProduct,
                                'items' => $hashItems,
                            ];
                        }
                    }
                }
            @endphp

            <div class="blk-track-shell">
                <!-- Dark Obsidian Order Header -->
                <div class="blk-track-banner">
                    <div>
                        <div class="blk-track-code-label">{{ translate('Order Code') }}</div>
                        <div class="blk-track-code-val">
                            <span>{{ $order->code }}</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                        <span class="blk-track-status-pill {{ $status === 'delivered' ? 'is-delivered' : ($isCancelled ? 'is-cancelled' : '') }}">
                            <i class="las {{ $status === 'delivered' ? 'la-check-circle' : ($isCancelled ? 'la-times-circle' : 'la-shipping-fast') }}"></i>
                            {{ translate(ucfirst(str_replace('_', ' ', $order->delivery_status))) }}
                        </span>
                    </div>
                </div>

                <!-- 4-Step Live Delivery Timeline -->
                @if (!$isCancelled)
                    <div class="blk-track-stepper-card">
                        <div class="blk-track-steps">
                            @php
                                $timeline = [
                                    ['icon' => 'la-file-alt', 'label' => translate('Order Placed')],
                                    ['icon' => 'la-check-double', 'label' => translate('Confirmed')],
                                    ['icon' => 'la-truck', 'label' => translate('On The Way')],
                                    ['icon' => 'la-box-open', 'label' => translate('Delivered')],
                                ];
                            @endphp
                            @foreach ($timeline as $idx => $st)
                                <div class="blk-track-step {{ $idx < $stepIndex ? 'is-done' : ($idx === $stepIndex ? 'is-current' : '') }}">
                                    <div class="blk-track-step-circle">
                                        <i class="las {{ $st['icon'] }}"></i>
                                    </div>
                                    <div class="blk-track-step-label">{{ $st['label'] }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Customer & Order Info Grid -->
                <div class="blk-track-info-grid">
                    <div class="blk-track-info-block">
                        <h6>{{ translate('Customer & Delivery Details') }}</h6>
                        <div class="blk-track-kv">
                            <span>{{ translate('Customer') }}</span>
                            <strong>{{ $shipping_address->name ?? translate('N/A') }}</strong>
                        </div>
                        @if (!empty($shipping_address->phone))
                            <div class="blk-track-kv">
                                <span>{{ translate('Phone') }}</span>
                                <strong>{{ $shipping_address->phone }}</strong>
                            </div>
                        @endif
                        @if ($order->user_id != null && $order->user && $order->user->email)
                            <div class="blk-track-kv">
                                <span>{{ translate('Email') }}</span>
                                <strong>{{ $order->user->email }}</strong>
                            </div>
                        @endif
                        <div class="blk-track-kv">
                            <span>{{ translate('Shipping Address') }}</span>
                            <strong>
                                @if ($shipping_address)
                                    {{ $shipping_address->address ?? '' }}
                                    @if (!empty($shipping_address->city)), {{ $shipping_address->city }}@endif
                                    @if (!empty($shipping_address->state)), {{ $shipping_address->state }}@endif
                                    @if (!empty($shipping_address->country)), {{ $shipping_address->country }}@endif
                                @else
                                    {{ translate('N/A') }}
                                @endif
                            </strong>
                        </div>
                    </div>

                    <div class="blk-track-info-block">
                        <h6>{{ translate('Order & Payment Summary') }}</h6>
                        <div class="blk-track-kv">
                            <span>{{ translate('Order Date') }}</span>
                            <strong>{{ date('d M Y, h:i A', $order->date) }}</strong>
                        </div>
                        <div class="blk-track-kv">
                            <span>{{ translate('Payment Method') }}</span>
                            <strong>{{ translate(ucfirst(str_replace('_', ' ', $order->payment_type))) }}</strong>
                        </div>
                        <div class="blk-track-kv">
                            <span>{{ translate('Items Subtotal') }}</span>
                            <strong>{{ single_price($itemsSubtotal) }}</strong>
                        </div>
                        <div class="blk-track-kv">
                            <span>{{ translate('Delivery Charge') }}</span>
                            <strong>{{ single_price($shippingTotal) }}</strong>
                        </div>
                        @if ($order->tracking_code)
                            <div class="blk-track-kv">
                                <span>{{ translate('Tracking Code') }}</span>
                                <strong>{{ $order->tracking_code }}</strong>
                            </div>
                        @endif
                        <div class="blk-track-kv">
                            <span style="font-weight:600; color:#11100f;">{{ translate('Total Payable') }}</span>
                            <strong style="color:#9e7422; font-size:15px;">{{ single_price($order->grand_total) }}</strong>
                        </div>
                    </div>
                </div>

                <!-- Ordered Items -->
                <div class="blk-track-section-head">{{ translate('Ordered Items') }}</div>

                <!-- Group Products (Bundles) -->
                @foreach ($groupedDetails as $groupData)
                    @php
                        $groupProduct = $groupData['group_product'];
                        $groupItems = collect($groupData['items']);
                        $groupTotalPrice = $groupItems->sum(fn($it) => $it->price);
                        $bundleThumb = $groupProduct ? uploaded_asset($groupProduct->thumbnail_img) : static_asset('assets/img/placeholder.jpg');
                    @endphp
                    <div class="blk-track-item-card">
                        <div class="blk-track-prod-row">
                            <div class="blk-track-prod-left">
                                <img src="{{ $bundleThumb }}" alt="{{ $groupProduct ? $groupProduct->name : translate('Bundle') }}" class="blk-track-thumb">
                                <div>
                                    <span class="blk-track-bundle-badge">{{ translate('Bundle Package') }}</span>
                                    <h5 class="blk-track-prod-name">{{ $groupProduct ? $groupProduct->name : translate('Bundle Deal') }}</h5>
                                    <div class="blk-track-prod-meta">{{ $groupItems->count() }} {{ translate('items included') }}</div>
                                </div>
                            </div>
                            <div class="blk-track-price">{{ single_price($groupTotalPrice) }}</div>
                        </div>

                        <div class="blk-track-slots">
                            @foreach ($groupItems as $item)
                                @php
                                    $p = $item->product;
                                    $pImg = $p ? uploaded_asset($p->thumbnail_img) : static_asset('assets/img/placeholder.jpg');
                                    $isFree = ((float) $item->price <= 0);
                                @endphp
                                <div class="blk-track-slot-item">
                                    <img src="{{ $pImg }}" alt="{{ $p ? $p->getTranslation('name') : '' }}" class="blk-track-slot-thumb">
                                    <div style="min-width:0;">
                                        <div style="font-size:13.5px; font-weight:600; color:#11100f;">
                                            {{ $p ? $p->getTranslation('name') : translate('Product') }}
                                            @if ($isFree)
                                                <span class="blk-track-free-pill">{{ translate('Free') }}</span>
                                            @endif
                                        </div>
                                        <div style="font-size:12px; color:#6b6358;">
                                            @if ($item->variation)
                                                {{ translate('Variant') }}: <strong>{{ $item->variation }}</strong> ·
                                            @endif
                                            {{ translate('Qty') }}: <strong>{{ $item->quantity }}</strong>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <!-- Regular Products -->
                @foreach ($ungroupedDetails as $orderDetail)
                    @php
                        $p = $orderDetail->product;
                        $pImg = $p ? uploaded_asset($p->thumbnail_img) : static_asset('assets/img/placeholder.jpg');
                    @endphp
                    <div class="blk-track-item-card">
                        <div class="blk-track-prod-row">
                            <div class="blk-track-prod-left">
                                <img src="{{ $pImg }}" alt="{{ $p ? $p->getTranslation('name') : '' }}" class="blk-track-thumb">
                                <div>
                                    <h5 class="blk-track-prod-name">{{ $p ? $p->getTranslation('name') : translate('Product Unavailable') }}</h5>
                                    <div class="blk-track-prod-meta">
                                        @if ($orderDetail->variation)
                                            {{ translate('Variant') }}: <strong>{{ $orderDetail->variation }}</strong> ·
                                        @endif
                                        {{ translate('Qty') }}: <strong>{{ $orderDetail->quantity }}</strong>
                                    </div>
                                </div>
                            </div>
                            <div class="blk-track-price">{{ single_price($orderDetail->price + $orderDetail->tax) }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        @elseif (request()->filled('order_code'))
            <div class="blk-track-empty">
                <i class="las la-box-open" style="font-size:44px; color:#b8892c; margin-bottom:10px;"></i>
                <h4 style="font-family:var(--blk-serif,Georgia,serif); font-size:26px; margin-bottom:6px;">{{ translate('Order Not Found') }}</h4>
                <p style="font-size:14px; color:#6b6358; margin-bottom:0;">
                    {{ translate('We could not find an order matching') }} <strong>{{ request('order_code') }}</strong>. {{ translate('Please check your Order Code and try again.') }}
                </p>
            </div>
        @endif
    </div>
</section>
@endsection
