<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:api')->get('/user', function (Request $request) {
//     return $request->user();
// });


// basic information about app-----

Route::get('/basic_information','Api\HomeController@BasicInfo');


// notice of app-----

Route::get('/notice','Api\HomeController@notice');


// category apis------
Route::get('/all_categories','Api\CategoryController@allCategory');

// search product by category----------
Route::get('/category/search/{words}', 'Api\CategoryController@categorysearch');


// slider apis-----------
Route::get('/all_sliders','Api\SliderController@allSlider');

// customer reviews--------------

Route::get('/all_reviwes','CustomerReviewController@reviewApi');


// all videos------------
Route::get('/all_videos','YoutubeVideoController@videoApi');


// product------
Route::get('/all_products','Api\ProductController@alProducts');
Route::get('/new_arrival_products','Api\ProductController@newArrival');
Route::get('/clearance_sale_products','Api\ProductController@clearanceSale');
Route::get('/trending_products','Api\ProductController@trendingProduct');
Route::get('/flash_sale_products','Api\ProductController@flashSale');


// search product by name----------
Route::get('/search/', 'Api\ProductController@productsearch');

// search product by category----------
Route::get('/category_wise_product/search/{id}', 'Api\ProductController@itemsbyctg');

// single product ---------------
Route::get('/product_details/{id}','Api\ProductController@single');



//Area
Route::get('/divisions', 'Api\AreaController@divisions')->name('area.divisions');
Route::get('/district/{id}', 'Api\AreaController@district')->name('area.district');
Route::get('/district-by-division/{id}', 'Api\AreaController@getDistrictsByDivision');
Route::get('/thana-by-district/{id}', 'Api\AreaController@getThanaByDistrict');



// order submit without login---------------------
Route::post('/order/store','Api\OrderController@orderWithoutToken');


// customer login  and register get token api------------
Route::post('/customer/login','Api\CustomerController@login');
Route::post('/customer/register','Api\CustomerController@register');


// order track--------------
Route::get('/order_details_by_track/{track_no}','Api\OrderController@orderTrack');

// authenicated customer route------------------=================================
Route::group(['middleware' => 'customer.auth'], function () {
   
  Route::get('/customer/profile','Api\CustomerController@profile');
  Route::post('/customer/updateProfile/{id}','Api\CustomerController@updateProfile');
  
  Route::post('/customer/feedback','Api\CustomerController@feedback');
  
  
  
// wishlists routes-----------------------  
 Route::get('/wishlists','Api\CustomerController@wishlist');  
 Route::get('/add_whishlist/{id}','Api\CustomerController@addToWishlist');  
 Route::get('/remove_wihlist/{id}','Api\CustomerController@removeFromWishlist'); 
 
 
// order routes---------------------
Route::post('/order/placed','Api\OrderController@ordersubmit');

Route::get('/order_history','Api\OrderController@orderHistory');
Route::get('/order_details/{id}','Api\OrderController@orderDetails');



   
});
