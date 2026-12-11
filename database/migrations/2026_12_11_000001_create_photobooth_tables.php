<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role')->default('operator'); // admin | operator
            $t->boolean('is_active')->default(true);
        });

        Schema::create('frames', function (Blueprint $t) {
            $t->id();
            $t->string('name', 100);
            $t->string('image_path');
            $t->string('thumbnail_path');
            $t->json('slots');
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->string('key')->primary();
            $t->string('value');
        });

        Schema::create('photo_sessions', function (Blueprint $t) {
            $t->id();
            $t->string('token', 32)->unique();
            $t->foreignId('frame_id')->constrained();
            $t->foreignId('operator_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('status')->default('in_progress'); // in_progress | completed | abandoned
            $t->unsignedInteger('take_count')->default(0);
            $t->unsignedInteger('retake_used')->default(0);
            $t->unsignedInteger('countdown_seconds');
            $t->unsignedInteger('max_takes');
            $t->unsignedInteger('max_retakes');
            $t->string('final_path')->nullable();
            $t->timestamp('expires_at')->nullable();
            $t->timestamps();
        });

        Schema::create('photos', function (Blueprint $t) {
            $t->id();
            $t->foreignId('photo_session_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('slot_index');
            $t->string('path');
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photos');
        Schema::dropIfExists('photo_sessions');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('frames');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['role', 'is_active']));
    }
};
