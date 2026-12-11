<?php

namespace Tests\Feature;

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

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->op = User::factory()->create(['role' => 'operator']);
        $this->frame = Frame::create(['name' => 'Test', 'image_path' => 'f.png', 'thumbnail_path' => 'f.png',
            'slots' => array_fill(0, 4, ['x' => 0, 'y' => 0, 'w' => 100, 'h' => 100, 'r' => 0])]);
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

    public function test_session_uses_default_countdown_of_5_seconds(): void
    {
        $this->actingAs($this->op)->postJson('/kiosk/sessions', ['frame_id' => $this->frame->id])->assertJsonValidationErrors('visitor_name');
        $this->actingAs($this->op)->postJson('/kiosk/sessions', ['frame_id' => $this->frame->id, 'visitor_name' => '<script>'])->assertJsonValidationErrors('visitor_name');
        $res = $this->actingAs($this->op)->postJson('/kiosk/sessions', ['frame_id' => $this->frame->id, 'visitor_name' => '  Siti   Aisyah ']);
        $res->assertOk()->assertJson(['visitor_name' => 'Siti Aisyah', 'countdown_seconds' => 5, 'total_takes' => 8, 'retake_left' => 3]);
    }

    public function test_takes_are_capped_by_setting(): void
    {
        Setting::updateOrCreate(['key' => 'max_takes'], ['value' => 5]);
        $t = $this->start();
        foreach (range(0, 4) as $i) {
            $this->take($t, $i)->assertOk();
        }
        $this->take($t, 5)->assertStatus(422);
    }

    public function test_retake_limited_to_three(): void
    {
        $t = $this->start();
        $this->take($t, 0)->assertOk();
        foreach (range(1, 3) as $i) {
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
        foreach (range(1, 7) as $s) {
            $this->take($t, $s);
        }
        $gif = UploadedFile::fake()->create('live.gif', 50, 'image/gif');
        $this->postJson("/kiosk/sessions/$t/finish", $final() + ['gif' => $gif])->assertOk();
        $this->get("/p/$t")->assertOk()->assertSee('Foto Bergerak')->assertSee('Budi Santoso');
        $this->get("/p/$t/gif")->assertOk();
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
        $this->actingAs($admin)->put('/admin/settings', ['countdown_seconds' => 10, 'max_takes' => 11, 'max_retakes' => 4, 'idle_timeout' => 60, 'download_expiry_days' => 30])
            ->assertSessionHasErrors('max_takes');
    }

    public function test_each_session_gets_own_qr_link_valid_7_days(): void
    {
        config(['app.public_url' => 'http://10.0.0.5:8000']);
        $tokens = [];
        foreach ([1, 2] as $_) {
            $t = $this->start();
            foreach (range(0, 7) as $s) {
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
}
