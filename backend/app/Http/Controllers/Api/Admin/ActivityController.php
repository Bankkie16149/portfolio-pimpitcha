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

        return response()->json($activity);
    }

    public function destroy(Activity $activity): JsonResponse
    {
        $activity->delete();
        PortfolioCache::forget();

        return response()->json(['success' => true]);
    }

    private function validatePayload(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'period' => ['required', 'string', 'max:120'],
            'role' => ['required', 'string', 'max:160'],
            'badge_tone' => ['nullable', 'string', 'in:primary,secondary'],
            'takeaway' => ['required', 'string', 'max:2000'],
            'image_url' => ['nullable', 'string', 'max:1000'],
            'gallery_images' => ['nullable', 'array', 'max:10'],
            'gallery_images.*' => ['string', 'max:1000'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'external_url' => ['nullable', 'url:http,https', 'max:1000'],
            'external_label' => ['nullable', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        // Normalize gallery_images and keep image_url synced with the first photo
        $gallery = array_values(array_filter(array_map(
            static fn ($url) => is_string($url) ? trim($url) : '',
            $validated['gallery_images'] ?? []
        )));

        if (empty($gallery) && ! empty($validated['image_url'])) {
            $gallery = [trim($validated['image_url'])];
        }

        $validated['gallery_images'] = $gallery;
        $validated['image_url'] = $gallery[0] ?? ($validated['image_url'] ?? null);

        return $validated;
    }
}
