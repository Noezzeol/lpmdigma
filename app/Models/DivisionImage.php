<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DivisionImage extends Model
{
    protected $fillable = [
        'division',
        'title',
        'description',
        'sort_order',
        'image_path',
    ];
}
