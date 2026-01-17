<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Account\AccountController;
use App\Http\Controllers\Account\AddressesController;

Route::middleware('auth')
    ->prefix('account')
    ->group(function () {

        Route::get('/info', [AccountController::class, 'index'])->name('account.info');
        Route::get('/edit', [AccountController::class, 'edit']);
        Route::post('/edit', [AccountController::class, 'update'])->name('account.update');

        Route::get('/orders', [AccountController::class, 'orders'])->name('orders');
        Route::get('/orders/{id}', [AccountController::class, 'orderShow'])->name('orders.show');

        Route::get('/change_password', [AccountController::class, 'showChangePassword'])->name('account.password');
        Route::post('/change_password', [AccountController::class, 'ChangePassword'])->name('account.password.update');

        // address
        Route::get('/address', [AddressesController::class, 'addresses'])->name('address');
        Route::get('/address/create', [AddressesController::class, 'addressCreate'])->name('address.create');
        Route::post('/address', [AddressesController::class, 'addressStore'])->name('address.store');
        Route::get('/address/{id}/edit', [AddressesController::class, 'addressEdit'])->name('address.edit');
        Route::put('/address/{id}', [AddressesController::class, 'addressUpdate'])->name('address.update');
        Route::delete('/address/{id}', [AddressesController::class, 'addressDelete'])->name('address.delete');
});
