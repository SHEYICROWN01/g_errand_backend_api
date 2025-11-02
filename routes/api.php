<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// --- Controller Imports ---
use App\Http\Controllers\Api\v1\Auth\RegisterController;
use App\Http\Controllers\Api\v1\Auth\EmailVerificationController;
use App\Http\Controllers\Api\v1\Auth\LoginController as CustomerLoginController;
use App\Http\Controllers\Api\v1\Auth\ReSendVerificationController as CustomerResendVerificationController;
use App\Http\Controllers\Api\v1\Auth\ForgotPasswordController as CustomerForgotPasswordController;
use App\Http\Controllers\Api\v1\Auth\ResetPasswordController as CustomerResetPasswordController;
use App\Http\Controllers\Api\v1\Rider\AuthController as RiderAuthController;
use App\Http\Controllers\Api\v1\Rider\LoginController as RiderLoginController;
use App\Http\Controllers\Api\v1\Rider\ForgotPasswordController as RiderForgotPasswordController;
use App\Http\Controllers\Api\v1\Rider\ResetPasswordController as RiderResetPasswordController;
use App\Http\Controllers\Api\v1\Rider\ResendVerificationController as RiderResendVerificationController;
use App\Http\Controllers\Api\v1\OrderController;
use App\Http\Controllers\Api\v1\Rider\VerificationController;
use App\Http\Controllers\Api\v1\Rider\RiderController;
use App\Http\Controllers\Api\v1\AppConfigController;
use App\Http\Controllers\Api\V1\CustomerController; // <-- FIX: Use correct namespace
use App\Http\Controllers\Api\v1\PaymentController; //

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::prefix('v1')->middleware(['apikey'])->group(function () {
    // --- App Configuration Endpoint ---
    Route::get('/app-config', [AppConfigController::class, '__invoke']);

    // --- Customer Authentication Routes ---
    Route::prefix('customer')->group(function () {
        Route::post('/register', [RegisterController::class, 'register']);
        Route::post('/verify-email', [RegisterController::class, 'verifyEmail']);
        Route::post('/login', [CustomerLoginController::class, 'login']);
        Route::post('/forgot-password', [CustomerForgotPasswordController::class, 'sendResetToken']);
        Route::post('/reset-password', [CustomerResetPasswordController::class, 'reset']);
        Route::post('/resend-verification', [CustomerResendVerificationController::class, 'resend']);

        // Protected customer routes, using the 'api' guard for JWT
        Route::middleware('auth:api')->group(function () {
            // FIX: Ensure this points to the correct CustomerController namespace
            Route::get('/profile-stats', [CustomerController::class, 'getProfileStats']);
            Route::get('/orders', [CustomerController::class, 'index']);
            Route::post('/orders', [OrderController::class, 'store']);
            Route::post('/payment-methods', [PaymentController::class, 'storeCard']);
            Route::post('/payment-methods/charge', [PaymentController::class, 'chargeCard']);
            Route::get('/paystack/callback', [PaymentController::class, 'handleCallback']);
            Route::post('/payment-methods/initialize', [PaymentController::class, 'initializeTransaction']);
        });
    });

    // --- Rider Authentication Routes ---
    Route::prefix('rider')->group(function () {
        Route::post('/register', [RiderAuthController::class, 'register']);
        Route::post('/verify-email', [RiderAuthController::class, 'verifyEmail']);
        Route::post('/login', [RiderLoginController::class, 'login']);
        Route::post('/forgot-password', [RiderForgotPasswordController::class, 'sendResetToken']);
        Route::post('/reset-password', [RiderResetPasswordController::class, 'reset']);
        Route::post('/resend-verification', [RiderResendVerificationController::class, 'resend']);

        // Protected rider routes, using the 'api' guard for JWT
        Route::middleware('auth:api')->group(function () {
            Route::get('/available-orders', [OrderController::class, 'getPendingOrders']);
            Route::get('/verification-status', [VerificationController::class, 'status']);
            Route::post('/submit-verification', [VerificationController::class, 'store']);
            Route::post('/set-status', [RiderController::class, 'setStatus']);
            Route::post('/orders/{order}/accept', [OrderController::class, 'accept']);
            Route::post('/orders/{order}/decline', [OrderController::class, 'decline']);
            Route::get('/accepted-orders', [OrderController::class, 'getAcceptedOrders']);
            Route::post('/orders/{order}/update-status', [OrderController::class, 'updateStatus']);
        });
    });
});