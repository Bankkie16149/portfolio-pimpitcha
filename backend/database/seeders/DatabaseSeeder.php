<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Award;
use App\Models\Education;
use App\Models\Profile;
use App\Models\Project;
use App\Models\SkillCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed initial Admin account
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@pimpitcha.design')],
            [
                'name' => env('ADMIN_NAME', 'Pimpitcha Admin'),
                'password' => env('ADMIN_PASSWORD', 'Admin1234!'),
            ]
        );

        // 2. Import initial portfolio content from existing portfolio.json (only if DB is empty)
        $jsonPath = base_path('../server/data/portfolio.json');
        if (! file_exists($jsonPath)) {
            return;
        }

        $data = json_decode(file_get_contents($jsonPath), true);
        if (! is_array($data)) {
            return;
        }

        if (Profile::count() === 0) {
            $p = $data['profile'] ?? [];
            $c = $data['contact'] ?? [];

            Profile::create([
                'initials' => $p['initials'] ?? 'PO',
                'name' => $p['name'] ?? 'Pimpitcha Onpian',
                'affiliation' => $p['affiliation'] ?? 'CITU · Thammasat',
                'section_label' => $p['sectionLabel'] ?? '01 / ABOUT',
                'role_tagline' => $p['roleTagline'] ?? null,
                'role_tagline_mobile' => $p['roleTaglineMobile'] ?? null,
                'headline_prefix' => $p['headlinePrefix'] ?? 'Crafting',
                'headline_emphasis' => $p['headlineEmphasis'] ?? 'meaningful',
                'headline_suffix' => $p['headlineSuffix'] ?? 'cultural & digital experiences.',
                'bio' => $p['bio'] ?? null,
                'bio_mobile' => $p['bioMobile'] ?? null,
                'portrait_url' => $p['portraitUrl'] ?? null,
                'portrait_alt' => $p['portraitAlt'] ?? null,
                'hero_bg_url' => $p['heroBgUrl'] ?? '/images/hero-bg.jpg',
                'location' => $p['location'] ?? null,
                'cohort' => $p['cohort'] ?? null,
                'education_subtitle' => $data['education']['subtitle'] ?? null,
                'skills_subtitle' => $data['skills']['subtitle'] ?? null,
                'works_subtitle' => $data['works']['subtitle'] ?? null,
                'activities_subtitle' => $data['activities']['subtitle'] ?? null,
                'awards_subtitle' => $data['awards']['subtitle'] ?? null,
                'contact_eyebrow' => $c['eyebrow'] ?? null,
                'contact_eyebrow_mobile' => $c['eyebrowMobile'] ?? null,
                'contact_headline_prefix' => $c['headlinePrefix'] ?? null,
                'contact_headline_emphasis' => $c['headlineEmphasis'] ?? null,
                'contact_email' => $c['email'] ?? 'hello@pimchanok.design',
                'socials' => $c['socials'] ?? [],
                'footer_note' => $c['footerNote'] ?? 'Portfolio · CITU Thammasat University',
                'copyright' => $c['copyright'] ?? '© 2026 Pimpitcha Onpian',
            ]);
        }

        if (Education::count() === 0) {
            foreach ($data['education']['entries'] ?? [] as $idx => $entry) {
                Education::create([
                    'period' => $entry['period'] ?? '',
                    'badge_tone' => $entry['badgeTone'] ?? 'primary',
                    'level' => $entry['level'] ?? null,
                    'institution' => $entry['institution'] ?? '',
                    'degree' => $entry['degree'] ?? null,
                    'description' => $entry['description'] ?? null,
                    'is_current' => (bool) ($entry['isCurrent'] ?? false),
                    'sort_order' => $idx + 1,
                ]);
            }
        }

        if (SkillCategory::count() === 0) {
            foreach ($data['skills']['categories'] ?? [] as $idx => $cat) {
                SkillCategory::create([
                    'title' => $cat['title'] ?? '',
                    'dot_color' => $cat['dotColor'] ?? 'secondary',
                    'items' => $cat['items'] ?? [],
                    'chips' => $cat['chips'] ?? [],
                    'mobile_chips' => $cat['mobileChips'] ?? ($cat['chips'] ?? []),
                    'sort_order' => $idx + 1,
                ]);
            }
        }

        $projectSlugMap = [];
        if (Project::count() === 0) {
            $usedSlugs = [];
            foreach ($data['works']['projects'] ?? [] as $idx => $proj) {
                $baseSlug = Str::slug($proj['title'] ?? ('project-' . ($idx + 1))) ?: ('project-' . ($idx + 1));
                $slug = $baseSlug;
                $suffix = 2;
                while (in_array($slug, $usedSlugs, true)) {
                    $slug = $baseSlug . '-' . $suffix++;
                }
                $usedSlugs[] = $slug;

                $created = Project::create([
                    'slug' => $slug,
                    'index_label' => $proj['index'] ?? str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT),
                    'title' => trim($proj['title'] ?? ''),
                    'category' => trim($proj['category'] ?? 'Design'),
                    'year' => $proj['year'] ?? null,
                    'summary' => $proj['summary'] ?? null,
                    'overview' => $proj['overview'] ?? null,
                    'role' => $proj['role'] ?? null,
                    'tools' => $proj['tools'] ?? [],
                    'image_url' => $proj['imageUrl'] ?? null,
                    'image_alt' => $proj['imageAlt'] ?? null,
                    'is_published' => true,
                    'sort_order' => $idx + 1,
                ]);

                if (! empty($proj['id'])) {
                    $projectSlugMap[$proj['id']] = $created->id;
                }
            }
        }

        if (Activity::count() === 0) {
            foreach ($data['activities']['items'] ?? [] as $idx => $act) {
                Activity::create([
                    'title' => $act['title'] ?? '',
                    'period' => $act['period'] ?? '',
                    'role' => $act['role'] ?? '',
                    'badge_tone' => $act['badgeTone'] ?? 'primary',
                    'takeaway' => $act['takeaway'] ?? '',
                    'image_url' => $act['imageUrl'] ?? null,
                    'image_alt' => $act['imageAlt'] ?? null,
                    'sort_order' => $idx + 1,
                ]);
            }
        }

        if (Award::count() === 0) {
            foreach ($data['awards']['items'] ?? [] as $idx => $award) {
                $linkedProjectId = isset($award['projectId']) ? ($projectSlugMap[$award['projectId']] ?? null) : null;
                Award::create([
                    'year' => $award['year'] ?? '',
                    'title' => $award['title'] ?? '',
                    'organization' => $award['organization'] ?? '',
                    'project_id' => $linkedProjectId,
                    'sort_order' => $idx + 1,
                ]);
            }
        }
    }
}
