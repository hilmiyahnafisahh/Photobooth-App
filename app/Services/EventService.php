<?php

namespace App\Services;

use App\Models\Event;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EventService
{
    /** Hanya satu kegiatan aktif. Kegiatan lain cukup di-off (QR-nya tetap berfungsi). */
    public function activate(Event $event): void
    {
        if (! $event->visibleFrames()->exists()) {
            throw ValidationException::withMessages(['event' => 'Kegiatan belum punya frame yang ditampilkan.']);
        }

        DB::transaction(function () use ($event) {
            Event::where('id', '!=', $event->id)->where('is_active', true)->update(['is_active' => false]);
            $event->update(['is_active' => true, 'activated_at' => now()]);
        });
    }

    public function deactivate(Event $event): void
    {
        $event->update(['is_active' => false]);
    }
}
