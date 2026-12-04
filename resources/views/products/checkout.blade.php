@extends('layouts.app')
@section('content')
@php
   $isGuestCheckout = ! auth()->check();
@endphp
<style>
   .checkout_main_tabs_steps{
   display: flex;
   justify-content: center;
   align-items: center;
   margin-bottom: 20px;
   }
   .checkout_main_tabs_step{
   margin: 0 20px;
   }
   .checkout_main_tabs_step_wrapper_circle{
   width:30px; height:30px; border-radius:50%; border:2px solid #ccc; display:flex; justify-content:center; align-items:center; cursor:pointer;
   }
   .checkout_main_tabs_step_wrapper_circle.active{
   background:#5f18ac; color:#fff; border-color:#5f18ac;
   }
   .checkout_main_tabs_step_wrapper_txt.active{
   font-weight:bold;
   color:#5f18ac;
   }
   .form-error{
   color:red;
   font-size:13px;
   margin-top:5px;
   }
   input.error, select.error, textarea.error{
   border:1px solid red;
   }
   .address-list{
   border:1px solid #ccc;
   padding:10px;
   margin-bottom:10px;
   border-radius:5px;
   position:relative;
   }
   .address-list input[type="radio"]{
   margin-right:10px;
   }
   .address-list button.edit-btn{
   position:absolute;
   right:10px;
   top:10px;
   font-size:12px;
   padding:3px 6px;
   }
   .billing_form, .shipping_form{
   margin-top:15px;
   border:1px solid #ddd;
   padding:15px;
   border-radius:5px;
   background:#f9f9f9;
   }
   .int_group{
   margin-bottom:10px;
   }
   .ship_col-two{
   display:flex; gap:10px;
   }
   .radio_margin{
	margin: inherit;
   }
</style>
<div class="breadcrumb_main">
   <div class="container">
      <div class="breadcrumb_inner">
         <ul>
            <li class="first"><a href="#">HOME</a></li>
            <li><a href="#">Checkout</a></li>
         </ul>
      </div>
   </div>
</div>
<div class="checkout_main">
<div class="container">
   @if($isGuestCheckout)
      <p class="checkout-guest-notice">
         Checking out as a guest. <a href="{{ route('login') }}">Log in</a> to use your saved addresses and wallet.
      </p>
   @endif
   <!-- ================= STEPS ================= -->
   <div class="checkout_main_tabs">
      <div class="checkout_main_tabs_steps">
         <div class="checkout_main_tabs_step">
            <div class="checkout_main_tabs_step_wrapper">
               <div class="checkout_main_tabs_step_wrapper_circle active" data-step="1">1</div>
               <div class="checkout_main_tabs_step_wrapper_txt active">Shipment</div>
            </div>
         </div>
         <div class="checkout_main_tabs_step">
            <div class="checkout_main_tabs_step_wrapper">
               <div class="checkout_main_tabs_step_wrapper_circle" data-step="2">2</div>
               <div class="checkout_main_tabs_step_wrapper_txt">Payment</div>
            </div>
         </div>
         <div class="checkout_main_tabs_step">
            <div class="checkout_main_tabs_step_wrapper">
               <div class="checkout_main_tabs_step_wrapper_circle" data-step="3">3</div>
               <div class="checkout_main_tabs_step_wrapper_txt">Review</div>
            </div>
         </div>
      </div>
   </div>
   <!-- ================= CONTENT ================= -->
   <div class="checkout_tabs_content">
      <div class="checkout_tabs_content_inner">
         <div class="checkout_tabs_content_inner_left">
            <!-- ================= SHIPPING ================= -->
            <div class="checkout_shipping_option checkout-step" data-step="1">
               <!-- Shipping Address List -->
               <div class="shipping_address_list">
                  <h5 class="checkout_information_title">Select Shipping Address</h5>
                  @foreach($usershippingAddress as $address)
                  <div class="address-list">
                     <input type="radio" name="shipping_select" id="select_shipping_address" value="{{ $address->id }}" data-address="{{ json_encode($address) }}">
                     {{ $address->name }} ({{ $address->phone_number }}) <br>
                     {{ $address->address }}, {{ $address->postal_code }} <br>
                     {{ $address->city->name ?? '' }}, {{ $address->state->name ?? '' }}, {{ $address->country->name ?? '' }}
                     <button type="button" class="edit-btn" data-address='@json($address)'>Edit</button>
                  </div>
                  @endforeach
               </div>
               <!-- Shipping Form -->
               <div class="shipping_form">
                  <h5 class="checkout_information_title">Add / Edit Shipping Address</h5>
                  <form class="shipping_add_option">
                     <input type="hidden" name="shipping_id" value="">
                     <div class="int_group"><input type="text" name="shipping_name" placeholder="Name *" class="form-control" value="{{ auth()->user()?->name ?? '' }}" @if($isGuestCheckout) required @endif></div>
                     <div class="int_group"><input type="email" name="shipping_email" placeholder="Email *" class="form-control" value="{{ auth()->user()?->email ?? '' }}" @if($isGuestCheckout) required @endif></div>
                     <div class="int_group"><input type="text" name="shipping_phone_number" placeholder="Phone *" class="form-control" value="{{ auth()->user()?->phone_number ?? '' }}" @if($isGuestCheckout) required @endif></div>
                     <div class="ship_col-two">
                        <div class="int_group">
                           <select class="form-control" id="shipping_country" name="shipping_country_id">
                              <option value="">Select Country</option>
                              @foreach($countryList as $country)
                              <option value="{{ $country->id }}">{{ $country->name }}</option>
                              @endforeach
                           </select>
                        </div>
                        <div class="int_group">
                           <select class="form-control" id="shipping_state" name="shipping_state_id">
                              <option value="">Select State</option>
                           </select>
                        </div>
                     </div>
                     <div class="ship_col-two">
                        <select class="form-control" id="shipping_city" name="shipping_city_id">
                           <option value="">Select City</option>
                        </select>
                        <div class="int_group">
                           <input type="text" name="shipping_postal_code" placeholder="Postal Code *" class="form-control">
                        </div>
                     </div>
                     <div class="int_group">
                        <textarea name="shipping_address" placeholder="Address *" class="form-control"></textarea>
                     </div>
                     <div class="int_group">
                        <select name="shipping_address_type" class="form-control">
                           <option value="">Select Address Type</option>
                           <option value="1">Home</option>
                           <option value="2">Office</option>
                           <option value="3">Others</option>
                        </select>
                     </div>
                     <div class="int_group">
                        <input type="text" name="shipping_landmark" placeholder="Landmark" class="form-control">
                     </div>
                  </form>
               </div>
               <!-- Billing same as shipping -->
               <div class="billing_address_list_radio_btn">
                  <input type="checkbox" id="same_as_shipping" checked>
                  <label for="same_as_shipping">Billing address same as shipping</label>
               </div>
               <!-- Billing Form -->
               <div class="billing_form" style="display:none">
                  <h5 class="checkout_information_title">Add / Edit Billing Address</h5>
                  <form class="billing_add_option">
                     <input type="hidden" name="billing_id" value="">
                     <div class="int_group"><input type="text" name="billing_name" placeholder="Name *" class="form-control" @if($isGuestCheckout) required @endif></div>
                     <div class="int_group"><input type="email" name="billing_email" placeholder="Email *" class="form-control" @if($isGuestCheckout) required @endif></div>
                     <div class="int_group"><input type="text" name="billing_phone_number" placeholder="Phone *" class="form-control" @if($isGuestCheckout) required @endif></div>
                     <div class="ship_col-two">
                        <div class="int_group">
                           <select class="form-control" id="billing_country" name="billing_country_id">
                              <option value="">Select Country</option>
                              @foreach($countryList as $country)
                              <option value="{{ $country->id }}">{{ $country->name }}</option>
                              @endforeach
                           </select>
                        </div>
                        <div class="int_group">
                           <select class="form-control" id="billing_state" name="billing_state_id">
                              <option value="">Select State</option>
                           </select>
                        </div>
                     </div>
                     <div class="ship_col-two">
                        <select class="form-control" id="billing_city" name="billing_city_id">
                           <option value="">Select City</option>
                        </select>
                        <div class="int_group">
                           <input type="text" name="billing_postal_code" placeholder="Postal Code *" class="form-control">
                        </div>
                     </div>
                     <div class="int_group">
                        <textarea name="billing_address" placeholder="Address *" class="form-control"></textarea>
                     </div>
                     <div class="int_group">
                        <select name="billing_address_type" class="form-control">
                           <option value="">Select Address Type</option>
                           <option value="1">Home</option>
                           <option value="2">Office</option>
                           <option value="3">Others</option>
                        </select>
                     </div>
                     <div class="int_group">
                        <input type="text" name="billing_landmark" placeholder="Landmark" class="form-control">
                     </div>
                  </form>
               </div>
               <button class="btn_check_continue next-step" id="shippingContinue" type="button">Continue</button>
            </div>
            <!-- ================= PAYMENT ================= -->
            <div class="checkout_payment_option checkout-step" data-step="2" style="display:none">
               <h5 class="checkout_information_title">Payment method</h5>
               <div class="txt_safe_secure">We use the highest encryption standards to ensure all payments are safe and secure.</div>
			   <!-- Wallet -->
				@auth
				<div class="checkout_payment_option_radio2 radio_margin">
					<!-- <input type="checkbox" id="wallet" name="razorpay_with_wallet"> -->
                <input type="checkbox" id="wallet" name="wallet" value="wallet">
					<label for="wallet">
						Wallet
						<div style="font-size:13px;color:#555;margin-top:3px;">
							Available Balance: ₹{{ number_format(auth()->user()->wallet_avl_balance,2) }}
						</div>
					</label>
				</div>
               @endauth
               <div class="checkout_payment_option_radio2 radio_margin">
                  <input type="radio" id="card_pay" name="payment" value="razor_pay">
                  <label for="card_pay">  
                     Razor Pay
                     <div class="payment_logos">
                        <span class="payment_logos_img payment_logos_img_amex"></span>
                        <span class="payment_logos_img payment_logos_img_dinersclub"></span>
                        <span class="payment_logos_img payment_logos_img_master"></span>
                        <span class="payment_logos_img payment_logos_img_rupay"></span>
                        <span class="payment_logos_img payment_logos_img_visa"></span>
                     </div>
                  </label>
               </div>
               <div class="checkout_payment_option_radio2 radio_margin">
                  <input type="radio" id="card_pay" name="payment" value="paypal">
                  <label for="card_pay">
                     Paypal
                     <div class="payment_logos">
                        <span class="payment_logos_img payment_logos_img_amex"></span>
                        <span class="payment_logos_img payment_logos_img_dinersclub"></span>
                        <span class="payment_logos_img payment_logos_img_master"></span>
                        <span class="payment_logos_img payment_logos_img_rupay"></span>
                        <span class="payment_logos_img payment_logos_img_visa"></span>
                     </div>
                  </label>
               </div>
			   <!-- Cash On Delivery -->
				<div class="checkout_payment_option_radio2">
					<input type="radio" id="cod" name="payment" value="cod">
					<label for="cod">
						Cash On Delivery
						<div style="font-size:12px;color:red;margin-top:4px;">
							Cash on Delivery available for orders up to ₹5000
						</div>
					</label>
				</div>
               <button class="btn_check_continue prev-step" type="button">Back</button>
               <button class="btn_check_continue next-step" type="button">Continue</button>
            </div>
            <!-- ================= REVIEW ================= -->
            <div class="review_checkout_main checkout-step" data-step="3" style="display:block">
               <h5 class="checkout_information_title">Review</h5>
               <div class="checkout_tabs_content_inner_right">
					<div class="mini_cart_checkout_right">
					<h5 class="mini_cart_checkout_right_title" id="checkout-cart-title">Your shopping bag ({{ count($cartItems) }} item)</h5>
                    <div id="checkout-cart-container">
					@if(count($cartItems) > 0)
						@foreach($cartItems as $item)
							@php
								$checkoutStock = $item['combination']
									? ($item['product']->in_stock ? max(0, (int) $item['combination']->qty) : 0)
									: ($item['product']->in_stock
										? ($item['product']->qty !== null
											? max(0, (int) $item['product']->qty)
											: 10)
										: 0);
								$checkoutUserMaximum = (int) ($item['product']->max_selling_units ?? 0);
								$checkoutMaximum = $checkoutStock;
							@endphp
							<div class="mini_cart_checkout_right_box">
								<div class="mini_cart_checkout_right_box_img">
									<img src="{{ $item['product']['image'] }}" class="product_item_image">
								</div>
								<div class="mini_cart_checkout_right_box_inf">
									<p class="pro_txt_info">{{ $item['product']['name'] }}</p>
									<div class="pro_information_price">
										<span class="prodcut_information_price_current">
										₹{{ $item['selling_price'] }}
										<div class="txt_comment">MRP (incl. of all taxes)</div>
										</span>
									</div>
									@foreach($item['selectedVariants'] as $variantName => $variantValue)
										<div class="cart_left_product_size">{{ ucfirst($variantName) }}: {{ $variantValue }}</div>
									@endforeach
									<div class="checkout-quantity">
										<span>Quantity</span>
									<div class="checkout-quantity-control"
										data-product-id="{{ $item['product']->id }}"
										data-combination-id="{{ $item['combination']?->id ?? 0 }}">
										<button type="button" class="checkout-quantity-decrement" aria-label="Decrease quantity">−</button>
										<input type="number" class="checkout-quantity-input"
											value="{{ $item['quantity'] }}" min="1"
											max="{{ max(1, $checkoutMaximum) }}"
											data-user-max="{{ $checkoutUserMaximum }}"
											data-stock-max="{{ $checkoutStock }}">
										<button type="button" class="checkout-quantity-increment" aria-label="Increase quantity">+</button>
									</div>
									</div>
								</div>
							</div>
						@endforeach
					@endif	
                    </div>
					</div>
					<div class="checkout_mini_cart_item">
					<div class="checkout_mini_cart_item_sec">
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
					</div>
				</div>

				<div class="review_com_pur">Please review your order and click "BUY NOW" to complete the purchase</div>
				<div class="checkout_overview_details">
					<div class="checkout_overview_details_head">
						<div class="checkout_overview_details_title">Email Address</div>
					</div>
					<div class="checkout_details_email">
						<span id="review_email"></span>
					</div>
				</div>
				<div class="checkout_overview_details">
					<div class="checkout_overview_details_head">
						<div class="checkout_overview_details_title">Shipping address</div>
					</div>
					<div class="checkout_details_email">
						<span id="review_shipping"></span>
					</div>
				</div>
				<div class="checkout_overview_details">
					<div class="checkout_overview_details_head">
						<div class="checkout_overview_details_title">Billing address</div>
					</div>
					<div class="checkout_details_email">
						<span id="review_billing"></span>
					</div>
				</div>
				<div class="checkout_overview_details">
					<div class="checkout_overview_details_head">
						<div class="checkout_overview_details_title">Payment method</div>
					</div>
					<div class="checkout_details_email">
						<span id="review_payment"></span>
					</div>
				</div>
				<button class="btn_check_continue prev-step" type="button">Back</button>
                <button class="btn_check_continue next-step" type="button" id="pay_now">Buy Now</button>
            </div>
         </div>
      </div>
   </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
   var RAZORPAYKEY = "{{ env('RAZORPAY_MODE') == 'test' ? env('RAZORPAY_TEST_KEY') : env('RAZORPAY_LIVE_KEY') }}";
</script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
   var IS_GUEST_CHECKOUT = @json($isGuestCheckout);
   var USERNAME = "{{ Auth::user() ? Auth::user()->name : '' }}";
   var USEREMAIL = "{{ Auth::user() ? Auth::user()->email : '' }}";
   var USERPHONE =
      "{{ Auth::user() ? Auth::user()->phone_number : '9876543210' }}";
</script>
<script>
	const COD_LIMIT = 5000;

	let walletBalance = {{ auth()->user()?->wallet_avl_balance ?? 0 }};

	function getPayableAmount(){
		let txt = $('.finalAmount').first().text();
		return parseFloat(txt.replace(/[^\d.]/g,'')) || 0;
	}

	function validateCODOption(){

		let total = getPayableAmount();

		if(total > COD_LIMIT){
			$('#cod').prop('disabled', true);
			$('#cod').prop('checked', false);
			$('#cod').closest('.checkout_payment_option_radio2')
				.css('opacity','0.5');
		}else{
			$('#cod').prop('disabled', false);
			$('#cod').closest('.checkout_payment_option_radio2')
				.css('opacity','1');
		}
	}

	function validateWalletOption(){

		let total = getPayableAmount();

		if(walletBalance <= 0){
			$('#wallet').prop('disabled', true);
			$('#wallet').prop('checked', false);
			$('#wallet').closest('.checkout_payment_option_radio2')
				.css('opacity','0.5');
		}else{
			$('#wallet').prop('disabled', false);
			$('#wallet').closest('.checkout_payment_option_radio2')
				.css('opacity','1');
		}
	}
</script>
<script>
	
   let currentStep = 1;
   function showStep(step){
   	$('.checkout-step').hide();
   	$('.checkout-step[data-step="'+step+'"]').show();
   	$('.checkout_main_tabs_step_wrapper_circle').removeClass('active');
   	$('.checkout_main_tabs_step_wrapper_txt').removeClass('active');
   	$('.checkout_main_tabs_step_wrapper_circle[data-step="'+step+'"]').addClass('active');
   	$('.checkout_main_tabs_step_wrapper_circle[data-step="'+step+'"]').next('.checkout_main_tabs_step_wrapper_txt').addClass('active');
   }
   showStep(currentStep);
   $(document).on('click','.prev-step',function(){ currentStep--; showStep(currentStep); });
   $('#same_as_shipping').change(function(){ $('.billing_form').toggle(!this.checked); });
   
   // Shipping edit button
   $(document).on('click','.shipping_address_list .edit-btn',function(){
   	let addr = $(this).data('address');
   	addr = typeof addr==='string'? JSON.parse(addr): addr;
   	$('input[name="shipping_id"]').val(addr.id);
   	$('input[name="shipping_name"]').val(addr.name);
   	$('input[name="shipping_email"]').val(addr.email);
   	$('input[name="shipping_phone_number"]').val(addr.phone_number);
   	$('input[name="shipping_postal_code"]').val(addr.postal_code);
   	$('textarea[name="shipping_address"]').val(addr.address);
   	$('select[name="shipping_address_type"]').val(addr.address_type);
   	$('input[name="shipping_landmark"]').val(addr.landmark);
   
   	// Populate states
   	$('#shipping_country').val(addr.country_id).trigger('change');
   	$.get('/get-states/'+addr.country_id,function(states){
   		$('#shipping_state').html('<option value="">Select State</option>');
   		$.each(states,function(i,row){ $('#shipping_state').append('<option value="'+row.id+'">'+row.name+'</option>'); });
   		$('#shipping_state').val(addr.state_id).trigger('change');
   		$.get('/get-cities/'+addr.state_id,function(cities){
   			$('#shipping_city').html('<option value="">Select City</option>');
   			$.each(cities,function(i,row){ $('#shipping_city').append('<option value="'+row.id+'">'+row.name+'</option>'); });
   			$('#shipping_city').val(addr.city_id);
   		});
   	});
   });
   
   // Validation helpers
   function checkField(selector){ let el=$(selector); if(el.val().trim()==""){ el.addClass('error'); el.after('<div class="form-error">Required</div>'); return false;} return true;}
   function checkSelect(selector){ let el=$(selector); if(el.val()=="" || el.val()==null){ el.addClass('error'); el.after('<div class="form-error">Select option</div>'); return false;} return true;}
   
   // Continue button
   $('#shippingContinue').click(function(){
   	let valid = true;
   	$('input, select, textarea').removeClass('error'); $('.form-error').remove();
   
   	// Check if an existing shipping address is selected
   	let selectedShipping = $('input[name="shipping_select"]:checked').val();
   	if(!selectedShipping){
   		valid &= checkField('input[name="shipping_name"]');
		if(IS_GUEST_CHECKOUT){
			valid &= checkField('input[name="shipping_email"]');
		}
   		valid &= checkField('input[name="shipping_phone_number"]');
   		valid &= checkSelect('#shipping_country');
   		valid &= checkSelect('#shipping_state');
   		valid &= checkSelect('#shipping_city');
   		valid &= checkField('input[name="shipping_postal_code"]');
   		valid &= checkField('textarea[name="shipping_address"]');
   		valid &= checkSelect('select[name="shipping_address_type"]');
   	}
   
   	if(!$('#same_as_shipping').is(':checked')){
   		valid &= checkField('input[name="billing_name"]');
		if(IS_GUEST_CHECKOUT){
			valid &= checkField('input[name="billing_email"]');
		}
   		valid &= checkField('input[name="billing_phone_number"]');
   		valid &= checkSelect('#billing_country');
   		valid &= checkSelect('#billing_state');
   		valid &= checkSelect('#billing_city');
   		valid &= checkField('input[name="billing_postal_code"]');
   		valid &= checkField('textarea[name="billing_address"]');
   		valid &= checkSelect('select[name="billing_address_type"]');
   	}
   
   	if(valid){

		if(IS_GUEST_CHECKOUT){
			processBilling();
			return;
		}

		let selectedShipping = $('input[name="shipping_select"]:checked').val();
		// If user typed new shipping address
		if(!selectedShipping){
				saveShippingAddress(function(){
					processBilling();
				});
		}else{
				processBilling();
		}

	}

	function processBilling(){

		if(!$('#same_as_shipping').is(':checked') && !IS_GUEST_CHECKOUT){
			saveBillingAddress(function(){
				currentStep++;
				showStep(currentStep);
			});
		}else{
			currentStep++;
			showStep(currentStep);
		}
	}
   });
   
   // Dynamic country -> state -> city
   $('#shipping_country').change(function(){
   	let id=$(this).val(); $('#shipping_state').html('<option value="">Select State</option>'); $('#shipping_city').html('<option value="">Select City</option>');
   	if(id){ $.get('/get-states/'+id,function(res){ $.each(res,function(i,row){ $('#shipping_state').append('<option value="'+row.id+'">'+row.name+'</option>'); }); }); }
   });
   $('#shipping_state').change(function(){
   	let id=$(this).val(); $('#shipping_city').html('<option value="">Select City</option>');
   	if(id){ $.get('/get-cities/'+id,function(res){ $.each(res,function(i,row){ $('#shipping_city').append('<option value="'+row.id+'">'+row.name+'</option>'); }); }); }
   });
   $('#billing_country').change(function(){
   	let id=$(this).val(); $('#billing_state').html('<option value="">Select State</option>'); $('#billing_city').html('<option value="">Select City</option>');
   	if(id){ $.get('/get-states/'+id,function(res){ $.each(res,function(i,row){ $('#billing_state').append('<option value="'+row.id+'">'+row.name+'</option>'); }); }); }
   });
   $('#billing_state').change(function(){
   	let id=$(this).val(); $('#billing_city').html('<option value="">Select City</option>');
   	if(id){ $.get('/get-cities/'+id,function(res){ $.each(res,function(i,row){ $('#billing_city').append('<option value="'+row.id+'">'+row.name+'</option>'); }); }); }
   });

   $(document).on('click','#shippingContinue',function(){
		setTimeout(function(){
			validateWalletOption();
			validateCODOption();
		},300);
	});

	$('#cod').change(function(){

		let total = getPayableAmount();

		if(total > COD_LIMIT){
			alert("Cash on Delivery is available only for orders up to ₹5000");
			$(this).prop('checked', false);
		}

	});
   
	$('.checkout_payment_option .next-step').click(function(){

      if(!$('input[name="payment"]:checked').length &&  !$('input[name="wallet"]:checked').length ){
         alert("Select payment method");
         return;
      }

      populateReview();
      currentStep=3;
      showStep(3);

	});

   function populateReview(){

	let shippingText="";
	let billingText="";

	// SHIPPING
	let selected=$('input[name="shipping_select"]:checked');

	if(selected.length){
	let addr=selected.data('address');
	addr= typeof addr==="string" ? JSON.parse(addr) : addr;

	shippingText = addr.name+', '+addr.phone_number+', '+addr.address+', '+addr.postal_code;
	}else{
	shippingText =
	$('[name="shipping_name"]').val()+', '+
	$('[name="shipping_phone_number"]').val()+', '+
	$('[name="shipping_address"]').val()+', '+
	$('[name="shipping_postal_code"]').val();
	}

	// BILLING
	if($('#same_as_shipping').is(':checked')){
	billingText=shippingText;
	}else{
	billingText =
	$('[name="billing_name"]').val()+', '+
	$('[name="billing_phone_number"]').val()+', '+
	$('[name="billing_address"]').val()+', '+
	$('[name="billing_postal_code"]').val();
	}

	// PAYMENT
	let pay = $('input[name="payment"]:checked').val();
   let wallet = '';
   if($('#wallet').is(':checked')){
      wallet = 'Wallet Payment';
   }

	if(pay === 'razor_pay') { 
      pay = 'Razor Pay';
   } else if(pay === 'paypal') {
       pay = 'paypal';
   } else if(pay === 'cod') {
      pay = 'Cash On Delivery';
   } else {
      pay = '';
   }
  
	// SET DATA
	$('#review_shipping').text(shippingText);
	$('#review_billing').text(billingText);
	$('#review_payment').text(pay + wallet);
	$('#review_email').text(IS_GUEST_CHECKOUT
		? $('[name="shipping_email"]').val()
		: "{{ auth()->user()?->email ?? '' }}");

	}

	function saveShippingAddress(callback){

		let formData = $('.shipping_add_option').serializeArray();
     
		$.ajax({
			url: "/save-shipping-address",
			method: "POST",
			data: formData,
			headers:{
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			},
			success:function(res){
				if(res.status){
					appendShipping(res.address);
					callback(true);
				}
			}
		});
	}

	function saveBillingAddress(callback){

		let formData = $('.billing_add_option').serializeArray();

		$.ajax({
			url: "/save-billing-address",
			method: "POST",
			data: formData,
			headers:{
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			},
			success:function(res){
				callback(true);
			}
		});
	}

	function appendShipping(addr){

		let html = `
		<div class="address-list">
			<input type="radio" name="shipping_select" checked
				value="${addr.id}"
				data-address='${JSON.stringify(addr)}'>

			${addr.name} (${addr.phone_number})<br>
			${addr.address}, ${addr.postal_code}

			<button type="button"
			class="edit-btn"
			data-address='${JSON.stringify(addr)}'>Edit</button>
		</div>
		`;

		$('.shipping_address_list').prepend(html);
	}
   
</script>
@endsection