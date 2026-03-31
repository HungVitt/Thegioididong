<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Product; 
use App\Http\Controllers\CartController; 
use App\Http\Controllers\SearchController; 

/*
|--------------------------------------------------------------------------
| Web Routes - Dự án Thế Giới Di Động (Full Version: Fix All Errors)
|--------------------------------------------------------------------------
*/

// 1. GIAO DIỆN ĐĂNG NHẬP / ĐĂNG KÝ
Route::get('/', function () {
    return view('welcome'); 
})->name('login');


// 2. XỬ LÝ ĐĂNG NHẬP (Fix lỗi MethodNotAllowed)
Route::post('/login-process', function (Request $request) {
    $email = strtolower($request->input('email')); 

    // Logic phân quyền (Khớp với email admin@luxury. và sales@tgdd.com trong DB của Hùng)
    if ($email == 'admin@tgdd.com' || $email == 'admin@luxury.') {
        return redirect()->route('admin'); 
    } 
    elseif (str_contains($email, 'sales')) {
        return redirect()->route('sale.chat'); 
    } 
    elseif (str_contains($email, 'kho')) {
        return redirect()->route('warehouse'); 
    } 
    
    return redirect()->route('home'); 
})->name('login.post');


// 3. XỬ LÝ ĐĂNG KÝ (Sửa lỗi Route [register] not defined)
Route::post('/register', function (Request $request) {
    return redirect()->route('home');
})->name('register');


// 4. TRANG CHỦ & CHI TIẾT SẢN PHẨM
Route::get('/home', function () {
    $ds_san_pham = Product::all(); 
    return view('home', compact('ds_san_pham'));
})->name('home');

Route::get('/san-pham/{slug}', function ($slug) {
    $product = Product::where('slug', $slug)->firstOrFail();
    return view('detail', compact('product'));
})->name('product.detail');


// 5. GIỎ HÀNG & THANH TOÁN (Đầy đủ các chức năng)
Route::middleware(['web'])->group(function () {
    // Xem giỏ hàng
    Route::get('/gio-hang', [CartController::class, 'index'])->name('cart');
    
    // Thêm và mua ngay (Dùng productID khớp với database)
    Route::get('/add-to-cart/{productID}', [CartController::class, 'addToCart'])->name('add.to.cart');
    Route::get('/buy-now/{productID}', [CartController::class, 'buyNow'])->name('buy.now');
    
    // Cập nhật và xóa
    Route::get('/update-cart/{productID}/{type}', [CartController::class, 'update'])->name('cart.update');
    Route::get('/remove-from-cart/{productID}', [CartController::class, 'remove'])->name('cart.remove');

    // QUY TRÌNH THANH TOÁN
    Route::get('/thanh-toan', [CartController::class, 'checkout'])->name('checkout');
    Route::post('/process-order', [CartController::class, 'processOrder'])->name('process.order');

    // Trạng thái đơn hàng
    Route::get('/dat-hang-thanh-cong', function() {
        return view('order-success');
    })->name('order.success');
    
    Route::get('/lich-su-don-hang', [CartController::class, 'history'])->name('order.history');
});


// 6. PHÂN QUYỀN GIAO DIỆN (ADMIN, SALE, KHO)
Route::get('/admin-dashboard', function () {
    return view('admin.dashboard'); 
})->name('admin');

Route::get('/sale-center', function () {
    return view('sale.chat');
})->name('sale.chat');

Route::get('/warehouse-manage', function () {
    return view('warehouse.inventory');
})->name('warehouse');


// 7. TÌM KIẾM
Route::get('/tim-kiem', [SearchController::class, 'index'])->name('search');