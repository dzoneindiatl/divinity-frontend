@forelse($results as $product)
    <div class="col-md-3">
        <div class="collection_main_box">
            <div class="collec_img_top">
                <a href="{{ env('WEBSITE_URL') .'product/'. productSlug($product->name) . '.html/' . productSlug($product->sku) }}">
                    <img src="image/collection1.jpg" alt="img"></a>
                <button class="btn_heart"><img src="" alt="img"></button>
                <div class="collection_best_seller"><a href="javascript:void(0);">Best Seller</a></div>
            </div>
            <div class="collec_txt_bottom">
                <div class="collec_img_top">
                    <a href="product-detail.html"><img class="img_coll" src="image/collection1.jpg" alt="img"></a>
                    <button class="btn_heart"><img src="" alt="img"></button>
                </div>
                <div class="collec_action">
                    <button class="btn_add_to_cart">Add To Cart</button>
                    <button class="btn_share_icon"><img src="" alt="img"></button>
                </div>
                <span class="price_inner_txt">
                    <span class="price_sale_val">₹11,662</span>
                    <span class="price_regular"></span>
                </span>
                <h5>Ribbon Kiss Crystal White Earrings</h5>
            </div>
        </div>
    </div>
@empty
    <div class="col-12 text-center py-5">
        <i class="fa-solid fa-box-open" style="font-size: 48px; color: #ccc;"></i>
        <p class="mt-3 fs-5">No products found</p>
    </div>
@endforelse
        