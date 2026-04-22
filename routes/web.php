<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminBillController;
use App\Http\Controllers\AdminSlideController;
use App\Http\Controllers\AdminContactController;

Route::get('/', function () {
    return redirect()->route('trangchu');
});

Route::get('/trangchu', [PageController::class, 'getIndex'])->name('trangchu');
Route::get('/timkiem', [PageController::class, 'getSearch'])->name('search');
Route::get('/chitietsanpham/{id}', [PageController::class, 'getDetail'])->name('chitietsanpham');
Route::get('/dathang', [PageController::class, 'getCheckout'])->name('dathang');
Route::post('/dathang', [PageController::class, 'postCheckout'])->name('dathang.post');
Route::get('/loai-san-pham/{id}', [PageController::class, 'getProductType'])->name('loaisanpham');
Route::get('/gioi-thieu', [PageController::class, 'getAbout'])->name('gioithieu');
Route::get('/lien-he', [PageController::class, 'getContact'])->name('lienhe');
Route::post('/lien-he', [PageController::class, 'postContact'])->name('lienhe.post');
Route::get('/tat-ca-san-pham', [PageController::class, 'getAllProduct'])->name('tatcasanpham');

// Giỏ hàng
Route::get('/giohang', [CartController::class, 'getCart'])->name('giohang');
Route::get('/giohang/them/{id}', [CartController::class, 'addToCart'])->name('addToCart');
Route::get('/giohang/giam/{id}', [CartController::class, 'reduceByOne'])->name('giohang.reduce');
Route::get('/giohang/xoa/{id}', [CartController::class, 'removeItem'])->name('giohang.remove');
Route::get('/giohang/xoahet', [CartController::class, 'clearCart'])->name('giohang.clear');
Route::post('/giohang/coupon', [CartController::class, 'applyCoupon'])->name('giohang.coupon');

// Yêu thích
Route::get('/yeuthich/them/{id}', [CartController::class, 'addWishlist'])->name('wishlist.add');
Route::get('/yeuthich', [CartController::class, 'getWishlist'])->name('wishlist.get');

Route::resource('foods', FoodController::class);

// Đăng ký và đăng nhập của khách hàng
Route::get('/dangky', [PageController::class, 'getSignin'])->name('getsignin');
Route::post('/dangky', [PageController::class, 'postSignin'])->name('postsignin');

// Đăng nhập
Route::get('/dangnhap', [PageController::class, 'getLogin'])->name('getlogin');
Route::post('/dangnhap', [PageController::class, 'postLogin'])->name('postlogin');

// Đăng xuất
Route::get('/dangxuat', [PageController::class, 'getLogout'])->name('getlogout');

// Khách hàng cá nhân
Route::get('/thong-tin', [PageController::class, 'getProfile'])->name('profile')->middleware('auth');
Route::post('/thong-tin', [PageController::class, 'postProfile'])->name('profile.post')->middleware('auth');

// Đăng nhập quản trị
Route::get('/admin/dangnhap', [UserController::class, 'getLogin'])->name('admin.getLogin');
Route::post('/admin/dangnhap', [UserController::class, 'postLogin'])->name('admin.postLogin');
Route::get('/admin/dangxuat', [UserController::class, 'getLogout']);

Route::group(['prefix' => 'admin', 'middleware' => 'adminLogin'], function () {
    Route::group(['prefix' => 'category'], function () {
        Route::get('danhsach', [CategoryController::class, 'getCateList'])->name('admin.getCateList');
        Route::get('them', [CategoryController::class, 'getCateAdd'])->name('admin.getCateAdd');
        Route::post('them', [CategoryController::class, 'postCateAdd'])->name('admin.postCateAdd');
        Route::get('xoa/{id}', [CategoryController::class, 'getCateDelete'])->name('admin.getCateDelete');
        Route::get('sua/{id}', [CategoryController::class, 'getCateEdit'])->name('admin.getCateEdit');
        Route::post('sua/{id}', [CategoryController::class, 'postCateEdit'])->name('admin.postCateEdit');
    });

    Route::group(['prefix' => 'product'], function () {
        Route::get('danhsach', [AdminProductController::class, 'getProductList'])->name('admin.getProductList');
        Route::get('them', [AdminProductController::class, 'getProductAdd'])->name('admin.getProductAdd');
        Route::post('them', [AdminProductController::class, 'postProductAdd'])->name('admin.postProductAdd');
        Route::get('xoa/{id}', [AdminProductController::class, 'getProductDelete'])->name('admin.getProductDelete');
        Route::get('sua/{id}', [AdminProductController::class, 'getProductEdit'])->name('admin.getProductEdit');
        Route::post('sua/{id}', [AdminProductController::class, 'postProductEdit'])->name('admin.postProductEdit');
    });

    Route::group(['prefix' => 'user'], function () {
        Route::get('danhsach', [UserController::class, 'getUserList'])->name('admin.getUserList');
        Route::get('them', [UserController::class, 'getUserAdd'])->name('admin.getUserAdd');
        Route::post('them', [UserController::class, 'postUserAdd'])->name('admin.postUserAdd');
        Route::get('xoa/{id}', [UserController::class, 'getUserDelete'])->name('admin.getUserDelete');
        Route::get('sua/{id}', [UserController::class, 'getUserEdit'])->name('admin.getUserEdit');
        Route::post('sua/{id}', [UserController::class, 'postUserEdit'])->name('admin.postUserEdit');
    });

    Route::group(['prefix' => 'bill'], function () {
        Route::get('danhsach', [AdminBillController::class, 'getBillList'])->name('admin.getBillList');
        Route::get('chitiet/{id}', [AdminBillController::class, 'getBillDetail'])->name('admin.getBillDetail');
        Route::post('capnhat/{id}', [AdminBillController::class, 'postBillUpdateStatus'])->name('admin.postBillUpdateStatus');
    });

    Route::group(['prefix' => 'slide'], function () {
        Route::get('danhsach', [AdminSlideController::class, 'getList'])->name('admin.slide.list');
        Route::get('them', [AdminSlideController::class, 'getAdd'])->name('admin.slide.add');
        Route::post('them', [AdminSlideController::class, 'postAdd'])->name('admin.slide.postAdd');
        Route::get('xoa/{id}', [AdminSlideController::class, 'getDelete'])->name('admin.slide.delete');
        Route::get('sua/{id}', [AdminSlideController::class, 'getEdit'])->name('admin.slide.edit');
        Route::post('sua/{id}', [AdminSlideController::class, 'postEdit'])->name('admin.slide.postEdit');
    });

    Route::group(['prefix' => 'contact'], function () {
        Route::get('danhsach', [AdminContactController::class, 'getList'])->name('admin.contact.list');
        Route::get('phanhoi/{id}', [AdminContactController::class, 'getReply'])->name('admin.contact.reply');
        Route::post('phanhoi/{id}', [AdminContactController::class, 'postReply'])->name('admin.contact.postReply');
    });
});
