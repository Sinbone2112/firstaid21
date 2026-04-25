<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAccidentRequest;
use App\Models\AccidentReport;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AccidentController extends Controller
{
    /**
     * Get first-aid guidance for an accident (without reporting it).
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getFirstAidGuidance(Request $request): JsonResponse
    {
        try {
            $responseLanguage = $this->resolveResponseLanguage($request);

            $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
                'photo' => [
                    'nullable',
                    'image',
                    'mimes:jpeg,jpg,png,webp',
                    'max:10240', // 10MB max
                ],
                'accident_type' => [
                    'required',
                    'string',
                    \Illuminate\Validation\Rule::in(['road_accident', 'burns', 'bleeding', 'electric_shock', 'fracture', 'drowning']),
                ],
                'symptoms' => [
                    'nullable',
                    'array',
                ],
                'symptoms.*' => [
                    'string',
                    'max:255',
                ],
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed.',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $firstAidData = null;
            $imagePath = null;

            // Process image if provided
            if ($request->hasFile('photo')) {
                $imagePath = $this->storeImage($request->file('photo'));

                // Prepare the image for Gemini API (base64 encoded)
                $imageData = $this->encodeImageForGemini($imagePath);

                // Validate that the image is actually an accident/medical image
                $isValidImage = $this->validateAccidentImage($imageData['base64'], $imageData['mime_type']);

                if (!$isValidImage) {
                    Storage::disk('public')->delete($imagePath);

                    return response()->json([
                        'success' => false,
                        'message' => 'The uploaded image does not appear to be an accident or medical situation. Please upload an image showing an injury, wound, or medical condition.',
                    ], 422);
                }

                // Call configured AI provider for first-aid analysis
                $aiResponse = $this->callAiProvider(
                    $imageData['base64'],
                    $imageData['mime_type'],
                    $request->input('accident_type'),
                    $request->input('symptoms', []),
                    $responseLanguage
                );

                // Parse and structure the response
                $firstAidData = $this->parseAiResponse($aiResponse);

                // Clean up temporary image (optional - you might want to keep it)
                // Storage::disk('public')->delete($imagePath);
            } else {
                // If no image provided, return basic first aid guidance based on accident type
                $firstAidData = $this->getBasicFirstAidGuidance($request->input('accident_type'), $request->input('symptoms', []));
                $firstAidData = $this->translateGuidanceIfNeeded($firstAidData, $responseLanguage);
            }

            return response()->json([
                'success' => true,
                'message' => 'First aid guidance retrieved successfully.',
                'data' => [
                    'first_aid_guidance' => $firstAidData,
                    'image_path' => $imagePath ? asset('storage/' . $imagePath) : null,
                ],
            ], 200);
        } catch (\Exception $e) {
            Log::error('First Aid Guidance API Error: ' . $e->getMessage(), [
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
     * Store a new accident report (without first-aid guidance).
     *
     * @param StoreAccidentRequest $request
     */
    public function store(StoreAccidentRequest $request)
    {
        try {
            DB::beginTransaction();

            $user = Auth::user();
            if (!$user) {
                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Authentication required.',
                    ], 401);
                }
                return redirect()->route('login');
            }

            $imagePath = null;
            $videoPath = null;

            // Store the uploaded image if provided
            if ($request->hasFile('photo')) {
                $imagePath = $this->storeImage($request->file('photo'));
            }

            // Store the uploaded video if provided
            if ($request->hasFile('video')) {
                $videoPath = $this->storeVideo($request->file('video'));
            }

            // Create the accident report
            $accidentReport = AccidentReport::create([
                'reporter_id' => $user->id,
                'accident_type' => $request->input('accident_type'),
                'description' => $request->input('description'),
                'severity_level' => $request->input('severity_level'),
                'accident_date_time' => $request->input('accident_date_time'),
                'latitude' => $request->input('latitude'),
                'longitude' => $request->input('longitude'),
                'location_text' => $request->input('location_text'),
                'photo_path' => $imagePath,
                'video_path' => $videoPath,
                'status' => 'pending',
            ]);

            // Create notification for healthcare professionals and emergency teams
            $this->createAccidentReportNotification($accidentReport);

            DB::commit();

            // Generate full URLs for stored files
            $fullImageUrl = $imagePath ? asset('storage/' . $imagePath) : null;
            $fullVideoUrl = $videoPath ? asset('storage/' . $videoPath) : null;

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => true,
                    'message' => 'Accident report submitted successfully.',
                    'data' => [
                        'accident_report' => $accidentReport->load('reporter'),
                        'image_path' => $fullImageUrl,
                        'video_path' => $fullVideoUrl,
                    ],
                ], 201);
            }

            return redirect()->route('accidents.show', $accidentReport->id)
                ->with('success', 'Accident report submitted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Accident API Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'An error occurred while processing your request.',
                    'error' => config('app.debug') ? $e->getMessage() : null,
                ], 500);
            }

            return back()->with('error', 'An error occurred while processing your request.')->withInput();
        }
    }

    /**
     * Show the form for creating a new accident report.
     */
    public function create(): View
    {
        return view('accidents.create');
    }

    /**
     * List accident reports.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = AccidentReport::with(['reporter', 'clinicalReview.healthcareProfessional', 'emergencyDispatch']);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->input('status'));
        }

        // Filter by accident type
        if ($request->has('accident_type')) {
            $query->where('accident_type', $request->input('accident_type'));
        }

        // Filter by severity
        if ($request->has('severity_level')) {
            $query->where('severity_level', $request->input('severity_level'));
        }

        // Regular users can only see their own reports
        if ($user && method_exists($user, 'hasRole') && !$user->hasRole(['admin', 'healthcare_professional', 'emergency_team'])) {
            $query->where('reporter_id', $user->id);
        }

        $reports = $query->orderBy('created_at', 'desc')
            ->paginate($request->input('per_page', 15));

        // Return JSON for API requests, view for web requests
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'data' => $reports,
            ]);
        }

        return view('accidents.index', compact('reports'));
    }

    /**
     * Show a specific accident report.
     */
    public function show(Request $request, $id)
    {
        $user = Auth::user();

        $report = AccidentReport::with([
            'reporter',
            'clinicalReview.healthcareProfessional',
            'emergencyDispatch.dispatcher',
            'emergencyDispatch.assignedTeamMember',
        ])->findOrFail($id);

        // Check authorization
        if (
            method_exists($user, 'hasRole') && !$user->hasRole(['admin', 'healthcare_professional', 'emergency_team'])
            && $report->reporter_id !== $user->id
        ) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access.',
                ], 403);
            }
            abort(403, 'Unauthorized access.');
        }

        // Return JSON for API requests, view for web requests
        if ($request->expectsJson() || $request->is('api/*')) {
            // Generate full URLs for stored files
            $fullImageUrl = $report->photo_path ? asset('storage/' . $report->photo_path) : null;
            $fullVideoUrl = $report->video_path ? asset('storage/' . $report->video_path) : null;

            return response()->json([
                'success' => true,
                'message' => 'Accident report retrieved successfully.',
                'data' => [
                    'accident_report' => $report,
                    'image_url' => $report->photo_path ?? null,
                    'video_url' => $report->video_path ?? null,
                ],
            ], 200);
        }

        return view('accidents.show', compact('report'));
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
     * Store the uploaded video in storage/app/public/accidents.
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @return string
     */
    private function storeVideo($file): string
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
     * Create notification when accident report is submitted.
     */
    private function createAccidentReportNotification(AccidentReport $accidentReport): void
    {
        // Notify healthcare professionals
        $healthcareProfessionals = \App\Models\User::role('healthcare_professional')->get();
        foreach ($healthcareProfessionals as $professional) {
            Notification::create([
                'user_id' => $professional->id,
                'type' => 'accident_report_submitted',
                'title' => 'New Accident Report',
                'message' => "A new {$accidentReport->accident_type} accident report has been submitted.",
                'notifiable_type' => AccidentReport::class,
                'notifiable_id' => $accidentReport->id,
            ]);
        }

        // Notify emergency teams if severity is high or critical
        if (in_array($accidentReport->severity_level, ['high', 'critical'])) {
            $emergencyTeams = \App\Models\User::role('emergency_team')->get();
            foreach ($emergencyTeams as $team) {
                Notification::create([
                    'user_id' => $team->id,
                    'type' => 'accident_report_submitted',
                    'title' => 'Urgent: New Accident Report',
                    'message' => "A {$accidentReport->severity_level} severity {$accidentReport->accident_type} accident has been reported.",
                    'notifiable_type' => AccidentReport::class,
                    'notifiable_id' => $accidentReport->id,
                ]);
            }
        }

        // Notify admins
        $admins = \App\Models\User::role('admin')->get();
        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'type' => 'accident_report_submitted',
                'title' => 'New Accident Report',
                'message' => "A new accident report has been submitted.",
                'notifiable_type' => AccidentReport::class,
                'notifiable_id' => $accidentReport->id,
            ]);
        }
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
            if ($this->getModelProvider() === 'external') {
                return $this->validateAccidentImageWithExternalProvider($imageBase64, $mimeType);
            }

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
     * Validate accident image using external AI provider.
     */
    private function validateAccidentImageWithExternalProvider(string $imageBase64, string $mimeType): bool
    {
        $baseUrl = rtrim((string) config('services.ai.external_base_url', ''), '/');
        $endpoint = ltrim((string) config('services.ai.external_generate_endpoint', '/api/generate'), '/');
        $model = (string) config('services.ai.external_model', '');

        if ($baseUrl === '' || $model === '') {
            return false; // Fail closed for external validation
        }

        $validationPrompt = "Analyze this image and determine if it shows a medical situation, accident, injury, wound, or health-related condition that requires first aid.

The image MIME type is {$mimeType}.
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
            'model' => $model,
            'prompt' => $validationPrompt,
            'images' => [$imageBase64],
            'stream' => false,
        ];

        $headers = ['Content-Type' => 'application/json'];
        $apiKey = (string) config('services.ai.external_api_key', '');
        if ($apiKey !== '') {
            $headers['Authorization'] = 'Bearer ' . $apiKey;
        }

        $apiUrl = "{$baseUrl}/{$endpoint}";

        try {
            $response = Http::withHeaders($headers)->post($apiUrl, $payload);
        } catch (\Throwable $e) {
            $errorMessage = $e->getMessage();
            $shouldRetryWithHttp = str_starts_with($apiUrl, 'https://')
                && str_contains(strtolower($errorMessage), 'wrong version number');

            if (!$shouldRetryWithHttp) {
                Log::warning('External image validation request failed', [
                    'error' => $errorMessage,
                ]);
                return false; // Fail closed
            }

            $fallbackApiUrl = preg_replace('/^https:\/\//i', 'http://', $apiUrl) ?? $apiUrl;
            $response = Http::withHeaders($headers)->post($fallbackApiUrl, $payload);
        }

        if (!$response->successful()) { 
            Log::warning('External image validation API failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            return false; // Fail closed
        }

        $responseData = $response->json();
        $textContent = $responseData['response'] ?? null;
        if (!$textContent || !is_string($textContent)) {
            return false; // Fail closed
        }

        $textContent = preg_replace('/```json\s*/', '', $textContent);
        $textContent = preg_replace('/```\s*/', '', $textContent);
        $textContent = trim($textContent);

        $parsed = json_decode($textContent, true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($parsed)) {
            return false; // Fail closed
        }

        return (bool) ($parsed['is_valid'] ?? true);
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
    private function callGeminiAPI(string $imageBase64, string $mimeType, string $accidentType, array $symptoms, string $language): array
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
        $prompt = $this->buildPrompt($accidentType, $symptoms, $language);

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
     * Call the configured AI provider.
     */
    private function callAiProvider(string $imageBase64, string $mimeType, string $accidentType, array $symptoms, string $language): array
    {
        $provider = $this->getModelProvider();

        if ($provider === 'external') {
            return $this->callExternalModelProvider($imageBase64, $mimeType, $accidentType, $symptoms, $language);
        }

        return $this->callGeminiAPI($imageBase64, $mimeType, $accidentType, $symptoms, $language);
    }

    /**
     * Resolve model provider from configuration.
     */
    private function getModelProvider(): string
    {
        $provider = strtolower((string) config('services.ai.model_provider', 'gemini'));

        return in_array($provider, ['gemini', 'external'], true) ? $provider : 'gemini';
    }

    /**
     * Call external AI provider (Ollama-style generate endpoint).
     */
    private function callExternalModelProvider(string $imageBase64, string $mimeType, string $accidentType, array $symptoms, string $language): array
    {
        $baseUrl = rtrim((string) config('services.ai.external_base_url', ''), '/');
        $endpoint = ltrim((string) config('services.ai.external_generate_endpoint', '/api/generate'), '/');
        $model = (string) config('services.ai.external_model', '');

        if ($baseUrl === '' || $model === '') {
            throw new \Exception('External AI provider is not fully configured. Please set EXTERNAL_AI_BASE_URL and EXTERNAL_AI_MODEL in your .env file.');
        }

        $apiUrl = "{$baseUrl}/{$endpoint}";
        $prompt = $this->buildPrompt($accidentType, $symptoms, $language);

        // Keep compatibility with Ollama-style payload used in test_ollama.php.
        // Send image in `images` to avoid inflating prompt token count.
        $payload = [
            'model' => $model,
            'prompt' => $prompt,
            'images' => [$imageBase64],
            'stream' => false,
        ];

        $headers = ['Content-Type' => 'application/json'];
        $apiKey = (string) config('services.ai.external_api_key', '');
        if ($apiKey !== '') {
            $headers['Authorization'] = 'Bearer ' . $apiKey;
        }

        try {
            $response = Http::withHeaders($headers)->post($apiUrl, $payload);
        } catch (\Throwable $e) {
            $errorMessage = $e->getMessage();
            $shouldRetryWithHttp = str_starts_with($apiUrl, 'https://')
                && str_contains(strtolower($errorMessage), 'wrong version number');

            if (!$shouldRetryWithHttp) {
                throw $e;
            }

            $fallbackApiUrl = preg_replace('/^https:\/\//i', 'http://', $apiUrl) ?? $apiUrl;
            Log::warning('External AI SSL mismatch detected; retrying with HTTP.', [
                'original_url' => $apiUrl,
                'fallback_url' => $fallbackApiUrl,
            ]);

            $response = Http::withHeaders($headers)->post($fallbackApiUrl, $payload);
        }

        if (!$response->successful()) {
            throw new \Exception('Failed to get response from external AI provider. Status: ' . $response->status() . ' - ' . $response->body());
        }

        $responseData = $response->json();
        if (!is_array($responseData) || !isset($responseData['response'])) {
            throw new \Exception('Unexpected response format from external AI provider.');
        }

        return $responseData;
    }

    /**
     * Build the prompt for Gemini API.
     *
     * @param string $accidentType
     * @param array $symptoms
     * @return string
     */
    private function buildPrompt(string $accidentType, array $symptoms, string $language): string
    {
        $symptomsList = implode(', ', $symptoms);
        $languageInstruction = $this->isEnglishLanguage($language) ? 'English' : $language;

        $stringAndSeverityRules = $this->isEnglishLanguage($language)
            ? 'Translate all human-readable string values to English. Keep JSON keys unchanged. The \"severity\" value must be exactly one of: low, medium, high, critical.'
            : "Translate all human-readable string values to {$languageInstruction}. Keep JSON keys unchanged.\nThe \"severity\" value must be a very short label in {$languageInstruction} for one of four seriousness levels (equivalent of low, medium, high, critical). Do not use the English words low, medium, high, or critical unless they are normal usage in that language.";

        $severityJsonSchemaLine = $this->isEnglishLanguage($language)
            ? '    \"severity\": \"low\" | \"medium\" | \"high\" | \"critical\",'
            : '    \"severity\": \"<brief four-level severity label in the response language>\",';

        return "You are a medical first-aid expert. Analyze the provided image of an accident along with the following information:

Accident Type: {$accidentType}
Symptoms: {$symptomsList}
Response Language: {$languageInstruction}

IMPORTANT: You must respond ONLY with valid JSON. Do not include any markdown code blocks, explanations, or text outside the JSON.
{$stringAndSeverityRules}

Provide a structured JSON response with this exact format:
{
{$severityJsonSchemaLine}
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
     * Resolve response language from request headers.
     */
    private function resolveResponseLanguage(Request $request): string
    {
        $headerLanguage = $request->header('language')
            ?? $request->header('X-Language')
            ?? $request->header('Language')
            ?? $request->header('Lang')
            ?? $request->header('Accept-Language');

        if (!$headerLanguage) {
            return 'en';
        }

        // Accept-Language can be formatted like: "am-ET,am;q=0.9,en;q=0.8"
        $primaryLanguage = explode(',', $headerLanguage)[0] ?? 'en';
        $primaryLanguage = explode(';', $primaryLanguage)[0] ?? 'en';

        return $this->normalizeLanguageCode(trim($primaryLanguage));
    }

    /**
     * Normalize language code format.
     */
    private function normalizeLanguageCode(string $language): string
    {
        if ($language === '') {
            return 'en';
        }

        return str_replace('_', '-', strtolower($language));
    }

    /**
     * Determine whether the requested language is English.
     */
    private function isEnglishLanguage(string $language): bool
    {
        return str_starts_with($language, 'en');
    }

    /**
     * Translate first-aid guidance when language is not English.
     */
    private function translateGuidanceIfNeeded(array $guidance, string $language): array
    {
        if ($this->isEnglishLanguage($language)) {
            return $guidance;
        }

        $apiKey = config('services.gemini.api_key');
        $baseUrl = config('services.gemini.api_base_url');
        $model = config('services.gemini.model');
        $apiVersion = config('services.gemini.api_version');

        if (!$apiKey) {
            return $guidance;
        }

        try {
            $apiUrl = "{$baseUrl}/{$apiVersion}/models/{$model}:generateContent";
            $guidanceJson = json_encode($guidance, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

            $translationPrompt = "You are a professional medical translator.
Translate all user-facing string values in the JSON below into this language: {$language}.
Keep all JSON keys exactly the same.
Translate the \"severity\" value to a very short label in {$language} for the same four-level meaning (equivalent of low, medium, high, critical).
Do not change numbers or structural fields (such as step_number).
Return ONLY valid JSON and nothing else.

JSON:
{$guidanceJson}";

            $payload = [
                'contents' => [
                    [
                        'parts' => [
                            [
                                'text' => $translationPrompt,
                            ],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'temperature' => 0.2,
                    'topK' => 32,
                    'topP' => 1,
                    'maxOutputTokens' => 4096,
                ],
            ];

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'x-goog-api-key' => $apiKey,
            ])->post($apiUrl, $payload);

            if (!$response->successful()) {
                Log::warning('Guidance translation failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'language' => $language,
                ]);
                return $guidance;
            }

            $responseData = $response->json();
            $textContent = $responseData['candidates'][0]['content']['parts'][0]['text'] ?? null;

            if (!$textContent) {
                return $guidance;
            }

            $textContent = preg_replace('/```json\s*/', '', $textContent);
            $textContent = preg_replace('/```\s*/', '', $textContent);
            $textContent = trim($textContent);

            $translatedGuidance = json_decode($textContent, true);
            if (json_last_error() !== JSON_ERROR_NONE || !is_array($translatedGuidance)) {
                Log::warning('Translated guidance JSON parse failed', [
                    'language' => $language,
                    'json_error' => json_last_error_msg(),
                ]);
                return $guidance;
            }

            return $translatedGuidance;
        } catch (\Throwable $e) {
            Log::warning('Guidance translation exception: ' . $e->getMessage(), [
                'language' => $language,
            ]);
            return $guidance;
        }
    }

    /**
     * Parse and structure the AI provider response.
     *
     * @param array $aiResponse
     * @return array
     */
    private function parseAiResponse(array $aiResponse): array
    {
        try {
            $provider = $this->getModelProvider();
            $textContent = $provider === 'external'
                ? ($aiResponse['response'] ?? null)
                : ($aiResponse['candidates'][0]['content']['parts'][0]['text'] ?? null);

            if (!$textContent) {
                throw new \Exception('Invalid response format from AI provider');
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
            Log::error('Failed to parse AI response', [
                'error' => $e->getMessage(),
                'response' => $aiResponse,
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

    /**
     * Get basic first aid guidance when no image is provided.
     *
     * @param string $accidentType
     * @param array $symptoms
     * @return array
     */
    private function getBasicFirstAidGuidance(string $accidentType, array $symptoms): array
    {
        // Basic first aid guidance based on accident type
        $guidance = [
            'road_accident' => [
                'severity' => 'high',
                'first_aid_steps' => [
                    [
                        'step_number' => 1,
                        'title' => 'Ensure Scene Safety',
                        'description' => 'Make sure the area is safe before approaching. Turn off vehicle engines, turn on hazard lights, and set up warning triangles if available.',
                        'important_notes' => 'Do not put yourself in danger',
                    ],
                    [
                        'step_number' => 2,
                        'title' => 'Call Emergency Services',
                        'description' => 'Immediately call emergency services (911 or local emergency number). Provide clear location and situation details.',
                        'important_notes' => 'Stay on the line until help arrives',
                    ],
                    [
                        'step_number' => 3,
                        'title' => 'Check for Responsiveness',
                        'description' => 'Check if the person is conscious and breathing. Do not move them unless they are in immediate danger.',
                        'important_notes' => 'Avoid moving injured person unless necessary',
                    ],
                ],
                'notes' => 'Do not remove anyone from a vehicle unless there is immediate danger (fire, explosion, etc.).',
                'recommendation' => 'Seek professional medical help immediately. Do not delay.',
            ],
            'burns' => [
                'severity' => 'medium',
                'first_aid_steps' => [
                    [
                        'step_number' => 1,
                        'title' => 'Cool the Burn',
                        'description' => 'Hold the burned area under cool (not cold) running water for at least 10 minutes or until pain subsides.',
                        'important_notes' => 'Do not use ice or very cold water',
                    ],
                    [
                        'step_number' => 2,
                        'title' => 'Remove Constrictive Items',
                        'description' => 'Remove jewelry or tight clothing from the burned area before it swells.',
                        'important_notes' => 'Do not remove clothing stuck to the burn',
                    ],
                    [
                        'step_number' => 3,
                        'title' => 'Cover the Burn',
                        'description' => 'Cover the burn with a sterile, non-adhesive bandage or clean cloth.',
                        'important_notes' => 'Do not apply butter, oil, or ointments',
                    ],
                ],
                'notes' => 'For severe burns, call emergency services immediately.',
                'recommendation' => 'Seek medical attention for burns larger than your palm, burns on face/hands/feet, or if signs of infection appear.',
            ],
            'bleeding' => [
                'severity' => 'medium',
                'first_aid_steps' => [
                    [
                        'step_number' => 1,
                        'title' => 'Apply Direct Pressure',
                        'description' => 'Apply firm, direct pressure on the wound with a clean cloth or bandage.',
                        'important_notes' => 'Do not remove objects embedded in the wound',
                    ],
                    [
                        'step_number' => 2,
                        'title' => 'Elevate the Injured Area',
                        'description' => 'If possible, elevate the injured area above the level of the heart to reduce bleeding.',
                        'important_notes' => 'Only if no fracture is suspected',
                    ],
                    [
                        'step_number' => 3,
                        'title' => 'Apply Bandage',
                        'description' => 'Once bleeding slows, apply a sterile bandage. If blood soaks through, add another bandage on top.',
                        'important_notes' => 'Do not remove the first bandage',
                    ],
                ],
                'notes' => 'For severe bleeding, call emergency services immediately.',
                'recommendation' => 'Seek medical help if bleeding does not stop after 10 minutes of direct pressure, or if the wound is deep or large.',
            ],
            'electric_shock' => [
                'severity' => 'high',
                'first_aid_steps' => [
                    [
                        'step_number' => 1,
                        'title' => 'Turn Off Power Source',
                        'description' => 'If safe to do so, turn off the electrical source. Do not touch the person if they are still in contact with the electrical source.',
                        'important_notes' => 'Never touch someone who is in contact with electricity',
                    ],
                    [
                        'step_number' => 2,
                        'title' => 'Call Emergency Services',
                        'description' => 'Call emergency services immediately. Electrical injuries can cause internal damage.',
                        'important_notes' => 'Even if the person appears fine',
                    ],
                    [
                        'step_number' => 3,
                        'title' => 'Check for Breathing',
                        'description' => 'Check if the person is breathing. If not, begin CPR if you are trained.',
                        'important_notes' => 'Do not move the person unless necessary',
                    ],
                ],
                'notes' => 'Electrical injuries can cause internal damage even if external injuries appear minor.',
                'recommendation' => 'Seek immediate medical attention. All electrical injuries should be evaluated by a healthcare professional.',
            ],
            'fracture' => [
                'severity' => 'high',
                'first_aid_steps' => [
                    [
                        'step_number' => 1,
                        'title' => 'Immobilize the Area',
                        'description' => 'Keep the injured area still. Do not try to realign bones or push a protruding bone back in.',
                        'important_notes' => 'Do not move the injured area',
                    ],
                    [
                        'step_number' => 2,
                        'title' => 'Apply Ice',
                        'description' => 'Apply ice wrapped in a cloth to reduce swelling and pain.',
                        'important_notes' => 'Do not apply ice directly to skin',
                    ],
                    [
                        'step_number' => 3,
                        'title' => 'Seek Medical Help',
                        'description' => 'Call emergency services or go to the nearest hospital immediately.',
                        'important_notes' => 'Do not attempt to set the fracture yourself',
                    ],
                ],
                'notes' => 'Do not give the person anything to eat or drink in case surgery is needed.',
                'recommendation' => 'Seek immediate medical attention. All suspected fractures require professional evaluation and treatment.',
            ],
            'drowning' => [
                'severity' => 'critical',
                'first_aid_steps' => [
                    [
                        'step_number' => 1,
                        'title' => 'Remove from Water',
                        'description' => 'Safely remove the person from the water. Be careful of your own safety.',
                        'important_notes' => 'Do not put yourself in danger',
                    ],
                    [
                        'step_number' => 2,
                        'title' => 'Call Emergency Services',
                        'description' => 'Call emergency services immediately.',
                        'important_notes' => 'Time is critical',
                    ],
                    [
                        'step_number' => 3,
                        'title' => 'Check Breathing and Start CPR',
                        'description' => 'Check if the person is breathing. If not breathing, start CPR immediately if you are trained.',
                        'important_notes' => 'Continue CPR until help arrives or person starts breathing',
                    ],
                ],
                'notes' => 'Even if the person appears to recover, they should be evaluated by medical professionals.',
                'recommendation' => 'Seek immediate medical attention. Secondary drowning can occur hours after the incident.',
            ],
        ];

        return $guidance[$accidentType] ?? [
            'severity' => 'medium',
            'first_aid_steps' => [
                [
                    'step_number' => 1,
                    'title' => 'Assess the Situation',
                    'description' => 'Evaluate the severity of the accident and ensure scene safety.',
                    'important_notes' => 'Do not put yourself in danger',
                ],
                [
                    'step_number' => 2,
                    'title' => 'Call for Help',
                    'description' => 'Call emergency services if needed.',
                    'important_notes' => 'Provide clear location and situation details',
                ],
            ],
            'notes' => 'Please seek professional medical help for proper assessment.',
            'recommendation' => 'Contact emergency services or visit a healthcare provider.',
        ];
    }
}
