<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminOrderController;

Route::get('/', function () {
    return redirect('/trangchu'); 
});
Route::get('/foods', [FoodController::class, 'index'])->name('food.index');
Route::get('/san-pham', [FoodController::class, 'products'])->name('food.products');
Route::get('/foods/create', [FoodController::class, 'create'])->name('food.create');
Route::post('/foods', [FoodController::class, 'store'])->name('food.store');
Route::get('/foods/{id}', [FoodController::class, 'show'])->name('food.show');
Route::get('/foods/{id}/preview', [FoodController::class, 'preview'])->name('food.preview');
Route::get('/gioi-thieu', [FoodController::class, 'about'])->name('food.about');
Route::get('/lien-he', [FoodController::class, 'contact'])->name('food.contact');
Route::get('/huong-dan-mua-hang', [FoodController::class, 'buyingGuide'])->name('food.buying_guide');

Route::get('/search', [PageController::class, 'getSearch'])->name('banhang.search');

Route::get('/calculator', function () {
    return view('calculator');
});

Route::post('/calculator', function (Request $request) {
    $request->validate([
        'a' => 'required|numeric',
        'b' => 'required|numeric',
        'operation' => 'required'
    ], [
        'a.required' => 'Vui lÃ²ng nháº­p há»‡ sá»‘ a.',
        'a.numeric' => 'Há»‡ sá»‘ a báº¯t buá»™c pháº£i lÃ  sá»‘.',
        'b.required' => 'Vui lÃ²ng nháº­p há»‡ sá»‘ b.',
        'b.numeric' => 'Há»‡ sá»‘ b báº¯t buá»™c pháº£i lÃ  sá»‘.',
        'operation.required' => 'Vui lÃ²ng chá»n chá»©c nÄƒng.'
    ]);

    $a = $request->input('a');
    $b = $request->input('b');
    $operation = $request->input('operation');
    $result = '';

    $formatNumber = function ($num) {
        return number_format($num, 2, ',', '.');
    };

    if ($operation == 'ptb1') {
        if ($a == 0) {
            $result = ($b == 0) ? "PhÆ°Æ¡ng trÃ¬nh vÃ´ sá»‘ nghiá»‡m" : "PhÆ°Æ¡ng trÃ¬nh vÃ´ nghiá»‡m";
        } else {
            $result = "Nghiá»‡m x = " . $formatNumber(-$b / $a);
        }
    } elseif ($operation == 'calc') {
        $add = $formatNumber($a + $b);
        $sub = $formatNumber($a - $b);
        $mul = $formatNumber($a * $b);
        $div = ($b == 0) ? "Lá»—i: KhÃ´ng thá»ƒ chia cho 0" : $formatNumber($a / $b);

        $result = [
            "Tá»•ng (+) = $add",
            "Hiá»‡u (-) = $sub",
            "Tích (*) = $mul",
            "Thương (/) = $div"
        ];
    }

    return view('calculator', compact('result', 'a', 'b', 'operation'));
});

Route::get('product-detail', function () {
    return view('banhang.product-detail');
});

Route::get('checkout', function () {
    return view('banhang.checkout');
});
Route::get('index', function () {
    return view('banhang.index');
});
Route::get('shopping_cart', function () {
    return view('banhang.shopping_cart');
});

// ban hang routes
Route::get('/trangchu',[PageController::class,'getIndex'])->name('banhang.index');
Route::get('/chitiet/{sanpham_id}',[PageController::class,'getChiTiet'])->name('banhang.chitiet');
Route::get('/add-to-cart/{id}',[PageController::class,'addToCart'])->name('banhang.addtocart');
Route::get('/del-cart/{id}',[PageController::class,'delCartItem'])->name('banhang.xoagiohang');
Route::get('/reduce-cart/{id}',[PageController::class,'reduceCartItem'])->name('banhang.reducetocart');
Route::get('checkout',[PageController::class,'getCheckout'])->name('banhang.getdathang');
Route::post('checkout',[PageController::class,'postCheckout'])->name('banhang.postdathang');
Route::get('/loaisanpham/{type}',[PageController::class,'getLoaiSp'])->name('banhang.loaisanpham');
Route::get('/lienhe',[PageController::class,'getLienHe'])->name('banhang.lienhe');
Route::get('/gioithieu',[PageController::class,'getGioiThieu'])->name('banhang.gioithieu');
Route::get('/dangky',[PageController::class,'getSignin'])->name('getsignin');
Route::post('/dangky',[PageController::class,'postSignin'])->name('postsignin');
Route::get('/dangnhap',[PageController::class,'getLogin'])->name('getlogin');
Route::post('/dangnhap',[PageController::class,'postLogin'])->name('postlogin');
Route::get('/dangxuat',[PageController::class,'getLogout'])->name('getlogout');

Route::get('/lich-su-mua-hang', [PageController::class, 'getOrderHistory'])->name('banhang.orderhistory');
Route::get('/ho-so', [PageController::class, 'getProfile'])->name('banhang.profile');
Route::post('/ho-so', [PageController::class, 'postProfile'])->name('banhang.postprofile');

Route::get('/thanh-vien/thong-bao',[PageController::class,'getNotifications'])->name('banhang.notifications');
Route::get('/thanh-vien/doc-thong-bao/{id}',[PageController::class,'markRead'])->name('banhang.markRead');

Route::post('ap-ma-giam-gia', [PageController::class, 'postApplyCoupon'])->name('banhang.coupon');

// Admin Login
Route::get('/admin/dangnhap',[UserController::class,'getLogin'])->name('admin.getLogin');
Route::post('/admin/dangnhap',[UserController::class,'postLogin'])->name('admin.postLogin');
Route::get('/admin/dangxuat',[UserController::class,'getLogout']);

// Admin Routes Group
Route::group(['prefix'=>'admin','middleware'=>'adminLogin'],function(){  
        Route::group(['prefix'=>'category'],function(){
            // admin/category/danhsach
            Route::get('danhsach',[CategoryController::class,'getCateList'])->name('admin.getCateList');
            Route::get('them',[CategoryController::class,'getCateAdd'])->name('admin.getCateAdd');
            Route::post('them',[CategoryController::class,'postCateAdd'])->name('admin.postCateAdd');
            Route::get('xoa/{id}',[CategoryController::class,'getCateDelete'])->name('admin.getCateDelete');
            Route::get('sua/{id}',[CategoryController::class,'getCateEdit'])->name('admin.getCateEdit');
            Route::post('sua/{id}',[CategoryController::class,'postCateEdit'])->name('admin.postCateEdit');
        });

        Route::group(['prefix' => 'product'], function () {
            Route::get('danhsach', [ProductController::class, 'getList'])->name('admin.productList');
            Route::get('them', [ProductController::class, 'getAdd'])->name('admin.productAdd');
            Route::post('them', [ProductController::class, 'postAdd'])->name('admin.productPostAdd');
            Route::get('sua/{id}', [ProductController::class, 'getEdit'])->name('admin.productEdit');
            Route::post('sua/{id}', [ProductController::class, 'postEdit'])->name('admin.productPostEdit');
            Route::get('xoa/{id}', [ProductController::class, 'getDelete'])->name('admin.productDelete');
        });

        Route::group(['prefix' => 'user'], function () {
            Route::get('danhsach', [UserController::class, 'getUserList'])->name('admin.userList');
            Route::get('them', [UserController::class, 'getUserAdd'])->name('admin.userAdd');
            Route::post('them', [UserController::class, 'postUserAdd'])->name('admin.userPostAdd');
            Route::get('sua/{id}', [UserController::class, 'getUserEdit'])->name('admin.userEdit');
            Route::post('sua/{id}', [UserController::class, 'postUserEdit'])->name('admin.userPostEdit');
            Route::get('xoa/{id}', [UserController::class, 'getUserDelete'])->name('admin.userDelete');
        });

        Route::group(['prefix' => 'bill'], function () {
            Route::get('danhsach', [AdminOrderController::class, 'getList'])->name('admin.billList');
            Route::get('chitiet/{id}', [AdminOrderController::class, 'getDetail'])->name('admin.billDetail');
            Route::post('capnhat/{id}', [AdminOrderController::class, 'postUpdateStatus'])->name('admin.billUpdateStatus');
            Route::get('xoa/{id}', [AdminOrderController::class, 'getDelete'])->name('admin.billDelete');
        });
});
