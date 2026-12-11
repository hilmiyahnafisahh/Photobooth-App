<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\KioskController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'show'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman download publik (pakai token)
Route::middleware('throttle:60,1')->group(function () {
    Route::get('/p/{session}', [DownloadController::class, 'show'])->name('download');
    Route::get('/p/{session}/file', [DownloadController::class, 'file'])->name('download.file');
    Route::get('/p/{session}/gif', [DownloadController::class, 'gif'])->name('download.gif');
});

// Kiosk: dibuka operator/admin
Route::middleware('auth')->group(function () {
    Route::get('/', [KioskController::class, 'index'])->name('kiosk');
    Route::post('/kiosk/sessions', [KioskController::class, 'start'])->name('kiosk.start');
    Route::post('/kiosk/sessions/{session}/take', [KioskController::class, 'take'])->middleware('throttle:120,1')->name('kiosk.take');
    Route::post('/kiosk/sessions/{session}/finish', [KioskController::class, 'finish'])->name('kiosk.finish');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/frames', [AdminController::class, 'frames'])->name('frames');
    Route::post('/frames', [AdminController::class, 'storeFrame'])->name('frames.store');
    Route::patch('/frames/{frame}/toggle', [AdminController::class, 'toggleFrame'])->name('frames.toggle');
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::put('/settings', [AdminController::class, 'saveSettings'])->name('settings.save');
    Route::get('/gallery', [AdminController::class, 'gallery'])->name('gallery');
    Route::delete('/sessions/{session}', [AdminController::class, 'destroySession'])->name('sessions.destroy');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::patch('/users/{user}/toggle', [AdminController::class, 'toggleUser'])->name('users.toggle');
});
