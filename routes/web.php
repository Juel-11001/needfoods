<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/



Auth::routes([
  'register' => false, // Registration Routes...
  //'reset' => false, // Password Reset Routes...
  'verify' => false, // Email Verification Routes...
]);

//Route::get('/home', 'HomeController@index')->name('home');
Route::get('hi',function(){
    // dd(auth()->getDefaultDriver()); // Check default guard
    dd(auth()->guard('customer')); // Check if customer is authenticated

});



Route::get('/', 'FrontProductsController@index')->name('/');
Route::get('/hotdeals', 'FrontProductsController@hotdeals');
Route::get('/latest', 'FrontProductsController@latest');
Route::get('/all_products', 'FrontProductsController@all_products');
Route::get('/trending', 'FrontProductsController@trending');
Route::get('/flsahsale', 'FrontProductsController@flashSale');
Route::get('/categories', 'FrontProductsController@all_categories')->name('all_categories');
Route::get('/product/{id}/{slug}', 'FrontProductsController@single');

Route::post('/product/variant_price', 'FrontProductsController@varaint_price');

///product review submit
Route::post('product_review', 'CustomerReviewController@product_review_comment_save')->name('product_review');

Route::get('/search/{words}', 'FrontProductsController@productsearch');

Route::get('/category/{name}/{id}', 'FrontProductsController@itemsbyctg');

## cart routes
Route::post('/cart/additem', 'AllOrdersController@additem');
Route::get('/cart', 'AllOrdersController@cart')->name('cart');
Route::post('/cart/update', 'AllOrdersController@cartupdate');
Route::post('/cart/remove', 'AllOrdersController@cartremove');

Route::post('/order/submit', 'AllOrdersController@ordersubmit');
Route::get('/order/confirm/{id}', 'AllOrdersController@orderconfirm')->name('confirm');

Route::get('/order/track/{order_no}', 'AllOrdersController@orderdetails');
Route::post('/order/track', 'AllOrdersController@ordertrack');

Route::get('/page/{slug}', 'FrontPagesController@index');
//Route::get('/send/mail', 'AllOrdersController@sendmail');

//Area
Route::POST('/area/district', 'AreaController@district')->name('area.district');
Route::post('/district-by-division', 'AreaController@getDistrictsByDivision');
Route::post('/thana-by-district', 'AreaController@getThanaByDistrict');

Route::get('/admin/login', 'AdminLoginController@adminlogin')->name('admin.login');
// admin Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/admin', 'BackHomeController@index')->name('admin');
    Route::get('/home', 'BackHomeController@index');

    Route::get('/admin/categories', 'BackCategoriesController@index');
    Route::post('/admin/category/save', 'BackCategoriesController@store');
    Route::post('/admin/category/savesub', 'BackCategoriesController@addsub');
    Route::get('/admin/category/delete/{id}', 'BackCategoriesController@destroy')->name('category.delete');
    Route::get('/admin/category/remove_image/{id}', 'BackCategoriesController@remove_image')->name('category.image.remove');
    Route::get('/admin/category/remove_icon/{id}', 'BackCategoriesController@remove_icon')->name('category.icon.remove');

    Route::put('/admin/category/edit', 'BackCategoriesController@update');
    Route::put('/admin/category/editsub', 'BackCategoriesController@updatesub');

    Route::get('/admin/variations', 'VariationController@index');
    Route::post('/admin/variation/save', 'VariationController@store');
    Route::post('/admin/variation/save_option', 'VariationController@save_option');
    Route::put('/admin/variation/editsub', 'VariationController@update_option');

    Route::get('/admin/home_setup', 'HomePageSectionController@index');
    Route::post('/admin/home_setup/save', 'HomePageSectionController@store');

    Route::get('/admin/product/add', 'BackProductsController@create');
    Route::get('/admin/product/edit/{id}', 'BackProductsController@edit');
    Route::put('/admin/product/update/{id}', 'BackProductsController@update');
    Route::delete('/admin/product/delete/{id}', 'BackProductsController@destroy');
    Route::post('/admin/product/save', 'BackProductsController@store');
    Route::get('/admin/products', 'BackProductsController@index');

    Route::get('/admin/orders', 'BackOrdersController@index');

    Route::get('/admin/orders/filter/pending', 'BackOrdersController@pendingorders');
    Route::get('/admin/orders/filter/processing', 'BackOrdersController@processingorders');
    Route::get('/admin/orders/filter/hold', 'BackOrdersController@holdingorders');
    Route::get('/admin/orders/filter/delivered', 'BackOrdersController@deliveredorders');
    Route::get('/admin/orders/filter/complete', 'BackOrdersController@completeorders');
    Route::get('/admin/orders/filter/shipping', 'BackOrdersController@shippingorders');
    Route::get('/admin/orders/filter/cancel', 'BackOrdersController@canceledorders');

    //Route::get('/admin/orders/filter/{status}', 'BackOrdersController@filterOrder');
    Route::get('/admin/orders/{id}', 'BackOrdersController@show');
    Route::get('/admin/orders/print/{id}', 'BackOrdersController@order_print');
    Route::post('/admin/orders/{id}', 'BackOrdersController@orderaccept');
    Route::post('/admin/orders/payment/{id}', 'BackOrdersController@updatePaymentstatus');
    Route::put('/admin/orders/delivered/{id}', 'BackOrdersController@orderdelivered');
    Route::put('/admin/orders/canceled/{id}', 'BackOrdersController@ordercanceled');
    Route::put('/admin/orders/delete/{id}', 'BackOrdersController@orderdelete');
    Route::post('/admin/orders/customerinfo/{order_id}', 'BackOrdersController@updateCustomer');
    Route::post('/admin/orders/discount/{id}', 'BackOrdersController@updateDiscount');
    Route::post('/admin/orders/notes/{id}', 'BackOrdersController@updateNotes');


    Route::get('/admin/sliders', 'BackSlidersController@index');
    Route::post('/admin/slider/save', 'BackSlidersController@store');
    Route::delete('/admin/slider/delete', 'BackSlidersController@destroy');

    Route::get('/admin/pages/{slug}', 'BackPagesController@edit');
    Route::get('/admin/create/page', 'BackPagesController@create')->name('page.create');
    Route::post('/admin/store/page', 'BackPagesController@store')->name('page.store');
    Route::put('/admin/pages/{id}', 'BackPagesController@update');


    Route::get('/admin/notice', 'BackBasicsController@notice_edit');
    Route::put('/admin/notice', 'BackBasicsController@notice_save');

    Route::get('/admin/info/update', 'BackBasicsController@edit');
    Route::put('/admin/info/update', 'BackBasicsController@update');

    Route::get('/admin/delivery/update', 'BackBasicsController@delivery_edit');
    Route::put('/admin/delivery/update', 'BackBasicsController@delivery_update');

    Route::get('/admin/code/update', 'BackBasicsController@code_edit');
    Route::put('/admin/code/update', 'BackBasicsController@code_update');
    
    
     Route::get('/admin/cutomer_reviews', 'CustomerReviewController@index')->name('reviews');
     
     Route::post('/admin/cutomer_reviews/store', 'CustomerReviewController@customer_review_save');
     Route::get('/admin/cutomer_reviews/create', 'CustomerReviewController@customer_review_create');
     
     Route::get('/admin/cutomer_reviews/delete/{id}', 'CustomerReviewController@customer_review_destroy');
     
     
     
     Route::get('/admin/product_reviews', 'CustomerReviewController@product_reviews_list')->name('reviews.products');
     Route::get('/admin/product_reviews/delete/{id}', 'CustomerReviewController@product_review_destroy');
     
     Route::get('/admin/youtube_videos', 'YoutubeVideoController@index')->name('videos');
     
     Route::post('/admin/youtube_videos/store', 'YoutubeVideoController@video_save');
     Route::get('/admin/youtube_videos/create', 'YoutubeVideoController@video_create');
     
     Route::get('/admin/youtube_videos/delete/{id}', 'YoutubeVideoController@video_destroy');
    

    Route::get('/admin/changepass', 'BackChangePassController@index');
    Route::put('/admin/changepass', 'BackChangePassController@update');

    Route::get('/admin/mail/settings', 'BackBasicsController@mail_edit');
    Route::put('/admin/mail/update', 'BackBasicsController@mail_update');


    //Ajax request
    Route::post('/admin/ajax/change_product_sts', 'AjaxController@change_product_sts');


    //  Test controller
    Route::get('/admin/test', 'TestController@test');
});


use App\Http\Controllers\CheckoutURLController;

// User
Route::get('/bkash/checkout-url/pay/{id}', 'CheckoutURLController@pay')->name('url-pay');
Route::post('/bkash/checkout-url/create', [CheckoutURLController::class, 'create'])->name('url-create');
Route::get('/bkash/checkout-url/callback', [CheckoutURLController::class, 'callback'])->name('url-callback');


// Admin
//Route::get('/bkash/checkout-url/refund', [CheckoutURLController::class, 'getRefund'])->name('url-get-refund');
//Route::post('/bkash/checkout-url/refund', [CheckoutURLController::class, 'refund'])->name('url-refund');

//Route::get('/bkash/checkout-url/refund-status', [CheckoutURLController::class, 'getRefundStatus'])->name('url-get-refund-status');
//Route::post('/bkash/checkout-url/refund-status', [CheckoutURLController::class, 'refundStatus'])->name('url-refund-status');


