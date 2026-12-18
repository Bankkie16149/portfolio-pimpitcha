<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Services\SupabaseStorageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UploadController extends Controller
{
    public function __construct(
        private readonly SupabaseStorageService $storage
    ) {}

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'folder' => ['nullable', 'string', 'in:profile,hero,projects,activities,awards,admin,general'],
        ]);

        $url = $this->storage->uploadImage(
            $request->file('file'),
            $validated['folder'] ?? 'general'
        );

        return response()->json(['url' => $url], 201);
    }
}
