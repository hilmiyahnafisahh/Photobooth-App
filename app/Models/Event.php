<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = ['event_category_id', 'name', 'slug', 'tagline', 'date_text', 'location', 'hashtag',
        'accent_color', 'banner_path', 'is_active', 'countdown_seconds', 'extra_takes', 'max_retakes', 'live_enabled', 'activated_at'];

    protected $casts = ['is_active' => 'boolean', 'live_enabled' => 'boolean', 'activated_at' => 'datetime'];

    public const MAX_TOTAL_TAKES = 12;

    public static function active(): ?self
    {
        return static::where('is_active', true)->first();
    }

    public function category()
    {
        return $this->belongsTo(EventCategory::class, 'event_category_id');
    }

    public function frames()
    {
        return $this->belongsToMany(Frame::class)->withPivot('is_visible', 'sort_order')->orderByPivot('sort_order');
    }

    /** Frame yang tampil di kiosk: aktif global + tampil di kegiatan ini. */
    public function visibleFrames()
    {
        return $this->frames()->where('frames.is_active', true)->wherePivot('is_visible', true);
    }

    public function sessions()
    {
        return $this->hasMany(PhotoSession::class);
    }

    public function accent(): string
    {
        return $this->accent_color ?: ($this->category?->accent_color ?: '#b31116');
    }

    /** Aturan sesi: nilai kegiatan, jika kosong pakai pengaturan global. */
    public function rules(): array
    {
        $g = Setting::all_();

        return [
            'countdown_seconds' => $this->countdown_seconds ?? $g['countdown_seconds'],
            'extra_takes' => $this->extra_takes ?? $g['extra_takes'],
            'max_retakes' => $this->max_retakes ?? $g['max_retakes'],
            'live_enabled' => $this->live_enabled && $g['live_enabled'],
            'idle_timeout' => $g['idle_timeout'],
            'download_expiry_days' => $g['download_expiry_days'],
        ];
    }

    public static function totalTakes(int $slots, int $extra): int
    {
        return max($slots, min($slots + $extra, self::MAX_TOTAL_TAKES));
    }
}
