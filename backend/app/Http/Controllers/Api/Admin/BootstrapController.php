<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Award;
use App\Models\ContactMessage;
use App\Models\Education;
use App\Models\Profile;
use App\Models\Project;
use App\Models\SkillCategory;
use Illuminate\Http\JsonResponse;

class BootstrapController extends Controller
{
    /**
     * Return all Admin CMS datasets in a single HTTP request & DB connection
     * to avoid 7 parallel requests on initial Admin dashboard load.
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'profile' => Profile::firstOrCreate([], ['name' => 'Pimpitcha Onpian']),
            'projects' => Project::orderBy('sort_order')->orderBy('id')->get(),
            'activities' => Activity::orderBy('sort_order')->orderBy('id')->get(),
            'educations' => Education::orderBy('sort_order')->orderBy('id')->get(),
            'skills' => SkillCategory::orderBy('sort_order')->orderBy('id')->get(),
            'awards' => Award::orderBy('sort_order')->orderBy('id')->get(),
            'messages' => ContactMessage::orderByDesc('created_at')->get(),
        ]);
    }
}
