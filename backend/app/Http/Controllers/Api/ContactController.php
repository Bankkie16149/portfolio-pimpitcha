<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'topic' => ['nullable', 'string', 'max:100'],
            'message' => ['required', 'string', 'min:10', 'max:4000'],
        ]);

        $entry = ContactMessage::create([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'topic' => trim($validated['topic'] ?? '') ?: 'General Inquiry',
            'message' => trim($validated['message']),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Thank you for reaching out. Your message has been received.',
            'id' => $entry->id,
        ], 201);
    }
}
