<?php

use App\Http\Controllers\Api\Auth\RegisterController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

Route::get('/', function () {
    return Inertia::render('Home', []);
})->name('home');

Route::get('/login', fn() => Inertia::render('Auth/Login'))->name('login');

Route::get('/register', fn() => Inertia::render('Auth/Register'))->name('register');

Route::get('/warehouses', function () {
    return Inertia::render('Warehouses/Index');
})->name('warehouses.index');
Route::get('/verify-email', function () {
    return Inertia::render('Auth/VerifyEmail');
})->name('verify.email');
Route::middleware(['auth:sanctum', 'role:pharmacy'])->group(function () {
     Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    // مسار لعرض أدوية مستودع معين
    Route::get('/warehouse/{id}/medicines', function ($id) {
        // سنمرر الـ ID للصفحة عبر الـ URL
        return Inertia::render('Medicines/ByWarehouse', ['warehouseId' => $id]);
    })->name('warehouse.medicines');
});