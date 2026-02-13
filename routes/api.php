<?php

use App\Http\Controllers\Api\Auth\ForgotPasswordController;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\LogoutController;
use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\Auth\VerifyEmailController;
use App\Http\Controllers\Api\MedicineController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PharmacyController;
use App\Http\Controllers\Api\WarehouseController;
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

