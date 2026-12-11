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
        foreach ($frames as $i => $f) {
            Frame::updateOrCreate(['image_path' => 'frames/'.$f['file']], [
                'name' => $f['name'],
                'thumbnail_path' => 'frames/thumb-'.$f['file'],
                'slots' => $f['slots'],
                'sort_order' => $i,
            ]);
        }
    }
}
