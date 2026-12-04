@extends('layouts.app')

@section('content')
    <div class="breadcrumb_main">
        <div class="container">
            <div class="breadcrumb_inner">
                <ul>
                    <li class="first"><a href="{{ route('home.index') }}" title="Home">HOME</a></li>
                    <li><a href="javascript:void(0);">Cart</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="cart_top_main">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="cart_main_inner cart_items_list_pop">

                    </div>
                </div>
                <div class="col-md-4">
                    <div class="cart_top_main_right">
                        <span class="coupon_error" style="color:red;font-size:16px;font-weight:bold"></span>
                        <span class="coupon_success" style="color:green;font-size:16px;font-weight:bold"></span>
                        <form class="cart_apply_txt">
                            <input type="text" id="coupon_code_input" placeholder="Enter Your Coupon Code" class="form-control">
                            <button class="btn_apply_coup" id="apply-coupon-btn" type="button">Apply</button>
                        </form>
                    </div>


                    <div class="guest_user_order_summary">
                        <h3>ORDER SUMMARY</h3>
                        <div class="sub_total_content">
                            <div class="sub_total_content_inner">
                                <p>Sub Total</p>
                                <p id="subTotal"></p>
                            </div>
                            <div class="sub_total_content_inner">
                                <p>Coupon Discount</p>
                                <p id="couponDiscount"></p>
                            </div>

                            <div class="sub_total_content_inner">
                                <p class="total_payable">Taxable Amount </p>
                                <p class="taxableAmount" id="taxableAmount"></p>
                            </div>

                            <div class="sub_total_content_inner">
                                <p class="total_payable">Total GST(Tax Inc) </p>
                                <p class="taxIncPrice" id="taxIncPrice"></p>
                            </div>

                            <div class="sub_total_content_inner">
                                <p class="total_payable">Total GST(Tax Exc) </p>
                                <p class="taxExcPrice" id="taxExcPrice"></p>
                            </div>

                            <div class="sub_total_content_inner">
                                <p>Delivery Charge</p>
                                <p id="delivery">FREE</p>
                            </div>
                        </div>
                        <div class="total_amount_txt">
                            <span class="total_amount_txt_left">TOTAL <span class="txt_all_taxes">(Incl of all Taxes.)</span></span>
                            <span class="total_amount_txt finalAmount"></span>
                        </div>
                        <div class="you_save_txt">
                            <span>YOU SAVE</span>
                            <span class ="totalSaveAmount"></span>
                        </div>
                        <div class="total_amount_txt">
                            <span class="total_amount_txt_left">Amount payable <span class="txt_all_taxes">(Incl of all Taxes.)</span></span>
                            <span class="total_amount_txt finalAmount"></span>
                        </div>
                    </div>
                    
                    <button class="btn_proceed_checkout checkoutButton" type="button">Proceed to Checkout</button>
                </div>
            </div>
        </div>
    </div>
@endsection

 