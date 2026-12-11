<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutSpread extends Model
{
    protected $fillable = [
        'image_path',
        'alt_text',
        'image_position',
        'paragraphs',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'paragraphs' => 'array',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];
}

