<style>
    .cart_btn_checkout_wrap {
        display: flex;
        gap: 10px;
    }

    .cart_btn_checkout_wrap a {
        flex: 1;
        width: 50%;
        text-align: center;
        display: block;
    }
</style>

<div class="add_cart_modal" id="add_cart_modal">
    <div class="add_cart_modal_bg" id="add_cart_modal_bg"></div>
    <div class="add_cart_modal_inner">
        <div class="add_cart_modal_head" id="add_cart_modal_head">
            <div class="add_cart_left_top">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="h-4 w-4" data-sentry-element="ShoppingCart" data-sentry-source-file="CartHeader.tsx">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
                <div class="right_txt_add">
                    <span>Your Mini Cart</span>
                    <span>·</span>
                    <span class="txt_right">( <span id="carttotalItem" class="cart_list_top">0</span> items )</span>
                </div>
            </div>
            <button id="btn_close_top" class="btn_close_cart">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="h-6 w-6 text-coal-dark" data-sentry-element="X" data-sentry-source-file="CartHeader.tsx">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>
        <div class="promotion-banner-txt">
            <p><strong>Loved &amp; Trusted by 1,00,000+ Customers</strong></p>
        </div>
        <div class="cart_main_inner cart_items_list_pop">
        </div>
        <div class="mini_cart_footer">
            <div class="footer_cart_subtotal">
                <div class="footer_cart_subtotal_txt"><b>Subtotal</b> <span class="finalAmount"></span></div>
                <div class="shipping_cal_txt"><span>Estimated Shipping</span> <span class="shipping-cal-text">Free</span></div>
            </div>
            <div class="cart_btn_checkout_wrap cart_btn_checkout">
                <a href="{{ route('product.viewBag') }}">View Cart</a>
                <a href="{{ route('checkout.index') }}">Checkout</a>
            </div>
        </div>
    </div>
</div>