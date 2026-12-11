<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('photo_sessions', fn (Blueprint $t) => $t->string('gif_path')->nullable()->after('final_path'));
    }

    public function down(): void
    {
        Schema::table('photo_sessions', fn (Blueprint $t) => $t->dropColumn('gif_path'));
    }
};
