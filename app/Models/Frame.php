<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Frame extends Model
{
    protected $fillable = ['name', 'image_path', 'thumbnail_path', 'slots', 'is_active', 'sort_order'];

    protected $casts = ['slots' => 'array', 'is_active' => 'boolean'];

    public function slotCount(): int
    {
        return count($this->slots ?? []);
    }
}
