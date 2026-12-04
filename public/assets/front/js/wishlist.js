$(document).ready(function () {
    $(document)
        .off('click.wishlist', '.btn_heart, .del-wishlist')
        .on('click.wishlist', '.btn_heart, .del-wishlist', async function (event) {
            event.preventDefault();

            const button = $(this);
            const productId = Number(button.data('product-id'));
            if (!Number.isInteger(productId) || productId <= 0) {
                toastr.error('Unable to update wishlist for this product.');
                return;
            }

            if (!isLoggedIn) {
                const loginPage = new URL(loginUrl, window.location.origin);
                loginPage.searchParams.set('previousUrl', window.location.href);
                window.location.assign(loginPage.toString());
                return;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (!csrfToken) {
                toastr.error('Unable to verify your session. Refresh the page and try again.');
                return;
            }

            try {
                const response = await fetch(addToWish, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ product_id: productId })
                });

                if (!response.ok) {
                    throw new Error(`Wishlist request failed with status ${response.status}.`);
                }

                const data = await response.json();
                if (data.status !== 'added' && data.status !== 'removed') {
                    throw new Error(data.message || 'The wishlist could not be updated.');
                }

                const productButtons = $('.data-product-' + productId);
                if (data.status === 'added') {
                    productButtons.addClass('active').attr('aria-pressed', 'true');
                } else {
                    productButtons.removeClass('active').attr('aria-pressed', 'false');
                    button.closest('.wishlist_inner_txt_box').fadeOut(300, function () {
                        $(this).remove();
                    });
                }

                $('.wishlist-count').text(data.count);
                showToastr(data.status, data.message);
            } catch (error) {
                console.error(error);
                toastr.error('Could not update your wishlist. Please try again.');
            }
        });
});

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