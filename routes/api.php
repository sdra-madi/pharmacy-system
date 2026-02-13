<?php

use App\Http\Controllers\Api\Auth\ForgotPasswordController;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\LogoutController;
use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\Auth\VerifyEmailController;
use App\Http\Controllers\Api\MedicineController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PharmacyController;
use App\Http\Controllers\Api\WarehouseBatchController;
use App\Http\Controllers\Api\WarehouseController;
use App\Http\Controllers\Api\WarehouseMedicineController;
use App\Http\Controllers\Api\WarehouseOrderController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [RegisterController::class, 'register']);
Route::post('/verify_email', [VerifyEmailController::class, 'verifyEmail']);
Route::post('/login', [LoginController::class, 'login']);
Route::post('/forgot_password', [ForgotPasswordController::class, 'sendOtp']);
Route::post('/reset_password', [ForgotPasswordController::class, 'reset']);
Route::middleware('auth:sanctum')->post('/logout', [LogoutController::class, 'logout']);

Route::middleware(['auth:sanctum', 'role:pharmacy'])->group(function () {

    // المستودعات
    Route::get('/warehouses', [WarehouseController::class, 'index']);

    // أدوية مستودع معين
    Route::get('/warehouse/{id}/medicines', [MedicineController::class, 'byWarehouse']);

    // الطلبات
    Route::post('/orders', [OrderController::class, 'store']); // إنشاء طلب
    Route::get('/orders', [OrderController::class, 'index']); // عرض كل الطلبات للصيدلية
    //Route::get('/orders/{id}', [OrderController::class, 'show']); // تفاصيل طلب محدد
    Route::post('/orders/{id}/cancel', [OrderController::class, 'cancel']); // إلغاء الطلب قبل القبول

    // البحث
    Route::get('/search/warehouses', [PharmacyController::class, 'searchWarehouses']);
    Route::get('/search/medicines', [PharmacyController::class, 'searchMedicines']);

    // تعديل المعلومات الشخصية
    Route::put('/profile', [PharmacyController::class, 'updateProfile']);
    Route::get('/profile', [PharmacyController::class, 'profile']);
});
Route::middleware(['auth:sanctum', 'role:warehouse'])->group(function () {

    // manage medicines
    Route::get('/warehouse/medicines', [WarehouseMedicineController::class, 'index']);
    Route::post('/warehouse/medicines', [WarehouseMedicineController::class, 'store']);
    Route::put('/warehouse/medicines/{id}', [WarehouseMedicineController::class, 'update']);
    Route::delete('/warehouse/medicines/{id}', [WarehouseMedicineController::class, 'destroy']);

    //manage batches for medicine
    Route::post('/warehouse/medicines/{medicineId}/batches', [WarehouseBatchController::class, 'store']);
    Route::put('/warehouse/batches/{batchId}', [WarehouseBatchController::class, 'update']);
    Route::delete('/warehouse/batches/{batchId}', [WarehouseBatchController::class, 'destroy']);
    Route::get('/warehouse/medicines/{medicineId}/batches', [WarehouseBatchController::class, 'index']);

    //manage orders
    Route::get('/warehouse/orders', [WarehouseOrderController::class, 'index']);
    Route::get('/warehouse/orders/{id}', [WarehouseOrderController::class, 'show']);

    Route::post('/warehouse/orders/{id}/accept', [WarehouseOrderController::class, 'accept']);
    Route::post('/warehouse/orders/{id}/reject', [WarehouseOrderController::class, 'reject']);

    Route::post('/warehouse/orders/{id}/status', [WarehouseOrderController::class, 'updateStatus']);
});
