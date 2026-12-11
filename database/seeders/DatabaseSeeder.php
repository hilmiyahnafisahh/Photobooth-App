<?php

namespace Database\Seeders;

use App\Models\Frame;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@photobooth.test'], [
            'name' => 'Admin Expo', 'password' => Hash::make('password'), 'role' => 'admin',
        ]);
        User::updateOrCreate(['email' => 'operator@photobooth.test'], [
            'name' => 'Operator Booth', 'password' => Hash::make('password'), 'role' => 'operator',
        ]);

        foreach (Setting::DEFAULTS as $k => $v) {
            Setting::updateOrCreate(['key' => $k], ['value' => $v]);
        }

        $frames = json_decode(file_get_contents(database_path('frames.json')), true);
        $seeded = [];
        foreach ($frames as $i => $f) {
            $seeded[] = Frame::updateOrCreate(['image_path' => 'frames/'.$f['file']], [
                'name' => $f['name'],
                'thumbnail_path' => 'frames/thumb-'.$f['file'],
                'slots' => $f['slots'],
                'sort_order' => $i,
            ])->id;
        }

        // Kegiatan default berisi semua frame (migrasi berjalan sebelum frame ada)
        $cat = \App\Models\EventCategory::firstOrCreate(['name' => 'Expo'], ['accent_color' => '#b31116', 'icon' => '🎓']);
        $event = \App\Models\Event::firstOrCreate(['slug' => 'expo-capstone-project-2026'], [
            'event_category_id' => $cat->id, 'name' => 'Expo Capstone Project 2026', 'tagline' => 'Explore Limits',
            'date_text' => 'Selasa, 15 Desember 2026', 'hashtag' => '#ExpoCapstone2026',
            'is_active' => ! \App\Models\Event::where('is_active', true)->exists(), 'activated_at' => now(),
        ]);
        // Frame bawaan dimasukkan jika belum ada di kegiatan (yang sudah ada/diatur admin tidak diubah)
        $order = (int) $event->frames()->max('event_frame.sort_order');
        $existing = $event->frames()->pluck('frames.id')->all();
        foreach (array_diff($seeded, $existing) as $id) {
            $event->frames()->attach($id, ['is_visible' => true, 'sort_order' => ++$order]);
        }

        // Kegiatan Campus Visit (off) dengan frame khususnya
        $cvCat = \App\Models\EventCategory::firstOrCreate(['name' => 'Campus Visit'], ['accent_color' => '#1f6feb', 'icon' => '🏫']);
        $cv = \App\Models\Event::firstOrCreate(['slug' => 'campus-visit-d3-digital-accounting'], [
            'event_category_id' => $cvCat->id, 'name' => 'Campus Visit D3 Digital Accounting', 'tagline' => 'see you soon, maba 2027!',
            'location' => 'Telkom University', 'hashtag' => '#DigitalAccounting', 'is_active' => false,
        ]);
        $base = (int) Frame::max('sort_order');
        $cvIds = [];
        foreach (json_decode(file_get_contents(database_path('frames-campus-visit.json')), true) as $i => $f) {
            $cvIds[] = Frame::updateOrCreate(['image_path' => 'frames/'.$f['file']], [
                'name' => $f['name'], 'thumbnail_path' => 'frames/thumb-'.$f['file'],
                'slots' => $f['slots'], 'sort_order' => Frame::where('image_path', 'frames/'.$f['file'])->value('sort_order') ?? $base + $i + 1,
            ])->id;
        }
        $existing = $cv->frames()->pluck('frames.id')->all();
        $order = (int) $cv->frames()->max('event_frame.sort_order');
        foreach (array_diff($cvIds, $existing) as $id) {
            $cv->frames()->attach($id, ['is_visible' => true, 'sort_order' => ++$order]);
        }
    }
}
