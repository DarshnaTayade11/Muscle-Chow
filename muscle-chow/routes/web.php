<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\ProductController;
use \App\Http\Controllers\Admin\BlogControllers;
use \App\Http\Controllers\Admin\ContactController;
use App\Models\Category;
use App\Models\Subcategory;
use App\Http\Controllers\CartController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\BuyNowController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Admin\ColorController;

use App\Mail\TestMail;
use Illuminate\Support\Facades\Mail;

use \App\Http\Controllers\Admin\OrderController;
// ------------------------------
// Customer Routes (Frontend)
// ------------------------------




Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about-us', [HomeController::class, 'aboutus'])->name('about-us');
Route::get('/contact-us', [HomeController::class, 'contactus'])->name('contact-us');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::get('/how-it-work', [HomeController::class, 'howitwork'])->name('how-it-work');
Route::get('/build-meal', [HomeController::class, 'buildmeal'])->name('build-meal');
Route::get('/customize-meal-details', [HomeController::class, 'customizemeal'])->name('customize-meal-details');
Route::get('/instore-pick-up', [HomeController::class, 'edenterrace'])->name('instore-pick-up');
Route::get('/empty', [HomeController::class, 'empty'])->name('empty');
Route::get('/menu-detail', [HomeController::class, 'menu'])->name('menu-detail');
Route::get('/our-menu', [HomeController::class, 'ourmenu'])->name('our-menu');
Route::get('/cart', [HomeController::class, 'addcart'])->name('cart');
// Route::get('/wishlist', [HomeController::class, 'wishlist'])->name('wishlist');
Route::get('/weekly-meal-plan', [HomeController::class, 'weeklyMealPlan'])->name('weeklymealplan');
// Route::get('/weekly-meal-plan', [HomeController::class, 'weekly-meal-plan'])->name('weeklymealplan');

Route::get('/protein-size', [HomeController::class, 'proteinsize'])->name('protein-size');
 Route::get('/detail-page', [HomeController::class, 'detailpage'])->name('detail-page');
Route::get('/veg', [HomeController::class, 'veg'])->name('veg');
 Route::get('/veg-detail', [HomeController::class, 'vegdetail'])->name('veg-detail');
  Route::get('/fruit-and-veggie-boxes', [HomeController::class, 'fruit'])->name('fruit');
 Route::get('/fruit-and-veggie-boxes-detail', [HomeController::class, 'fruitdetail'])->name('fruit-detail');
  Route::get('/non-veg-protien', [HomeController::class, 'nonvegprotien'])->name('non-veg-protien');
   Route::get('/non-veg-protien-details', [HomeController::class, 'nonvegprotiendetails'])->name('non-veg-protien-details');
   Route::get('/sign-up', [HomeController::class, 'signup'])->name('sign-up');

   Route::get('/select-12-meal-plan', [HomeController::class, 'select12mealplan'])->name('select-12-meal-plan');
   Route::get('/review-12-meal-plan', [HomeController::class, 'review12mealplan'])->name('review-12-meal-plan');
   Route::get('/edit-12-meal-plan', [HomeController::class, 'edit12mealplan'])->name('edit-12-meal-plan');
   Route::get('/payment', [HomeController::class, 'payment'])->name('payment');
Route::get('/veg-and-carb-packs', [HomeController::class, 'vegandcarbpacks'])->name('veg-and-carb-packs');
   Route::get('/veg-and-carb-packs-detail', [HomeController::class, 'vegandcarbpacksdetail'])->name('veg-and-carb-packs-detail');
Route::get('/protein-packs', [HomeController::class, 'proteinpacks'])->name('protein-packs');
Route::get('/protein-packs-detail', [HomeController::class, 'proteinpacksdetail'])->name('protein-packs-detail');

// =======================dashboard pages===================

// Route::get('/login', [HomeController::class,'login'])->name('login');
Route::get('/dashboard', [HomeController::class,'dashboard'])->name('dashboard');
Route::get('/account-details', [HomeController::class, 'accountdetails'])->name('account-details');
Route::get('/addresses', [HomeController::class, 'addresses'])->name('addresses');
Route::get('/order', [HomeController::class, 'order'])->name('order');
Route::get('/order-detail', [HomeController::class, 'orderdetail'])->name('order-detail');
Route::get('/create-account', [HomeController::class, 'createaccount'])->name('create-account');
Route::get('/downloads', [HomeController::class, 'downloads'])->name('downloads');
Route::get('/subscription', [HomeController::class, 'subscription'])->name('subscription');
Route::get('/product-detail', [HomeController::class, 'productdetail'])->name('product-detail');
Route::get('/terms-conditions', [HomeController::class, 'termsconditions'])->name('terms-conditions');
Route::get('/return-refund', [HomeController::class, 'returnrefund'])->name('returnrefund');
Route::get('/privacy-policy', [HomeController::class, 'privacypolicy'])->name('privacy-policy');
Route::get('/sign-in', [HomeController::class, 'signin'])->name('signin');
Route::get('/checkout', [HomeController::class, 'checkout'])->name('checkout');




// old route code


// Route::get('/test-email', function () {
//     try {
//         Mail::raw('This is a test email via Workdesk SMTP', function ($message) {
//             $message->to('shital.chauhan@sirsonite.com')
//                 ->subject('Test Email')
//                 ->from(config('mail.from.address'), config('mail.from.name'));
//         });
//         return 'Email sent successfully via Workdesk SMTP!';
//     } catch (\Exception $e) {
//         return 'Mail failed: ' . $e->getMessage();
//     }
// });

// Route::post('/customer/password/email', [CustomerAuthController::class, 'sendPassword'])->name('customer.password.email');
// Route::get('/', [HomeController::class, 'index'])->name('home');
// Route::get('/our-story', [HomeController::class, 'ourstory'])->name('our-story');
// Route::get('/blog', [HomeController::class, 'blog'])->name('blog');
// Route::get('/blog-details/{slug}', [HomeController::class, 'blogDetails'])->name('blog-details');
// Route::get('/thankyou/{order_id}', [HomeController::class, 'thankyou'])->name('thankyou');

// Route::get('/hotel-linen', [HomeController::class, 'hotellinen'])->name('hotellinen');
// Route::get('/terms-and-condition', [HomeController::class, 'termscondition'])->name('termscondition');
// Route::get('/privacy-policy', [HomeController::class, 'privacypolicy'])->name('privacypolicy');
// Route::get('/return-policy', [HomeController::class, 'return'])->name('return');
// Route::get('/exchange-policy', [HomeController::class, 'exchange'])->name('exchange');
// Route::get('/shipping-policy', [HomeController::class, 'shippingpolicy'])->name('shippingpolicy');
// Route::get('/faqs', [HomeController::class, 'faq'])->name('faq');

// Route::get('/orders/{order_number}', [OrderController::class, 'showfront'])
//     ->name('orders.show');



// Route::get('/contact-us', [HomeController::class, 'contact'])->name('contact-us');
// Route::post('/AddContactUs', [ContactController::class, 'addContactDataFront']);
// // Route::get('/products/{category:slug}', [ProductController::class, 'showCategory'])->name('category.show');
// // Route::get('/products/{category:slug}/{subcategory:slug}', [ProductController::class, 'showSubcategory']);
// // Route::get('/products/filter', [ProductController::class, 'filter'])->name('products.filter');

// Route::get('/gifting', [HomeController::class, 'gifting'])->name('gifting');
// Route::get('/my-cart', [CartController::class, 'viewcart'])->name('viewcart');
// Route::get('/subcategory/threadcounts', [ProductController::class, 'getThreadCounts'])
//     ->name('subcategory.threadcounts');

// Route::get('/collections/{id}/thread-counts', [ProductController::class, 'getThreadCounts']);

// Route::get('/category/subcategories', [ProductController::class, 'getSubcategories1'])
//     ->name('category.subcategories');

// Route::get('/products/{category:slug}/{subcategory:slug?}', [ProductController::class, 'showCategory'])->name('category.show');
// Route::get('/products', [ProductController::class, 'showAll'])
//     ->name('products.all');
// Route::get('/product-details/{slug}', [ProductController::class, 'show'])->name('product-detail.show');
// Route::post('/add-to-cart', [CartController::class, 'store'])->name('cart.add');
// Route::get('/cart/count', [CartController::class, 'cartItemCount'])->name('cart.count');
// Route::get('/cart/data', [CartController::class, 'cartData'])->name('cart.data');
// Route::post('/cart/update-quantity', [CartController::class, 'updateQuantity'])->name('cart.update.quantity');
// Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
// Route::get('/buy-now/{sku}/{size}/{qty}', [BuyNowController::class, 'checkout'])->name('buy.now');
// Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');

// Route::get('/search-products', [ProductController::class, 'search'])->name('products.search');
// Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])->name('reviews.store');


// Route::post('/Gifting-Bulk-Enquiry', [ContactController::class, 'enquirygift'])->name('enquirygift');
// Route::post('/Bulk-Enquiry', [ContactController::class, 'hotelenquiry'])->name('hotelenquiry');
// Route::get('/get-coupons', [CouponController::class, 'getCoupons'])->name('get-coupons');
// Route::post('/apply-coupon', [CouponController::class, 'applyCoupon'])->name('apply-coupon');
// Route::post('/checkout/login', [CartController::class, 'loginFromCheckout'])->name('customer.login.checkout');
// // Route::get('/test-cart-cookie', function () {
// //     $token = Str::random(32);

// //     // Set the cookie for 30 days, on root path, secure & httpOnly
// //     Cookie::queue(cookie('cart_token', $token, 60 * 24 * 30, '/', null, true, true));

// //     Log::info('Queued test cookie', ['cart_token' => $token]);

// //     return response("Test cookie has been queued. Token: $token");
// // });
// // Route::get('/get-price-by-size', [ProductController::class, 'getPriceBySize']);


// Route::post('/wishlist/toggle', [WishlistController::class, 'toggleWishlist'])->name('wishlist.toggle');
// Route::get('/wishlist', [WishlistController::class, 'viewWishlist'])->name('wishlist.view');
// Route::get('/wishlist-count', [WishlistController::class, 'wishlistCount'])->name('wishlist.count');
// // Route::post('/Check-delivery', [DeliveryController::class, 'checkPincode'])->name('checkpincode');


// Route::post('/check-delivery', [DeliveryController::class, 'checkPincode'])->name('checkpincode');



// // Route::post('/pay', [PaymentController::class, 'checkout'])->name('pay.now');
// // Route::any('/payment/callback', [PaymentController::class, 'callback']);

// Route::post('/checkout', [PaymentController::class, 'checkout'])->name('checkout');
// Route::any('/payment/callback', [PaymentController::class, 'callback'])->name('payment.callback');



// Route::prefix('customer')->group(function () {
//     // Auth routes
//     Route::get('/login', [CustomerAuthController::class, 'showLoginForm'])->name('customer.login.form');
//     Route::post('/login', [CustomerAuthController::class, 'login'])->name('customer.login');
//     Route::get('/register', [CustomerAuthController::class, 'showRegisterForm'])->name('customer.register');
//     Route::post('/register', [CustomerAuthController::class, 'register'])->name('customer.register');
//     Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('customer.logout');

//     // Protected routes
//     Route::middleware('auth:customer')->group(function () {
//         Route::get('/dashboard', [CustomerAuthController::class, 'dashboard'])->name('customer.dashboard');
//         Route::get('/profile', fn() => view('customer.profile'))->name('customer.profile');
//         Route::get('/profile', fn() => view('customer.profile'))->name('customer.profile');
//         Route::put('/update-profile', [CustomerAuthController::class, 'updateProfile'])->name('customer.updateProfile');

//         Route::post('/address/shipping', [CustomerAuthController::class, 'updateShipping'])->name('address.shipping.update');
//         Route::post('/address/billing', [CustomerAuthController::class, 'updateBilling'])->name('address.billing.update');
//         Route::get('/my-account/orders/{order}', [CustomerAuthController::class, 'orderDetail'])->name('account.orders.show');
//     });
// });

// // Route::get('/customer/welcome', function () {
// //     return 'Welcome, you are logged in as a Customer!';
// /// })->middleware('auth:customer')->name('customer.dashboard');

// // ------------------------------
// // Admin Routes (Backend)
// // ------------------------------
// Route::get('/test-mail', function () {
//     try {
//         Mail::raw('This is a test email from Laravel 12', function ($message) {
//             $message->to('shital.chauhan@sirsonite.com')
//                 ->subject('Laravel SMTP Test');
//         });
//         return '✅ Test mail sent!';
//     } catch (\Exception $e) {
//         return '❌ Failed: ' . $e->getMessage();
//     }
// });



// Route::prefix('admin')->group(function () {

//     // Auth
//     Route::get('/', [AdminAuthController::class, 'showLoginForm'])->name('admin.login.form');
//     Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login');
//     Route::get('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
//     // routes/web.php



//     // This alias makes Laravel happy when it looks for 'login' route
//     Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('login');


//     // Protected Routes
//     Route::middleware('auth:admin')->group(function () {
//         Route::get('/dashboard', fn() => view('admin.dashboard'))->name('admin.dashboard');
//         Route::get('/users', fn() => 'Admin Users List')->name('admin.users');
//         Route::get('/get-subcategories/{categoryId}', [App\Http\Controllers\Admin\ProductController::class, 'getSubcategories']);


//         Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);
//         Route::get('/get-subcategories/{id}', [ProductController::class, 'getSubCategories']);
//         Route::resource('coupons', App\Http\Controllers\Admin\CouponController::class);


//         Route::get('banners', [\App\Http\Controllers\Admin\BannerController::class, 'view'])->name('admin.banner');
//         Route::post('/updatebanner/{bannerId}', [\App\Http\Controllers\Admin\BannerController::class, 'updateBanner']);
//         Route::get('edit-banner/{bannerId}', [\App\Http\Controllers\Admin\BannerController::class, 'edit'])->name('edit.banner');

//         Route::get('bellowbanners', [\App\Http\Controllers\Admin\BannerController::class, 'Bellow'])->name('admin.bellowbanner');
//         Route::post('/updatebellowbanner/{bannerId}', [\App\Http\Controllers\Admin\BannerController::class, 'update']);
//         Route::get('edit-bellowbanner/{bannerId}', [\App\Http\Controllers\Admin\BannerController::class, 'editBellow'])->name('edit.bellowbanner');

//         Route::get('shopbycat', [\App\Http\Controllers\Admin\BannerController::class, 'shopbycat'])->name('admin.shopbycat');
//         Route::post('/updateshopbycat/{bannerId}', [\App\Http\Controllers\Admin\BannerController::class, 'updateshopbycat']);
//         Route::get('edit-shopbycat/{bannerId}', [\App\Http\Controllers\Admin\BannerController::class, 'editshopbycat'])->name('edit.shopbycat');

//         Route::get('/ViewAddBlog', [BlogControllers::class, 'ViewAddBlog']);
//         Route::delete('/deleteBlog/{id}', [BlogControllers::class, 'deleteBlog']);
//         Route::post('/AddBlog', [BlogControllers::class, 'addBlog']);
//         Route::get('/updateBlog/{id}', [BlogControllers::class, 'updateBlog']);
//         Route::put('/updateBlogFunction/{id}', [BlogControllers::class, 'updatedBlog']);

//         Route::get('/contact', [ContactController::class, 'view']);
//         Route::delete('/deletecontact/{id}', [ContactController::class, 'delete']);

//         Route::get('/orders', [OrderController::class, 'index'])->name('admin.orders.index');
//         Route::get('/orders/{id}', [OrderController::class, 'show'])->name('admin.orders.show');

//         Route::get('/customers', [OrderController::class, 'customers'])->name('admin.customers');
//         Route::get('/payments', [OrderController::class, 'payments'])->name('admin.payments');


//         Route::get('/colors', [ColorController::class, 'index']);
//         Route::post('/colors', [ColorController::class, 'store']);
//         Route::post('/color', [ColorController::class, 'store1']);
//         Route::get('/colors/create', [ColorController::class, 'create']);
//         Route::get('/colors/{id}', [ColorController::class, 'show']);
//         Route::get('/colors/{id}/edit', [ColorController::class, 'edit']);

//         // update (form submit)
//         Route::put('/colors/{id}', [ColorController::class, 'update']);
//         Route::patch('/colors{id}/toggle', [ColorController::class, 'toggleStatus']);
//     });
// });


// end old route code