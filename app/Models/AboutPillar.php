<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutPillar extends Model
{
    protected $fillable = [
        'number_label',
        'title',
        'description',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];
}

