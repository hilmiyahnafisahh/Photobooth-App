<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotoSession extends Model
{
    protected $fillable = ['token', 'visitor_name', 'frame_id', 'operator_id', 'status', 'take_count', 'retake_used',
        'countdown_seconds', 'max_takes', 'max_retakes', 'final_path', 'gif_path', 'expires_at'];

    protected $casts = ['expires_at' => 'datetime'];

    public function getRouteKeyName(): string
    {
        return 'token';
    }

    public function frame()
    {
        return $this->belongsTo(Frame::class);
    }

    public function photos()
    {
        return $this->hasMany(Photo::class)->where('is_active', true)->orderBy('slot_index');
    }

    /** Jumlah jepretan per sesi = setting max_takes (minimal sebanyak slot frame). */
    public function totalTakes(): int
    {
        return max($this->frame->slotCount(), $this->max_takes);
    }
}
