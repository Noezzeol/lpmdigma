<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leadership extends Model
{
    protected $table = 'leaderships';

    protected $fillable = [
        'position_key',
        'name',
        'role_title',
        'quote',
        'bio',
        'image_path',
        'instagram_url',
    ];
}
