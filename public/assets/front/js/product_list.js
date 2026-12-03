document.getElementById("sort_filter").onclick = function () {
    document.getElementById("sort_filter_main").classList.add("active");
};

document.getElementById("close_btn_sort").onclick = function () {
    document.getElementById("sort_filter_main").classList.remove("active");
};

document.getElementById("filters_filter").onclick = function () {
    document.getElementById("filters_filter_main").classList.add("active");
};

document.getElementById("close_btn_filter").onclick = function () {
    document.getElementById("filters_filter_main").classList.remove("active");
};

$(document).ready(function () {
    /** FOR CHECK ATTRIBUTES OR VERIANTS */
    $(document).on('change', 'input[type="checkbox"]', fetchFilteredProducts);

    /** FOR SORTING */
    $('.sortProduct').on('click', function () {
        $('.sortProduct').removeClass('selected');
        $(this).addClass('selected');
        let sortBy = $(this).data('sort');

        $('.sort_filter_main_inner .active').removeClass('active');
        $('.'+sortBy).addClass('active');

        $('#sortBy').val(sortBy);
        fetchFilteredProducts();
    });

    $('.price-input').on('change', function () {
        fetchFilteredProducts();
    });

});

function fetchFilteredProducts() {
    let form = $('#productFilterForm1');
    let formData = form.serialize();
    formData += '&q=' + encodeURIComponent($('#topCommnSearch').val());

    // Send AJAX request
    $.ajax({
        url: productListUrl,
        type: 'GET',
        data: formData,
        beforeSend: function () {
            // Optional: Show loader
        },
        success: function (response) {
            $('#product-list').html(response.products);
            $('html, body').animate({
                scrollTop: $("#product-list").offset().top
            }, 500);
        },
        error: function (e) {
            console.log(e);
        }
    });
}


$(document).ready(function () {
    var priceSlider = document.getElementById('price-slider');

    noUiSlider.create(priceSlider, {
        start: [productMinPrice, productMaxPrice],
        connect: true,
        range: {
            'min': productMinPrice,
            'max': productMaxPrice
        },
        // tooltips: [true, true],
        tooltips: false,
        format: {
            to: function (value) {
                return Math.round(value);
            },
            from: function (value) {
                return Number(value);
            }
        }
    });

    priceSlider.noUiSlider.on('change', function (values, handle) {
        $('#min-price').val(values[0]);
        $('#max-price').val(values[1]);
        $('.min-val').text(values[0]);
        $('.max-val').text(values[1]);
        fetchFilteredProducts();
    });
});