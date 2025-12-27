<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminShopController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;




Route::get('/login', [LoginController::class,'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class,'process_login']);
Route::get('/register', [LoginController::class,'showSignUp'])->name('register');
Route::post('/register', [LoginController::class,'process_signup']);
Route::get('/logout', [LoginController::class,'showLogout'])->name('logout');
Route::post('/logout', [LoginController::class,'logout'])->name('logout');


//127.0.0.1:8090/Dashboard
Route::get('/',[DashboardController::class, 'Index'] );
//127.0.0.1:8090/Dashboard
Route::get('chart',[DashboardController::class, 'chartOrder'] );


//127.0.0.1:8000/ProductManagement
Route::get('/ProductManagement',[AdminProductController::class, 'AllProducts'] );

//127.0.0.1:8000/OrderManagement
Route::get('/OrderManagement',[AdminOrderController::class, 'AllOrders'] );

//127.0.0.1:8000/UserManagement
Route::get('/UserManagement',[AdminUserController::class, 'AllUsers'] );

//127.0.0.1:8000/ShopManagement
Route::get('/ShopManagement',[AdminShopController::class, 'AllShops'] );

// http://127.0.0.1:8090//product/{oID}
Route::get('/productOrder/{oID}',[AdminOrderController::class,'ViewOrderItems'] );




//All BACKEND SEARCH FUNCTIONS
//ProductManagement
// http://127.0.0.1:8090/searchProduct
Route::get('/searchProduct', [AdminProductController::class, 'search'])->name('product.search');
// http://127.0.0.1:8090/filterProduct
Route::get('/filterProduct',[AdminProductController::class,'filterProduct'] )->name('filter.product');
//UserManagement
// http://127.0.0.1:8090/searchUser
Route::get('/searchUser', [AdminUserController::class, 'search'])->name('user.search');
// http://127.0.0.1:8090/filterName
Route::get('/filterName',[AdminUserController::class,'filterIndex'] )->name('filter.name');

//OrderManagement
Route::get('/searchOrder', [AdminOrderController::class, 'search'])->name('order.search');
// http://127.0.0.1:8090/filterName
Route::get('/filterOrder',[AdminOrderController::class,'filterOrder'] )->name('filter.order');


//ShopManagement
// http://127.0.0.1:8090/searchShop
Route::get('/searchShop', [AdminShopController::class, 'search'])->name('shop.search');
// http://127.0.0.1:8090/filterShop
Route::get('/filterShop',[AdminShopController::class,'filterShop'] )->name('filter.shop');