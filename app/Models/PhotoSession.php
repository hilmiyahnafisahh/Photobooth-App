<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotoSession extends Model
{
    protected $fillable = ['token', 'frame_id', 'operator_id', 'status', 'take_count', 'retake_used',
        'countdown_seconds', 'max_takes', 'max_retakes', 'final_path', 'expires_at'];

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

    public function totalTakes(): int
    {
        return min($this->frame->slotCount(), $this->max_takes);
    }
}
