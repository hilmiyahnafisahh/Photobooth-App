<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\KioskController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'show'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman download publik (pakai token)
Route::middleware('throttle:qr')->group(function () {
    Route::get('/p/{session}', [DownloadController::class, 'show'])->name('download');
    Route::get('/p/{session}/file', [DownloadController::class, 'file'])->name('download.file');
    Route::get('/p/{session}/gif', [DownloadController::class, 'gif'])->name('download.gif');
    Route::get('/p/{session}/live', [DownloadController::class, 'live'])->name('download.live');
    Route::get('/p/{session}/view/{kind}', [DownloadController::class, 'view'])->whereIn('kind', ['final', 'live', 'gif'])->name('download.view');
    Route::get('/p/{session}/raw/{photo}', [DownloadController::class, 'raw'])->name('download.raw');
});
Route::middleware('throttle:300,1')->group(function () {
    Route::get('/media/{path}', [DownloadController::class, 'media'])->where('path', '.*')->name('media');
});

// Kiosk: dibuka operator/admin
Route::middleware(['auth', 'active', 'operator.session'])->group(function () {
    Route::get('/', [KioskController::class, 'index'])->name('kiosk');
    Route::get('/kiosk/active-event', [KioskController::class, 'activeEvent'])->name('kiosk.active');
    Route::post('/kiosk/sessions', [KioskController::class, 'start'])->name('kiosk.start');
    Route::post('/kiosk/sessions/{session}/take', [KioskController::class, 'take'])->middleware('throttle:120,1')->name('kiosk.take');
    Route::post('/kiosk/sessions/{session}/finish', [KioskController::class, 'finish'])->name('kiosk.finish');
});

Route::middleware(['auth', 'active', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/events', [EventController::class, 'index'])->name('events');
    Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
    Route::post('/events', [EventController::class, 'store'])->name('events.store');
    Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
    Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');
    Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');
    Route::get('/events/{event}/zip', [EventController::class, 'zip'])->name('events.zip');
    Route::post('/events/{event}/activate', [EventController::class, 'activate'])->name('events.activate');
    Route::post('/events/{event}/deactivate', [EventController::class, 'deactivate'])->name('events.deactivate');
    Route::post('/events/{event}/frames', [EventController::class, 'attachFrames'])->name('events.frames.attach');
    Route::patch('/events/{event}/frames/{frame}', [EventController::class, 'updateFrame'])->name('events.frames.update');
    Route::delete('/events/{event}/frames/{frame}', [EventController::class, 'detachFrame'])->name('events.frames.detach');
    Route::post('/categories', [EventController::class, 'storeCategory'])->name('categories.store');
    Route::delete('/categories/{category}', [EventController::class, 'destroyCategory'])->name('categories.destroy');
    Route::get('/frames', [AdminController::class, 'frames'])->name('frames');
    Route::get('/frames/create', [AdminController::class, 'createFrame'])->name('frames.create');
    Route::post('/frames', [AdminController::class, 'storeFrame'])->name('frames.store');
    Route::get('/frames/{frame}/edit', [AdminController::class, 'editFrame'])->name('frames.edit');
    Route::put('/frames/{frame}', [AdminController::class, 'updateFrame'])->name('frames.update');
    Route::delete('/frames/{frame}', [AdminController::class, 'destroyFrame'])->name('frames.destroy');
    Route::patch('/frames/{frame}/toggle', [AdminController::class, 'toggleFrame'])->name('frames.toggle');
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::put('/settings', [AdminController::class, 'saveSettings'])->name('settings.save');
    Route::get('/gallery', [AdminController::class, 'gallery'])->name('gallery');
    Route::delete('/sessions/{session}', [AdminController::class, 'destroySession'])->name('sessions.destroy');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::patch('/users/{user}/toggle', [AdminController::class, 'toggleUser'])->name('users.toggle');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    Route::patch('/users/{user}/password', [AdminController::class, 'resetPassword'])->name('users.password');
    Route::get('/account', [AdminController::class, 'account'])->name('account');
    Route::put('/account', [AdminController::class, 'saveAccount'])->name('account.save');
});
