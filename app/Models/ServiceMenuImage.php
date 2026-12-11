<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceMenuImage extends Model
{
    protected $fillable = [
        'title',
        'image_path',
        'alt_text',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];
}

