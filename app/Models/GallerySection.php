<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GallerySection extends Model
{
    protected $fillable = ['heading', 'items'];

    protected $casts = [
        'items' => 'array', // Repeater -> массив
    ];
}
