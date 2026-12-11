<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventCategory extends Model
{
    protected $fillable = ['name', 'accent_color', 'icon'];

    public function events()
    {
        return $this->hasMany(Event::class);
    }
}
