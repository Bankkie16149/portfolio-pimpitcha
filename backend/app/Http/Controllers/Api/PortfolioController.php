<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Award;
use App\Models\Education;
use App\Models\Profile;
use App\Models\Project;
use App\Models\SkillCategory;
use App\Support\PortfolioCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class PortfolioController extends Controller
{
    public function index(): JsonResponse
    {
        $payload = Cache::remember(PortfolioCache::KEY, now()->addMinutes(30), function () {
            $profile = Profile::first();

            $educations = Education::orderBy('sort_order')->orderBy('id')->get();
            $skills = SkillCategory::orderBy('sort_order')->orderBy('id')->get();
            $projects = Project::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get();
            $activities = Activity::orderBy('sort_order')->orderBy('id')->get();
            $awards = Award::orderBy('sort_order')->orderBy('id')->get();

            return [
                'profile' => [
                    'initials' => $profile?->initials ?? 'PO',
                    'name' => $profile?->name ?? 'Pimpitcha Onpian',
                    'affiliation' => $profile?->affiliation ?? 'CITU · Thammasat',
                    'sectionLabel' => $profile?->section_label ?? '01 / ABOUT',
                    'roleTagline' => $profile?->role_tagline ?? 'CREATIVE INNOVATOR · CITU THAMMASAT',
                    'roleTaglineMobile' => $profile?->role_tagline_mobile ?? 'CITU · THAMMASAT',
                    'headlinePrefix' => $profile?->headline_prefix ?? 'Crafting',
                    'headlineEmphasis' => $profile?->headline_emphasis ?? 'meaningful',
                    'headlineSuffix' => $profile?->headline_suffix ?? 'cultural & digital experiences.',
                    'bio' => $profile?->bio ?? '',
                    'bioMobile' => $profile?->bio_mobile ?? ($profile?->bio ?? ''),
                    'portraitUrl' => $profile?->portrait_url ?? '',
                    'portraitAlt' => $profile?->portrait_alt ?? '',
                    'heroBgUrl' => $profile?->hero_bg_url ?? '/images/hero-bg.jpg',
                    'location' => $profile?->location ?? 'BANGKOK · THA PRACHAN',
                    'cohort' => $profile?->cohort ?? 'BMCI ’26',
                ],
                'education' => [
                    'sectionLabel' => '02 / EDUCATION',
                    'title' => $profile?->education_title ?: 'Academic Foundation',
                    'subtitle' => $profile?->education_subtitle ?? '',
                    'entries' => $educations->map(fn (Education $e) => [
                        'id' => $e->id,
                        'period' => $e->period,
                        'badgeTone' => $e->badge_tone,
                        'level' => $e->level,
                        'institution' => $e->institution,
                        'degree' => $e->degree,
                        'description' => $e->description,
                        'isCurrent' => $e->is_current,
                    ])->values()->all(),
                ],
                'skills' => [
                    'sectionLabel' => '03 / SKILLS',
                    'title' => $profile?->skills_title ?: 'Capabilities & Craft',
                    'subtitle' => $profile?->skills_subtitle ?? '',
                    'categories' => $skills->map(fn (SkillCategory $s) => [
                        'id' => $s->id,
                        'title' => $s->title,
                        'dotColor' => $s->dot_color,
                        'items' => $s->items ?? [],
                        'chips' => $s->chips ?? [],
                        'mobileChips' => $s->mobile_chips ?? ($s->chips ?? []),
                    ])->values()->all(),
                ],
                'works' => [
                    'sectionLabel' => '04 / SELECTED WORKS',
                    'title' => $profile?->works_title ?: 'Curated Projects',
                    'subtitle' => $profile?->works_subtitle ?? '',
                    'projects' => $projects->values()->map(function (Project $p, int $idx) {
                        $gallery = is_array($p->gallery_images) ? array_values(array_filter($p->gallery_images)) : [];
                        if (empty($gallery) && ! empty($p->image_url)) {
                            $gallery = [$p->image_url];
                        }

                        return [
                            'id' => $p->id,
                            'slug' => $p->slug,
                            'index' => $p->index_label ?: str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT),
                            'title' => $p->title,
                            'category' => $p->category,
                            'year' => $p->year,
                            'summary' => $p->summary,
                            'overview' => $p->overview,
                            'role' => $p->role,
                            'tools' => $p->tools ?? [],
                            'imageUrl' => $gallery[0] ?? $p->image_url,
                            'images' => $gallery,
                            'imageAlt' => $p->image_alt ?: $p->title,
                            'externalUrl' => $p->external_url,
                            'externalLabel' => $p->external_label,
                        ];
                    })->values()->all(),
                ],
                'activities' => [
                    'sectionLabel' => '05 / ACTIVITIES',
                    'title' => $profile?->activities_title ?: 'Campus & Creative Activities',
                    'subtitle' => $profile?->activities_subtitle ?? '',
                    'items' => $activities->map(function (Activity $a) {
                        $gallery = is_array($a->gallery_images) ? array_values(array_filter($a->gallery_images)) : [];
                        if (empty($gallery) && ! empty($a->image_url)) {
                            $gallery = [$a->image_url];
                        }

                        return [
                            'id' => $a->id,
                            'title' => $a->title,
                            'period' => $a->period,
                            'role' => $a->role,
                            'badgeTone' => $a->badge_tone,
                            'takeaway' => $a->takeaway,
                            'imageUrl' => $gallery[0] ?? $a->image_url,
                            'images' => $gallery,
                            'imageAlt' => $a->image_alt ?: $a->title,
                            'externalUrl' => $a->external_url,
                            'externalLabel' => $a->external_label,
                        ];
                    })->values()->all(),
                ],
                'awards' => [
                    'sectionLabel' => '06 / AWARDS',
                    'title' => $profile?->awards_title ?: 'Awards & Recognition',
                    'subtitle' => $profile?->awards_subtitle ?? '',
                    'items' => $awards->map(function (Award $aw) {
                        $gallery = is_array($aw->gallery_images) ? array_values(array_filter($aw->gallery_images)) : [];
                        if (empty($gallery) && ! empty($aw->image_url)) {
                            $gallery = [$aw->image_url];
                        }

                        return [
                            'id' => $aw->id,
                            'year' => $aw->year,
                            'title' => $aw->title,
                            'organization' => $aw->organization,
                            'imageUrl' => $gallery[0] ?? $aw->image_url,
                            'images' => $gallery,
                            'imageAlt' => $aw->image_alt ?: $aw->title,
                            'projectId' => $aw->project_id,
                            'activityId' => $aw->activity_id,
                        ];
                    })->values()->all(),
                ],
                'contact' => [
                    'eyebrow' => $profile?->contact_eyebrow ?? 'OPEN FOR COLLABORATION & INTERNSHIPS',
                    'eyebrowMobile' => $profile?->contact_eyebrow_mobile ?? 'OPEN FOR COLLABORATION',
                    'headlinePrefix' => $profile?->contact_headline_prefix ?? 'Let’s create something',
                    'headlineEmphasis' => $profile?->contact_headline_emphasis ?? 'meaningful',
                    'email' => $profile?->contact_email ?? 'hello@pimchanok.design',
                    'socials' => $profile?->socials ?? [],
                    'footerNote' => $profile?->footer_note ?? 'Portfolio · CITU Thammasat University',
                    'copyright' => $profile?->copyright ?? '© 2026 Pimpitcha Onpian',
                ],
            ];
        });

        return response()
            ->json($payload)
            ->header('Cache-Control', 'no-cache');
    }

    public function branding(): JsonResponse
    {
        $payload = Cache::remember(PortfolioCache::BRANDING_KEY, now()->addMinutes(30), function () {
            $profile = Profile::first(['hero_bg_url', 'admin_login_bg_url']);

            return [
                'heroBgUrl' => $profile?->hero_bg_url ?: '/images/hero-bg.jpg',
                'adminLoginBgUrl' => $profile?->admin_login_bg_url ?: ($profile?->hero_bg_url ?: '/images/hero-bg.jpg'),
            ];
        });

        return response()
            ->json($payload)
            ->header('Cache-Control', 'no-cache');
    }

    public function showProject(string $idOrSlug): JsonResponse
    {
        $project = Project::where('is_published', true)
            ->where(function ($query) use ($idOrSlug) {
                if (is_numeric($idOrSlug)) {
                    $query->where('id', (int) $idOrSlug)->orWhere('slug', $idOrSlug);
                } else {
                    $query->where('slug', $idOrSlug);
                }
            })
            ->first();

        if (! $project) {
            return response()->json(['error' => 'Project not found.'], 404);
        }

        return response()->json([
            'id' => $project->id,
            'slug' => $project->slug,
            'index' => $project->index_label,
            'title' => $project->title,
            'category' => $project->category,
            'year' => $project->year,
            'summary' => $project->summary,
            'overview' => $project->overview,
            'role' => $project->role,
            'tools' => $project->tools ?? [],
            'imageUrl' => $project->image_url,
            'imageAlt' => $project->image_alt ?: $project->title,
        ]);
    }
}
