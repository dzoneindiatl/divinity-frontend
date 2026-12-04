<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Auth;


Route::get('/', [HomeController::class, 'index'])->name('home.index');
Route::get('/newly-launch-products', [HomeController::class, 'newlyLaunchProducts']);
Route::get('/pricerange/{pricerange}', [HomeController::class, 'priceRange'])->name('home.pricerange');

Route::get('/faq', [HomeController::class, 'dynamicfaqPages'])->name('home.faq');
Route::get('/about_us', [HomeController::class, 'aboutUs'])->name('home.about');
Route::get('/blog', [HomeController::class, 'blog'])->name('bloges.index');
Route::get('/blog/{slug}', [HomeController::class, 'blogDetails'])->name('blog.detail');
Route::get('/page/{slug}', [HomeController::class, 'dynamicPages'])->name('page.details');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/save-contact', [HomeController::class, 'saveContact'])->name('save.contact');
Route::post('/newsletter/subscribe', [HomeController::class, 'newsletterSubscribe'])->name('newsletter.subscribe');
Route::post('variant-combination/prices', [HomeController::class, 'variantCombinationPrices'])->name('variant.combination.prices');
Route::get('/category/{parent}/{child?}/{subchild?}', [HomeController::class, 'productListing'])->name('category.show');
Route::get('/get-states/{countryId}', [HomeController::class, 'getStates']);
Route::get('/get-cities/{stateId}', [HomeController::class, 'getCities']);
Route::get('/all_categories', [HomeController::class, 'getCategories'])->name('home.categories');

Route::match(['get', 'post'], '/add-to-cart', [CartController::class, 'addToCart'])->name('user.addToCart');
Route::match(['get', 'post'], '/remove-from-cart', [CartController::class, 'removeFromCart'])->name('user.removeFromCart');
Route::post('/apply-coupons', [CartController::class, 'applyCoupon'])->name('apply.coupon');
Route::match(['get', 'post'], '/get-cart-items', [CartController::class, 'getCartItems'])->name('user.get-cart-items');
Route::get('/product-search', [HomeController::class, 'productSearch'])->name('product.search');

Route::get('/get-product-details', [CartController::class, 'getProductDetails'])->name('product-detail');
Route::get('/get-cart-products',[CartController::class,'getCartProducts']);

Route::get('/dashboard', function () {
    // return view('dashboard');
    return view('profile.edit', [
        'user' => Auth::user(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/view-cart', [CartController::class, 'viewCart'])->name('product.viewBag');

Route::get('/order-success/{order_id}', [OrderController::class, 'orderSuccess'])->name('order.success');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/front/place-order', [CheckoutController::class, 'placeOrder']);
Route::any('/front/checkout-callback', [CheckoutController::class, 'checkout_callback'])->name('product.checkout.callback');
Route::get('/front/payment-success', [CheckoutController::class, 'paymentSuccess'])->name('checkout.payment-success');
Route::get('/front/payment-cancel', [CheckoutController::class, 'paymentCancel'])->name('checkout.payment-cancel');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/addresses', [DashboardController::class, 'addresses'])->name('user.addresses');
    #Route::post('/addresses/add-address', [DashboardController::class, 'addAddress'])->name('user.addAddress');
    #Route::post('/addresses/edit-address/{addressId}', [DashboardController::class, 'editAddress'])->name('user.editAddress');
    #Route::get('/addresses/make-primary-address/{addressId}', [DashboardController::class, 'makeAddressPrimary'])->name('user.makeAddressPrimary');
    #Route::get('/addresses/delete-address/{addressId}', [DashboardController::class, 'deleteAddress'])->name('user.deleteAddress');
    Route::post('/set-primary-address', [App\Http\Controllers\DashboardController::class, 'setPrimaryAddress'])->name('user.setPrimaryAddress');
    Route::get('/get-user-address/{addressId}', [App\Http\Controllers\CheckoutController::class, 'getUserAddress'])->name('user.get_user_address');
    Route::post('/update-address', [App\Http\Controllers\CheckoutController::class, 'updateAddress'])->name('user.update_user_address');

    Route::post('/wishlist/add-remove', [DashboardController::class, 'addRemoveWishlist'])->name('addwish');
    Route::get('/wishlist', [DashboardController::class, 'wishlist'])->name('user.wishlist');
    Route::get('/orders', [DashboardController::class, 'orders'])->name('user.orders');
    Route::get('/wallethistory', [DashboardController::class, 'wallethistory'])->name('user.wallethistory');
    Route::get('/referalhistory', [DashboardController::class, 'referalhistory'])->name('user.referalhistory');
    Route::get('/orders', [DashboardController::class, 'orders'])->name('user.orders');
    Route::get('/get-pincode', [CheckoutController::class, 'getPinCodeInfo'])->name('user.get_pincode_info');
    Route::any('/save-user-address', [CheckoutController::class, 'saveAddress'])->name('user.save_address');
    
    Route::post('/save-shipping-address', [CheckoutController::class,'saveShipping']);
    Route::post('/save-billing-address', [CheckoutController::class,'saveBilling']);
    Route::get('/paypal-failed', [App\Http\Controllers\Front\PaymentController::class, 'paypalFailed'])->name('user.paypalFailed');
    Route::get('/paypal-success', [App\Http\Controllers\Front\PaymentController::class, 'paypalSuccess'])->name('user.paypalSuccess');
});

Route::post('/paypal/webhook', [App\Http\Controllers\Front\PaymentController::class, 'webhook'])->name('paypal.webhook');
Route::get('{product}/{title}/{sku}', [HomeController::class, 'productDetail'])->name('product-detail');

require __DIR__.'/auth.php';
