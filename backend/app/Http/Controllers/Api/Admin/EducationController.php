<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use App\Support\PortfolioCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Education::orderBy('sort_order')->orderBy('id')->get()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validatePayload($request);
        $validated['sort_order'] = $validated['sort_order'] ?? ((Education::max('sort_order') ?? 0) + 1);

        $education = Education::create($validated);
        PortfolioCache::forget();

        return response()->json($education, 201);
    }

    public function update(Request $request, Education $education): JsonResponse
    {
        $education->update($this->validatePayload($request));
        PortfolioCache::forget();

        return response()->json($education->fresh());
    }

    public function destroy(Education $education): JsonResponse
    {
        $education->delete();
        PortfolioCache::forget();

        return response()->json(['success' => true]);
    }

    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'period' => ['required', 'string', 'max:120'],
            'badge_tone' => ['nullable', 'string', 'in:primary,secondary'],
            'level' => ['nullable', 'string', 'max:120'],
            'institution' => ['required', 'string', 'max:255'],
            'degree' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_current' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
