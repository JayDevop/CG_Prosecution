<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CaptchaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Captcha Routes
|--------------------------------------------------------------------------
| These routes handle the Captcha functionality (image generation).
*/
Route::get('captcha-image', [CaptchaController::class, 'generateCaptcha'])
    ->name('captcha.image');

/*
|--------------------------------------------------------------------------
| reset credentials
|--------------------------------------------------------------------------
| These routes handle the reset the credential.
*/
Route::get('/secret/reset-password/{userId}', [AuthController::class, 'resetPassword']);

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
| All authentication-related routes are grouped under the "auth" prefix.
| Includes login, logout, and password force-change functionalities.
*/
Route::prefix('auth')->name('auth.')->group(function () {

    // Temporary check route for testing authentication
    Route::get('/', function () {
        return 'Welcome to Auth Route';
    })->name('index');

    // Show login form
    Route::get('login', [AuthController::class, 'login'])->name('login');

    // Handle login form submission
    Route::post('login-check', [AuthController::class, 'loginSubmit'])->name('loginSubmit');

    // Logout user
    Route::get('logout', [AuthController::class, 'logout'])->name('logout');

    // Force password change (currently not used)
    Route::get('force-password-change', [AuthController::class, 'forcePassword'])
        ->name('forcePassword');
});
