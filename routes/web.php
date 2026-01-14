<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\UploadController;
use App\Http\Controllers\Admin\OrderController;
use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\AuthController;


//auth
Route::get('/auth/login', [AuthController::class, 'show_login'])->name('login');
Route::post('/auth/login', [AuthController::class, 'check_login']);

Route::get('/auth/register', [AuthController::class, 'show_register'])->name('register');
Route::post('/auth/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
//account
Route::prefix('account')->group(function(){
    Route::get('/info',  [AccountController::class, 'index'])->name('account.info');
    Route::get('/edit',  [AccountController::class, 'edit']);
    Route::post('/edit', [AccountController::class, 'update'])->name('account.update');
    Route::get('/orders', [AccountController::class, 'orders'])->name('orders');
    Route::get('/orders/{id}', [AccountController::class, 'orderShow'])->name('orders.show');
    Route::get('/change_password', [AccountController::class, 'showChangePassword'])->name('account.password'); 
    Route::post('/change_password', [AccountController::class, 'ChangePassword'])->name('account.password.update'); 
    Route::get('/address', [AccountController::class, 'addresses'])->name('address');
    Route::get('/address/create', [AccountController::class, 'addressCreate'])->name('address.create');
    Route::post('/address', [AccountController::class, 'addressStore'])->name('address.store');
    Route::get('/address/{id}/edit', [AccountController::class, 'addressEdit'])->name('address.edit');
    Route::put('/address/{id}', [AccountController::class, 'addressUpdate'])->name('address.update');
    Route::delete('/address/{id}', [AccountController::class, 'addressDelete'])->name('address.delete');
});

//admin
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->group(function () {

    // dashboard
    Route::get('/', function () {
        return view('admin.home');
    })->name('admin.home');

    // product
    Route::get('/product/add', [ProductController::class, 'add_product']);
    Route::post('/product/add', [ProductController::class, 'insert_product']);
    Route::get('/product/list', [ProductController::class, 'list_product']);
    Route::get('/product/edit/{id}', [ProductController::class, 'edit_product']);
    Route::post('/product/edit/{id}', [ProductController::class, 'update_product']);
    Route::delete('/product/delete/{id}', [ProductController::class, 'delete_product']);

    // upload
    Route::post('/upload', [UploadController::class, 'uploadImage']);
    Route::post('/upload-multiple', [UploadController::class, 'uploadMultiple']);

    // menu
    Route::get('/add_menu', function () {
        return view('admin.menu.add_menu');
    });

    // order
    Route::get('/order/list', [OrderController::class, 'list_order']);
    Route::get('/admin/order/detail/{id}', [OrderController::class, 'detail_order'])->name('admin.order.detail');
    Route::delete('/admin/order/delete/{id}', [OrderController::class, 'delete_order'])->name('admin.order.delete');
    Route::delete('/admin/order/detail/delete/{orderId}/{productId}', [OrderController::class, 'delete_product'])->name('admin.order.detail.delete');
});


//fontend
Route::get('/', [FrontendController::class, 'home'])->name('home');

Route::get('/underwear', [FrontendController::class, 'underwear'])->name('underwear');
Route::get('/daily-wear', [FrontendController::class, 'daily'])->name('daily');
Route::get('/sport-wear', [FrontendController::class, 'sport'])->name('sport');
Route::get('/private', [FrontendController::class, 'privateProduct'])->name('private');


Route::get('/product/{id}', [FrontendController::class, 'detail']);
Route::get('/order/confirm/{id}', [FrontendController::class, 'order_confirm'])->name('order.confirm');
Route::get('/order/success/{id}', function () { return view('order.success');});
//cart
Route::get('/cart',[FrontendController::class,'cart']);
Route::post('/cart/add' ,[FrontendController::class,'add_cart'])->name('cart.add');
Route::get('/cart/delete/{id}', [FrontendController::class, 'delete_cart']);
Route::post('/cart/update', [FrontendController::class, 'update'])->name('cart.update');
Route::post('/cart/send', [FrontendController::class, 'send_cart']);


Route::post('/buy', [FrontendController::class, 'buy_now'])->name('buy.now');
Route::post('/order/buy/send', [FrontendController::class, 'send_buy_now'])
    ->name('order.buy.send');
Route::post('/product/action', [FrontendController::class, 'productAction'])->name('product.action');

// notice
Route::get('/order/notice', function () {return view('order.notice');})->name('order.notice');

// confirm (click email)
Route::get('/order/confirm', [FrontendController::class, 'order_confirm']);

// success
Route::post('/order/success', [FrontendController::class, 'confirm_success'])
     ->name('order.success');


//api
Route::prefix('api/address')->group(function () {
    Route::get('/provinces', [AddressController::class, 'provinces']);
    Route::get('/districts/{provinceCode}', [AddressController::class, 'districts']);
    Route::get('/wards/{districtCode}', [AddressController::class, 'wards']);
});


    
