<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'slug',
        'index_label',
        'title',
        'category',
        'year',
        'summary',
        'overview',
        'role',
        'tools',
        'image_url',
        'image_alt',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'tools' => 'array',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
