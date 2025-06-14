<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PharmacyController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\SubscriptionController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\AdminAuthController;
Route::get('/subscription', [SubscriptionController::class, 'form'])->name('subscription.form');

Route::post('/subscription', [SubscriptionController::class, 'store'])->name('subscription.store');
Route::prefix('admin')->middleware('admin')->group(function () {
    // ... روترات أخرى

    Route::get('/subscriptions', [AdminAuthController::class, 'allSubscriptions'])->name('admin.subscriptions');
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::post('/subscriptions/{id}/activate', [AdminAuthController::class, 'activateSubscription'])->name('admin.subscriptions.activate');

    Route::post('/subscriptions/{id}/reject', [AdminAuthController::class, 'rejectSubscription'])->name('admin.subscriptions.reject');
});

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');

Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/dashboard', [AdminAuthController::class, 'dashboard'])->name('dashboard');
    Route::get('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // ✅ الموردون
    Route::get('/suppliers', [AdminAuthController::class, 'allSuppliers'])->name('suppliers');
    Route::get('/suppliers/{id}', [AdminAuthController::class, 'viewSupplier'])->name('suppliers.view');

    // ✅ الصيدليات
    Route::get('/pharmacies', [AdminAuthController::class, 'allPharmacies'])->name('pharmacies');
    Route::get('/pharmacies/{id}', [AdminAuthController::class, 'viewPharmacy'])->name('pharmacies.view');
});



// ✅ الصفحة الرئيسية (غير محمية)
Route::get('/', function () {
    return view('welcome');
});

// ✅ تسجيل مستخدم جديد
Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('register', [RegisteredUserController::class, 'store']);

// ✅ مسارات تتطلب تسجيل دخول فقط
Route::middleware(['auth'])->group(function () {

    // ✅ إدارة الملف الشخصي
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ✅ إعادة توجيه حسب الدور
    Route::get('/redirect-role', function () {
        $user = auth()->user();
        if ($user->role === 'supplier') {
            return redirect()->route('suppliers.index');
        } elseif ($user->role === 'pharmacy') {
            return redirect()->route('pharmacie.index');
        } else {
            abort(403, 'Unauthorized');
        }
    })->name('redirect.role');
});

// ✅ مسارات الموردين (محمية)
Route::middleware(['auth', 'role:supplier'])->prefix('suppliers')->name('suppliers.')->group(function () {
    Route::get('/', [SupplierController::class, 'index'])->name('index');
    Route::get('/create', [SupplierController::class, 'create'])->name('create');
    Route::post('/', [SupplierController::class, 'store'])->name('store');
    Route::get('/{supplier}/edit', [SupplierController::class, 'edit'])->name('edit');
    Route::put('/{supplier}', [SupplierController::class, 'update'])->name('update');
    Route::delete('/{supplier}', [SupplierController::class, 'destroy'])->name('destroy');
Route::get('/supplier/search', [SupplierController::class, 'search'])->name('medicines.search');
Route::get('/documents', [SupplierController::class, 'documents'])->name('documents');

    // ✅ إدارة الطلبات للمورد
    Route::get('/orders', [OrderController::class, 'indexForSupplier'])->name('orders.index');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
});

// ✅ مسارات الصيدليات (محمية)
Route::middleware(['auth', 'role:pharmacy'])->prefix('pharmacies')->name('pharmacie.')->group(function () {
    Route::get('/', [PharmacyController::class, 'index'])->name('index');
    Route::get('/{medicine}/create', [PharmacyController::class, 'create'])->name('create');
    Route::post('/', [PharmacyController::class, 'store'])->name('store');
    Route::get('/my-orders', [PharmacyController::class, 'myOrders'])->name('orders');
});

// ✅ لوحة التحكم (بعد التحقق من البريد)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ✅ ملفات المصادقة (auth)
require __DIR__.'/auth.php';
