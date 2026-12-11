<?php

namespace App\Http\Controllers;

use App\Models\Frame;
use App\Models\PhotoSession;
use App\Models\Setting;
use App\Services\PhotoSessionService;
use Illuminate\Http\Request;

class KioskController extends Controller
{
    public function __construct(private PhotoSessionService $svc) {}

    public function index()
    {
        $frames = Frame::where('is_active', true)->orderBy('sort_order')->get()->map(fn ($f) => [
            'id' => $f->id, 'name' => $f->name,
            'image' => asset($f->image_path), 'thumb' => asset($f->thumbnail_path),
            'slots' => $f->slots, 'count' => $f->slotCount(),
        ]);

        return view('kiosk', ['frames' => $frames, 'settings' => Setting::all_()]);
    }

    public function start(Request $request)
    {
        $data = $request->validate([
            'frame_id' => 'required|exists:frames,id',
            'visitor_name' => ['required', 'string', 'min:2', 'max:60', 'regex:/^[\pL\pN .,\'&-]+$/u'],
        ], [
            'visitor_name.required' => 'Nama wajib diisi.',
            'visitor_name.regex' => 'Nama hanya boleh huruf, angka, spasi, dan tanda . , \' & -',
        ]);
        $frame = Frame::where('is_active', true)->findOrFail($data['frame_id']);

        return response()->json($this->svc->state($this->svc->start($frame, $request->user()?->id, trim(preg_replace('/\s+/', ' ', $data['visitor_name'])))));
    }

    public function take(Request $request, PhotoSession $session)
    {
        $data = $request->validate([
            'slot' => 'required|integer|min:0',
            'photo' => 'required|image|mimes:jpg,jpeg,png|max:8192',
        ]);

        return response()->json($this->svc->storeTake($session, (int) $data['slot'], $data['photo']));
    }

    public function finish(Request $request, PhotoSession $session)
    {
        $data = $request->validate([
            'final' => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'gif' => 'nullable|file|mimes:gif|max:20480',
        ]);
        $this->svc->finish($session, $data['final'], $data['gif'] ?? null);

        // URL publik untuk QR (bisa diakses HP pengunjung), atur PUBLIC_URL di .env
        $base = rtrim(config('app.public_url') ?: url('/'), '/');

        return response()->json([
            'download_url' => $base.'/p/'.$session->token,
            'expires_at' => $session->expires_at->translatedFormat('d M Y'),
            'qr_dummy' => (bool) config('app.qr_dummy'),
        ]);
    }
}
