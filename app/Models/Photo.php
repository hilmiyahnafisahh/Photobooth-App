<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    protected $fillable = ['photo_session_id', 'slot_index', 'path', 'is_active'];
}
