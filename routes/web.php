<?php

use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Backend\BannersController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\ColorController;
use App\Http\Controllers\Backend\LogoController;
use App\Http\Controllers\Backend\NewsController;
use App\Http\Controllers\Backend\OrderController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\SizeController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\FnewsController;
use App\Http\Controllers\Frontend\HomeContoller;
use App\Http\Controllers\Frontend\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/auth/redirect', [GoogleController::class, 'redirect']);
Route::get('/auth/callback', [GoogleController::class, 'callback']);

Route::get('/search', function () {
    return view('Frontend.search');
});

Route::get('/product-detail', function () {
    return view('Frontend.product_detail');
});

Route::get('/shop', function () {
    return view('Frontend.shop');
});

Route::get('/news', function () {
    return view('Frontend.news');
});

Route::get('/news-detail', function () {
    return view('Frontend.news_detail');
});

Route::get('/cart', function () {
    return view('Frontend.cart');
});

// backend routes
Route::get('/admin/list-logo', function () {
    return view('Backend.Logo.index');
});


Route::get('admin/add-logo', function () {
    return view('Backend.Logo.create');
});

Route::controller(UserController::class)->group(function () {
    Route::get('/signup', 'signup')->name('signUp');
    Route::post('/signupSubmit', 'signupSubmit')->name('signupSubmit');

    Route::get('/login', 'signin')->name('login');
    Route::post('/signinSubmit', 'signinSubmit')->name('signinSubmit');
    Route::get('/LogOut', 'LogOut')->name('LogOut');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [UserController::class, 'Dashboard'])->name('dashboard');
    // category
    Route::controller(CategoryController::class)->group(function () {
        Route::get('/admin/list-category', 'index')->name('category.index');
        Route::get('/admin/addCategory', 'create')->name('category.create');
        Route::post('/admin/addCategory', 'store')->name('category.store');
        Route::get('/admin/editCategory/{id}', 'edit')->name('category.edit');
        Route::post('/admin/updateCategory', 'update')->name('category.update');
        Route::post('/admin/delete-category', 'destroy')->name('category.destroy');
    });

    // product
    Route::controller(ProductController::class)->group(function () {
        Route::get('/admin/list-product', 'index')->name('product.index');
        Route::get('/admin/add-product', 'create')->name('product.create');
        Route::post('/admin/add-product', 'store')->name('product.store');
        Route::get('/admin/edit-product/{id}', 'edit')->name('product.edit');
        Route::post('/admin/update-product', 'update')->name('product.update');
        Route::post('/admin/delete-product', 'destroy')->name('product.destroy');
    });
    // color
    Route::controller(ColorController::class)->group(function () {
        Route::get('/admin/list-color', 'index')->name('color.index');
        Route::get('/admin/add-color', 'create')->name('color.create');
        Route::post('/admin/add-color', 'store')->name('color.store');
        Route::get('/admin/edit-color/{id}', 'edit')->name('color.edit');
        Route::post('/admin/update-color', 'update')->name('color.update');
        Route::post('/admin/delete-color', 'destroy')->name('color.destroy');
    });
    //size
    Route::controller(SizeController::class)->group(function () {
        Route::get('/admin/list-size', 'index')->name('size.index');
        Route::get('/admin/add-size', 'create')->name('size.create');
        Route::post('/admin/add-size', 'store')->name('size.store');
        Route::get('/admin/edit-size/{id}', 'edit')->name('size.edit');
        Route::post('/admin/update-size', 'update')->name('size.update');
        Route::post('/admin/delete-size', 'destroy')->name('size.destroy');
    });
    // logo
    Route::controller(LogoController::class)->group(function () {
        Route::get('/admin/list-logo', 'index')->name('logo.index');
        Route::get('/admin/add-logo', 'create')->name('logo.create');
        Route::post('/admin/add-logo', 'store')->name('logo.store');
        Route::get('/admin/edit-logo/{id}', 'edit')->name('logo.edit');
        Route::post('/admin/update-logo', 'update')->name('logo.update');
        Route::post('/admin/delete-logo', 'destroy')->name('logo.destroy');
    });
    // Banner
    Route::controller(BannersController::class)->group(function () {
        Route::get('/admin/list-banner', 'index')->name('banner.index');
        Route::get('/admin/add-banner', 'create')->name('banner.create');
        Route::post('/admin/add-banner', 'store')->name('banner.store');
        Route::get('/admin/edit-banner/{id}', 'edit')->name('banner.edit');
        Route::post('/admin/update-banner', 'update')->name('banner.update');
        Route::post('/admin/delete-banner', 'destroy')->name('banner.destroy');
    });
    // news
    Route::controller(NewsController::class)->group(function () {
        Route::get('/admin/list-news', 'index')->name('news.index');
        Route::get('/admin/add-news', 'create')->name('news.create');
        Route::post('/admin/add-news', 'store')->name('news.store');
        Route::get('/admin/edit-news/{id}', 'edit')->name('news.edit');
        Route::post('/admin/update-news', 'update')->name('news.update');
        Route::post('/admin/delete-news', 'destroy')->name('news.destroy');
    });
    // Route::resource('/admin/news', NewsController::class);
    // Order
    Route::controller(OrderController::class)->group(function () {
        Route::get('/admin/list-order', 'index')->name('order.index');
        Route::get('/admin/add-order', 'create')->name('order.create');
        Route::post('/admin/add-order', 'store')->name('order.store');
        Route::get('/admin/edit-order/{id}', 'edit')->name('order.edit');
        Route::post('/admin/update-order', 'update')->name('order.update');
        Route::post('/admin/delete-order', 'destroy')->name('order.destroy');
    });
    // User
    Route::controller(UserController::class)->group(function () {
        Route::get('/admin/list-user', 'index')->name('user.index');
        Route::get('/admin/edit-user/{id}', 'edit')->name('user.edit');
        Route::post('/admin/update-user', 'update')->name('user.update');
    });
});

// front-end routes
Route::controller(HomeContoller::class)->group(function () {
    Route::get('/', 'index')->name('Frontend.home');
    Route::get('/{id}', 'show')->name('product.product_detail');
    Route::get('/layout', 'logo')->name('Frontend.logo');
});
Route::controller(ShopController::class)->group(function () {
    Route::get('/shop', 'index')->name('Frontend.shop');
});
Route::controller(FnewsController::class)->group(function () {
    Route::get('/news', 'index')->name('Frontend.news');
    Route::get('/news/{id}', 'show')->name('news.news_detail');
});
Route::middleware(['auth'])->group(function () {
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
});
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
