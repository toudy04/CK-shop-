<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\BuyNowController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\SendOrderController;


require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
require __DIR__.'/account.php';




//fontend
Route::get('/', [HomeController::class, 'home'])->name('home');

Route::get('/underwear', [PagesController::class, 'underwear'])->name('underwear');
Route::get('/daily-wear', [PagesController::class, 'daily'])->name('daily');
Route::get('/sport-wear', [PagesController::class, 'sport'])->name('sport');
Route::get('/private', [PagesController::class, 'privateProduct'])->name('private');
//detail
Route::get('/product/{id}', [PagesController::class, 'detail']);



//cart
Route::get('/cart',[CartController::class,'cart']);
Route::post('/cart/add' ,[CartController::class,'add_cart'])->name('cart.add');
Route::get('/cart/delete/{id}', [CartController::class, 'delete_cart']);
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');

//buy
Route::post('/buy', [BuyNowController::class, 'buy_now'])->name('buy.now');
Route::post('/order/buy/send', [BuyNowController::class, 'send_buy_now'])
    ->name('order.buy.send');

Route::post('/product/action', [FrontendController::class, 'productAction'])->name('product.action');


// order
Route::get('/order/confirm/{id}', [FrontendController::class, 'order_confirm'])->name('order.confirm');
Route::get('/order/success/{id}', function () { return view('order.success');});
Route::post('/cart/send', [SendOrderController::class, 'send_order']);

Route::get('/order/notice', function () {return view('order.notice');})->name('order.notice');

// confirm (click email)
Route::get('/order/confirm', [SendOrderController::class, 'order_confirm']);

// success
Route::post('/order/success', [SendOrderController::class, 'confirm_success'])
     ->name('order.success');


//api
Route::prefix('api/address')->group(function () {
    Route::get('/provinces', [AddressController::class, 'provinces']);
    Route::get('/districts/{provinceCode}', [AddressController::class, 'districts']);
    Route::get('/wards/{districtCode}', [AddressController::class, 'wards']);
});


    
