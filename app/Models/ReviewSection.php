<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewSection extends Model
{
    protected $fillable = ['heading', 'items'];
    protected $casts = [
        'items' => 'array',
    ];
}
