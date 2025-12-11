<?php

use App\Filament\Pages\Payment;
use App\Http\Controllers\Auth\ForgotPasswordController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\RazorpayController;

Route::get('/', function () {

    $tenant = session('tenant');

    return view('welcome', [
        'tenant' => $tenant,
    ]);
});

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout']);

Route::get('/forgot-password', [ForgotPasswordController::class, 'show'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'send'])->name('password.email');

Route::get('/reset-password/{token}', [ResetPasswordController::class, 'show'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');

Route::get('/company/{company}/subscribe', [RazorpayController::class, 'subscribe'])->name('company.subscribe');
Route::post('/company/create-order', [RazorpayController::class, 'createCompanyOrder'])->name('razorpay.createOrder');
Route::post('/webhook/razorpay', [RazorpayController::class, 'webhook']);


