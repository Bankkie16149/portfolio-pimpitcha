<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Award;
use App\Support\PortfolioCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AwardController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Award::orderBy('sort_order')->orderBy('id')->get()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validatePayload($request);
        $validated['sort_order'] = $validated['sort_order'] ?? ((Award::max('sort_order') ?? 0) + 1);

        $award = Award::create($validated);
        PortfolioCache::forget();

        return response()->json($award, 201);
    }

    public function update(Request $request, Award $award): JsonResponse
    {
        $award->update($this->validatePayload($request));
        PortfolioCache::forget();

        return response()->json($award);
    }

    public function destroy(Award $award): JsonResponse
    {
        $award->delete();
        PortfolioCache::forget();

        return response()->json(['success' => true]);
    }

    private function validatePayload(Request $request): array
    {
        $validated = $request->validate([
            'year' => ['required', 'string', 'max:20'],
            'title' => ['required', 'string', 'max:255'],
            'organization' => ['required', 'string', 'max:255'],
            'image_url' => ['nullable', 'string', 'max:1000'],
            'gallery_images' => ['nullable', 'array', 'max:8'],
            'gallery_images.*' => ['string', 'max:1000'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'project_id' => ['nullable', 'integer', 'exists:projects,id'],
            'activity_id' => ['nullable', 'integer', 'exists:activities,id'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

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
