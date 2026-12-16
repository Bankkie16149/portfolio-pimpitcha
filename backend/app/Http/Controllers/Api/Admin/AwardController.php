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

        return response()->json($award->fresh());
    }

    public function destroy(Award $award): JsonResponse
    {
        $award->delete();
        PortfolioCache::forget();

        return response()->json(['success' => true]);
    }

    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'year' => ['required', 'string', 'max:20'],
            'title' => ['required', 'string', 'max:255'],
            'organization' => ['required', 'string', 'max:255'],
            'project_id' => ['nullable', 'integer', 'exists:projects,id'],
            'activity_id' => ['nullable', 'integer', 'exists:activities,id'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
