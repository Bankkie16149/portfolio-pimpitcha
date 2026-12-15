<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\SkillCategory;
use App\Support\PortfolioCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            SkillCategory::orderBy('sort_order')->orderBy('id')->get()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validatePayload($request);
        $validated['sort_order'] = $validated['sort_order'] ?? ((SkillCategory::max('sort_order') ?? 0) + 1);
        $validated['mobile_chips'] = $validated['mobile_chips'] ?? ($validated['chips'] ?? []);

        $skill = SkillCategory::create($validated);
        PortfolioCache::forget();

        return response()->json($skill, 201);
    }

    public function update(Request $request, SkillCategory $skill): JsonResponse
    {
        $validated = $this->validatePayload($request);
        if (! isset($validated['mobile_chips'])) {
            $validated['mobile_chips'] = $validated['chips'] ?? [];
        }

        $skill->update($validated);
        PortfolioCache::forget();

        return response()->json($skill->fresh());
    }

    public function destroy(SkillCategory $skill): JsonResponse
    {
        $skill->delete();
        PortfolioCache::forget();

        return response()->json(['success' => true]);
    }

    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'dot_color' => ['nullable', 'string', 'in:secondary,primary-container'],
            'items' => ['nullable', 'array'],
            'items.*' => ['string', 'max:160'],
            'chips' => ['nullable', 'array'],
            'chips.*' => ['string', 'max:80'],
            'mobile_chips' => ['nullable', 'array'],
            'mobile_chips.*' => ['string', 'max:80'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
