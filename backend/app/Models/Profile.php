<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'initials',
        'name',
        'affiliation',
        'section_label',
        'role_tagline',
        'role_tagline_mobile',
        'headline_prefix',
        'headline_emphasis',
        'headline_suffix',
        'bio',
        'bio_mobile',
        'portrait_url',
        'portrait_alt',
        'hero_bg_url',
        'admin_login_bg_url',
        'location',
        'cohort',
        'education_subtitle',
        'skills_subtitle',
        'works_subtitle',
        'activities_subtitle',
        'awards_subtitle',
        'contact_eyebrow',
        'contact_eyebrow_mobile',
        'contact_headline_prefix',
        'contact_headline_emphasis',
        'contact_email',
        'socials',
        'footer_note',
        'copyright',
    ];

    protected function casts(): array
    {
        return [
            'socials' => 'array',
        ];
    }
}
