<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Policy extends Model
{
    protected $fillable = [
        'title',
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

