<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Exception;

class AIController extends Controller
{
    public function chat(Request $request)
    {
        // 1. Validate សារផ្ញើមកពី React
        $request->validate([
            'message' => 'required|string',
        ]);

        try {
            // ទាញយកតម្លៃពី config/services.php
            $apiKey = config('services.gemini.key');
            $model = config('services.gemini.model', 'gemini-1.5-flash'); 

            if (!$apiKey) {
                return response()->json([
                    'error' => 'Configuration Error',
                    'details' => 'Gemini API key is missing in backend server.',
                ], 500);
            }

            // 2. កែប្រែ Payload ឱ្យត្រូវតាមទម្រង់ Google AI Studio Gemini API
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->withOptions([
                'verify' => false, // ជួយកុំឱ្យជាប់ SSL នៅលើ Windows Local
            ])->timeout(30)->post(
                "https://generativelanguage.googleapis.com/v1/models/{$model}:generateContent?key={$apiKey}",
                [
                    'contents' => [
                        [
                            'role' => 'user',
                            'parts' => [
                                [
                                    // បញ្ចូល System Prompt ណែនាំ AI និង សាររបស់ User ចូលគ្នា
                                    'text' => "Instructions: You are Booking.com AI assistant. Suggest hotels, prices, itineraries based on user needs. Answer concisely.\n\nUser Message: " . $request->message
                                ]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.7,
                    ]
                ]
            );

            if ($response->failed()) {
                return response()->json([
                    'error' => 'Failed to connect to Gemini AI.',
                    'details' => $response->json('error.message') ?? $response->body(),
                ], $response->status());
            }

            // 3. កែសម្រួលការទាញយកអក្សរចម្លើយ (Response Path) ឱ្យត្រូវនឹង Gemini JSON Structure
            $reply = $response->json('candidates.0.content.parts.0.text') ?? "Hmm, I didn't get a reply. Try again?";

            return response()->json([
                'reply' => $reply,
            ]);

        } catch (Exception $e) {
            return response()->json([
                'error' => 'Backend Controller server exception.',
                'details' => $e->getMessage()
            ], 500);
        }
    }
}