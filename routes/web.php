<?php

use App\Http\Controllers\Admin\LinkController as AdminLinkController;
use App\Http\Controllers\Admin\ScheduleController as AdminScheduleController;
use App\Http\Controllers\Admin\SubscriberController as AdminSubscriberController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SubscriberController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public routes
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'index'])->name('home');
Route::get('/schedule', [PageController::class, 'schedule'])->name('schedule');
Route::post('/subscribe', [SubscriberController::class, 'store'])->name('subscribe');

/*
|--------------------------------------------------------------------------
| Admin routes (butuh login — pake Laravel Breeze/Fortify/Jetstream buat auth-nya)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.links.index');
    })->name('dashboard');

    Route::resource('links', AdminLinkController::class)->except(['show']);
    Route::resource('schedules', AdminScheduleController::class)->except(['show']);

    Route::get('subscribers', [AdminSubscriberController::class, 'index'])->name('subscribers.index');
    Route::get('subscribers/export', [AdminSubscriberController::class, 'export'])->name('subscribers.export');
    Route::delete('subscribers/{subscriber}', [AdminSubscriberController::class, 'destroy'])->name('subscribers.destroy');
});

// Auth routes (login/register) di-generate otomatis kalau install Laravel Breeze.
// Jalanin: composer require laravel/breeze --dev && php artisan breeze:install blade
require __DIR__.'/auth.php';
