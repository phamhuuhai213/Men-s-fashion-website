<?php

use App\Http\Controllers\admin\orderController;
use App\Http\Controllers\admin\productController;
use App\Http\Controllers\admin\uploadController;
use App\Http\Controllers\FrontendController;
use App\Models\product;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
//Login
Route::get('/login', [FrontendController::class, 'show_login']) ->name('login');
Route::get('/register', [FrontendController::class, 'show_register']) ->name('register');
Route::post('/register/send', [FrontendController::class, 'send_register']);
Route::post('/check_login', [FrontendController::class, 'check_login']);
Route::post('/logout',[FrontendController::class, 'logout'])->name('logout');

// Admin
Route::middleware('auth')-> group(function(){
    Route::prefix('admin')->group(function(){
        Route::get('/', function() {return view('admin.home');});
        Route::get('product/list', [productController::class, 'list_product']);
        Route::get('order/list', [orderController::class, 'list_order'] );

    });
});

//User
Route::middleware('auth')->group(function(){
    Route::get('/product/{id}', [FrontendController::class, 'show_product'] );
});

// Product
Route::post('/admin/product/add', [productController::class, 'insert_product']);
Route::get('/admin/product/create', [productController::class, 'add_product']);
Route::get('/admin/product/delete', [productController::class, 'delete_product']);
Route::get('/admin/product/edit/{id}', [productController::class, 'edit_product']);
Route::post('/admin/product/edit/{id}', [productController::class, 'update_product']);



//order
Route::get('/admin/order/detail/{chitiet}', [orderController::class, 'detail_order'] );


//Upload
Route::post('/upload',[uploadController::class, 'uploadImage']);
Route::post('/uploads',[uploadController::class, 'uploadImages']);

//Frontend
Route::get('/', [FrontendController::class,'index']);


Route::get('/order/confirm/{order}', [FrontendController::class, 'send_cart']);
Route::get('/order/success', function () {return view('order.success');});

//Cart
Route::post('/cart/add', [FrontendController::class, 'add_cart']);
Route::get('/cart', [FrontendController::class, 'show_cart']);
Route::get('/cart/delete/{id}', [FrontendController::class, 'delete_cart']);
Route::post('/cart/update', [FrontendController::class, 'update_cart']);
Route::post('/cart/send', [FrontendController::class, 'send_cart']);