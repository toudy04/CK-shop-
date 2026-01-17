<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\UploadController;

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/', fn () => view('admin.home'))->name('home');

        // product
        Route::prefix('product')->group(function () {
            Route::get('/add', [ProductController::class, 'add_product']);
            Route::post('/add', [ProductController::class, 'insert_product']);
            Route::get('/list', [ProductController::class, 'list_product']);
            Route::get('/edit/{id}', [ProductController::class, 'edit_product']);
            Route::post('/edit/{id}', [ProductController::class, 'update_product']);
            Route::delete('/delete/{id}', [ProductController::class, 'delete_product']);
        });

        // upload
        Route::post('/upload', [UploadController::class, 'uploadImage']);
        Route::post('/upload-multiple', [UploadController::class, 'uploadMultiple']);

        // order
        Route::prefix('order')->group(function () {
            Route::get('/list', [OrderController::class, 'list_order']);
            Route::get('/detail/{id}', [OrderController::class, 'detail_order'])->name('order.detail');
            Route::delete('/delete/{id}', [OrderController::class, 'delete_order'])->name('order.delete');
            Route::delete('/detail/delete/{orderId}/{productId}',
                [OrderController::class, 'delete_product']
            )->name('order.detail.delete');
        });
});
