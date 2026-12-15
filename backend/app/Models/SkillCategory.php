<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SkillCategory extends Model
{
    protected $fillable = [
        'title',
        'dot_color',
        'items',
        'chips',
        'mobile_chips',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'items' => 'array',
            'chips' => 'array',
            'mobile_chips' => 'array',
            'sort_order' => 'integer',
        ];
    }
}
