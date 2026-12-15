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

use App\Http\Controllers\Customer\LoginController;
use App\Http\Controllers\Customer\RegisterController;
use App\Http\Controllers\Customer\ForgotPasswordController;
use App\Http\Controllers\Customer\ResetPasswordController;
use App\Http\Controllers\Customer\ConfirmPasswordController;





Route::get('login',[LoginController::class,'userLoginForm'])->name('user.login.get');
Route::post('logins',[LoginController::class,'login'])->name('user.login');

Route::get('register',[RegisterController::class,'userRegisterForm'])->name('user.register.get');
Route::post('registers',[RegisterController::class,'customerRegister'])->name('user.register');


    Route::get('password/reset', [ForgotPasswordController::class,'showLinkRequestForm'])->name('user.password.request');
    Route::post('password/email', [ForgotPasswordController::class,'sendResetLinkEmail'])->name('user.password.email');
    Route::get('password/reset/{token}', [ResetPasswordController::class,'showResetForm'])->name('user.password.reset');
    Route::post('password/reset', [ResetPasswordController::class,'reset'])->name('user.password.update');

    Route::get('password/confirm', [ConfirmPasswordController::class,'showConfirmForm'])->name('user.password.confirm.get');
    Route::post('password/confirm', [ConfirmPasswordController::class,'confirm'])->name('user.password.confirm');

 Route::middleware('auth:customer')->group(function(){

        //Admin Dashboard Route
        Route::get('/home','HomeController@index')->name('user.dashboard');
        
        Route::get('/profile','HomeController@profile');
 });














