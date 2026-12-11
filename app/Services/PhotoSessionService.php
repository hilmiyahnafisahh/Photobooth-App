<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Frame;
use App\Models\Photo;
use App\Models\PhotoSession;
use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PhotoSessionService
{
    public function start(Event $event, Frame $frame, ?int $operatorId, string $visitorName): PhotoSession
    {
        $s = $event->rules();

        return PhotoSession::create([
            'token' => Str::random(32),
            'visitor_name' => $visitorName,
            'event_id' => $event->id,
            'frame_id' => $frame->id,
            'operator_id' => $operatorId,
            'countdown_seconds' => $s['countdown_seconds'],
            'max_takes' => Event::totalTakes($frame->slotCount(), $s['extra_takes']),
            'extra_takes' => $s['extra_takes'],
            'max_retakes' => $s['max_retakes'],
            'expires_at' => now()->addDays($s['download_expiry_days']),
        ]);
    }

    /** Simpan foto untuk slot. Slot yang sudah terisi = retake. */
    public function storeTake(PhotoSession $session, int $slot, UploadedFile $file): array
    {
        $this->ensureInProgress($session);

        if ($slot < 0 || $slot >= $session->totalTakes()) {
            $this->fail('slot', 'Nomor foto tidak valid.');
        }

        $existing = $session->photos()->where('slot_index', $slot)->first();
        $isRetake = (bool) $existing;

        if ($isRetake && $session->retake_used >= $session->max_retakes) {
            $this->fail('retake', "Jatah retake sudah habis ({$session->max_retakes}x).");
        }
        if (! $isRetake && $session->take_count >= $session->totalTakes()) {
            $this->fail('take', 'Jumlah take sudah maksimal.');
        }

        $path = $file->storeAs("sessions/{$session->token}/raw", "{$slot}-".Str::random(6).'.jpg', 'public');

        if ($isRetake) {
            $existing->update(['is_active' => false]);
            $session->increment('retake_used');
        } else {
            $session->increment('take_count');
        }

        Photo::create(['photo_session_id' => $session->id, 'slot_index' => $slot, 'path' => $path]);

        return $this->state($session->fresh());
    }

    public function finish(PhotoSession $session, UploadedFile $final, ?UploadedFile $gif = null, ?UploadedFile $live = null): PhotoSession
    {
        $this->ensureInProgress($session);

        if ($session->photos()->count() < $session->totalTakes()) {
            $this->fail('final', 'Masih ada slot foto yang kosong.');
        }

        $path = $final->storeAs("sessions/{$session->token}", 'final.jpg', 'public');
        $gifPath = $gif?->storeAs("sessions/{$session->token}", 'live.gif', 'public');
        $livePath = null;
        if ($live) {
            $ext = strtolower($live->getClientOriginalExtension()) === 'mp4' ? 'mp4' : 'webm';
            $livePath = $live->storeAs("sessions/{$session->token}", "live.$ext", 'public');
        }
        $session->update(['final_path' => $path, 'gif_path' => $gifPath, 'live_path' => $livePath, 'status' => 'completed']);

        return $session;
    }

    public function state(PhotoSession $s): array
    {
        return [
            'token' => $s->token,
            'visitor_name' => $s->visitor_name,
            'status' => $s->status,
            'take_count' => $s->take_count,
            'total_takes' => $s->totalTakes(),
            'retake_used' => $s->retake_used,
            'retake_left' => max(0, $s->max_retakes - $s->retake_used),
            'countdown_seconds' => $s->countdown_seconds,
        ];
    }

    private function ensureInProgress(PhotoSession $s): void
    {
        if ($s->status !== 'in_progress') {
            $this->fail('status', 'Sesi sudah selesai.');
        }
    }

    private function fail(string $key, string $msg): never
    {
        throw ValidationException::withMessages([$key => $msg]);
    }
}
