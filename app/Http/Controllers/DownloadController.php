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

        return view('download', ['session' => $session->load('photos', 'frame')]);
    }

    public function file(PhotoSession $session)
    {
        abort_unless($session->final_path, 404);
        abort_if($session->expires_at && $session->expires_at->isPast(), 410);

        return Storage::disk('public')->download($session->final_path, "expo-capstone-{$session->id}.jpg");
    }

    public function gif(PhotoSession $session)
    {
        abort_unless($session->gif_path, 404);
        abort_if($session->expires_at && $session->expires_at->isPast(), 410);

        return Storage::disk('public')->download($session->gif_path, "expo-capstone-{$session->id}.gif");
    }
}
