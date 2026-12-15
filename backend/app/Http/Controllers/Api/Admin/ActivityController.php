<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Support\PortfolioCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Activity::orderBy('sort_order')->orderBy('id')->get()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validatePayload($request);
        $validated['sort_order'] = $validated['sort_order'] ?? ((Activity::max('sort_order') ?? 0) + 1);

        $activity = Activity::create($validated);
        PortfolioCache::forget();

        return response()->json($activity, 201);
    }

    public function update(Request $request, Activity $activity): JsonResponse
    {
        $activity->update($this->validatePayload($request));
        PortfolioCache::forget();

        return response()->json($activity->fresh());
    }

    public function destroy(Activity $activity): JsonResponse
    {
        $activity->delete();
        PortfolioCache::forget();

        return response()->json(['success' => true]);
    }

    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'period' => ['required', 'string', 'max:120'],
            'role' => ['required', 'string', 'max:160'],
            'badge_tone' => ['nullable', 'string', 'in:primary,secondary'],
            'takeaway' => ['required', 'string', 'max:2000'],
            'image_url' => ['nullable', 'string', 'max:1000'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
