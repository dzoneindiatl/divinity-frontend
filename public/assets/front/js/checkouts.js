
    /* Billing Address country */    
    $('#country').on('change', function () {
        var countryId = $(this).val();
        var selectedStateId = null;    
        getCityState(countryId,selectedStateId,'state','State');        
    });
    
    $('#state').on('change', function () {
        var stateId = $(this).val();
        var selectedCityId = null; // or set this dynamically
        getCityState(stateId,selectedCityId,'city','City');        
    });
    
   /* Shipping Addrress country */    
    $('#shipping_country').on('change', function () {
        var countryId = $(this).val();
        var selectedStateId = null;
        getCityState(countryId,selectedStateId,'shipping_state','State');
    });
    
    $('#shipping_state').on('change', function () {
        var stateId = $(this).val();
        var selectedCityId = null;
        getCityState(stateId,selectedCityId,'shipping_city','City');
    });

    $(document).on('input', 'input[name="postal_code"]', function() {
        let $input = $(this);
        let value = $input.val().replace(/\D/g, '').slice(0, 6);
        $input.val(value);

        if (value.length === 6) {
            let $form = $input.closest('form');
            $.ajax({
                url: `${get_pincode_info}?pincode=${value}`,
                type: 'GET',
                dataType: 'json',
                success(resp) {
                    if (resp.status === 'success') {                        
                        $form.find('[name="country"]').val(resp.data.country_id);
                        let stateId = ($form.find('[name="state"]').length)?$form.find('[name="state"]').attr('id') : $form.find('[name="state_id"]')?.attr('id');
                        let cityId = ($form.find('[name="city"]').length)?$form.find('[name="city"]').attr('id') : $form.find('[name="city_id"]')?.attr('id');
                        getCityState(resp.data.country_id, resp.data.state_id, stateId, 'State');
                        getCityState(resp.data.state_id, resp.data.city_id, cityId, 'City');
                    }
                },
                error() {
                    //console.error('Error fetching postal code data.');
                    $form.find('[name="state"]').val('')
                    $form.find('[name="city"]').val('')
                }
            });
        }
    });


    function getCityState(stateCountryId, selectedId, elementId, type='State'){
        if (stateCountryId) {
            let url = '/get-states/' + stateCountryId;
            if(type == 'City'){
                url = '/get-cities/' + stateCountryId;
            }
            $.ajax({
                url: url,
                type: 'GET',
                success: function (response) {
                    var options = '<option value="">Select '+type+'</option>';
                    $.each(response, function (index, cityState) {
                        var selected = (cityState.id == selectedId) ? 'selected' : '';
                        options += '<option value="' + cityState.id + '" ' + selected + '>' + cityState.name + '</option>';
                    });
                    $('#'+elementId).html(options);
                }
            });
        } else {
            $('#'+elementId).html('<option value="">Select '+type+'</option>');
        }
    }

    
   
    
// Billing Address validation
document.addEventListener('DOMContentLoaded', function () {
    if($('.address-section .addressBox input[name="address"]').length > 0 && $('.address-section .addressBox input[name="address"]:checked').length == 0) {
        $('.address-section .addressBox input[name="address"]').first().prop('checked', true);
    }
    const billingForm = document.getElementById('addressForm'); 
    const shippingForm = document.getElementById('shippingAddressForm'); 

    function handleValidation(form, submitButton, redirectUrl) {
        if (form && submitButton) {
            submitButton.addEventListener('click', function (e) {
                e.preventDefault();
                let isValid = true;

                // Clear previous errors
                form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                form.querySelectorAll('.invalid-feedback').forEach(el => el.remove());

                const showError = (input, message) => {
                    input.classList.add('is-invalid');
                    const error = document.createElement('div');
                    error.className = 'invalid-feedback';
                    error.style.color = 'red';
                    error.innerText = message;
                    input.parentNode.appendChild(error);
                    isValid = false;
                };

                // Scoped form fields
                const country = form.querySelector('[name="country"]');
                const firstName = form.querySelector('[name="firstname"]');
                const lastName = form.querySelector('[name="lastname"]');
                const address = form.querySelector('[name="address"]');
                const city = form.querySelector('[name="city"]');
                const state = form.querySelector('[name="state"]');
                const postal_code = form.querySelector('[name="postal_code"]');
                const phone = form.querySelector('[name="phone"]');

                // Validations
                if (!country || !country.value || country.value === 'Country/Region') {
                    showError(country, 'Please select a country');
                }
                if (!firstName || !firstName.value.trim()) {
                    showError(firstName, 'First name is required');
                }
                if (!lastName || !lastName.value.trim()) {
                    showError(lastName, 'Last name is required');
                }
                if (!address || !address.value.trim()) {
                    showError(address, 'Address is required');
                }
                if (!city || !city.value || city.value === 'City') {
                    showError(city, 'Please select a city');
                }
                if (!state || !state.value || state.value === 'State') {
                    showError(state, 'Please select a state');
                }
                if (!postal_code || !postal_code.value.trim()) {
                    showError(postal_code, 'PIN code is required');
                } else if (!/^\d{6}$/.test(postal_code.value.trim())) {
                    showError(postal_code, 'PIN code must be 6 digits');
                }
                if (!phone || !phone.value.trim()) {
                    showError(phone, 'Phone number is required');
                } else if (!/^\d{10}$/.test(phone.value.trim())) {
                    showError(phone, 'Phone number must be 10 digits');
                }

                if (isValid) {
                    const formData = new FormData(form);

                    fetch('/front/save-user-address', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            if(typeof toastr !== 'undefined') {
                                toastr.success(data.message);
                            } else {
                                alert(data.message);
                            }
                            window.location.reload();
                        } else {
                            if(typeof toastr !== 'undefined') {
                                toastr.error('Something went wrong. Please check your input.');
                            } else {
                                alert('Something went wrong. Please check your input.');
                            }                            
                        }
                    })
                    .catch(error => {
                        console.error('AJAX Error:', error);
                        if(typeof toastr !== 'undefined') {
                            toastr.error('Something went wrong. Please check your input.');
                        } else {
                            alert('Something went wrong. Please check your input.');
                        }  
                    });
                }
            });
        }
    }

    // Attach validation to both forms
    handleValidation(billingForm, document.getElementById('save_billing_address'));
    handleValidation(shippingForm, document.getElementById('save_shipping_address'));
});

// Biling Addrress for close/open
 $(document).ready(function () {
    $('#add_new_billing_address').on('click', function () {
        $('#main_billing').slideToggle();
    });
 });
 
// Shipping Addrress for close/open
 $(document).ready(function () {
    $('#add_new_shipping_address').on('click', function () {
        $('#main_shipping').slideToggle();
    });
 });


$('#payNowBtn').on('click', function() {
    if($('.address-section .addressBox input[name="address"]').length > 0 ) {
        if($('.address-section .addressBox input[name="address"]:checked').length == 0 ) {
            toastr.error('Please select at least one billing address.');
            return;
        }
    } else {
        toastr.error('Please add a billing address.');
        return;
    }
    if(!$('#same_as_billing').is(':checked')) {
        if($('.shipping-address-section .addressBox input[name="shipaddress"]').length == 0) {
            toastr.error('Please add a shipping address.');
            return;
        } else if($('.shipping-address-section .addressBox input[name="shipaddress"]:checked').length == 0) {
            toastr.error('Please select at least one shipping address.');
            return;
        }
    }
    $('#collapseThree').collapse('toggle');
});

/*Same as billing address*/

    function toggleShippingAddressForm() {
        const checkbox = document.getElementById('same_as_billing');
        const shippingAddressForm = document.getElementById('add_new_shipping_address');
        
        if (checkbox && checkbox.checked) {
            shippingAddressForm.style.display = 'none'; // Hide the form
        } else if(shippingAddressForm){
            shippingAddressForm.style.display = 'inline-block'; // Show the form
        }
    }
    
    // Initial state based on checkbox status
    document.addEventListener('DOMContentLoaded', function() {
        toggleShippingAddressForm();
    });

    // When user selects a shipping address, clear the 'same as billing' checkbox
    $(document).on('change', '.select_shipping_address', function () {
        if ($(this).is(':checked')) {
            $('#same_as_billing').prop('checked', false);
            toggleShippingAddressForm();
        }
    });

    // When user toggles same-as-billing, clear/disable shipping radios as needed
    $(document).on('change', '#same_as_billing', function () {
        if ($(this).is(':checked')) {
            $('.select_shipping_address').prop('checked', false);
        }
        toggleShippingAddressForm();
    });

/*End Same as billing address*/

/* for payment process */
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('.payMethod').click(function(){
        let val = $(this).val();
        if(val == 'razorpay' || val == 'paypal') {
            $('#cod').prop('checked',false);
            $('#selected_pay_method').val(val);
            if($('#user_wallet').prop('checked')){
                $('#selected_pay_method').val(val+'_with_wallet');
            }
        } else if(val == 'cod') {
            $('[name="pay_online"]').prop('checked',false);
            $('#selected_pay_method').val(val);
        } else{
            $('#selected_pay_method').val(val);
        }

    });
    var postOrderData = [];

    $('#pay_now').on('click', function (e) {
        let isValid = true;
        let isSameAsBillingChecked = $('#same_as_shipping').is(':checked');
        let selectedShipping = $('input[name="shipping_select"]:checked').val() || null;
        let selectedBilling = $('input[name="billing_select"]:checked').val() || null;
        console.log(' selectedShipping : ', selectedShipping);
        console.log(' selectedBilling : ', selectedBilling);

        if (!window.IS_GUEST_CHECKOUT && !isSameAsBillingChecked && selectedShipping === null) {

            isValid = false;

            let el = $('#same_as_shipping');

            if (el.parent().find('.error-msg').length === 0) {
                el.parent().append(
                    '<span class="error-msg" style="color:red;">Please select at least one address.</span>'
                );
            }

            toastr.error('Please select at least one shipping address.');

        } else {
            $('#same_as_shipping').parent().find('.error-msg').remove();
        }

        if (!isValid) {
            e.preventDefault();
            return false;
        }

        var cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];
        if(cartItems.length === 0){
            toastr.error('Your cart is empty.');
            return;
        }
        if (cartItems.some(item => item.unavailable || item.quantity > item.max_selling_units)) {
            toastr.error('Please remove unavailable options or adjust quantities before checkout.');
            return;
        }
        const quantityByCombination = cartItems.reduce((totals, item) => {
            const optionKey = `${Number(item.productId)}:${Number(item.variantCombinationId) || 0}`;
            totals[optionKey] = (totals[optionKey] || 0) + (Number(item.quantity) || 0);
            return totals;
        }, {});
        const overLimitItem = cartItems.find(item => {
            const userMaximum = Number(item.user_max_selling_units) || 0;
            const optionKey = `${Number(item.productId)}:${Number(item.variantCombinationId) || 0}`;
            return userMaximum > 0
                && quantityByCombination[optionKey] > userMaximum;
        });
        if (overLimitItem) {
            const userMaximum = Number(overLimitItem.user_max_selling_units);
            const optionKey = `${Number(overLimitItem.productId)}:${Number(overLimitItem.variantCombinationId) || 0}`;
            const optionQuantity = quantityByCombination[optionKey];
            if (typeof window.showMaximumLimitPopup === 'function') {
                window.showMaximumLimitPopup(userMaximum, optionQuantity, 0);
            } else {
                toastr.error(`Maximum limit per user is ${userMaximum} for this option. Reduce its quantity to ${userMaximum} or less.`);
            }
            return;
        }

        var finalAmount = parseFloat($('.finalAmount').text().replace(/[^\d.]/g, '')) || 0;
        if(finalAmount <= 0){
            toastr.error('Invalid final amount to pay.');
            return;
        }

        // Determine billing_id and shipping_id for post
        // selectedShipping = 27
        // selectedBilling= null

        var shipping_id = selectedShipping || null;
        var billing_id = isSameAsBillingChecked ? shipping_id : selectedBilling;        
        
        var payment_type = '';
        var wallet_method = document.querySelector('input[name="wallet"]:checked')?.value;
        var payment_method = document.querySelector('input[name="payment"]:checked')?.value;
        if(payment_method=='cod' && wallet_method){
            payment_type = 'cod_with_wallet';
        } else if(payment_method=='razor_pay' && wallet_method){
            payment_type = 'razorpay_with_wallet';
        } else if(payment_method=='paypal' && wallet_method){
            payment_type = 'paypal_with_wallet';
        } else if(wallet_method=='wallet'){
            payment_type = 'wallet';
        } else {
            payment_type = payment_method;
        }

        console.log('final payment_type : ', payment_type);
        if(!payment_type) {
            toastr.error('Please select payment method.');
            return;
        }
        
        var postData = {
            cartItems: cartItems,
            sub_total: parseFloat($('.finalAmount').text().replace(/[^\d.]/g, '')) || 0,
            payment_mode: payment_type,
            coupon_id: localStorage.getItem('coupon_id'),
            coupon_discount: parseFloat(localStorage.getItem('coupon_discount')) || 0,
            wallet_amount: 0,
            billing_id:billing_id,
            shipping_id:shipping_id,
            shippingcharge: 0
        };
        if (window.IS_GUEST_CHECKOUT) {
            const shippingAddress = {
                name: $('[name="shipping_name"]').val().trim(),
                email: $('[name="shipping_email"]').val().trim(),
                phone_number: $('[name="shipping_phone_number"]').val().trim(),
                country_id: $('#shipping_country').val(),
                state_id: $('#shipping_state').val(),
                city_id: $('#shipping_city').val(),
                postal_code: $('[name="shipping_postal_code"]').val().trim(),
                address: $('[name="shipping_address"]').val().trim(),
                address_type: $('[name="shipping_address_type"]').val(),
                landmark: $('[name="shipping_landmark"]').val().trim()
            };
            const billingAddress = isSameAsBillingChecked ? shippingAddress : {
                name: $('[name="billing_name"]').val().trim(),
                email: $('[name="billing_email"]').val().trim(),
                phone_number: $('[name="billing_phone_number"]').val().trim(),
                country_id: $('#billing_country').val(),
                state_id: $('#billing_state').val(),
                city_id: $('#billing_city').val(),
                postal_code: $('[name="billing_postal_code"]').val().trim(),
                address: $('[name="billing_address"]').val().trim(),
                address_type: $('[name="billing_address_type"]').val(),
                landmark: $('[name="billing_landmark"]').val().trim()
            };

            postData.guest = {
                name: shippingAddress.name,
                email: shippingAddress.email,
                phone_number: shippingAddress.phone_number,
                shipping_address: shippingAddress,
                billing_address: billingAddress
            };
        }
        postOrderData = postData;

        var url = window.location.origin + "/front/place-order";
        $.ajax({
            type: "POST",
            url: url,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Content-Type': 'application/json'
            },
            data: JSON.stringify(postData),
            success: function (resp) {
                console.log(resp);
                if(payment_type == 'razor_pay'){
                    if(resp.success){
                        if(resp.type == 'wallet'){
                            localStorage.removeItem('cartItems');
                            location.href =  window.location.origin + "/front/dashboard";
                        } else {
                            var options = {
                                "key": RAZORPAYKEY,
                                "amount": parseInt(resp.data.amount ?? resp.data.data.amount),
                                //"amount": 100,
                                "currency": "INR",
                                "name": "Divinity",
                                "description": "Transaction",
                                "image": "https://divinityindia.com/image/logo-new5.png",
                                "order_id": resp.data.id,
                                "callback_url": window.location.origin+"/front/checkout-callback",
                                "prefill": {
                                    "name": postData.guest?.name || USERNAME,
                                    "email": postData.guest?.email || USEREMAIL,
                                    "contact": postData.guest?.phone_number || USERPHONE
                                },
                                "notes": {
                                    "coupon_id"      :   postData.coupon_id,
                                    "coupon_discount"  : postData.coupon_discount,
                                    "shippingcharge"   : postData.shippingcharge,
                                    "billing_id"       : postData.billing_id,
                                    "shipping_id"      : postData.shipping_id,
                                },
                                "theme": {
                                    "color": "#a36936"
                                }
                            };
                            var rzp1 = new Razorpay(options);
                            rzp1.open();
                        }
                    }
                } else {
                    if(resp.success){
                        localStorage.removeItem('cartItems');
                        localStorage.removeItem('coupon_id');
                        localStorage.removeItem('coupon_discount');
                        window.location.href = resp.url;
                    } else {
                        toastr.error(resp.message);
                    }
                }
            },
            error: function (err) {
                $('.error-msg').remove();
                if (err.status == 422) {
                    $("#add-new-billing-address").addClass('d-none');
                    $('#new-billing-address').toggleClass('show');
                    $.each(err.responseJSON.errors, function (i, error) {
                        var el = $(document).find('[name="'+i+'"]');
                        el.after($('<span class="error-msg" style="color: red;">'+error[0]+'</span>'));
                    });
                    if (err.responseJSON.message) {
                        toastr.error(err.responseJSON.message);
                    }
                }
            }
        });
    });

 // Edit address case.
    $(document).on('change', '.editState', function () {
        var stateId = $(this).val();
        var selectedCityId = null; // dynamically set if needed
    
        if (stateId) {
            $.ajax({
                url: '/get-cities/' + stateId,
                type: 'GET',
                success: function (response) {
                    var options = '<option value="">Select City</option>';
                    $.each(response, function (id, city) {
                        var selected = (city.id == selectedCityId) ? 'selected' : '';
                        options += '<option value="' + city.id + '" ' + selected + '>' + city.name + '</option>';
                    });
                    $('.editCity').html(options);
                }
            });
        } else {
            $('.editCity').html('<option value="">Select City</option>');
        }
    });

    
    $(document).ready(function () {
        $('.edit-address-btn').on('click', function () {
            const addressId = $(this).data('id');
            let url = 'get-user-address';
    
            $.ajax({
                url: url + '/' + btoa(addressId),
                type: 'GET',
                dataType: 'json',
                success: function (response) {
                    
                    //console.log(response);
                    // Populate fields
                    $('#editAddressForm select[name="country"]').val(response.country);
                    $('#editAddressForm input[name="firstname"]').val(response.firstname);
                    $('#editAddressForm input[name="lastname"]').val(response.lastname);
                    $('#editAddressForm input[name="address"]').val(response.address);
                    $('#editAddressForm input[name="addressSecond"]').val(response.addressSecond);

                    if(response?.states){
                        let stateOptions = '<option value="">Select State</option>';
                        $.each(response.states, function (index, state) {
                            let selected = (state.id == response.state) ? 'selected' : '';
                            stateOptions += '<option value="' + state.id + '" ' + selected + '>' + state.name + '</option>';
                        });
                        $('#editAddressForm select[name="state_id"]').html(stateOptions);
                    } else {
                        $('#editAddressForm select[name="state_id"]').val(response.state);
                    }
                    if(response?.cities){
                        let cityOptions = '<option value="">Select City</option>';
                        $.each(response.cities, function (index, city) {
                            let selected = (city.id == response.city) ? 'selected' : '';
                            cityOptions += '<option value="' + city.id + '" ' + selected + '>' + city.name + '</option>';
                        });
                        $('#editAddressForm select[name="city"]').html(cityOptions);
                    } else {
                        $('#editAddressForm select[name="city"]').val(response.city);
                    }

                    //$('#editAddressForm select[name="city"]').html(`<option value="${response.city}" selected>${response.city_name}</option>`);
                    $('#editAddressForm input[name="postal_code"]').val(response.postal_code);
                    $('#editAddressForm input[name="phone_number"]').val(response.phone);
                    $('#editAddressForm input[name="phone"]').val(response.phone);
                    $('#editAddressForm input[name="addressId"]').val(response.address_id);
    
                    $('#editAddressForm input[name="address_place_type"][value="' + response.address_place_type + '"]').prop('checked', true);
                    console.log(response);
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                    alert('Something went wrong while fetching address.');
                }
            });
        });
    });

    $(document).ready(function () {
        $('#updateAddressBtn').on('click', function (e) {
            e.preventDefault();
    
            // Clear previous errors
            $('#editAddressForm input, #editAddressForm select').removeClass('is-invalid');
            $('.error-msg').remove();
    
            // let isValid = true;
    
          
            const formData = $('#editAddressForm').serialize();
    
            // AJAX submission
            $.ajax({
                url: '/update-address',
                method: 'POST',
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    if (response.success) {
                        alert('Address updated successfully!');
                        $('#edit-address').modal('hide');
                        location.reload();
                    } else {
                        alert(response.message || 'Failed to update address.');
                    }
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                    alert('Something went wrong. Please try again.');
                }
            });
        });
    
        // Cancel button action
        $('#cancelAddressBtn').on('click', function () {
            $('#edit-address').modal('hide');
        });
    });


    renderCart();

    function checkoutEscapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, character => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        })[character]);
    }

    function renderCart() {
        var cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];
        var $container = $('#checkout-cart-container');
        if ($container.length === 0) {
            return;
        }

        $('#checkout-cart-title').text(`Your shopping bag (${cartItems.length} item${cartItems.length === 1 ? '' : 's'})`);

        if (cartItems.length === 0) {
            $container.html('<p>Your cart is empty.</p>');
            $('.finalAmount').text(`${currencySymbol}0.00`);
            return;
        }

        let total = 0;
        let output = '';
        let totalDiscountPrice = 0;

        cartItems.forEach(function (item, index) {
            let sellingPrice =  item.sellingPriceWithCurrency ?? currencySymbol+''+item.sellingPrice;
            let itemTotal = item.sellingPrice * item.quantity;
            total += itemTotal;
            totalDiscountPrice += (item.originalPrice-item.price)* item.quantity;
            const productId = Number(item.productId) || 0;
            const combinationId = Number(item.variantCombinationId) || 0;
            const stockMaximum = Number(item.max_selling_units) || 0;
            const userMaximum = Number(item.user_max_selling_units) || 0;
            const variants = Object.entries(item.selectedVariants || {})
                .map(([name, value]) => `<div class="cart_left_product_size">${checkoutEscapeHtml(name)}: ${checkoutEscapeHtml(value)}</div>`)
                .join('');
            const quantity = Math.max(1, Number(item.quantity) || 1);
            const unavailableMessage = item.unavailable
                ? '<div class="text-danger">This option is currently unavailable.</div>'
                : '';

            output += `<div class="mini_cart_checkout_right_box">
                <div class="mini_cart_checkout_right_box_img">
                    <img src="${checkoutEscapeHtml(item.image)}" alt="${checkoutEscapeHtml(item.name)}" class="product_item_image">
                </div>
                <div class="mini_cart_checkout_right_box_inf">
                    <p class="pro_txt_info">${checkoutEscapeHtml(item.name)}</p>
                    ${variants}
                    ${unavailableMessage}
                    <div class="pro_information_price">
                        <span class="prodcut_information_price_current">${checkoutEscapeHtml(sellingPrice)}
                            <span class="txt_comment">MRP (incl. of all taxes)</span>
                        </span>
                    </div>
                    <div class="checkout-quantity">
                        <span>Quantity</span>
                        <div class="checkout-quantity-control" data-product-id="${productId}" data-combination-id="${combinationId}">
                            <button type="button" class="checkout-quantity-decrement" aria-label="Decrease quantity">−</button>
                            <input type="number" class="checkout-quantity-input" value="${quantity}" min="1" max="${Math.max(1, stockMaximum)}" data-user-max="${userMaximum}" data-stock-max="${stockMaximum}" aria-label="Quantity for ${checkoutEscapeHtml(item.name)}">
                            <button type="button" class="checkout-quantity-increment" aria-label="Increase quantity">+</button>
                        </div>
                    </div>
                </div>
            </div>`;
        });
        $container.html(output);

        const delivery = 0;
        const finalTotal = total + delivery;

        $('#subTotal').text(`${currencySymbol+total.toLocaleString()}`);
        $('#couponDiscount').text(`-${currencySymbol+(Number(localStorage.getItem('coupon_discount')) || 0).toFixed(2)}`);
        $('#delivery').text(`${currencySymbol+delivery.toLocaleString()}`);
        $('.totalSaveAmount').text(`-${currencySymbol+(Number(totalDiscountPrice) || 0).toLocaleString()}`);
        $('.finalAmount').text(`${currencySymbol+finalTotal.toLocaleString()}`);
    }
    window.renderCheckoutCart = renderCart;

    async function updateCheckoutQuantity(control, requestedQuantity, showLimitMessage = true) {
        const productId = Number(control.data('product-id'));
        const combinationId = Number(control.data('combination-id')) || 0;
        const cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];
        const itemIndex = cartItems.findIndex(item =>
            Number(item.productId) === productId
            && Number(item.variantCombinationId || 0) === combinationId
        );

        if (itemIndex < 0) {
            toastr.error('This product is no longer in your cart. Refresh checkout and try again.');
            return;
        }

        const item = cartItems[itemIndex];
        const userMaximum = Number(control.find('.checkout-quantity-input').data('user-max')) || 0;
        const stockMaximum = Number(control.find('.checkout-quantity-input').data('stock-max')) || 0;
        const otherCombinationQuantity = cartItems.reduce((total, cartItem, index) =>
            index !== itemIndex
                && Number(cartItem.productId) === productId
                && Number(cartItem.variantCombinationId || 0) === combinationId
                ? total + (Number(cartItem.quantity) || 0)
                : total,
            0
        );
        control.find('.checkout-quantity-input').attr('max', Math.max(1, stockMaximum));
        let quantity = Math.max(1, Number(requestedQuantity) || 1);
        const currentQuantity = Number(item.quantity) || 1;

        if (quantity === currentQuantity) {
            control.find('.checkout-quantity-input').val(quantity);
            return;
        }

        if (quantity > currentQuantity && (stockMaximum <= 0 || quantity > stockMaximum)) {
            if (showLimitMessage) {
                toastr.error(`Only ${stockMaximum} unit(s) are currently available in stock.`);
            }
            control.find('.checkout-quantity-input').val(currentQuantity);
            return;
        }

        if (
            quantity > currentQuantity
            && userMaximum > 0
            && otherCombinationQuantity + quantity > userMaximum
        ) {
            if (showLimitMessage) {
                const currentCombinationQuantity = otherCombinationQuantity + currentQuantity;
                if (typeof window.showMaximumLimitPopup === 'function') {
                    window.showMaximumLimitPopup(
                        userMaximum,
                        currentCombinationQuantity,
                        Math.max(0, userMaximum - currentCombinationQuantity)
                    );
                } else {
                    toastr.error(`Maximum limit per user is ${userMaximum}. Reduce the requested quantity and try again.`);
                }
            }
            control.find('.checkout-quantity-input').val(currentQuantity);
            return;
        }
        try {
            if (typeof isLoginUser === 'function') {
                await isLoginUser(
                    item.productId,
                    quantity,
                    item.selectedVariants || {},
                    null,
                    item.variantCombinationId
                );
            }
        } catch (error) {
            control.find('.checkout-quantity-input').val(item.quantity);
            toastr.error(error.message || 'Unable to update the cart quantity.');
            return;
        }

        item.quantity = quantity;
        item.total = Number(item.price || 0) * quantity;
        item.unavailable = stockMaximum <= 0 || quantity > stockMaximum;
        cartItems[itemIndex] = item;
        localStorage.setItem('cartItems', JSON.stringify(cartItems));
        localStorage.setItem('applied_coupon', []);
        localStorage.setItem('coupon_discount', 0);
        control.find('.checkout-quantity-input').val(quantity);

        if (typeof priceCalculation === 'function') {
            await priceCalculation();
        }
        renderCart();
    }

    $(document).on('click', '.checkout-quantity-increment, .checkout-quantity-decrement', function() {
        const control = $(this).closest('.checkout-quantity-control');
        const input = control.find('.checkout-quantity-input');
        const currentQuantity = Number(input.val()) || 1;
        const isIncrement = $(this).hasClass('checkout-quantity-increment');
        const nextQuantity = isIncrement ? currentQuantity + 1 : Math.max(1, currentQuantity - 1);
        updateCheckoutQuantity(control, nextQuantity);
    });

    $(document).on('change', '.checkout-quantity-input', function() {
        const input = $(this);
        updateCheckoutQuantity(input.closest('.checkout-quantity-control'), input.val());
    });


    $('.shipping_cancel').on('click', function () {
        $('#main_shipping').slideUp();
    });

    $('.billing_cancel').on('click', function () {
        $('#main_billing').slideUp();
    });
    
    
    const payOnlineButton = document.getElementById("pay_online_button");
    const onlineSection = document.getElementById("online_payment_options");
    if(payOnlineButton && onlineSection){
        payOnlineButton.addEventListener("click", () => {
            onlineSection.style.display = onlineSection.style.display === "none" ? "flex" : "none";
        });
    }