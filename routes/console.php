<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Bersihkan sesi yang ditinggal (>10 menit) dan file kedaluwarsa
\Illuminate\Support\Facades\Schedule::call(function () {
    \App\Models\PhotoSession::where('status', 'in_progress')->where('created_at', '<', now()->subMinutes(10))->update(['status' => 'abandoned']);
    \App\Models\PhotoSession::where(fn ($q) => $q->where('status', 'abandoned')->orWhere('expires_at', '<', now()))
        ->each(function ($s) {
            \Illuminate\Support\Facades\Storage::disk('public')->deleteDirectory("sessions/{$s->token}");
            $s->delete();
        });
})->hourly();
