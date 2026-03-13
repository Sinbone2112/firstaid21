<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAccidentRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AccidentController extends Controller
{
    /**
     * Store a new accident report and get first-aid recommendations from Gemini.
     *
     * @param StoreAccidentRequest $request
     * @return JsonResponse
     */
    public function store(StoreAccidentRequest $request): JsonResponse
    {
        try {
            // Store the uploaded image
            $imagePath = $this->storeImage($request->file('photo'));

            // Prepare the image for Gemini API (base64 encoded)
            $imageData = $this->encodeImageForGemini($imagePath);

            // Validate that the image is actually an accident/medical image
            $isValidImage = $this->validateAccidentImage($imageData['base64'], $imageData['mime_type']);
            
            if (!$isValidImage) {
                // Delete the stored image if validation fails
                Storage::disk('public')->delete($imagePath);
                
                return response()->json([
                    'success' => false,
                    'message' => 'The uploaded image does not appear to be an accident or medical situation. Please upload an image showing an injury, wound, or medical condition.',
                ], 422);
            }

            // Call Gemini API for first-aid analysis
            $geminiResponse = $this->callGeminiAPI(
                $imageData['base64'],
                $imageData['mime_type'],
                $request->input('accident_type'),
                $request->input('symptoms', [])
            );

            // Parse and structure the response
            $structuredResponse = $this->parseGeminiResponse($geminiResponse);

            // Generate full URL for the stored image
            $fullImageUrl = asset('storage/' . $imagePath);

            return response()->json([
                'success' => true,
                'data' => $structuredResponse,
                'image_path' => $fullImageUrl,
            ], 200);
        } catch (\Exception $e) {
            Log::error('Accident API Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing your request.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Store the uploaded image in storage/app/public/accidents.
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @return string
     */
    private function storeImage($file): string
    {
        // Ensure the accidents directory exists
        $directory = 'accidents';
        if (!Storage::disk('public')->exists($directory)) {
            Storage::disk('public')->makeDirectory($directory);
        }

        // Generate a unique filename
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

        // Store the file
        $path = $file->storeAs($directory, $filename, 'public');

        return $path;
    }

    /**
     * Encode image to base64 for Gemini API.
     *
     * @param string $imagePath
     * @return array{base64: string, mime_type: string}
     */
    private function encodeImageForGemini(string $imagePath): array
    {
        $fullPath = Storage::disk('public')->path($imagePath);
        $imageData = file_get_contents($fullPath);
        $mimeType = mime_content_type($fullPath) ?: 'image/jpeg';

        // Ensure MIME type is valid for Gemini
        $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($mimeType, $allowedMimeTypes)) {
            $mimeType = 'image/jpeg'; // Default fallback
        }

        return [
            'base64' => base64_encode($imageData),
            'mime_type' => $mimeType,
        ];
    }

    /**
     * Validate that the uploaded image is actually an accident/medical image.
     *
     * @param string $imageBase64
     * @param string $mimeType
     * @return bool
     */
    private function validateAccidentImage(string $imageBase64, string $mimeType): bool
    {
        try {
            $apiKey = config('services.gemini.api_key');
            $baseUrl = config('services.gemini.api_base_url');
            $model = config('services.gemini.model');
            $apiVersion = config('services.gemini.api_version');

            if (!$apiKey) {
                // If API key is not configured, skip validation (allow the image)
                return true;
            }

            $apiUrl = "{$baseUrl}/{$apiVersion}/models/{$model}:generateContent";

            $validationPrompt = "Analyze this image and determine if it shows a medical situation, accident, injury, wound, or health-related condition that requires first aid.

Respond with ONLY a JSON object in this exact format:
{
    \"is_valid\": true or false,
    \"reason\": \"brief explanation\"
}

Return false if the image shows:
- Normal everyday scenes (landscapes, buildings, food, etc.)
- Selfies or portraits without visible injuries
- Text documents or screenshots
- Animals or objects unrelated to human medical situations
- Artwork or illustrations (unless showing medical conditions)

Return true if the image shows:
- Visible injuries, wounds, or burns
- Medical conditions or symptoms
- Accidents or trauma
- Body parts with medical issues
- Medical equipment or procedures";

            $payload = [
                'contents' => [
                    [
                        'parts' => [
                            [
                                'text' => $validationPrompt,
                            ],
                            [
                                'inline_data' => [
                                    'mime_type' => $mimeType,
                                    'data' => $imageBase64,
                                ],
                            ],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'temperature' => 0.2,
                    'maxOutputTokens' => 200,
                ],
            ];

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'x-goog-api-key' => $apiKey,
            ])->post($apiUrl, $payload);

            if (!$response->successful()) {
                // If validation API fails, log but allow the image (fail open)
                Log::warning('Image validation API failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                return true;
            }

            $responseData = $response->json();
            $textContent = $responseData['candidates'][0]['content']['parts'][0]['text'] ?? null;

            if (!$textContent) {
                return true; // Fail open if we can't parse response
            }

            // Remove markdown code blocks if present
            $textContent = preg_replace('/```json\s*/', '', $textContent);
            $textContent = preg_replace('/```\s*/', '', $textContent);
            $textContent = trim($textContent);

            $parsed = json_decode($textContent, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                return true; // Fail open if JSON parsing fails
            }

            return $parsed['is_valid'] ?? true; // Default to true if field is missing

        } catch (\Exception $e) {
            // Log error but allow the image (fail open)
            Log::warning('Image validation error: ' . $e->getMessage());
            return true;
        }
    }

    /**
     * Call Google Gemini API with image and symptoms.
     *
     * @param string $imageBase64
     * @param string $mimeType
     * @param string $accidentType
     * @param array $symptoms
     * @return array
     * @throws \Exception
     */
    private function callGeminiAPI(string $imageBase64, string $mimeType, string $accidentType, array $symptoms): array
    {
        $apiKey = config('services.gemini.api_key');
        $baseUrl = config('services.gemini.api_base_url');
        $model = config('services.gemini.model');
        $apiVersion = config('services.gemini.api_version');

        if (!$apiKey) {
            throw new \Exception('Gemini API key is not configured. Please set GEMINI_API_KEY in your .env file.');
        }

        // Construct the full API URL with model
        $apiUrl = "{$baseUrl}/{$apiVersion}/models/{$model}:generateContent";

        // Construct the prompt
        $prompt = $this->buildPrompt($accidentType, $symptoms);

        // Prepare the request payload (without response_mime_type as it's not supported in all API versions)
        $payload = [
            'contents' => [
                [
                    'parts' => [
                        [
                            'text' => $prompt,
                        ],
                        [
                            'inline_data' => [
                                'mime_type' => $mimeType,
                                'data' => $imageBase64,
                            ],
                        ],
                    ],
                ],
            ],
            'generationConfig' => [
                'temperature' => 0.4,
                'topK' => 32,
                'topP' => 1,
                'maxOutputTokens' => 4096,
            ],
        ];

        // Try with primary configuration (using header-based auth as per Gemini API docs)
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'x-goog-api-key' => $apiKey,
        ])->post($apiUrl, $payload);

        // If 404, try alternative models and API versions
        if ($response->status() === 404) {
            $fallbackModels = ['gemini-3-flash-preview', 'gemini-pro-vision', 'gemini-1.5-pro', 'gemini-1.5-flash-latest'];
            $fallbackVersions = ['v1beta', 'v1'];

            foreach ($fallbackVersions as $version) {
                foreach ($fallbackModels as $fallbackModel) {
                    if ($fallbackModel === $model && $version === $apiVersion) {
                        continue; // Skip already tried combination
                    }

                    $fallbackUrl = "{$baseUrl}/{$version}/models/{$fallbackModel}:generateContent";

                    Log::info("Trying fallback: {$fallbackModel} with {$version}", [
                        'url' => $fallbackUrl,
                    ]);

                    $fallbackResponse = Http::withHeaders([
                        'Content-Type' => 'application/json',
                        'x-goog-api-key' => $apiKey,
                    ])->post($fallbackUrl, $payload);

                    if ($fallbackResponse->successful()) {
                        Log::info("Success with fallback: {$fallbackModel} / {$version}");
                        return $fallbackResponse->json();
                    }
                }
            }
        }

        if (!$response->successful()) {
            $errorBody = $response->json();
            $errorMessage = $errorBody['error']['message'] ?? $response->body();

            Log::error('Gemini API Error', [
                'status' => $response->status(),
                'body' => $response->body(),
                'model' => $model,
                'api_version' => $apiVersion,
                'url' => $apiUrl,
            ]);

            // If model not found, suggest alternatives
            if ($response->status() === 404 && str_contains($errorMessage, 'not found')) {
                throw new \Exception(
                    "Gemini model '{$model}' not found for API version '{$apiVersion}'. " .
                    "Please try setting GEMINI_MODEL and GEMINI_API_VERSION in your .env. " .
                    "Try: GEMINI_MODEL=gemini-pro-vision and GEMINI_API_VERSION=v1"
                );
            }

            throw new \Exception('Failed to get response from Gemini API. Status: ' . $response->status() . ' - ' . $errorMessage);
        }

        return $response->json();
    }

    /**
     * Build the prompt for Gemini API.
     *
     * @param string $accidentType
     * @param array $symptoms
     * @return string
     */
    private function buildPrompt(string $accidentType, array $symptoms): string
    {
        $symptomsList = implode(', ', $symptoms);

        return "You are a medical first-aid expert. Analyze the provided image of an accident along with the following information:

Accident Type: {$accidentType}
Symptoms: {$symptomsList}

IMPORTANT: You must respond ONLY with valid JSON. Do not include any markdown code blocks, explanations, or text outside the JSON.

Provide a structured JSON response with this exact format:
{
    \"severity\": \"low\" | \"medium\" | \"high\" | \"critical\",
    \"first_aid_steps\": [
        {
            \"step_number\": 1,
            \"title\": \"Step title\",
            \"description\": \"Detailed description of what to do\",
            \"important_notes\": \"Any important warnings or notes\"
        }
    ],
    \"notes\": \"Additional important information or warnings\",
    \"recommendation\": \"When to seek professional medical help\"
}

Be specific, clear, and prioritize safety. Provide actionable first-aid steps that can be followed immediately. Return only the JSON object, nothing else.";
    }

    /**
     * Parse and structure the Gemini API response.
     *
     * @param array $geminiResponse
     * @return array
     */
    private function parseGeminiResponse(array $geminiResponse): array
    {
        try {
            // Extract the text content from Gemini response
            $textContent = $geminiResponse['candidates'][0]['content']['parts'][0]['text'] ?? null;

            if (!$textContent) {
                throw new \Exception('Invalid response format from Gemini API');
            }

            // Remove markdown code blocks if present
            $textContent = preg_replace('/```json\s*/', '', $textContent);
            $textContent = preg_replace('/```\s*/', '', $textContent);
            $textContent = trim($textContent);

            // Decode JSON
            $parsed = json_decode($textContent, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \Exception('Failed to parse JSON response: ' . json_last_error_msg());
            }

            // Validate and structure the response
            return [
                'severity' => $parsed['severity'] ?? 'medium',
                'first_aid_steps' => $parsed['first_aid_steps'] ?? [],
                'notes' => $parsed['notes'] ?? '',
                'recommendation' => $parsed['recommendation'] ?? 'Seek professional medical help if symptoms worsen.',
            ];
        } catch (\Exception $e) {
            Log::error('Failed to parse Gemini response', [
                'error' => $e->getMessage(),
                'response' => $geminiResponse,
            ]);

            // Return a safe default response
            return [
                'severity' => 'medium',
                'first_aid_steps' => [
                    [
                        'step_number' => 1,
                        'title' => 'Seek Medical Help',
                        'description' => 'Please consult with a medical professional for proper assessment and treatment.',
                        'important_notes' => 'This is a default response. The AI analysis could not be processed.',
                    ],
                ],
                'notes' => 'Unable to process AI analysis. Please seek professional medical help.',
                'recommendation' => 'Contact emergency services or visit a healthcare provider immediately.',
            ];
        }
    }
}
