<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class SupabaseStorageService
{
    public function uploadImage(UploadedFile $file, string $folder = 'general'): string
    {
        $baseUrl = config('supabase.url');
        $serviceKey = config('supabase.service_role_key');
        $bucket = config('supabase.storage_bucket', 'portfolio-media');

        if (! $baseUrl || ! $serviceKey) {
            throw new RuntimeException('Supabase Storage is not configured in backend/.env.');
        }

        $safeFolder = preg_replace('/[^a-zA-Z0-9_-]/', '', $folder) ?: 'general';
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        $filename = now()->format('YmdHis') . '_' . Str::random(10) . '.' . $extension;
        $objectPath = "{$safeFolder}/{$filename}";

        $endpoint = "{$baseUrl}/storage/v1/object/{$bucket}/{$objectPath}";

        $response = Http::withHeaders([
            'apikey' => $serviceKey,
            'Authorization' => "Bearer {$serviceKey}",
            'x-upsert' => 'true',
        ])
            ->withBody(file_get_contents($file->getRealPath()), $file->getMimeType() ?: 'application/octet-stream')
            ->post($endpoint);

        if (! $response->successful()) {
            throw new RuntimeException('Supabase Storage upload failed: ' . $response->body());
        }

        return "{$baseUrl}/storage/v1/object/public/{$bucket}/{$objectPath}";
    }
}
