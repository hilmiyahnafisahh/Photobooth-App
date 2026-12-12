<?php

namespace App\Http\Controllers;

use App\Models\Event;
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
        // Admin tidak memakai tampilan kiosk; halaman utamanya dashboard
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return view('kiosk', ['payload' => $this->payload()]);
    }

    /** Dipolling kiosk untuk berganti kegiatan otomatis. */
    public function activeEvent()
    {
        return response()->json($this->payload());
    }

    private function payload(): array
    {
        $event = Event::active();
        if (! $event) {
            return ['event' => null, 'frames' => [], 'rules' => Setting::all_(), 'version' => 'none'];
        }
        $event->load('category');
        $rules = $event->rules();
        $frames = $event->visibleFrames()->get()->map(fn ($f) => [
            'id' => $f->id, 'name' => $f->name,
            'image' => asset($f->image_path), 'thumb' => asset($f->thumbnail_path),
            'slots' => $f->slots, 'count' => $f->slotCount(),
            'takes' => Event::totalTakes($f->slotCount(), $rules['extra_takes']),
        ])->values();

        return [
            'event' => [
                'id' => $event->id, 'name' => $event->name, 'tagline' => $event->tagline,
                'date_text' => $event->date_text, 'location' => $event->location, 'hashtag' => $event->hashtag,
                'category' => $event->category?->name, 'icon' => $event->category?->icon,
                'accent' => $event->accent(), 'banner' => $event->banner_path ? asset('media/'.$event->banner_path) : null,
            ],
            'frames' => $frames,
            'rules' => $rules,
            // berubah bila kegiatan / frame / aturan berubah → kiosk memuat ulang data
            'version' => md5(json_encode([$event->id, $event->updated_at, $frames->pluck('id'), $rules])),
        ];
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
        $event = Event::active();
        abort_unless($event, 409, 'Belum ada kegiatan aktif.');
        $frame = $event->visibleFrames()->where('frames.id', $data['frame_id'])->first();
        if (! $frame) {
            throw \Illuminate\Validation\ValidationException::withMessages(['frame_id' => 'Frame tidak tersedia di kegiatan ini.']);
        }

        return response()->json($this->svc->state($this->svc->start($event, $frame, $request->user()?->id, trim(preg_replace('/\s+/', ' ', $data['visitor_name'])))));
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
            'live' => 'nullable|file|mimetypes:video/webm,video/mp4,application/octet-stream|max:30720',
        ]);
        $this->svc->finish($session, $data['final'], $data['gif'] ?? null, $data['live'] ?? null);

        // URL publik untuk QR (bisa diakses HP pengunjung), atur PUBLIC_URL di .env
        $base = rtrim(config('app.public_url') ?: url('/'), '/');

        return response()->json([
            'download_url' => $base.'/p/'.$session->token,
            'expires_at' => $session->expires_at->timezone('Asia/Jakarta')->translatedFormat('d M Y'),
            'qr_dummy' => (bool) config('app.qr_dummy'),
        ]);
    }
}
