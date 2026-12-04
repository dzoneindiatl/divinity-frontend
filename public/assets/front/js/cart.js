if (isLoggedIn) {
    fetch(getCartItem)
        .then(res => res.json())
        .then(response => {
            if (!response.success) return;
            let serverCartItems = response.cartItems || [];
            console.log(' serverCartItems : ' , serverCartItems);
            localStorage.setItem('cartItems', JSON.stringify(serverCartItems));
            displayCartItems();
            //getCoupon();
        });
} 
else {
    const localCartItems = JSON.parse(localStorage.getItem('cartItems')) || [];
    if (localCartItems.length > 0) {
        displayCartItems();
        //getCoupon();
    }
}

function updatePdpCartButtonState(cartItems) {
    const items = cartItems || JSON.parse(localStorage.getItem('cartItems')) || [];

    $('.pdp-add-to-cart').each(function() {
        const button = $(this);
        const productId = Number(button.attr('data-id'));
        const variantCombinationId = Number(button.attr('data-variant-combination-id')) || 0;
        const combinationIsInCart = items.some(item =>
            Number(item.productId) === productId
            && Number(item.variantCombinationId || 0) === variantCombinationId
        );

        button.text(combinationIsInCart ? 'GO TO CART' : 'ADD TO CART');
    });
}

window.updatePdpCartButtonState = updatePdpCartButtonState;


function displayCartItems(skipPriceCalculation = false) {
    let cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];
    let productListContainer = $('.cart_items_list_pop');
    let total = 0;
    let totalPrice = 0;
  
    productListContainer.empty();
    $('.cart_list_top').html(cartItems.length);
    updatePdpCartButtonState(cartItems);

    if (cartItems.length === 0) {
        productListContainer.html('<div class="cart-empty-state">Your cart is empty.</div>');
        $(".add-cart-footer").hide();
        $(".mini_cart_footer, .cart_btn_checkout").hide();
        $('.finalAmount').text(`${typeof currencySymbol === 'undefined' ? '' : currencySymbol}0.00`);
    } else {
        $(".add-cart-footer").show();
        $(".mini_cart_footer, .cart_btn_checkout").show();
    }


    cartItems.forEach(function(item, index) {
        
        let variants = item.selectedVariants || {};
        let variantHTML = '';

        for (const [key, value] of Object.entries(variants)) {
            if (value) {
                variantHTML += `<div class="cart-item-sku">${key.charAt(0).toUpperCase() + key.slice(1)}: ${value}</div>`;
            }
        }

        let itemTotal       =   item.price * item.quantity;
        let price           =   item.price;
        let sellingPrice    =   item.sellingPriceWithCurrency ?? currencySymbol+item.sellingPrice;
        let discountType    =   item.discountType;

        let discountAmount = parseFloat(item.discountAmount); 
        if (Number.isInteger(discountAmount)) {
            discountAmount = discountAmount.toFixed(0); // integer show kare
        } 
        else {
            discountAmount = discountAmount.toString(); // decimal as it is show kare
        }
        
        let discountText = '';
        if (discountType === 'flat') {
            discountText = `${currencySymbol}${discountAmount} Off`;
        } 
        else if (discountType === 'percentage') {
            discountText = `${discountAmount}% Off`;
        }
        
        let discountHTML = discountText ? `<span class="off-tag">${discountText}</span>` : '';

        let productHTML = `

                        <div class="cart_main_item">
                            <div class="cart_item_left">
                                <a href="#">
                                    <img class="cart_left_img" src="${item.image}" alt="product-image">
                                </a>
                            </div>
                            <div class="cart_item_right">
                                <div class="cart_item_top">
                                    <div class="cart-item-product-name">${item.name}</div>
                                    ${variantHTML}
                                    ${item.unavailable ? '<div class="text-danger">This option is currently unavailable.</div>' : ''}
                                    </div>
                                    <div class="cart_item_select">
                                        <span class="cart_qty">Quantity: ${item.quantity}</span>`;
                                    
                                       productHTML += (!item.unavailable || Number(item.quantity) > 1) ? `<div class="input-increment">
                                            <span class="input-number-decrement addToDecQtyBtn">–</span>
                                            <input class="input-number quantityInputs" type="number" value="${item.quantity}" min="1" max="${item.max_selling_units}" data-randomId="${item.randomId}" aria-label="Quantity for ${item.name}"/>
                                            <span class="input-number-increment addToNewQtyBtn">+</span>
                                        </div>` : '';
                                   productHTML += `</div>
                                    <div class="cart-item-price">${sellingPrice}</div>
                                </div>
                                <button class="cart_item_close close-product" data-index="${index}">
                                    <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg" class="cart__delete">
                                        <path d="M15.7637 13.4512C16.1855 13.9199 16.1855 14.623 15.7637 15.0449C15.2949 15.5137 14.5918 15.5137 14.1699 15.0449L8.63867 9.4668L3.06055 15.0449C2.5918 15.5137 1.88867 15.5137 1.4668 15.0449C0.998047 14.623 0.998047 13.9199 1.4668 13.4512L7.04492 7.87305L1.4668 2.29492C0.998047 1.82617 0.998047 1.12305 1.4668 0.701172C1.88867 0.232422 2.5918 0.232422 3.01367 0.701172L8.63867 6.32617L14.2168 0.748047C14.6387 0.279297 15.3418 0.279297 15.7637 0.748047C16.2324 1.16992 16.2324 1.87305 15.7637 2.3418L10.1855 7.87305L15.7637 13.4512Z" fill="black"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>`;
        productListContainer.append(productHTML);
    });

   if (!skipPriceCalculation) priceCalculation();
}

async function getProductData(cartItems) {

    try {
        const response = await $.ajax({
            url: '/get-cart-products',
            type: 'GET',
            data: {
                cart_items: cartItems,
                _token: $('meta[name="csrf-token"]').attr('content')
            }
        });

        return response.products || [];

    } catch (error) {

        console.error(error);
        return null;
    }
}

async function priceCalculation() {

    if (typeof currencySymbol === 'undefined') {
        currencySymbol = '';
    }

    let subTotal = 0;
    let finalAmount = 0;
    let couponDiscount = parseFloat(localStorage.getItem('coupon_discount')) || 0;
    let cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];

    const products = await getProductData(cartItems);
    if (!products) return;
    cartItems = cartItems.map((item, index) => {
        const product = products.find(data => Number(data.cartItemIndex) === index);
        if (!product || product.unavailable) {
            item.unavailable = true;
            item.max_selling_units = 0;
            return item;
        }

        item.variantCombinationId = product.variantCombinationId || null;
        item.price = Number(product.price);
        item.priceWithCurrency = product.priceWithCurrency;
        item.sellingPrice = Number(product.selling_price);
        item.sellingPriceWithCurrency = product.sellingPriceWithCurrency;
        item.discountType = product.discountType || '';
        item.discountAmount = Number(product.discountAmount) || 0;
        item.max_selling_units = Number(product.max_selling_units);
        item.user_max_selling_units = Number(product.user_max_selling_units) || 0;
        item.min_selling_units = 1;
        item.unavailable = product.unavailable || item.quantity > item.max_selling_units;
        return item;
    });

    localStorage.setItem('cartItems', JSON.stringify(cartItems));   
    if (typeof window.renderCheckoutCart === 'function') {
        window.renderCheckoutCart();
    }
    displayCartItems(true);

    const totalQuantity = cartItems.reduce((sum, item) => {
        return sum + (parseFloat(item.quantity) || 0);
    }, 0);

    let cartData = cartItems.map(item => {

        let rawTaxArr = item.rawTaxArr || '';
        let taxArr = [];

        try {
            let decodedJson = decodeHtml(rawTaxArr);

            if (isJson(decodedJson)) {
                taxArr = JSON.parse(decodedJson);
            }
        } catch (e) {
            taxArr = [];
        }

        let tax_price_total = 0;
        let tax_option = 'inclusive';
        let tax_id = '';
        let tax_rate = 0;
        let tax_type = 'flat';

        let quantity = parseFloat(item.quantity) || 1;
        let sellingPrice = parseFloat(item.sellingPrice) || 0;

        let netPrice = sellingPrice;

        if (couponDiscount > 0 && totalQuantity > 0) {
            netPrice = sellingPrice - (couponDiscount / totalQuantity);
        }

        if (taxArr.length > 0) {
            taxArr.forEach(tax => {

                let currentTax = 0;

           
                if (tax_type === 'flat') {
                    tax_option = tax.tax_option || 'inclusive';
                    tax_id = tax.id || '';
                    tax_type = tax.tax_type || 'flat';
                    tax_rate = (tax.tax_rate && String(tax.tax_rate).toLowerCase() !== 'no tax') ? parseFloat(tax.tax_rate) : 0;

                    if (tax_option === 'inclusive') {

                        let taxableValue = netPrice / (1 + (tax_rate / 100));
                        currentTax = netPrice - taxableValue;

                    } else {

                        currentTax = (netPrice * tax_rate) / 100;
                    }

                    tax_price_total += currentTax;
                }

                if (tax_type === 'floating') {

                    let taxFrom = parseFloat(tax.tax_from) || 0;
                    let taxTo = parseFloat(tax.tax_to) || 0;

                    if (netPrice >= taxFrom && netPrice <= taxTo) {
                        tax_option = tax.tax_option || 'inclusive';
                        tax_id = tax.id || '';
                        tax_type = tax.tax_type || 'flat';

                        tax_rate = (tax.tax_rate && String(tax.tax_rate).toLowerCase() !== 'no tax') ? parseFloat(tax.tax_rate) : 0;
                        if (tax_option === 'inclusive') {

                            let taxableValue = netPrice / (1 + (tax_rate / 100));
                            currentTax = netPrice - taxableValue;

                        } else {

                            currentTax = (netPrice * tax_rate) / 100;
                        }

                        tax_price_total += currentTax;
                    }
                }
            });
        }

        let finalTax = quantity * tax_price_total;

        return {
            ...item,
            quantity,
            tax_id,
            tax_price: finalTax,
            tax_rate,
            tax_option,
            tax_type
        };
    });

    localStorage.setItem('cartItems', JSON.stringify(cartData));

    let totalTaxInclusivePrice = 0;
    let totalTaxExclusivePrice = 0;
    let totalSaveAmount = 0;

    cartData.forEach(item => {

        let quantity = parseFloat(item.quantity) || 0;
        let price = parseFloat(item.price) || 0;
        let sellingPrice = parseFloat(item.sellingPrice) || 0;
        let taxPrice = parseFloat(item.tax_price) || 0;

        subTotal += sellingPrice * quantity;

        if (item.tax_option === 'inclusive') {
            totalTaxInclusivePrice += taxPrice;
        } else {
            totalTaxExclusivePrice += taxPrice;
        }

        // Save Amount Fix
        if (price > sellingPrice) {
            totalSaveAmount += ((price - sellingPrice) * quantity);
        }
    });

    finalAmount = subTotal - couponDiscount - totalTaxInclusivePrice;

    let taxableAmount = finalAmount;

    if (couponDiscount > 0) {

        totalSaveAmount += couponDiscount;

        $("#couponDiscount")
            .html(`-${currencySymbol}${couponDiscount.toFixed(2)}`)
            .show();

        $('#coupon_code_input')
            .val(localStorage.getItem('coupon_code'));

    } else {

        $("#couponDiscount")
            .html(`${currencySymbol}0.00`);
    }

    $(".totalSaveAmount").html(
        totalSaveAmount > 0
            ? `-${currencySymbol}${totalSaveAmount.toFixed(2)}`
            : `${currencySymbol}0.00`
    );

    $('#subTotal').html(
        `${currencySymbol}${subTotal.toFixed(2)}`
    );

    $('#taxableAmount').html(
        `${currencySymbol}${taxableAmount.toFixed(2)}`
    );

    $('#taxIncPrice').html(
        `${currencySymbol}${totalTaxInclusivePrice.toFixed(2)}`
    );

    $('#taxExcPrice').html(
        `${currencySymbol}${totalTaxExclusivePrice.toFixed(2)}`
    );

    let grandTotal =
        finalAmount +
        totalTaxInclusivePrice +
        totalTaxExclusivePrice;

    $('.finalAmount').html(
        `${currencySymbol}${grandTotal.toFixed(2)}`
    );

    if (grandTotal > 0) {
        $('.checkoutButton').removeClass('disabled-link');
    } else {
        $('.checkoutButton').addClass('disabled-link');
    }
}

function showFlashMessage(message, type) {
    toastr[type](message);
}

function showMaximumLimitPopup(maximum, existingQuantity, allowedQuantity) {
    let popup = document.querySelector('.maximum-limit-popup');

    if (!popup) {
        popup = document.createElement('div');
        popup.className = 'maximum-limit-popup';
        popup.setAttribute('role', 'alertdialog');
        popup.setAttribute('aria-modal', 'true');
        popup.setAttribute('aria-labelledby', 'maximum-limit-popup-title');

        const dialog = document.createElement('div');
        dialog.className = 'maximum-limit-popup-dialog';

        const heading = document.createElement('h2');
        heading.id = 'maximum-limit-popup-title';
        heading.textContent = 'Maximum quantity limit';

        const message = document.createElement('p');
        message.className = 'maximum-limit-popup-message';

        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'maximum-limit-popup-action';

        dialog.append(heading, message, button);
        popup.appendChild(dialog);
        document.body.appendChild(popup);
    }

    const message = popup.querySelector('.maximum-limit-popup-message');
    const actionButton = popup.querySelector('.maximum-limit-popup-action');

    if (existingQuantity > maximum) {
        message.textContent = `Maximum limit per user is ${maximum}. Your cart currently contains ${existingQuantity} of this selected item; reduce its total to ${maximum} or less.`;
    } else {
        const existingText = existingQuantity > 0
            ? ` You already have ${existingQuantity} of this selected item in your cart.`
            : '';
        message.textContent = `Maximum limit per user is ${maximum}.${existingText} You can add only ${allowedQuantity} more unit(s). Reduce the requested quantity and try again.`;
    }
    actionButton.textContent = 'Got it';

    let isClosed = false;
    const closePopup = () => {
        if (isClosed) return;
        isClosed = true;
        popup.classList.remove('is-visible');
        popup.removeEventListener('click', closeOnBackdrop);
        document.removeEventListener('keydown', closeOnEscape);
        actionButton.removeEventListener('click', closePopup);
    };
    const closeOnBackdrop = event => {
        if (event.target === popup) closePopup();
    };
    const closeOnEscape = event => {
        if (event.key === 'Escape') closePopup();
    };

    actionButton.addEventListener('click', closePopup);
    popup.addEventListener('click', closeOnBackdrop);
    document.addEventListener('keydown', closeOnEscape);
    popup.classList.add('is-visible');
    actionButton.focus();
}
window.showMaximumLimitPopup = showMaximumLimitPopup;

function getCartOptionKey(productId, variantCombinationId) {
    return `${Number(productId)}:${Number(variantCombinationId) || 0}`;
}

function showCartQuantityLimitMessage(item, maximumQuantity, cartItems) {
    const userMaximum = Number(item.user_max_selling_units) || 0;
    const optionKey = getCartOptionKey(item.productId, item.variantCombinationId);
    const productQuantity = cartItems.reduce((total, cartItem) =>
        getCartOptionKey(cartItem.productId, cartItem.variantCombinationId) === optionKey
            ? total + (Number(cartItem.quantity) || 0)
            : total,
        0
    );

    const remainingUserLimit = userMaximum > 0
        ? Math.max(0, userMaximum - productQuantity)
        : Infinity;

    if (userMaximum > 0 && remainingUserLimit <= 0) {
        showMaximumLimitPopup(userMaximum, productQuantity, 0);
    } else {
        showFlashMessage(`Only ${maximumQuantity} unit(s) are currently available in stock.`, 'error');
    }
}

$(document).on('click', '.close-product', function () {
    var index = $(this).data('index');   
    var cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];

    if (cartItems[index]) {
        var productId = cartItems[index].productId;
        var selectedVariants = cartItems[index].selectedVariants || {};
        isLoginUser(
            productId,
            0,
            selectedVariants,
            'remove',
            cartItems[index].variantCombinationId
        ).catch(error => console.error(error));
        cartItems.splice(index, 1);

        localStorage.setItem('cartItems', JSON.stringify(cartItems));
        displayCartItems();

        localStorage.setItem('applied_coupon',[]);
        localStorage.setItem('coupon_discount',0);
        showFlashMessage("Product removed from cart", "warning");
    }
});



$(document).on('click', '.checkoutButton', function() {
    const cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];
    if (cartItems.some(item =>
        item.unavailable
        || Number(item.quantity) > Number(item.max_selling_units)
    )) {
        showFlashMessage('Please remove unavailable options or adjust their quantities before checkout.', 'error');
        return;
    }
    const quantityByOption = cartItems.reduce((totals, item) => {
        const optionKey = getCartOptionKey(item.productId, item.variantCombinationId);
        totals[optionKey] = (totals[optionKey] || 0) + (Number(item.quantity) || 0);
        return totals;
    }, {});
    const overLimitItem = cartItems.find(item => {
        const userMaximum = Number(item.user_max_selling_units) || 0;
        const optionKey = getCartOptionKey(item.productId, item.variantCombinationId);
        return userMaximum > 0 && quantityByOption[optionKey] > userMaximum;
    });
    if (overLimitItem) {
        const userMaximum = Number(overLimitItem.user_max_selling_units);
        const optionKey = getCartOptionKey(overLimitItem.productId, overLimitItem.variantCombinationId);
        const productQuantity = quantityByOption[optionKey];
        showMaximumLimitPopup(userMaximum, productQuantity, 0);
        return;
    }
    window.location.href = checkoutUrl;
});


$(document).off('click', '.addToNewQtyBtn, .addToDecQtyBtn').on('click', '.addToNewQtyBtn, .addToDecQtyBtn', async function(e) {
    e.preventDefault();
    const input = $(this).closest('.input-increment').find('.quantityInputs');
    const randomId = input.data('randomid');
    const cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];
    const itemIndex = cartItems.findIndex(item => item.randomId == randomId);
    if (itemIndex < 0) return;

    const item = cartItems[itemIndex];
    const currentQuantity = Number(item.quantity) || 1;
    const minimumQuantity = 1;
    const maximumQuantity = Number(item.max_selling_units) || 0;
    const isIncrement = $(this).hasClass('addToNewQtyBtn');
    const nextQuantity = isIncrement
        ? currentQuantity + 1
        : Math.max(minimumQuantity, currentQuantity - 1);

    if (isIncrement && item.unavailable) {
        showCartQuantityLimitMessage(item, maximumQuantity, cartItems);
        return;
    }

    if (isIncrement && (maximumQuantity <= 0 || nextQuantity > maximumQuantity)) {
        showCartQuantityLimitMessage(item, maximumQuantity, cartItems);
        return;
    }

    if (nextQuantity === currentQuantity) return;

    const userMaximum = Number(item.user_max_selling_units) || 0;
    const optionKey = getCartOptionKey(item.productId, item.variantCombinationId);
    const otherCombinationQuantity = cartItems.reduce((total, cartItem, index) =>
        index !== itemIndex
            && getCartOptionKey(cartItem.productId, cartItem.variantCombinationId) === optionKey
            ? total + (Number(cartItem.quantity) || 0)
            : total,
        0
    );
    if (
        isIncrement
        && userMaximum > 0
        && otherCombinationQuantity + nextQuantity > userMaximum
    ) {
        const existingCombinationQuantity = otherCombinationQuantity + currentQuantity;
        showMaximumLimitPopup(
            userMaximum,
            existingCombinationQuantity,
            Math.max(0, userMaximum - existingCombinationQuantity)
        );
        return;
    }

    try {
        await isLoginUser(
            item.productId,
            nextQuantity,
            item.selectedVariants,
            null,
            item.variantCombinationId
        );
    } catch (error) {
        showFlashMessage(error.message || 'Unable to update the cart quantity.', 'error');
        return;
    }

    localStorage.setItem('applied_coupon', []);
    localStorage.setItem('coupon_discount', 0);
    item.quantity = nextQuantity;
    item.total = Number(item.price) * nextQuantity;
    item.unavailable = maximumQuantity <= 0 || nextQuantity > maximumQuantity;
    cartItems[itemIndex] = item;
    localStorage.setItem('cartItems', JSON.stringify(cartItems));
    displayCartItems();
});

$(document).on('change', '.quantityInputs', async function() {
    const input = $(this);
    const randomId = input.data('randomid');
    const cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];
    const itemIndex = cartItems.findIndex(item => item.randomId == randomId);
    if (itemIndex < 0) return;

    const item = cartItems[itemIndex];
    const minimumQuantity = 1;
    const maximumQuantity = Number(item.max_selling_units) || 0;
    const currentQuantity = Number(item.quantity) || 1;
    let nextQuantity = Math.max(minimumQuantity, Number(input.val()) || minimumQuantity);
    if (
        nextQuantity > currentQuantity
        && (maximumQuantity <= 0 || nextQuantity > maximumQuantity)
    ) {
        showCartQuantityLimitMessage(item, maximumQuantity, cartItems);
        input.val(currentQuantity);
        return;
    }
    const userMaximum = Number(item.user_max_selling_units) || 0;
    const optionKey = getCartOptionKey(item.productId, item.variantCombinationId);
    const otherCombinationQuantity = cartItems.reduce((total, cartItem, index) =>
        index !== itemIndex
            && getCartOptionKey(cartItem.productId, cartItem.variantCombinationId) === optionKey
            ? total + (Number(cartItem.quantity) || 0)
            : total,
        0
    );
    if (
        nextQuantity > currentQuantity
        && userMaximum > 0
        && otherCombinationQuantity + nextQuantity > userMaximum
    ) {
        const existingCombinationQuantity = otherCombinationQuantity + currentQuantity;
        showMaximumLimitPopup(
            userMaximum,
            existingCombinationQuantity,
            Math.max(0, userMaximum - existingCombinationQuantity)
        );
        input.val(currentQuantity);
        return;
    }
    if (nextQuantity === currentQuantity) {
        input.val(nextQuantity);
        return;
    }

    try {
        await isLoginUser(
            item.productId,
            nextQuantity,
            item.selectedVariants,
            null,
            item.variantCombinationId
        );
    } catch (error) {
        input.val(item.quantity);
        showFlashMessage(error.message || 'Unable to update the cart quantity.', 'error');
        return;
    }

    localStorage.setItem('applied_coupon', []);
    localStorage.setItem('coupon_discount', 0);
    item.quantity = nextQuantity;
    item.total = Number(item.price) * nextQuantity;
    item.unavailable = maximumQuantity <= 0 || nextQuantity > maximumQuantity;
    cartItems[itemIndex] = item;
    localStorage.setItem('cartItems', JSON.stringify(cartItems));
    displayCartItems();
});


function isLoginUser(productId, quantity, selectedVariants, type = null, variantCombinationId = null) {
    if (!isLoggedIn) return Promise.resolve({ success: true });

    return $.ajax({
        url: addToCart,
        type: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            product_id: productId,
            quantity: quantity,
            variant_combination_id: variantCombinationId,
            selected_variants: selectedVariants,
            addType: type
        }
    }).then(response => {
        if (!response.success) {
            throw new Error(response.message || 'Unable to update your cart.');
        }
        return response;
    }, error => {
        throw new Error(
            error.responseJSON?.message
            || error.message
            || 'Unable to update your cart.'
        );
    });
}

$(document).on('click', '#apply-coupon-btn', function(e) {
    var couponCode = $('#coupon_code_input').val();
    applyCoupon(couponCode);
});


function applyCoupon(couponCode){
    if(couponCode==''){
        $(".coupon_error").html('Please enter a valid coupun code.');
        setTimeout(() => {
            $(".coupon_error").html("");
        }, 3000);
        return false;
    }
    const cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];
    let subTotal = 0;
    cartItems.forEach(function(item) {
        subTotal += item.sellingPrice * item.quantity;
    });

    $.ajax({
        url: applyCouponURL,
        type: 'POST',
        data: {
            coupon_code:couponCode,
            cart_total: subTotal,
            cart_items: cartItems,
            _token: $('meta[name="csrf-token"]').attr('content'),
        },
        success: function (response) {
            if (response.status) {
                
                /*
                let couponHTML = `<figure>
                    <svg xmlns="http://www.w3.org/2000/svg" version="1.1"
                        xmlns:xlink="http://www.w3.org/1999/xlink" width="30" height="30" x="0" y="0"
                        viewBox="0 0 512.035 512.035" style="enable-background: new 0 0 512 512;"
                        xml:space="preserve" class="">
                        <g>
                            <path
                                d="m488.502 256.035 22.464-58.592c2.464-6.464.544-13.792-4.864-18.176l-48.704-39.488-9.856-61.984c-1.088-6.848-6.464-12.192-13.312-13.28l-61.984-9.856L332.79 5.923c-4.352-5.408-11.84-7.328-18.144-4.864l-58.624 22.496L197.43 1.091c-6.496-2.496-13.76-.512-18.144 4.864l-39.488 48.736-61.984 9.856a16.033 16.033 0 0 0-13.28 13.28l-9.856 61.984-48.736 39.488c-5.376 4.352-7.328 11.68-4.864 18.144l22.464 58.592-22.464 58.592c-2.496 6.464-.512 13.792 4.864 18.144l48.736 39.456 9.856 61.984c1.088 6.848 6.432 12.224 13.28 13.312l61.984 9.856 39.488 48.704a15.923 15.923 0 0 0 18.176 4.864l58.56-22.432 58.592 22.464a16.066 16.066 0 0 0 5.728 1.056c4.704 0 9.344-2.08 12.448-5.952l39.456-48.704 61.984-9.856a16.03 16.03 0 0 0 13.312-13.312l9.856-61.984 48.704-39.456c5.408-4.384 7.328-11.68 4.864-18.144l-22.464-58.592z"
                                style="" fill="#fc2424" data-original="#f44336" class="" opacity="1"></path>
                            <path
                                d="M208.022 224.035c-26.464 0-48-21.536-48-48s21.536-48 48-48 48 21.536 48 48-21.536 48-48 48zm0-64c-8.832 0-16 7.168-16 16s7.168 16 16 16 16-7.168 16-16-7.168-16-16-16zM304.022 384.035c-26.464 0-48-21.536-48-48s21.536-48 48-48 48 21.536 48 48-21.536 48-48 48zm0-64c-8.8 0-16 7.2-16 16s7.2 16 16 16 16-7.2 16-16-7.2-16-16-16zM176.022 384.035c-3.232 0-6.464-.96-9.28-2.976-7.2-5.152-8.864-15.136-3.712-22.336l160-224c5.152-7.2 15.136-8.864 22.336-3.712 7.2 5.12 8.832 15.136 3.712 22.304l-160 224c-3.168 4.384-8.064 6.72-13.056 6.72z"
                                style="" fill="#fafafa" data-original="#fafafa" class=""></path>
                        </g>
                    </svg>
                </figure>
                <figcaption>
                    <h4>${response.coupon.coupon_code}<span>Best Offer For You Only</span></h4>
                    <p>Save ${response.discount} on this order</p>
                </figcaption>`;
                $('.flate-off-l').html(couponHTML);
                */

                localStorage.setItem('coupon_id', response.coupon.id);
                localStorage.setItem('coupon_discount',response.discount);
                localStorage.setItem('coupon_code',response.coupon.coupon_code);

                $('#coupon_code_input').val(response.coupon.coupon_code);

                // $('#view-coupon').modal('hide');
                // $('#view-coupon').find('.btn-close').click();
                priceCalculation();
                if(typeof toastr !== 'undefined'){
                    toastr.success(response.message);
                }

                $(".coupon_success").html(response.message)
                setTimeout(() => {
                    $(".coupon_success").html("");
                }, 3000);
                
            } else {    
                if(typeof toastr !== 'undefined'){
                    toastr.error(response.message);
                }
                $(".coupon_error").html(response.message)
                setTimeout(() => {
                    $(".coupon_error").html("")
                }, 3000);
            }
        },
        error: function (xhr) {
            console.log(xhr);
        }
    });
}


document.getElementById('cartButton').addEventListener('click', function () {
    const modal = document.getElementById('add_cart_modal');
    displayCartItems(true);
    $(modal).show();
});

$(document).on('click', '.btn_close_cart', function () {
    $('.add_cart_modal').hide();
});

document.getElementById('cartButton').addEventListener('click', function () {
    const modal = document.getElementById('add_cart_modal');
    displayCartItems(true);
    $(modal).show();
});

$(document).on('click', '.addToCartBtn', async function () {
    const button = $(this);
    const productId = Number(button.attr('data-id'));
    const variantCombinationId = Number(button.attr('data-variant-combination-id')) || null;
    const cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];
    const combinationIsInCart = cartItems.some(item =>
        Number(item.productId) === productId
        && Number(item.variantCombinationId || 0) === Number(variantCombinationId || 0)
    );

    if (button.hasClass('pdp-add-to-cart')
        && button.text().trim().toUpperCase() === 'GO TO CART'
        && combinationIsInCart) {
        const cartUrl = window.viewCartUrl;
        if (cartUrl) {
            window.location.assign(cartUrl);
        } else {
            showFlashMessage('Unable to open the cart page.', 'error');
        }
        return;
    }

    const selectedVariants = getSelectedVariants();
    let quantity = Number($('.qty-input').first().val()) || 1;
    const minimumQuantity = 1;
    const stockMaximum = Number(button.attr('data-max-selling-unit')) || 0;
    const userMaximum = Number(button.attr('data-user-max-selling-unit')) || 0;
    const existingIndex = cartItems.findIndex(item =>
        Number(item.productId) === productId
        && Number(item.variantCombinationId || 0) === Number(variantCombinationId || 0)
    );
    const optionKey = getCartOptionKey(productId, variantCombinationId);
    const existingCombinationQuantity = cartItems.reduce((total, item) =>
        getCartOptionKey(item.productId, item.variantCombinationId) === optionKey
            ? total + (Number(item.quantity) || 0)
            : total,
        0
    );
    const remainingStock = stockMaximum > 0
        ? Math.max(0, stockMaximum - existingCombinationQuantity)
        : 0;
    const remainingUserLimit = userMaximum > 0
        ? Math.max(0, userMaximum - existingCombinationQuantity)
        : Infinity;

    if (selectedVariants === null || (window.variantGroupCount > 0 && !variantCombinationId)) {
        showFlashMessage('Please select a valid combination of options.', 'error');
        return;
    }

    if (quantity < minimumQuantity) {
        showFlashMessage('Quantity must be at least 1.', 'error');
        return;
    }

    if (userMaximum > 0 && quantity > remainingUserLimit) {
        showMaximumLimitPopup(
                userMaximum,
                existingCombinationQuantity,
                remainingUserLimit
        );
        return;
    }

    if (quantity > remainingStock) {
        showFlashMessage(`Only ${remainingStock} additional unit(s) are currently available in stock.`, 'error');
        return;
    }
    const newQuantity = existingCombinationQuantity + quantity;
    const maximumQuantity = stockMaximum;

    const productData = {
        randomId: existingIndex >= 0
            ? cartItems[existingIndex].randomId
            : `prod_${Date.now()}_${Math.floor(Math.random() * 10000)}`,
        productId,
        variantCombinationId,
        name: button.attr('data-name'),
        quantity: newQuantity,
        price: Number(button.attr('data-price')) || 0,
        min_selling_units: minimumQuantity,
        max_selling_units: maximumQuantity,
        user_max_selling_units: userMaximum,
        sellingPrice: Number(button.attr('data-salePrice')) || 0,
        discountType: button.attr('data-discountType') || '',
        discountAmount: Number(button.attr('data-discount')) || 0,
        image: document.querySelector('.gallery-top img')?.src || '',
        rawTaxArr: button.attr('data-tax-arr') || '[]',
        selectedVariants
    };

    try {
        await isLoginUser(
            productId,
            newQuantity,
            selectedVariants,
            null,
            variantCombinationId
        );
    } catch (error) {
        showFlashMessage(error.message || 'Unable to add this option to your cart.', 'error');
        return;
    }

    if (existingIndex >= 0) {
        cartItems[existingIndex] = productData;
    } else {
        cartItems.push(productData);
    }

    localStorage.setItem('cartItems', JSON.stringify(cartItems));
    displayCartItems();

    if (button.attr('data-is-buy-now') === 'yes') {
        window.location.href = checkoutUrl;
    } else {
        showFlashMessage('Product added to cart.', 'success');
        $('#add_cart_modal').show();
    }
});

$(document).on('click', '.quantityNewQtyBtn', function () {
    let input = $(this).closest('.qty-control').find('.qty-input');
    let currentVal = parseInt(input.val()) || 1;
    let maxVal = parseInt(input.attr('max')) || 0;

    if (maxVal > 0 && currentVal < maxVal) {
        $('.qty-input').val(currentVal + 1).trigger('change');
    } else if (maxVal <= 0) {
        showFlashMessage('This option is currently out of stock.', 'error');
    } else {
        showFlashMessage(`Only ${maxVal} unit(s) are currently available in stock.`, 'error');
    }
});

$(document).on('click', '.quantityDecQtyBtn', function () {
    let input = $(this).closest('.qty-control').find('.qty-input');
    let currentVal = parseInt(input.val()) || 1;
    let minVal = parseInt(input.attr('min')) || 1;

    if (currentVal > minVal) {
        $('.qty-input').val(currentVal - 1).trigger('change');
    }
});

$(document).on('change', '.qty-input', function () {
    const input = $(this);
    const minimum = Number(input.attr('min')) || 1;
    const maximum = Number(input.attr('max')) || 0;
    const enteredQuantity = Number(input.val()) || minimum;
    let quantity = enteredQuantity;
    quantity = Math.max(quantity, minimum);
    if (maximum <= 0) {
        showFlashMessage('This option is currently out of stock.', 'error');
        quantity = minimum;
    } else if (quantity > maximum) {
        showFlashMessage(`Only ${maximum} unit(s) are currently available in stock.`, 'error');
        quantity = maximum;
    }
    $('.qty-input').val(quantity);
});


displayCartItems() 


function isJson(str) {
    try {
        JSON.parse(str);
        return true;
    } catch (e) {
        return false;
    }
}


function getSelectedVariants() {
    let selected = {};
    const groups = document.querySelectorAll('.product-variant-group');
    const activeOptions = document.querySelectorAll('.product-variant-group .s-variant.active');
        
    activeOptions.forEach(option => {
        selected[option.dataset.type.toLowerCase()] = option.dataset.value;
    });

    return activeOptions.length === groups.length ? selected : null;
}









function decodeHtml(html) {
    var txt = document.createElement("textarea");
    txt.innerHTML = html;
    return txt.value;
}

/*
$(document).off('click', '.addtoWishList').on('click', '.addtoWishList', function() {
    const productId = this.getAttribute('data-product-id');
    const heartIcon = this.querySelector('i');

    if (!isLoggedIn) {
        const loginModal = new bootstrap.Modal(document.getElementById('login'));
        loginModal.show();
        return;
    }

    fetch(addToWish, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ product_id: productId })
    })
    .then(response => {
        if (!response.ok) throw new Error("Something went wrong");
        return response.json();
    })
    .then(data => {
        if (data.status === 'added') {
            showFlashMessage("Product added in wishlist");
            heartIcon.classList.remove('fa-regular');
            heartIcon.classList.add('fa-solid');
        } else if (data.status === 'removed') {
            showFlashMessage("Product remove in wishlist","warning");
            heartIcon.classList.remove('fa-solid');
            heartIcon.classList.add('fa-regular');
        }
        //showToastr(data.status, data.message);
        localStorage.setItem('wishlistCount', JSON.stringify(data.wishlistCount));
        displayWishlistItem();
    })
    .catch(error => {
        console.error("Wishlist error:", error);
    });
});


displayWishlistItem();


function displayWishlistItem() {
    let wishlistCount = (localStorage.getItem('wishlistCount') && localStorage.getItem('wishlistCount') != 'undefined')?JSON.parse(localStorage.getItem('wishlistCount')) : 0;
    $(".wishlist-count").html(wishlistCount);
}
*/

$(document).on('click', '.view-more-link', function () {
    getCoupon()
});


function getCoupon(){
    $.post(getCouponUrl, {
        cart_items: JSON.parse(localStorage.getItem('cartItems')) || [],
        _token: $('meta[name="csrf-token"]').attr('content'),
    }, function(response) {
        if (response.status) {
            $(".offer-available").html(response.coupons.length + " Offers Available");
            $('#all_coupons').empty();          
            $('#static_offers').empty();

            let offerCount = 0;

            response.coupons.forEach(function(coupon) {
                let disabled = coupon.is_applicable ? '' : 'apply-button-disabled';
                let reasonMsg = `<p class="text-danger small">${coupon.reason}</p>`;

                let html = 
                    `<div class="coupan-box ${!coupon.is_applicable ? 'bg-light text-muted' : ''}">
                        <span class="tag-off">${coupon.discount_type === 'percentage' ? coupon.discount_value + '% off' : 'Flat ₹' + coupon.discount_value + ' off'}</span>
                        <div class="coupan-box-space">
                            <div class="coupan-box-inner">
                                <div class="cb-left">
                                    <h5>${coupon.code}</h5>
                                    <span>Save ₹${coupon.discount_amount}</span>
                                </div>
                                <div class="cb-right">
                                    <a class="apply-btn coupon-apply ${disabled}" data-code="${coupon.code}">Apply</a>
                                </div>
                            </div>
                            <p>${coupon.description}</p>
                            ${reasonMsg}
                        </div>
                    </div>`;
                ;
                $('#all_coupons').append(html);
            });

            let staticOffers = [];

            response.coupons.slice(0, 2).forEach(coupon => {
                staticOffers.push(coupon.description);
            });

            staticOffers.forEach(function(offerText) {
                let offerHtml = 
                    `<p>
                        <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink"
                            width="30" height="30" x="0" y="0" viewBox="0 0 512.003 512.003"
                            style="enable-background: new 0 0 512 512;" xml:space="preserve" class="">
                            <g>
                                <path
                                    d="M477.958 262.633a15.004 15.004 0 0 1 0-13.263l19.096-39.065c10.632-21.751 2.208-47.676-19.178-59.023l-38.41-20.38a15.005 15.005 0 0 1-7.796-10.729l-7.512-42.829c-4.183-23.846-26.241-39.87-50.208-36.479l-43.053 6.09a15.004 15.004 0 0 1-12.613-4.099l-31.251-30.232c-17.401-16.834-44.661-16.835-62.061 0L193.72 42.859a15.01 15.01 0 0 1-12.613 4.099l-43.053-6.09c-23.975-3.393-46.025 12.633-50.208 36.479l-7.512 42.827a15.008 15.008 0 0 1-7.795 10.73l-38.41 20.38c-21.386 11.346-29.81 37.273-19.178 59.024l19.095 39.064a15.004 15.004 0 0 1 0 13.263L14.95 301.699c-10.632 21.751-2.208 47.676 19.178 59.023l38.41 20.38a15.005 15.005 0 0 1 7.796 10.729l7.512 42.829c3.808 21.708 22.422 36.932 43.815 36.93 2.107 0 4.245-.148 6.394-.452l43.053-6.09a15 15 0 0 1 12.613 4.099l31.251 30.232c8.702 8.418 19.864 12.626 31.03 12.625 11.163-.001 22.332-4.209 31.03-12.625l31.252-30.232c3.372-3.261 7.968-4.751 12.613-4.099l43.053 6.09c23.978 3.392 46.025-12.633 50.208-36.479l7.513-42.827a15.008 15.008 0 0 1 7.795-10.73l38.41-20.38c21.386-11.346 29.81-37.273 19.178-59.024l-19.096-39.065zm-13.923 72.002-38.41 20.38c-12.246 6.499-20.645 18.057-23.04 31.713l-7.512 42.828a15.038 15.038 0 0 1-16.987 12.342l-43.053-6.09c-13.73-1.945-27.316 2.474-37.281 12.113L266.5 478.152a15.04 15.04 0 0 1-20.997 0l-31.251-30.232c-8.422-8.147-19.432-12.562-30.926-12.562-2.106 0-4.229.148-6.355.449l-43.053 6.09a15.042 15.042 0 0 1-16.987-12.342l-7.513-42.829c-2.396-13.656-10.794-25.215-23.041-31.712l-38.41-20.38a15.037 15.037 0 0 1-6.489-19.969L60.574 275.6c6.088-12.456 6.088-26.742 0-39.198l-19.096-39.065a15.037 15.037 0 0 1 6.489-19.969l38.41-20.38c12.246-6.499 20.645-18.057 23.04-31.713l7.512-42.828a15.038 15.038 0 0 1 16.987-12.342l43.053 6.09c13.725 1.943 27.316-2.474 37.281-12.113l31.252-30.232a15.04 15.04 0 0 1 20.997 0l31.251 30.232c9.965 9.64 23.554 14.056 37.281 12.113l43.053-6.09a15.04 15.04 0 0 1 16.987 12.342l7.512 42.829c2.396 13.656 10.794 25.215 23.041 31.712l38.41 20.38a15.037 15.037 0 0 1 6.489 19.969l-19.096 39.064c-6.088 12.455-6.088 26.743 0 39.198l19.096 39.064a15.039 15.039 0 0 1-6.488 19.972z"
                                    fill="#fc2424" opacity="1" data-original="#000000" class=""></path>
                                <path
                                    d="M363.886 148.116c-5.765-5.766-15.115-5.766-20.881 0l-194.889 194.89c-5.766 5.766-5.766 15.115 0 20.881a14.72 14.72 0 0 0 10.44 4.325c3.778 0 7.558-1.441 10.44-4.325l194.889-194.889c5.768-5.767 5.768-15.115.001-20.882zM196.941 123.116c-29.852 0-54.139 24.287-54.139 54.139s24.287 54.139 54.139 54.139 54.139-24.287 54.139-54.139-24.287-54.139-54.139-54.139zm0 78.747c-13.569 0-24.608-11.039-24.608-24.609 0-13.569 11.039-24.608 24.608-24.608s24.609 11.039 24.609 24.608c-.001 13.57-11.04 24.609-24.609 24.609zM315.061 280.61c-29.852 0-54.139 24.287-54.139 54.139s24.287 54.139 54.139 54.139c29.852 0 54.139-24.287 54.139-54.139s-24.287-54.139-54.139-54.139zm0 78.747c-13.569 0-24.609-11.039-24.609-24.608s11.039-24.608 24.609-24.608c13.569 0 24.608 11.039 24.608 24.608s-11.039 24.608-24.608 24.608z"
                                    fill="#fc2424" opacity="1" data-original="#000000" class=""></path>
                            </g>
                        </svg>
                        ${offerText}
                    </p>`
                ;
                $('#static_offers').append(offerHtml);
                offerCount++;
            });

            if(response.coupons.length > 2)
            {
                $('#total_offers').text(`+${response.coupons.length} Offers`);
            }
        } else {
           // alert(response.message);
        }
    });
}

