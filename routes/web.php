
<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminPropertyController;
use App\Http\Controllers\AdminSettingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;


Route::redirect('/', '/id');

Route::prefix('{locale}')
    ->where(['locale' => 'id|en'])
    ->middleware(SetLocale::class)
    ->group(function () {

        Route::get('/', [HomeController::class, 'index'])->name('home');

        Route::get('/detail/{slug}', [HomeController::class, 'show'])->name('property.detail');
    });

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.process');

Route::get('/property/{id}/click-wa', [HomeController::class, 'clickWhatsApp'])->name('property.click-wa');

Route::middleware(['admin.auth'])->group(function () {

    Route::get('/dashboard', [AdminController::class, 'index'])
        ->name('admin.dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {

        Route::resource('properties', AdminPropertyController::class)
            ->except(['show']);

        Route::post('/properties/{id}/toggle', [AdminPropertyController::class, 'toggle'])
            ->name('properties.toggle');

        Route::get('/settings', [AdminSettingController::class, 'index'])
            ->name('settings.index');

        Route::post('/settings', [AdminSettingController::class, 'update'])
            ->name('settings.update');

        Route::post('/settings/password', [AdminSettingController::class, 'updatePassword'])
            ->name('settings.password');
    });

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
