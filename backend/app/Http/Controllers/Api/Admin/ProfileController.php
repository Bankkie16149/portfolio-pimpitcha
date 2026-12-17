<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Support\PortfolioCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(): JsonResponse
    {
        return response()->json(Profile::firstOrCreate([], ['name' => 'Pimpitcha Onpian']));
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'initials' => ['nullable', 'string', 'max:10'],
            'name' => ['required', 'string', 'max:120'],
            'affiliation' => ['nullable', 'string', 'max:120'],
            'role_tagline' => ['nullable', 'string', 'max:200'],
            'role_tagline_mobile' => ['nullable', 'string', 'max:120'],
            'headline_prefix' => ['nullable', 'string', 'max:120'],
            'headline_emphasis' => ['nullable', 'string', 'max:120'],
            'headline_suffix' => ['nullable', 'string', 'max:200'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'bio_mobile' => ['nullable', 'string', 'max:2000'],
            'portrait_url' => ['nullable', 'string', 'max:1000'],
            'portrait_alt' => ['nullable', 'string', 'max:255'],
            'hero_bg_url' => ['nullable', 'string', 'max:1000'],
            'admin_login_bg_url' => ['nullable', 'string', 'max:1000'],
            'location' => ['nullable', 'string', 'max:120'],
            'cohort' => ['nullable', 'string', 'max:60'],
            'education_title' => ['nullable', 'string', 'max:160'],
            'education_subtitle' => ['nullable', 'string', 'max:500'],
            'skills_title' => ['nullable', 'string', 'max:160'],
            'skills_subtitle' => ['nullable', 'string', 'max:500'],
            'works_title' => ['nullable', 'string', 'max:160'],
            'works_subtitle' => ['nullable', 'string', 'max:500'],
            'activities_title' => ['nullable', 'string', 'max:160'],
            'activities_subtitle' => ['nullable', 'string', 'max:500'],
            'awards_title' => ['nullable', 'string', 'max:160'],
            'awards_subtitle' => ['nullable', 'string', 'max:500'],
            'contact_eyebrow' => ['nullable', 'string', 'max:160'],
            'contact_eyebrow_mobile' => ['nullable', 'string', 'max:120'],
            'contact_headline_prefix' => ['nullable', 'string', 'max:120'],
            'contact_headline_emphasis' => ['nullable', 'string', 'max:120'],
            'contact_email' => ['nullable', 'email', 'max:160'],
            'socials' => ['nullable', 'array'],
            'socials.*.label' => ['required_with:socials', 'string', 'max:60'],
            'socials.*.href' => ['required_with:socials', 'url', 'max:500'],
            'footer_note' => ['nullable', 'string', 'max:200'],
            'copyright' => ['nullable', 'string', 'max:120'],
        ]);

        $profile = Profile::firstOrCreate([], ['name' => $validated['name']]);
        $profile->update($validated);
        PortfolioCache::forget();

        return response()->json($profile);
    }
}
