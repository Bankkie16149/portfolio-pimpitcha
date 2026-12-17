<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = [
        'title',
        'period',
        'role',
        'badge_tone',
        'takeaway',
        'image_url',
        'gallery_images',
        'image_alt',
        'external_url',
        'external_label',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'gallery_images' => 'array',
            'sort_order' => 'integer',
        ];
    }
}
