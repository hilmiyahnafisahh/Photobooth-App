<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Frame;
use App\Models\PhotoSession;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PhotoSessionTest extends TestCase
{
    use RefreshDatabase;

    private User $op;
    private Frame $frame;
    private Event $event;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->op = User::factory()->create(['role' => 'operator']);
        $this->frame = Frame::create(['name' => 'Test', 'image_path' => 'f.png', 'thumbnail_path' => 'f.png',
            'slots' => array_fill(0, 4, ['x' => 0, 'y' => 0, 'w' => 100, 'h' => 100, 'r' => 0])]);
        $this->event = Event::active(); // dibuat oleh migrasi data (Expo Capstone Project 2026)
        $this->event->frames()->attach($this->frame->id, ['is_visible' => true, 'sort_order' => 0]);
    }

    private function frameWith(int $slots): Frame
    {
        $f = Frame::create(['name' => "F$slots", 'image_path' => 'f.png', 'thumbnail_path' => 'f.png',
            'slots' => array_fill(0, $slots, ['x' => 0, 'y' => 0, 'w' => 100, 'h' => 100, 'r' => 0])]);
        $this->event->frames()->attach($f->id, ['is_visible' => true, 'sort_order' => $slots]);

        return $f;
    }

    private function newEvent(string $name, bool $withFrame = true): Event
    {
        $e = Event::create(['event_category_id' => EventCategory::first()->id, 'name' => $name, 'slug' => \Illuminate\Support\Str::slug($name)]);
        if ($withFrame) {
            $e->frames()->attach($this->frame->id, ['is_visible' => true, 'sort_order' => 0]);
        }

        return $e;
    }

    private function start(): string
    {
        return $this->actingAs($this->op)->postJson('/kiosk/sessions', ['frame_id' => $this->frame->id, 'visitor_name' => 'Budi Santoso'])->json('token');
    }

    private function take(string $token, int $slot)
    {
        return $this->actingAs($this->op)->postJson("/kiosk/sessions/$token/take", [
            'slot' => $slot, 'photo' => UploadedFile::fake()->image('a.jpg', 100, 100),
        ]);
    }

    public function test_session_uses_default_countdown_of_3_seconds(): void
    {
        $this->actingAs($this->op)->postJson('/kiosk/sessions', ['frame_id' => $this->frame->id])->assertJsonValidationErrors('visitor_name');
        $this->actingAs($this->op)->postJson('/kiosk/sessions', ['frame_id' => $this->frame->id, 'visitor_name' => '<script>'])->assertJsonValidationErrors('visitor_name');
        $res = $this->actingAs($this->op)->postJson('/kiosk/sessions', ['frame_id' => $this->frame->id, 'visitor_name' => '  Siti   Aisyah ']);
        $res->assertOk()->assertJson(['visitor_name' => 'Siti Aisyah', 'countdown_seconds' => 3, 'total_takes' => 6, 'retake_left' => 2]);
    }

    public function test_takes_are_slots_plus_two(): void
    {
        foreach ([4 => 6, 6 => 8, 8 => 10] as $slots => $takes) {
            $f = $slots === 4 ? $this->frame : $this->frameWith($slots);
            $this->actingAs($this->op)->postJson('/kiosk/sessions', ['frame_id' => $f->id, 'visitor_name' => 'Budi'])
                ->assertOk()->assertJson(['total_takes' => $takes]);
        }
        $t = $this->start();
        foreach (range(0, 5) as $i) {
            $this->take($t, $i)->assertOk();
        }
        $this->take($t, 6)->assertStatus(422);
    }

    public function test_event_overrides_global_rules(): void
    {
        $this->event->update(['countdown_seconds' => 5, 'extra_takes' => 0, 'max_retakes' => 1]);
        $this->actingAs($this->op)->postJson('/kiosk/sessions', ['frame_id' => $this->frame->id, 'visitor_name' => 'Budi'])
            ->assertJson(['countdown_seconds' => 5, 'total_takes' => 4, 'retake_left' => 1]);
    }

    public function test_retake_limited_to_two(): void
    {
        $t = $this->start();
        $this->take($t, 0)->assertOk();
        foreach (range(1, 2) as $i) {
            $this->take($t, 0)->assertOk()->assertJson(['retake_used' => $i]);
        }
        $this->take($t, 0)->assertStatus(422)->assertJsonValidationErrors('retake');
    }

    public function test_finish_requires_all_slots_and_creates_download(): void
    {
        $t = $this->start();
        $final = fn () => ['final' => UploadedFile::fake()->image('f.jpg', 1200, 1800)];
        $this->take($t, 0);
        $this->postJson("/kiosk/sessions/$t/finish", $final())->assertStatus(422);
        foreach (range(1, 5) as $s) {
            $this->take($t, $s);
        }
        $gif = UploadedFile::fake()->create('live.gif', 50, 'image/gif');
        $live = UploadedFile::fake()->create('live.webm', 200, 'video/webm');
        $this->postJson("/kiosk/sessions/$t/finish", $final() + ['gif' => $gif, 'live' => $live])->assertOk();
        $this->get("/p/$t")->assertOk()->assertSee('Foto Bergerak')->assertSee('Live Photo')->assertSee('Budi Santoso')->assertSee('Expo Capstone Project 2026');
        $this->get("/p/$t/gif")->assertOk();
        $this->get("/p/$t/live")->assertOk();
        $this->assertStringEndsWith('live.webm', PhotoSession::where('token', $t)->value('live_path'));
        $this->take($t, 0)->assertStatus(422); // sesi selesai, tidak bisa retake
    }

    public function test_download_token_invalid_or_expired(): void
    {
        $this->get('/p/tokentidakada')->assertNotFound();
        $t = $this->start();
        PhotoSession::where('token', $t)->update(['status' => 'completed', 'final_path' => 'x.jpg', 'expires_at' => now()->subDay()]);
        $this->get("/p/$t")->assertStatus(410);
    }

    public function test_operator_cannot_access_admin_and_guest_cannot_open_kiosk(): void
    {
        $this->actingAs($this->op)->get('/admin/settings')->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'admin']))->get('/admin/settings')->assertOk();
        auth()->logout();
        $this->get('/')->assertRedirect('/login');
    }

    public function test_settings_validation(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->put('/admin/settings', ['countdown_seconds' => 3, 'extra_takes' => 5, 'max_retakes' => 2, 'live_enabled' => 1, 'idle_timeout' => 60, 'download_expiry_days' => 30])
            ->assertSessionHasErrors('extra_takes');
    }

    public function test_each_session_gets_own_qr_link_valid_7_days(): void
    {
        config(['app.public_url' => 'http://10.0.0.5:8000']);
        $tokens = [];
        foreach ([1, 2] as $_) {
            $t = $this->start();
            foreach (range(0, 5) as $s) {
                $this->take($t, $s);
            }
            $res = $this->postJson("/kiosk/sessions/$t/finish", ['final' => UploadedFile::fake()->image('f.jpg', 1200, 1800)]);
            $res->assertOk()->assertJson(['download_url' => "http://10.0.0.5:8000/p/$t"]);
            $tokens[] = $t;
            $this->assertTrue(PhotoSession::where('token', $t)->first()->expires_at->between(now()->addDays(7)->subMinute(), now()->addDays(7)->addMinute()));
        }
        $this->assertNotSame($tokens[0], $tokens[1]);
        $this->travel(8)->days();
        $this->get("/p/{$tokens[0]}")->assertStatus(410);
    }

    public function test_finish_without_live_still_works(): void
    {
        $t = $this->start();
        foreach (range(0, 5) as $s) {
            $this->take($t, $s);
        }
        $this->postJson("/kiosk/sessions/$t/finish", ['final' => UploadedFile::fake()->image('f.jpg', 1200, 1800)])->assertOk();
        $this->get("/p/$t/live")->assertNotFound();
    }

    public function test_only_one_event_active_and_old_qr_keeps_working(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $t = $this->start();
        foreach (range(0, 5) as $s) {
            $this->take($t, $s);
        }
        $this->postJson("/kiosk/sessions/$t/finish", ['final' => UploadedFile::fake()->image('f.jpg', 1200, 1800)]);

        $b = $this->newEvent('Campus Visit 2027');
        $this->actingAs($admin)->post("/admin/events/{$b->id}/activate")->assertSessionHasNoErrors();
        $this->assertSame(1, Event::where('is_active', true)->count());
        $this->assertTrue($b->fresh()->is_active);
        $this->assertFalse($this->event->fresh()->is_active);

        // QR kegiatan lama tetap jalan dan tetap menampilkan nama kegiatan lama
        $this->get("/p/$t")->assertOk()->assertSee('Expo Capstone Project 2026');
        // kiosk sekarang mengikuti kegiatan baru
        $this->actingAs($this->op)->getJson('/kiosk/active-event')->assertJsonPath('event.name', 'Campus Visit 2027');
        // kegiatan lama bisa diaktifkan lagi
        $this->actingAs($admin)->post("/admin/events/{$this->event->id}/activate");
        $this->assertTrue($this->event->fresh()->is_active);
        $this->assertFalse($b->fresh()->is_active);
    }

    public function test_event_without_visible_frame_cannot_be_activated(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $empty = $this->newEvent('Kosong', false);
        $this->actingAs($admin)->post("/admin/events/{$empty->id}/activate")->assertSessionHasErrors('event');
        $this->assertFalse($empty->fresh()->is_active);
    }

    public function test_kiosk_only_shows_visible_active_frames_in_order(): void
    {
        $hidden = $this->frameWith(6);
        $this->event->frames()->updateExistingPivot($hidden->id, ['is_visible' => false]);
        $off = $this->frameWith(8);
        $off->update(['is_active' => false]);
        $res = $this->actingAs($this->op)->getJson('/kiosk/active-event')->assertOk();
        $this->assertSame([$this->frame->id], array_column($res->json('frames'), 'id'));
        $this->assertSame(6, $res->json('frames.0.takes'));
        // frame tersembunyi tidak bisa dipakai memulai sesi
        $this->postJson('/kiosk/sessions', ['frame_id' => $hidden->id, 'visitor_name' => 'Budi'])->assertJsonValidationErrors('frame_id');
    }

    public function test_operator_cannot_manage_events(): void
    {
        $this->actingAs($this->op)->get('/admin/events')->assertForbidden();
        $this->actingAs($this->op)->post("/admin/events/{$this->event->id}/activate")->assertForbidden();
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get('/admin/events')->assertOk()->assertSee('Expo Capstone Project 2026');
        $this->actingAs($admin)->get("/admin/events/{$this->event->id}")->assertOk();
        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/gallery?event='.$this->event->id)->assertOk();
    }

    public function test_admin_can_download_event_zip(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get("/admin/events/{$this->event->id}/zip")->assertSessionHasErrors('event');
        $t = $this->start();
        foreach (range(0, 5) as $s) {
            $this->take($t, $s);
        }
        $this->postJson("/kiosk/sessions/$t/finish", ['final' => UploadedFile::fake()->image('f.jpg', 1200, 1800),
            'live' => UploadedFile::fake()->create('live.mp4', 100, 'video/mp4')]);
        $res = $this->actingAs($admin)->get("/admin/events/{$this->event->id}/zip")->assertOk();
        $zip = new \ZipArchive;
        $zip->open($res->baseResponse->getFile()->getPathname());
        $names = array_map(fn ($i) => $zip->getNameIndex($i), range(0, $zip->numFiles - 1));
        $this->assertContains('0001-budi-santoso/foto.jpg', $names);
        $this->assertContains('0001-budi-santoso/live.mp4', $names);
    }

    public function test_category_in_use_cannot_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $used = EventCategory::first();
        $this->actingAs($admin)->delete("/admin/categories/{$used->id}")->assertSessionHasErrors('event');
        $free = EventCategory::create(['name' => 'Wisuda', 'accent_color' => '#123456']);
        $this->actingAs($admin)->delete("/admin/categories/{$free->id}")->assertSessionHasNoErrors();
        $this->assertNull(EventCategory::find($free->id));
    }

    public function test_fresh_install_seeder_puts_all_frames_in_active_event(): void
    {
        $this->seed();
        $expo = count(json_decode(file_get_contents(database_path('frames.json')), true));
        // +1 = frame uji dari setUp yang sudah ada di kegiatan Expo
        $this->assertSame($expo + 1, Event::active()->visibleFrames()->count());
        $this->assertSame(1, Event::where('is_active', true)->count());
        $cv = Event::where('slug', 'campus-visit-d3-digital-accounting')->first();
        $this->assertFalse($cv->is_active);
        $this->assertSame(15, $cv->visibleFrames()->count());
    }

    public function test_admin_home_is_dashboard_not_kiosk(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'password' => bcrypt('rahasia123')]);
        $this->get('/'); // simpan intended URL ke kiosk
        $this->post('/login', ['email' => $admin->email, 'password' => 'rahasia123'])->assertRedirect('/admin');
        $this->actingAs($admin)->get('/')->assertRedirect('/admin');
        $this->actingAs($admin)->get('/admin')->assertOk()->assertDontSee('Buka Kiosk');
        auth()->logout();
        $op = User::factory()->create(['role' => 'operator', 'password' => bcrypt('rahasia123')]);
        $this->post('/login', ['email' => $op->email, 'password' => 'rahasia123'])->assertRedirect('/');
        $this->actingAs($op)->get('/')->assertOk()->assertDontSee('>Admin</a>', false);
    }

    public function test_files_are_served_by_app_without_storage_link(): void
    {
        $t = $this->start();
        foreach (range(0, 5) as $s) {
            $this->take($t, $s);
        }
        $this->postJson("/kiosk/sessions/$t/finish", ['final' => UploadedFile::fake()->image('f.jpg', 1200, 1800),
            'gif' => UploadedFile::fake()->create('live.gif', 20, 'image/gif'),
            'live' => UploadedFile::fake()->create('live.mp4', 50, 'video/mp4')]);
        $page = $this->get("/p/$t")->assertOk()->assertDontSee('/storage/');
        foreach (['final', 'live', 'gif'] as $k) {
            $this->get("/p/$t/view/$k")->assertOk();
        }
        $photo = PhotoSession::where('token', $t)->first()->photos()->first();
        $this->get("/p/$t/raw/{$photo->id}")->assertOk();
        $page->assertSee('Download Semua Foto per Take');
        $this->assertStringContainsString('attachment', $this->get("/p/$t/raw/{$photo->id}?dl=1")->assertOk()->headers->get('content-disposition'));
        $this->get('/p/'.$this->start().'/raw/'.$photo->id)->assertNotFound(); // foto sesi lain ditolak
        $this->get('/media/../.env')->assertNotFound();
        $this->get('/media/sessions/'.$t.'/final.jpg')->assertNotFound();
        $this->travel(8)->days();
        $this->get("/p/$t/view/final")->assertStatus(410);
    }

    public function test_account_password_and_deactivated_user_is_logged_out(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'password' => \Illuminate\Support\Facades\Hash::make('lama12345')]);
        $this->actingAs($admin)->put('/admin/account', ['name' => 'Admin', 'email' => $admin->email, 'current_password' => 'salah', 'password' => 'baru12345', 'password_confirmation' => 'baru12345'])->assertSessionHasErrors('current_password');
        $this->actingAs($admin)->put('/admin/account', ['name' => 'Admin', 'email' => $admin->email, 'current_password' => 'lama12345', 'password' => 'baru12345', 'password_confirmation' => 'baru12345'])->assertSessionHasNoErrors();
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('baru12345', $admin->fresh()->password));
        $this->actingAs($admin)->patch("/admin/users/{$this->op->id}/password", ['password' => 'operator99'])->assertSessionHasNoErrors();
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('operator99', $this->op->fresh()->password));
        $this->op->update(['is_active' => false]);
        $this->actingAs($this->op->fresh())->get('/')->assertRedirect('/login');
        $this->get('/p/tidak-ada')->assertNotFound()->assertSee('Halaman tidak ditemukan');
    }

    public function test_admin_can_delete_operator_but_not_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $other = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get('/admin/users')->assertOk()->assertSee($this->op->email);
        $this->actingAs($admin)->delete("/admin/users/{$other->id}")->assertStatus(422);
        $this->actingAs($admin)->delete("/admin/users/{$this->op->id}")->assertRedirect();
        $this->assertNull(User::find($this->op->id));
        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Frame di kiosk');
    }

    public function test_create_event_with_copied_frames_and_upload_edit_delete_frame(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $src = $this->newEvent('Sumber');
        $this->actingAs($admin)->post('/admin/events', ['name' => 'Seminar Baru', 'event_category_id' => EventCategory::first()->id,
            'location' => 'Aula', 'hashtag' => '#Sem', 'copy_frames_from' => $src->id, 'activate_now' => 1])->assertRedirect();
        $ev = Event::where('name', 'Seminar Baru')->first();
        $this->assertSame('Aula', $ev->location);
        $this->assertTrue($ev->fresh()->is_active);
        $this->assertSame(1, $ev->frames()->count());

        $slots = json_encode([['x' => 10, 'y' => 10, 'w' => 500, 'h' => 500, 'r' => 0]]);
        $img = \Illuminate\Http\UploadedFile::fake()->image('f.png', 1200, 1800);
        $this->actingAs($admin)->postJson('/admin/frames', ['name' => 'Baru', 'slots' => $slots, 'event_id' => $ev->id, 'image' => $img])->assertOk()->assertJsonStructure(['redirect']);
        $f = Frame::where('name', 'Baru')->first();
        $this->assertSame(2, $ev->frames()->count());
        $this->actingAs($admin)->get("/admin/frames/{$f->id}/edit")->assertOk();
        $this->actingAs($admin)->putJson("/admin/frames/{$f->id}", ['name' => 'Baru 2', 'slots' => json_encode([])])->assertStatus(422);
        $this->actingAs($admin)->putJson("/admin/frames/{$f->id}", ['name' => 'Baru 2', 'slots' => $slots])->assertOk();
        $this->assertSame('Baru 2', $f->fresh()->name);
        $this->actingAs($admin)->postJson('/admin/frames', ['name' => 'Salah', 'slots' => $slots, 'image' => \Illuminate\Http\UploadedFile::fake()->image('x.png', 500, 500)])->assertStatus(422);
        $this->actingAs($admin)->delete("/admin/frames/{$f->id}")->assertRedirect();
        $this->assertNull(Frame::find($f->id));
        $this->actingAs($admin)->get('/admin/events/create')->assertOk()->assertSee('Salin frame dari kegiatan lain');
        $this->actingAs($admin)->get('/admin/frames/create')->assertOk()->assertSee('Deteksi slot otomatis');
    }

    public function test_operator_login_on_new_device_kicks_old_device(): void
    {
        $this->op->forceFill(['password' => bcrypt('rahasia123')])->save();
        $this->post('/login', ['email' => $this->op->email, 'password' => 'rahasia123'])->assertRedirect('/');
        $this->assertNotNull($this->op->fresh()->current_session_id);
        // login di perangkat lain mengganti sesi aktif → perangkat ini dikeluarkan
        $this->op->forceFill(['current_session_id' => 'perangkat-lain'])->save();
        $this->actingAs($this->op->fresh())->getJson('/kiosk/active-event')->assertStatus(401);
        $this->assertGuest();
    }

    public function test_operator_logged_out_after_4_hours_idle_and_admin_not_listed(): void
    {
        $this->actingAs($this->op)->withSession(['op_active_at' => now()->subHours(5)->timestamp])
            ->get('/')->assertRedirect('/login');
        $this->assertGuest();
        $this->actingAs($this->op)->withSession(['op_active_at' => now()->subHours(3)->timestamp])->get('/')->assertOk()->assertDontSee('>Keluar<', false);

        $admin = User::factory()->create(['role' => 'admin', 'name' => 'Admin Unik']);
        $this->actingAs($admin)->get('/admin/users')->assertOk()->assertSee($this->op->name)->assertDontSee($admin->email)->assertSee('Logout');
    }
}
