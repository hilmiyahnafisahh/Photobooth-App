<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_categories', function (Blueprint $t) {
            $t->id();
            $t->string('name', 60)->unique();
            $t->string('accent_color', 7)->default('#b31116');
            $t->string('icon', 8)->nullable();
            $t->timestamps();
        });

        Schema::create('events', function (Blueprint $t) {
            $t->id();
            $t->foreignId('event_category_id')->constrained()->restrictOnDelete();
            $t->string('name', 120);
            $t->string('slug')->unique();
            $t->string('tagline', 120)->nullable();
            $t->string('date_text', 120)->nullable();
            $t->string('location', 120)->nullable();
            $t->string('hashtag', 60)->nullable();
            $t->string('accent_color', 7)->nullable();
            $t->string('banner_path')->nullable();
            $t->boolean('is_active')->default(false)->index();
            $t->unsignedTinyInteger('countdown_seconds')->nullable();
            $t->unsignedTinyInteger('extra_takes')->nullable();
            $t->unsignedTinyInteger('max_retakes')->nullable();
            $t->boolean('live_enabled')->default(true);
            $t->timestamp('activated_at')->nullable();
            $t->timestamps();
        });

        Schema::create('event_frame', function (Blueprint $t) {
            $t->id();
            $t->foreignId('event_id')->constrained()->cascadeOnDelete();
            $t->foreignId('frame_id')->constrained()->cascadeOnDelete();
            $t->boolean('is_visible')->default(true);
            $t->unsignedInteger('sort_order')->default(0);
            $t->unique(['event_id', 'frame_id']);
        });

        Schema::table('photo_sessions', function (Blueprint $t) {
            $t->foreignId('event_id')->nullable()->after('frame_id')->constrained()->nullOnDelete();
            $t->unsignedTinyInteger('extra_takes')->default(0)->after('max_takes');
            $t->string('live_path')->nullable()->after('gif_path');
        });

        // Migrasi data lama → kegiatan "Expo Capstone Project 2026"
        $now = now();
        $cat = DB::table('event_categories')->insertGetId(['name' => 'Expo', 'accent_color' => '#b31116', 'icon' => '🎓', 'created_at' => $now, 'updated_at' => $now]);
        $event = DB::table('events')->insertGetId([
            'event_category_id' => $cat, 'name' => 'Expo Capstone Project 2026', 'slug' => 'expo-capstone-project-2026',
            'tagline' => 'Explore Limits', 'date_text' => 'Selasa, 15 Desember 2026', 'hashtag' => '#ExpoCapstone2026',
            'is_active' => true, 'activated_at' => $now, 'created_at' => $now, 'updated_at' => $now,
        ]);
        foreach (DB::table('frames')->orderBy('sort_order')->get() as $i => $f) {
            DB::table('event_frame')->insert(['event_id' => $event, 'frame_id' => $f->id, 'is_visible' => true, 'sort_order' => $i]);
        }
        DB::table('photo_sessions')->update(['event_id' => $event]);

        // Default global baru
        foreach (['countdown_seconds' => 3, 'extra_takes' => 2, 'max_retakes' => 2, 'live_enabled' => 1] as $k => $v) {
            DB::table('settings')->updateOrInsert(['key' => $k], ['value' => $v]);
        }
        DB::table('settings')->where('key', 'max_takes')->delete();
    }

    public function down(): void
    {
        Schema::table('photo_sessions', function (Blueprint $t) {
            $t->dropConstrainedForeignId('event_id');
            $t->dropColumn(['extra_takes', 'live_path']);
        });
        Schema::dropIfExists('event_frame');
        Schema::dropIfExists('events');
        Schema::dropIfExists('event_categories');
    }
};
