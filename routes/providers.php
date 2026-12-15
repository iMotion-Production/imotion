<?php

use App\Http\Controllers\Provider\AdminController;
use App\Http\Controllers\Provider\AuthController;
use App\Http\Controllers\Provider\DashboardController;
use App\Http\Controllers\Provider\ProfileController;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\EnsureMailCanSend;
use App\Http\Middleware\ForceProviderHttps;
use Illuminate\Support\Facades\Route;

// Printing provider portal: these routes exist only on config('providers.host').
Route::domain(config('providers.host'))->middleware(ForceProviderHttps::class)->name('provider.')->group(function () {
    Route::redirect('/', '/dashboard')->name('root');
    Route::view('/privacy', 'provider.privacy')->name('privacy');

    Route::middleware('guest:provider')->group(function () {
        Route::middleware(EnsureMailCanSend::class)->group(function () {
            Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
            Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,10')->name('register.store');
            Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('password.request');
            Route::post('/forgot-password', [AuthController::class, 'sendReset'])->middleware('throttle:5,10')->name('password.email');
        });
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.attempt');
        Route::get('/reset-password/{token}', [AuthController::class, 'showReset'])->name('password.reset');
        Route::post('/reset-password', [AuthController::class, 'reset'])->middleware('throttle:5,1')->name('password.update');
    });

    Route::middleware('auth:provider')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/email/verify', [AuthController::class, 'notice'])->name('verification.notice');
        Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verify'])->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
        Route::post('/email/resend', [AuthController::class, 'resend'])->middleware([EnsureMailCanSend::class, 'throttle:3,10'])->name('verification.send');

        Route::middleware('verified:provider.verification.notice')->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
            Route::get('/dashboard/export', [DashboardController::class, 'export'])->middleware('throttle:30,1')->name('dashboard.export');
            // Menu entries that have no feature behind them yet.
            foreach (collect(config('providers.menu'))->flatMap(fn (array $item) => $item['children'] ?? [$item]) as $item) {
                if (! in_array($item['path'], ['dashboard', 'profile'], true)) {
                    Route::view('/'.$item['path'], 'provider.soon', ['title' => $item['label']])->name('soon.'.str_replace('/', '.', $item['path']));
                }
            }
            Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
            Route::post('/profile', [ProfileController::class, 'update'])->middleware('throttle:20,1')->name('profile.update');
        });
    });

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/login', [AdminController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminController::class, 'login'])->middleware('throttle:5,1')->name('login.attempt');

        Route::middleware(['auth:web', EnsureAdmin::class])->group(function () {
            Route::get('/', [AdminController::class, 'index'])->name('index');
            Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
            Route::post('/providers/{provider}/approve', [AdminController::class, 'approve'])->name('approve');
            Route::post('/providers/{provider}/suspend', [AdminController::class, 'suspend'])->name('suspend');
        });
    });
});
