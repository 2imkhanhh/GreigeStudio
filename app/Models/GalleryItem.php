<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    protected $fillable = [
        'title',
        'lightbox_caption',
        'alt_text',
        'image_path',
        'lightbox_image_path',
        'grid_slot',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'grid_slot' => 'integer',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];
}

