{{-- Global Slide-Out Cart Sidenav Drawer (Works for Regular Products & Group/Bundle Products) --}}
<div id="blk-cart-drawer-backdrop" class="blk-cart-backdrop" onclick="closeCartDrawer()" aria-hidden="true"></div>
<aside id="blk-cart-drawer" class="blk-cart-drawer" role="dialog" aria-modal="true" aria-label="{{ translate('Shopping Cart') }}" aria-hidden="true">
    <div id="blk-cart-drawer-loading" class="blk-drawer-loading" style="display: none;">
        <div class="blk-drawer-spinner"></div>
    </div>
    <div id="blk-cart-drawer-content" class="blk-drawer-content-wrap">
        @include('frontend.partials.cart.cart_drawer_items')
    </div>
</aside>

<style>
    .blk-cart-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(10, 10, 10, 0.56);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        z-index: 10040;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 0.32s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.32s ease;
    }

    .blk-cart-backdrop.is-open {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    .blk-cart-drawer {
        position: fixed;
        top: 0;
        right: 0;
        bottom: 0;
        width: min(440px, 100vw);
        background: #faf8f4;
        color: #121110;
        z-index: 10050;
        transform: translateX(100%);
        transition: transform 0.36s cubic-bezier(0.22, 1, 0.36, 1);
        box-shadow: -16px 0 48px rgba(0, 0, 0, 0.24);
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .blk-cart-drawer.is-open {
        transform: translateX(0);
    }

    body.blk-drawer-locked {
        overflow: hidden !important;
    }

    .blk-drawer-content-wrap,
    .blk-cart-drawer-payload {
        display: flex;
        flex-direction: column;
        height: 100%;
        min-height: 0;
    }

    .blk-drawer-loading {
        position: absolute;
        inset: 0;
        background: rgba(250, 248, 244, 0.65);
        z-index: 20;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .blk-drawer-spinner {
        width: 30px;
        height: 30px;
        border: 2px solid rgba(18, 17, 16, 0.15);
        border-top-color: #b8860b;
        border-radius: 50%;
        animation: blk-spin 0.65s linear infinite;
    }

    @keyframes blk-spin {
        to { transform: rotate(360deg); }
    }

    /* Header */
    .blk-drawer-header {
        background: #0a0a0a;
        color: #fff;
        padding: 1.25rem 1.4rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid rgba(184, 134, 11, 0.3);
        flex-shrink: 0;
    }

    .blk-drawer-eyebrow {
        display: block;
        font-size: 10px;
        letter-spacing: 0.22em;
        text-transform: uppercase;
        color: #d4a84b;
        margin-bottom: 3px;
    }

    .blk-drawer-title {
        margin: 0;
        font-size: 20px;
        font-weight: 600;
        letter-spacing: 0.02em;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #fff;
    }

    .blk-drawer-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 24px;
        height: 24px;
        padding: 0 7px;
        font-size: 11px;
        font-weight: 700;
        background: #b8860b;
        color: #fff;
        border-radius: 999px;
    }

    .blk-drawer-close {
        width: 36px;
        height: 36px;
        border: 1px solid rgba(255, 255, 255, 0.18);
        background: transparent;
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
    }

    .blk-drawer-close svg {
        width: 17px;
        height: 17px;
    }

    .blk-drawer-close:hover {
        background: #b8860b;
        border-color: #b8860b;
        transform: rotate(90deg);
    }

    /* Body */
    .blk-drawer-body {
        flex: 1 1 auto;
        overflow-y: auto;
        padding: 1rem 1.25rem;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .blk-drawer-item {
        background: #fff;
        border: 1px solid rgba(18, 17, 16, 0.09);
        padding: 14px;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .blk-drawer-item:hover {
        border-color: rgba(184, 134, 11, 0.35);
        box-shadow: 0 6px 18px rgba(18, 17, 16, 0.05);
    }

    .blk-drawer-item--bundle {
        border-left: 3px solid #b8860b;
    }

    .blk-drawer-item-top {
        display: flex;
        gap: 12px;
        align-items: flex-start;
    }

    .blk-drawer-thumb {
        width: 72px;
        height: 86px;
        flex-shrink: 0;
        background: #f0ece4;
        overflow: hidden;
        display: block;
    }

    .blk-drawer-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .blk-drawer-info {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 86px;
    }

    .blk-drawer-info-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 8px;
    }

    .blk-bundle-pill {
        display: inline-block;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: #b8860b;
        background: rgba(184, 134, 11, 0.1);
        padding: 2px 7px;
        margin-bottom: 4px;
    }

    .blk-drawer-name {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        font-size: 13.5px;
        font-weight: 600;
        line-height: 1.35;
        color: #121110;
        text-decoration: none;
        margin: 0;
    }

    .blk-drawer-name:hover {
        color: #b8860b;
    }

    .blk-drawer-var {
        font-size: 11.5px;
        color: #6c655a;
        margin-top: 3px;
    }

    .blk-drawer-remove {
        border: none;
        background: transparent;
        color: #8c857b;
        padding: 2px 4px;
        font-size: 17px;
        cursor: pointer;
        line-height: 1;
        flex-shrink: 0;
        transition: color 0.2s ease;
    }

    .blk-drawer-remove:hover {
        color: #c82333;
    }

    .blk-drawer-controls {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 10px;
        gap: 10px;
    }

    .blk-qty-stepper {
        display: inline-flex;
        align-items: center;
        border: 1px solid rgba(18, 17, 16, 0.18);
        background: #faf8f4;
    }

    .blk-qty-btn {
        width: 28px;
        height: 28px;
        border: none;
        background: transparent;
        color: #121110;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background 0.15s ease, color 0.15s ease;
    }

    .blk-qty-btn:hover {
        background: #121110;
        color: #fff;
    }

    .blk-qty-val {
        min-width: 28px;
        text-align: center;
        font-size: 12.5px;
        font-weight: 600;
        color: #121110;
    }

    .blk-drawer-price-col {
        text-align: right;
    }

    .blk-drawer-price {
        display: block;
        font-size: 14px;
        font-weight: 700;
        color: #121110;
    }

    .blk-drawer-unit {
        display: block;
        font-size: 10.5px;
        color: #7a7368;
    }

    /* Bundle Sub-items */
    .blk-bundle-subitems {
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px dashed rgba(18, 17, 16, 0.12);
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .blk-bundle-subitem {
        display: flex;
        align-items: center;
        gap: 9px;
        background: #faf8f4;
        padding: 6px 8px;
    }

    .blk-bundle-subitem img {
        width: 36px;
        height: 36px;
        object-fit: cover;
        flex-shrink: 0;
    }

    .blk-bundle-subitem-info {
        flex: 1;
        min-width: 0;
    }

    .blk-bundle-subitem-name {
        font-size: 11.5px;
        font-weight: 600;
        color: #121110;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .blk-bundle-subitem-var {
        font-size: 10.5px;
        color: #6c655a;
    }

    .blk-bundle-subitem-price {
        font-size: 11.5px;
        font-weight: 600;
        color: #121110;
        flex-shrink: 0;
    }

    /* Footer */
    .blk-drawer-footer {
        background: #fff;
        border-top: 1px solid rgba(18, 17, 16, 0.1);
        padding: 1.15rem 1.4rem 1.35rem;
        flex-shrink: 0;
    }

    .blk-drawer-subtotal-row {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        margin-bottom: 4px;
    }

    .blk-drawer-subtotal-label {
        font-size: 12px;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: #6c655a;
        font-weight: 600;
    }

    .blk-drawer-subtotal-val {
        font-size: 20px;
        font-weight: 700;
        color: #121110;
    }

    .blk-drawer-shipping-note {
        font-size: 11.5px;
        color: #7a7368;
        margin: 0 0 14px;
    }

    .blk-drawer-checkout-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
        padding: 13px 18px;
        background: #0a0a0a;
        color: #fff !important;
        border: none;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        text-decoration: none !important;
        cursor: pointer;
        transition: background 0.22s ease, transform 0.2s ease;
    }

    .blk-drawer-checkout-btn:hover {
        background: #b8860b;
        color: #fff !important;
    }

    .blk-drawer-continue-btn {
        display: block;
        width: 100%;
        margin-top: 9px;
        padding: 9px;
        background: transparent;
        border: 1px solid rgba(18, 17, 16, 0.18);
        color: #121110;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        cursor: pointer;
        transition: border-color 0.2s ease, color 0.2s ease;
    }

    .blk-drawer-continue-btn:hover {
        border-color: #121110;
        color: #b8860b;
    }

    /* Empty State */
    .blk-drawer-empty {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 2.5rem 2rem;
    }

    .blk-drawer-empty-icon {
        width: 68px;
        height: 68px;
        border-radius: 50%;
        border: 1px solid rgba(184, 134, 11, 0.35);
        background: rgba(184, 134, 11, 0.08);
        color: #b8860b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        margin-bottom: 16px;
    }

    .blk-drawer-empty h4 {
        font-size: 18px;
        font-weight: 600;
        margin: 0 0 6px;
        color: #121110;
    }

    .blk-drawer-empty p {
        font-size: 13px;
        color: #6c655a;
        margin: 0 0 22px;
        max-width: 28ch;
    }
</style>

<script>
    function openCartDrawer() {
        var drawer = document.getElementById('blk-cart-drawer');
        var backdrop = document.getElementById('blk-cart-drawer-backdrop');
        if (!drawer || !backdrop) return;
        drawer.classList.add('is-open');
        backdrop.classList.add('is-open');
        drawer.setAttribute('aria-hidden', 'false');
        backdrop.setAttribute('aria-hidden', 'false');
        document.body.classList.add('blk-drawer-locked');
    }

    function closeCartDrawer() {
        var drawer = document.getElementById('blk-cart-drawer');
        var backdrop = document.getElementById('blk-cart-drawer-backdrop');
        if (!drawer || !backdrop) return;
        drawer.classList.remove('is-open');
        backdrop.classList.remove('is-open');
        drawer.setAttribute('aria-hidden', 'true');
        backdrop.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('blk-drawer-locked');
    }

    function toggleCartDrawer() {
        var drawer = document.getElementById('blk-cart-drawer');
        if (drawer && drawer.classList.contains('is-open')) {
            closeCartDrawer();
        } else {
            openCartDrawer();
        }
    }

    function setCartDrawerLoading(isLoading) {
        var loader = document.getElementById('blk-cart-drawer-loading');
        if (loader) {
            loader.style.display = isLoading ? 'flex' : 'none';
        }
    }

    function updateDrawerCartQty(cartId, newQty) {
        if (!cartId || newQty < 1) return;
        setCartDrawerLoading(true);
        $.post('{{ route('cart.updateQuantity') }}', {
            _token: AIZ.data.csrf,
            id: cartId,
            quantity: newQty
        }, function(data) {
            if (typeof data === 'string') {
                try { data = JSON.parse(data); } catch (e) {}
            }
            if (data && data.nav_cart_view) {
                updateNavCart(data.nav_cart_view, data.cart_count);
            }
            if (data && data.cart_view && $('#cart-details').length) {
                $('#cart-details').html(data.cart_view);
            }
        }).fail(function() {
            if (typeof AIZ !== 'undefined' && AIZ.plugins && AIZ.plugins.notify) {
                AIZ.plugins.notify('danger', "{{ translate('Could not update quantity') }}");
            }
        }).always(function() {
            setCartDrawerLoading(false);
        });
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            var drawer = document.getElementById('blk-cart-drawer');
            if (drawer && drawer.classList.contains('is-open')) {
                closeCartDrawer();
            }
        }
    });
</script>
