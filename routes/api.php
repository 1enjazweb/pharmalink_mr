<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SupplierController;
use App\Http\Controllers\Api\PharmacyController;
use App\Http\Controllers\Api\OrderController;

// ✅ المصادقة (تسجيل - تسجيل دخول)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ✅ تتطلب توثيق باستخدام sanctum أو token
Route::middleware('auth:sanctum')->group(function () {

    // ✅ معلومات المستخدم الحالي
    Route::get('/user', function () {
        return response()->json(auth()->user());
    });

    // ✅ تسجيل الخروج
    Route::post('/logout', [AuthController::class, 'logout']);

    // ✅ المورد
    Route::middleware('role:supplier')->prefix('supplier')->group(function () {
        Route::get('/medicines', [SupplierController::class, 'index']);
        Route::post('/medicines', [SupplierController::class, 'store']);
        Route::put('/medicines/{id}', [SupplierController::class, 'update']);
        Route::delete('/medicines/{id}', [SupplierController::class, 'destroy']);

        // الطلبات الواردة
        Route::get('/orders', [OrderController::class, 'indexForSupplier']);
        Route::patch('/orders/{id}/status', [OrderController::class, 'updateStatus']);
    });

    // ✅ الصيدلية
    Route::middleware('role:pharmacy')->prefix('pharmacy')->group(function () {
        Route::get('/medicines', [PharmacyController::class, 'index']);
        Route::post('/orders', [PharmacyController::class, 'store']);
        Route::get('/orders', [PharmacyController::class, 'myOrders']);
    });
});
