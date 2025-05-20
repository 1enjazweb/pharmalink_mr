<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PharmacyController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Auth\RegisteredUserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->prefix('suppliers')->name('suppliers.')->group(function () {
    Route::get('orders', [OrderController::class, 'indexForSupplier'])->name('orders.index');
    Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
});

// ✅ عرض الطلبات للمورد
Route::middleware(['auth'])->group(function () {
    Route::get('/suppliers/orders', [OrderController::class, 'indexForSupplier'])->name('suppliers.orders.index');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
});

// ✅ الصفحة الرئيسية
Route::get('/', function () {
    return view('welcome');
});

// ✅ لوحة التحكم (بعد التحقق من البريد)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ✅ تسجيل مستخدم جديد
Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('register', [RegisteredUserController::class, 'store']);

// ✅ إدارة الملف الشخصي
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ✅ إعادة توجيه حسب الدور (supplier/pharmacy)
Route::get('/redirect-role', function () {
    $user = auth()->user();
    return $user->role === 'supplier'
        ? redirect()->route('suppliers.index')
        : redirect()->route('pharmacie.index');
})->middleware(['auth'])->name('redirect.role');

// ✅ الموردين (Suppliers)
Route::middleware(['auth'])->group(function () {
    Route::resource('suppliers', SupplierController::class);
});
Route::resource('suppliers', SupplierController::class);


// عرض قائمة الأدوية
Route::get('/pharmacie', [PharmacyController::class, 'index'])->name('pharmacie.index');

// عرض نموذج إضافة طلب لدواء معين
Route::get('/pharmacie/{medicine}/create', [PharmacyController::class, 'create'])->name('pharmacie.create');

// تخزين الطلب
Route::post('/pharmacie', [PharmacyController::class, 'store'])->name('pharmacie.store');

// عرض قائمة طلبات الصيدلية
Route::get('/pharmacie/mes-commandes', [PharmacyController::class, 'myOrders'])->name('pharmacie.orders');


// ✅ ملفات auth التلقائية
require __DIR__.'/auth.php';
