<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Frame;
use App\Models\Photo;
use App\Models\PhotoSession;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $active = \App\Models\Event::active();
        $popular = PhotoSession::where('status', 'completed')->selectRaw('frame_id, count(*) c')->groupBy('frame_id')->orderByDesc('c')->with('frame')->limit(5)->get();

        return view('admin.dashboard', [
            'stats' => [
                'Sesi selesai' => PhotoSession::where('status', 'completed')->count(),
                'Pengunjung kegiatan ini' => $active ? PhotoSession::where('event_id', $active->id)->where('status', 'completed')->count() : 0,
                'Selesai hari ini' => PhotoSession::where('status', 'completed')->where('created_at', '>=', now('Asia/Jakarta')->startOfDay()->utc())->count(),
                'Frame di kiosk' => $active ? $active->frames()->where('frames.is_active', true)->wherePivot('is_visible', true)->count() : 0,
            ],
            'popular' => $popular,
            'active' => $active,
            'perEvent' => \App\Models\Event::withCount(['sessions' => fn ($q) => $q->where('status', 'completed')])->orderByDesc('is_active')->orderByDesc('sessions_count')->get(),
            'recent' => PhotoSession::with('frame')->where('status', 'completed')->latest()->limit(8)->get(),
        ]);
    }

    public function frames()
    {
        $events = \App\Models\Event::with(['frames' => fn ($q) => $q->orderBy('event_frame.sort_order')])->orderByDesc('is_active')->orderBy('name')->get();
        $loose = Frame::whereDoesntHave('events')->orderBy('sort_order')->get();

        return view('admin.frames', compact('events', 'loose'));
    }

    public function toggleFrame(Frame $frame)
    {
        $frame->update(['is_active' => ! $frame->is_active]);

        return back()->with('ok', "Frame \"{$frame->name}\" ".($frame->is_active ? 'diaktifkan' : 'dinonaktifkan').'.');
    }

    public function createFrame()
    {
        return view('admin.frame-create', ['events' => \App\Models\Event::orderByDesc('is_active')->orderBy('name')->get()]);
    }

    public function storeFrame(Request $request)
    {
        $data = $this->frameData($request, true);
        $frame = Frame::create($data + ['sort_order' => Frame::max('sort_order') + 1]);
        if ($event = \App\Models\Event::find($request->input('event_id'))) {
            $event->frames()->attach($frame->id, ['is_visible' => true, 'sort_order' => (int) $event->frames()->max('event_frame.sort_order') + 1]);
        }
        $msg = "Frame \"{$frame->name}\" ditambahkan".($event ? " ke {$event->name}." : ' ke Bank Frame.');
        session()->flash('ok', $msg);

        $to = $event ? route('admin.events.show', $event) : route('admin.frames');

        return $request->expectsJson() ? response()->json(['redirect' => $to]) : redirect($to);
    }

    public function editFrame(Frame $frame)
    {
        $frame->load('events')->loadCount('sessions');

        return view('admin.frame-edit', compact('frame'));
    }

    public function updateFrame(Request $request, Frame $frame)
    {
        $frame->update($this->frameData($request, false));
        session()->flash('ok', "Frame \"{$frame->name}\" disimpan.");

        return $request->expectsJson() ? response()->json(['redirect' => route('admin.frames.edit', $frame)]) : back();
    }

    public function destroyFrame(Frame $frame)
    {
        abort_if($frame->sessions()->exists(), 422, 'Frame sudah dipakai sesi foto.');
        foreach ([$frame->image_path, $frame->thumbnail_path] as $p) {
            if (str_starts_with($p, 'media/')) {
                Storage::disk('public')->delete(substr($p, 6));
            }
        }
        $frame->events()->detach();
        $frame->delete();

        return redirect()->route('admin.frames')->with('ok', 'Frame dihapus.');
    }

    private function frameData(Request $request, bool $new): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'image' => ($new ? 'required' : 'nullable').'|image|mimes:png|dimensions:width=1200,height=1800|max:8192',
            'thumb' => 'nullable|image|mimes:png|max:2048',
            'slots' => 'required|json',
            'event_id' => 'nullable|exists:events,id',
        ], ['image.dimensions' => 'Ukuran frame harus 1200×1800 px.', 'image.required' => 'Pilih file PNG frame.']);
        $slots = json_decode($data['slots'], true);
        validator(['slots' => $slots], [
            'slots' => 'required|array|min:1|max:10',
            'slots.*.x' => 'required|integer|min:0|max:1200',
            'slots.*.y' => 'required|integer|min:0|max:1800',
            'slots.*.w' => 'required|integer|min:10|max:1200',
            'slots.*.h' => 'required|integer|min:10|max:1800',
            'slots.*.r' => 'nullable|numeric|between:-45,45',
        ], ['slots.min' => 'Tambahkan minimal 1 slot foto.', 'slots.max' => 'Maksimal 10 slot foto.'])->validate();

        $out = ['name' => $data['name'], 'slots' => $slots];
        if ($request->hasFile('image')) {
            $out['image_path'] = 'media/'.$request->file('image')->store('frames-upload', 'public');
            $out['thumbnail_path'] = $request->hasFile('thumb') ? 'media/'.$request->file('thumb')->store('frames-upload', 'public') : $out['image_path'];
        }

        return $out;
    }

    public function settings()
    {
        return view('admin.settings', ['s' => Setting::all_()]);
    }

    public function saveSettings(Request $request)
    {
        $request->merge(['live_enabled' => $request->boolean('live_enabled') ? 1 : 0]);
        $data = $request->validate([
            'countdown_seconds' => 'required|integer|between:1,30',
            'extra_takes' => 'required|integer|between:0,4',
            'max_retakes' => 'required|integer|between:0,10',
            'live_enabled' => 'required|boolean',
            'idle_timeout' => 'required|integer|between:15,600',
            'download_expiry_days' => 'required|integer|between:1,365',
        ]);
        foreach ($data as $k => $v) {
            Setting::updateOrCreate(['key' => $k], ['value' => $v]);
        }

        return back()->with('ok', 'Pengaturan disimpan.');
    }

    public function gallery()
    {
        $q = request('q');
        $eventId = request('event');

        return view('admin.gallery', [
            'q' => $q,
            'eventId' => $eventId,
            'events' => \App\Models\Event::orderByDesc('is_active')->orderBy('name')->get(['id', 'name']),
            'sessions' => PhotoSession::with('frame', 'event')->where('status', 'completed')
                ->when($q, fn ($w) => $w->where('visitor_name', 'like', "%{$q}%"))
                ->when($eventId, fn ($w) => $w->where('event_id', $eventId))
                ->latest()->paginate(24)->withQueryString(),
        ]);
    }

    public function destroySession(PhotoSession $session)
    {
        Storage::disk('public')->deleteDirectory("sessions/{$session->token}");
        $session->delete();

        return back()->with('ok', 'Sesi dihapus.');
    }

    public function users()
    {
        return view('admin.users', ['users' => User::where('role', 'operator')->withCount(['sessions' => fn ($q) => $q->where('status', 'completed')])->orderBy('name')->get()]);
    }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
        ]);
        User::create($data + ['role' => 'operator', 'password' => Hash::make($data['password'])]);

        return back()->with('ok', 'Operator ditambahkan.');
    }

    public function toggleUser(User $user)
    {
        abort_if($user->id === auth()->id(), 422, 'Tidak bisa menonaktifkan akun sendiri.');
        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('ok', 'Status user diperbarui.');
    }

    public function destroyUser(User $user)
    {
        abort_if($user->id === auth()->id() || $user->role === 'admin', 422, 'Akun admin tidak bisa dihapus dari sini.');
        $user->delete();

        return back()->with('ok', "Operator {$user->name} dihapus. Foto hasil sesinya tetap tersimpan.");
    }

    public function resetPassword(Request $request, User $user)
    {
        $data = $request->validate(['password' => 'required|string|min:8']);
        $user->update(['password' => Hash::make($data['password'])]);

        return back()->with('ok', "Password {$user->name} diganti.");
    }

    public function account()
    {
        return view('admin.account', ['user' => auth()->user()]);
    }

    public function saveAccount(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'current_password' => 'required|current_password',
            'password' => 'nullable|string|min:8|confirmed',
        ], ['current_password.current_password' => 'Password saat ini salah.']);
        $user->update(['name' => $data['name'], 'email' => $data['email']] + ($data['password'] ? ['password' => Hash::make($data['password'])] : []));

        return back()->with('ok', 'Akun diperbarui.');
    }
}
