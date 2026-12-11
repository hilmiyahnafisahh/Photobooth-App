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

    public function live(PhotoSession $session)
    {
        abort_unless($session->live_path, 404);
        abort_if($session->expires_at && $session->expires_at->isPast(), 410);

        return Storage::disk('public')->download($session->live_path, "photobooth-live-{$session->id}.".pathinfo($session->live_path, PATHINFO_EXTENSION));
    }
}
