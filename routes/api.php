<?php

use App\Http\Controllers\APi\CategoryController;
use App\Http\Controllers\APi\CustomerController;
use App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\APi\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ReceiptController;
use App\Http\Controllers\Api\TestController;
use App\Http\Controllers\APi\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::apiResource('/task', TestController::class);

Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);

Route::middleware('auth.api:sanctum')->group(function () {
    Route::post('/logout', [UserController::class, 'logout']);
    Route::prefix('categories')->group(function(){
        Route::get('',[CategoryController::class,"getAll"]);
        Route::get('{id}',[CategoryController::class,"getById"]);
        Route::post('',[CategoryController::class,'create']);
        Route::put('{id}',[CategoryController::class,"update"]);
        Route::delete('{id}',[CategoryController::class,"delete"]);
    });
    
    
    Route::prefix('products')->group(function(){
        Route::get('',[ProductController::class,"getAll"]);
        Route::get('{id}',[ProductController::class,"getById"]);
        Route::post('',[ProductController::class,'create']);
        Route::put('{id}',[ProductController::class,"update"]);
        Route::delete('{id}',[ProductController::class,"delete"]);
    });
    
    Route::prefix('customers')->group(function(){
        Route::get('',[CustomerController::class,"getAll"]);
        Route::get('{id}',[CustomerController::class,"getById"]);
        Route::post('',[CustomerController::class,'create']);
        Route::put('{id}',[CustomerController::class,"update"]);
        Route::delete('{id}',[CustomerController::class,"delete"]);
    });

    Route::prefix('orders')->group(function(){
        Route::get('',[OrderController::class,"getAll"]);
        Route::get('{id}',[OrderController::class,"getById"]);
        Route::post('',[OrderController::class,'create']);
        Route::put('{id}',[OrderController::class,"update"]);
        Route::delete('{id}',[OrderController::class,"delete"]);

        Route::get('/order_summary/{id}',[OrderController::class,"getOrderSummary"]);
        Route::get('/completed/{id}',[OrderController::class,"getOrderCompleted"]);
    });
    
    Route::prefix('invoices')->group(function(){
        Route::get('',[InvoiceController::class,"getAll"]);
        Route::get('/revenue',[InvoiceController::class,"revenue"]);
        Route::get('{id}',[InvoiceController::class,"getById"]);
    });

    Route::prefix('receipts')->group(function(){
        Route::get('',[ReceiptController::class,"getAll"]);
        Route::get('{id}',[ReceiptController::class,"getById"]);
        Route::post('',[ReceiptController::class,'create']);
    });
});
