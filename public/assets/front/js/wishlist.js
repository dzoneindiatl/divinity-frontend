$(document).ready(function () {
    $(document).on('click', '.btn_heart, .del-wishlist', function (e) {
        var btnObject   = $(this);  
        var productId = btnObject.data('product-id');
        var dataProdClass = 'data-product-'+ productId;

        if (!isLoggedIn) {
            window.location.href = loginUrl;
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
                $('.' + dataProdClass).addClass('active');
            } else if (data.status === 'removed') {
                $('.' + dataProdClass).removeClass('active');
                
                btnObject.closest('.wishlist_inner_txt_box').fadeOut(300, function () {
                    $(this).remove();
                });
            }

            $(".wishlist-count").html(data.count);
            showToastr(data.status, data.message);
        })
        .catch(error => {
            //window.location.href = loginUrl;
            console.error(error);
        });

    });
})

if (isLoggedIn) {
    wishlistItemCount();
}

function wishlistItemCount() {
    $.ajax({
        url: wishlistUrl,
        type: 'get',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
        },
        success: function (response) {
            localStorage.setItem('wishlistCount', response.data);
            $(".wishlist-count").html(response.data);
            //$(".wishlist-count-badge").html(response.data);
        },
        error: function (xhr) {
            console.error(xhr);
        }
    });
}