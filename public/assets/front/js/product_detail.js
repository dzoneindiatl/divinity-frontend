$('.slider_best_item').slick({
    arrows: true,
    dots: false,
    slidesToShow: 4,
    infinite: true,
    autoplay: true,
    responsive: [{
        breakpoint: 1024,
        settings: {
            slidesToShow: 3,
            centerMode: false
        }
    },
    {
        breakpoint: 767,
        settings: {
            slidesToShow: 1,
            centerMode: false
        }
    },
    {
        breakpoint: 480,
        settings: {
            slidesToShow: 1,
            centerMode: false
        }
    }]
});

// product Gallery and Zoom

// activation carousel plugin
var galleryThumbs = new Swiper('.gallery-thumbs', {
    spaceBetween: 5,
    freeMode: true,
    watchSlidesVisibility: true,
    watchSlidesProgress: true,
    breakpoints: {
        0: {
            slidesPerView: 3,
        },
        992: {
            slidesPerView: 4,
        },
    }
});

var galleryTop = new Swiper('.gallery-top', {
    spaceBetween: 10,
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
    },
    thumbs: {
        swiper: galleryThumbs
    },
});
// change carousel item height

// gallery-top
let productCarouselTopWidth = $('.gallery-top').outerWidth();
$('.gallery-top').css('height', productCarouselTopWidth);

// gallery-thumbs
let productCarouselThumbsItemWith = $('.gallery-thumbs .swiper-slide').outerWidth();
$('.gallery-thumbs').css('height', productCarouselThumbsItemWith);

// activation zoom plugin
// var $easyzoom = $('.easyzoom').easyZoom();

$('.slider_may_like').slick({
    slidesToShow: 4.03,
    slidesToScroll: 1,
    arrows: true,
    dots: false,
    autoplay: true,
    responsive: [{
        breakpoint: 1024,
        settings: {
            slidesToShow: 3,
            centerMode: false
        }
    },
    {
        breakpoint: 767,
        settings: {
            slidesToShow: 1,
            centerMode: false
        }
    },
    {
        breakpoint: 480,
        settings: {
            slidesToShow: 1,
            centerMode: false
        }
    }]
});


function selectVariant(el) {
    if (el.dataset.available !== '1') return;

    const group = el.closest('.product-variant-group');
    if (!group) return;

    group.querySelectorAll('.s-variant').forEach(option => option.classList.remove('active'));
    el.classList.add('active');
    window.currentVariantCombinationId = null;
    $('.addToCartBtn')
        .attr('data-variant-combination-id', '')
        .prop('disabled', true);
    if (typeof window.updatePdpCartButtonState === 'function') {
        window.updatePdpCartButtonState();
    }
    $('#availableStockLabel').text('Checking option availability...').show();

    const selectedValue = group.querySelector(`#selected-value-${el.dataset.variantGroup}`);
    if (selectedValue) selectedValue.textContent = el.dataset.value;

    const activeOptions = Array.from(document.querySelectorAll('.product-variant-group .s-variant.active'));
    if (activeOptions.length !== window.variantGroupCount) {
        setVariantUnavailable('Select an option in every group.');
        return;
    }

    const selectedVariantIds = activeOptions.map(option => Number(option.dataset.vid));
    const params = {};
    activeOptions.forEach(option => {
        params[option.dataset.type] = option.dataset.value;
    });

    const requestId = (window.variantRequestId || 0) + 1;
    window.variantRequestId = requestId;

    $.ajax({
        url: getVarient,
        type: 'POST',
        data: JSON.stringify({
            product_id: Number(el.dataset.productId),
            variant_value_ids: selectedVariantIds,
            _token: window.csrfToken
        }),
        contentType: 'application/json',
        success: function(response) {
            if (requestId !== window.variantRequestId) return;

            const combination = response.combination;
            const quantity = Number(combination.qty) || 0;
            const maxOrderQuantity = quantity;
            const available = quantity > 0 && maxOrderQuantity >= minSellingUnit;
            const sku = combination.sku
                ? `${document.getElementById('productSku').dataset.baseSku}_${combination.sku}`
                : document.getElementById('productSku').dataset.baseSku;

            window.currentVariantCombinationId = response.variant_combination_id;
            maxQtyLimit = maxOrderQuantity;

            $('#productSku').text(sku);
            $('#productPrice').text(response.selling_price_info.amount);
            $('#pdpStrikedMrp').text(`MRP: ${response.price_info.amount}`);
            $('#pdpStrikedMrp').toggle(Number(response.saving_amount) > 0);
            if (Number(response.saving_amount) > 0) {
                const discountText = combination.discount_type === 'percentage'
                    ? `${response.discount}% OFF`
                    : `Flat ${response.saving_amount_info.amount} OFF`;
                $('.discount_off').text(discountText).show();
            } else {
                $('.discount_off').hide();
            }

            $('.addToCartBtn').each(function() {
                $(this)
                    .attr('data-variant-combination-id', response.variant_combination_id)
                    .attr('data-price', response.price_info.raw_amount)
                    .attr('data-salePrice', response.selling_price_info.raw_amount)
                    .attr('data-discountType', combination.discount_type || '')
                    .attr('data-discount', response.discount || 0)
                    .attr('data-max-selling-unit', maxOrderQuantity)
                    .prop('disabled', !available);
            });
            if (typeof window.updatePdpCartButtonState === 'function') {
                window.updatePdpCartButtonState();
            }

            $('.qty-input').attr('max', maxOrderQuantity);
            $('.qty-input').each(function() {
                const value = Number($(this).val()) || minSellingUnit;
                $(this).val(Math.min(Math.max(value, minSellingUnit), maxOrderQuantity || minSellingUnit));
            });

            if (available) {
                $('#availableStockLabel').hide().text('');
            } else {
                $('#availableStockLabel').text('Out of Stock').show();
            }

            updateVariantUrl(params);
            if (response.images?.length) initCustomSlider(response.images);
        },
        error: function(xhr) {
            if (requestId !== window.variantRequestId) return;
            window.currentVariantCombinationId = null;
            setVariantUnavailable(
                xhr.responseJSON?.error || 'This option combination is unavailable.'
            );
        }
    });
}

function setVariantUnavailable(message) {
    window.currentVariantCombinationId = null;
    $('.addToCartBtn')
        .attr('data-variant-combination-id', '')
        .prop('disabled', true);
    if (typeof window.updatePdpCartButtonState === 'function') {
        window.updatePdpCartButtonState();
    }
    $('#availableStockLabel').text(message).show();
}

function initCustomSlider(images = []) {
    const mainSlider = document.querySelector('.gallery-top .swiper-wrapper');
    const thumbSlider = document.querySelector('.gallery-thumbs .swiper-wrapper');
    if (!images.length || !mainSlider || !thumbSlider) return;

    if (galleryTop) galleryTop.destroy(true, true);
    if (galleryThumbs) galleryThumbs.destroy(true, true);

    mainSlider.innerHTML = '';
    thumbSlider.innerHTML = '';

    images.forEach(image => {
        const slide = document.createElement('div');
        slide.className = 'swiper-slide';
        if (image.graphic_type === 'image') {
            const link = document.createElement('a');
            link.href = image.graphic;
            const img = document.createElement('img');
            img.src = image.graphic;
            img.alt = 'Product image';
            img.className = 'default-image';
            link.appendChild(img);
            slide.appendChild(link);

            const thumb = document.createElement('div');
            thumb.className = 'swiper-slide';
            const thumbImage = document.createElement('img');
            thumbImage.src = image.graphic;
            thumbImage.alt = 'Product thumbnail';
            thumb.appendChild(thumbImage);
            thumbSlider.appendChild(thumb);
        } else {
            const video = document.createElement('video');
            video.controls = true;
            const source = document.createElement('source');
            source.src = image.graphic;
            source.type = 'video/mp4';
            video.appendChild(source);
            slide.appendChild(video);
        }
        mainSlider.appendChild(slide);
    });

    galleryThumbs = new Swiper('.gallery-thumbs', {
        slidesPerView: 4,
        freeMode: true,
        watchSlidesVisibility: true,
        watchSlidesProgress: true
    });
    galleryTop = new Swiper('.gallery-top', {
        spaceBetween: 10,
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev'
        },
        thumbs: { swiper: galleryThumbs }
    });
}


function updateVariantUrl(params) {
    const url = new URL(window.location);
    // Clear existing query params
    url.search = "";

    // Add dynamic params
    Object.keys(params).forEach(key => {
        url.searchParams.set(key, params[key]);
    });

    // Update URL without reloading page
    history.replaceState({}, "", url);
}

$(function() {
    let initialMaximum = Number($('.qty-input').first().attr('max')) || 0;
    $('.qty-input')
        .attr('min', minSellingUnit)
        .attr('max', initialMaximum)
        .val(minSellingUnit);
    $('.addToCartBtn').attr('data-max-selling-unit', initialMaximum);
    maxQtyLimit = initialMaximum;

    const defaultOption = document.querySelector('.product-variant-group .s-variant.active');
    if (defaultOption && window.currentVariantCombinationId) {
        selectVariant(defaultOption);
    }
});