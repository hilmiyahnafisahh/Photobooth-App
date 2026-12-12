<?php

namespace App\Http\Controllers;

use App\Models\PhotoSession;
use Illuminate\Support\Facades\Storage;

class DownloadController extends Controller
{
    public function show(PhotoSession $session)
    {
        abort_unless($session->status === 'completed' && $session->final_path, 404);
        abort_if($session->expires_at && $session->expires_at->isPast(), 410, 'Link download sudah kedaluwarsa.');

        return view('download', ['session' => $session->load('photos', 'frame', 'event')]);
    }

    public function file(PhotoSession $session)
    {
        abort_unless($session->final_path, 404);
        abort_if($session->expires_at && $session->expires_at->isPast(), 410);

        return Storage::disk('public')->download($session->final_path, "photobooth-{$session->id}.jpg");
    }

    public function gif(PhotoSession $session)
    {
        abort_unless($session->gif_path, 404);
        abort_if($session->expires_at && $session->expires_at->isPast(), 410);

        return Storage::disk('public')->download($session->gif_path, "photobooth-{$session->id}.gif");
    }

    /** Tampilkan file sesi langsung dari aplikasi (tidak butuh link public/storage). */
    public function view(PhotoSession $session, string $kind)
    {
        $path = ['final' => $session->final_path, 'live' => $session->live_path, 'gif' => $session->gif_path][$kind] ?? null;

        return $this->inline($session, $path);
    }

    public function raw(PhotoSession $session, \App\Models\Photo $photo)
    {
        abort_unless($photo->photo_session_id === $session->id, 404);
        $res = $this->inline($session, $photo->path);
        if (request()->boolean('dl')) {
            $no = $session->photos->search(fn ($p) => $p->id === $photo->id) + 1;
            $res->setContentDisposition('attachment', sprintf('photobooth-%d-foto-%02d.%s', $session->id, $no, pathinfo($photo->path, PATHINFO_EXTENSION) ?: 'jpg'));
        }

        return $res;
    }

    /** File publik lain (frame upload admin, banner kegiatan). */
    public function media(string $path)
    {
        abort_unless(preg_match('#^(frames-upload|events)/[A-Za-z0-9._-]+$#', $path), 404);
        abort_unless(Storage::disk('public')->exists($path), 404);

        return response()->file(Storage::disk('public')->path($path), ['Cache-Control' => 'public, max-age=604800']);
    }

    private function inline(PhotoSession $session, ?string $path)
    {
        abort_unless($path && Storage::disk('public')->exists($path), 404);
        abort_if($session->expires_at && $session->expires_at->isPast(), 410);

        // BinaryFileResponse mendukung Range request → video bisa diputar di iPhone/Android
        return response()->file(Storage::disk('public')->path($path), ['Cache-Control' => 'private, max-age=86400']);
    }

    public function live(PhotoSession $session)
    {
        abort_unless($session->live_path, 404);
        abort_if($session->expires_at && $session->expires_at->isPast(), 410);

        return Storage::disk('public')->download($session->live_path, "photobooth-live-{$session->id}.".pathinfo($session->live_path, PATHINFO_EXTENSION));
    }
}
