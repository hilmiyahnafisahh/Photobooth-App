<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Frame;
use App\Services\EventService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function __construct(private EventService $svc) {}

    public function index()
    {
        return view('admin.events', [
            'events' => Event::with('category')->withCount(['frames', 'sessions'])->orderByDesc('is_active')->latest()->get(),
            'categories' => EventCategory::withCount('events')->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.event-create', [
            'events' => Event::withCount('frames')->orderByDesc('is_active')->latest()->get(),
            'categories' => EventCategory::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate(['copy_frames_from' => 'nullable|exists:events,id', 'activate_now' => 'nullable|boolean']);
        $event = Event::create($this->validated($request) + ['slug' => $this->slug($request->input('name'))]);

        if ($src = Event::find($request->input('copy_frames_from'))) {
            $event->frames()->attach($src->frames->mapWithKeys(fn ($f) => [$f->id => ['is_visible' => $f->pivot->is_visible, 'sort_order' => $f->pivot->sort_order]])->all());
        }
        $msg = $event->frames()->exists() ? 'Kegiatan dibuat dengan '.$event->frames()->count().' frame.' : 'Kegiatan dibuat. Sekarang tambahkan frame-nya di bawah.';
        if ($request->boolean('activate_now')) {
            if ($event->visibleFrames()->exists()) {
                $this->svc->activate($event);
                $msg .= ' Sekarang tampil di kiosk.';
            } else {
                $msg .= ' Belum bisa tampil di kiosk karena belum ada frame.';
            }
        }

        return redirect()->route('admin.events.show', $event)->with('ok', $msg);
    }

    public function show(Event $event)
    {
        $event->load('category', 'frames');

        return view('admin.event-show', [
            'event' => $event,
            'categories' => EventCategory::orderBy('name')->get(),
            'available' => Frame::whereNotIn('id', $event->frames->pluck('id'))->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Event $event)
    {
        $event->update($this->validated($request, $event));

        return back()->with('ok', 'Kegiatan disimpan.');
    }

    public function destroy(Event $event)
    {
        if ($event->is_active) {
            return back()->withErrors(['event' => 'Nonaktifkan kegiatan dulu sebelum menghapus.']);
        }
        if ($event->sessions()->exists()) {
            return back()->withErrors(['event' => 'Kegiatan sudah punya sesi foto, tidak bisa dihapus (cukup biarkan off).']);
        }
        if ($event->banner_path) {
            Storage::disk('public')->delete($event->banner_path);
        }
        $event->delete();

        return redirect()->route('admin.events')->with('ok', 'Kegiatan dihapus.');
    }

    /** Unduh semua hasil sesi kegiatan dalam satu ZIP (foto jadi, Live, GIF). */
    public function zip(Event $event)
    {
        $sessions = $event->sessions()->where('status', 'completed')->orderBy('id')->get();
        if ($sessions->isEmpty()) {
            return back()->withErrors(['event' => 'Belum ada foto di kegiatan ini.']);
        }
        $disk = Storage::disk('public');
        $tmp = tempnam(sys_get_temp_dir(), 'zip');
        $zip = new \ZipArchive;
        $zip->open($tmp, \ZipArchive::OVERWRITE);
        foreach ($sessions as $s) {
            $name = sprintf('%04d-%s', $s->id, Str::slug($s->visitor_name ?: 'tanpa-nama'));
            foreach (['final_path' => 'foto', 'live_path' => 'live', 'gif_path' => 'gif'] as $col => $label) {
                if ($s->$col && $disk->exists($s->$col)) {
                    $zip->addFile($disk->path($s->$col), "$name/$label.".pathinfo($s->$col, PATHINFO_EXTENSION));
                }
            }
        }
        $zip->close();

        return response()->download($tmp, 'photobooth-'.$event->slug.'-'.now()->timezone('Asia/Jakarta')->format('Ymd-His').'.zip')->deleteFileAfterSend();
    }

    public function activate(Event $event)
    {
        $this->svc->activate($event);

        return back()->with('ok', "\"{$event->name}\" sekarang tampil di kiosk. Kegiatan lain di-off (QR-nya tetap berfungsi).");
    }

    public function deactivate(Event $event)
    {
        $this->svc->deactivate($event);

        return back()->with('ok', "\"{$event->name}\" di-off dari kiosk.");
    }

    public function attachFrames(Request $request, Event $event)
    {
        $data = $request->validate(['frames' => 'required|array|min:1', 'frames.*' => 'integer|exists:frames,id']);
        $order = (int) $event->frames()->max('event_frame.sort_order');
        foreach ($data['frames'] as $id) {
            $event->frames()->syncWithoutDetaching([$id => ['is_visible' => true, 'sort_order' => ++$order]]);
        }

        return back()->with('ok', count($data['frames']).' frame ditambahkan ke kegiatan.');
    }

    public function updateFrame(Request $request, Event $event, Frame $frame)
    {
        $pivot = $event->frames()->where('frames.id', $frame->id)->firstOrFail()->pivot;
        $data = $request->validate(['is_visible' => 'sometimes|boolean', 'move' => 'sometimes|in:up,down']);

        if (array_key_exists('is_visible', $data)) {
            $event->frames()->updateExistingPivot($frame->id, ['is_visible' => $data['is_visible']]);
        }
        if (isset($data['move'])) {
            $list = $event->frames()->get()->pluck('id')->values();
            $i = $list->search($frame->id);
            $j = $data['move'] === 'up' ? $i - 1 : $i + 1;
            if ($j >= 0 && $j < $list->count()) {
                [$list[$i], $list[$j]] = [$list[$j], $list[$i]];
                foreach ($list as $pos => $id) {
                    $event->frames()->updateExistingPivot($id, ['sort_order' => $pos]);
                }
            }
        }
        $event->touch();

        return back();
    }

    public function detachFrame(Event $event, Frame $frame)
    {
        if ($event->is_active && $event->visibleFrames()->count() === 1 && $event->visibleFrames()->where('frames.id', $frame->id)->exists()) {
            return back()->withErrors(['event' => 'Kegiatan aktif harus punya minimal 1 frame tampil.']);
        }
        $event->frames()->detach($frame->id);
        $event->touch();

        return back()->with('ok', 'Frame dikeluarkan dari kegiatan.');
    }

    public function storeCategory(Request $request)
    {
        EventCategory::create($request->validate([
            'name' => 'required|string|max:60|unique:event_categories',
            'accent_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'icon' => 'nullable|string|max:8',
        ]));

        return back()->with('ok', 'Kategori ditambahkan.');
    }

    public function destroyCategory(EventCategory $category)
    {
        if ($category->events()->exists()) {
            return back()->withErrors(['event' => 'Kategori masih dipakai kegiatan.']);
        }
        $category->delete();

        return back()->with('ok', 'Kategori dihapus.');
    }

    private function validated(Request $request, ?Event $event = null): array
    {
        $data = $request->validate([
            'event_category_id' => 'required|exists:event_categories,id',
            'name' => 'required|string|max:120',
            'tagline' => 'nullable|string|max:120',
            'date_text' => 'nullable|string|max:120',
            'location' => 'nullable|string|max:120',
            'hashtag' => 'nullable|string|max:60',
            'accent_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'banner' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:3072',
            'countdown_seconds' => 'nullable|integer|between:1,30',
            'extra_takes' => 'nullable|integer|between:0,4',
            'max_retakes' => 'nullable|integer|between:0,10',
            'live_enabled' => 'sometimes|boolean',
        ]);
        $data['live_enabled'] = $request->boolean('live_enabled', $event?->live_enabled ?? true);
        if ($request->hasFile('banner')) {
            if ($event?->banner_path) {
                Storage::disk('public')->delete($event->banner_path);
            }
            $data['banner_path'] = $request->file('banner')->store('events', 'public');
        }
        unset($data['banner']);

        return $data;
    }

    private function slug(string $name): string
    {
        $base = Str::slug($name) ?: 'kegiatan';
        $slug = $base;
        for ($i = 2; Event::where('slug', $slug)->exists(); $i++) {
            $slug = "$base-$i";
        }

        return $slug;
    }
}
