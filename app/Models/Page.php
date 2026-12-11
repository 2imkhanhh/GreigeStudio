<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'slug',
        'meta_title',
        'meta_description',
        'banner_eyebrow',
        'banner_title',
        'banner_image',
        'sections',
    ];

    protected $casts = [
        'sections' => 'array',
    ];
}

