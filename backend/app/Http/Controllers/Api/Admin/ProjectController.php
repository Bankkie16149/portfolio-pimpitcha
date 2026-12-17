<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Support\PortfolioCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Project::orderBy('sort_order')->orderBy('id')->get()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validatePayload($request);
        $validated['slug'] = $this->generateUniqueSlug($validated['title']);
        $validated['sort_order'] = $validated['sort_order'] ?? ((Project::max('sort_order') ?? 0) + 1);

        $project = Project::create($validated);
        PortfolioCache::forget();

        return response()->json($project, 201);
    }

    public function update(Request $request, Project $project): JsonResponse
    {
        $validated = $this->validatePayload($request);

        if ($validated['title'] !== $project->title) {
            $validated['slug'] = $this->generateUniqueSlug($validated['title'], $project->id);
        }

        $project->update($validated);
        PortfolioCache::forget();

        return response()->json($project);
    }

    public function destroy(Project $project): JsonResponse
    {
        $project->delete();
        PortfolioCache::forget();

        return response()->json(['success' => true]);
    }

    private function validatePayload(Request $request): array
    {
        $validated = $request->validate([
            'index_label' => ['nullable', 'string', 'max:10'],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:120'],
            'year' => ['nullable', 'string', 'max:20'],
            'summary' => ['nullable', 'string', 'max:1000'],
            'overview' => ['nullable', 'string', 'max:4000'],
            'role' => ['nullable', 'string', 'max:200'],
            'tools' => ['nullable', 'array'],
            'tools.*' => ['string', 'max:80'],
            'image_url' => ['nullable', 'string', 'max:1000'],
            'gallery_images' => ['nullable', 'array', 'max:12'],
            'gallery_images.*' => ['string', 'max:1000'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'external_url' => ['nullable', 'url:http,https', 'max:1000'],
            'external_label' => ['nullable', 'string', 'max:100'],
            'is_published' => ['boolean'],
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

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'project';
        $slug = $base;
        $counter = 2;

        while (
            Project::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
