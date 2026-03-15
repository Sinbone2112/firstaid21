<?php

namespace App\Http\Controllers;

use App\Services\PrologFirstAidService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class FirstAidController extends Controller
{
    /**
     * @var PrologFirstAidService
     */
    private PrologFirstAidService $prologService;

    public function __construct(PrologFirstAidService $prologService)
    {
        $this->prologService = $prologService;
    }

    /**
     * Get internal first aid advice based on symptoms
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getInternalAdvice(Request $request): JsonResponse
    {
        try {
            // Validate request
            $validator = Validator::make($request->all(), [
                'symptoms' => 'required|array|min:1',
                'symptoms.*' => 'required|string|max:255',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors(),
                ], 422);
            }

            // Check if Prolog is available
            if (!$this->prologService->isPrologAvailable()) {
                Log::error('SWI-Prolog is not available', [
                    'swipl_path' => $this->prologService->getSwiplPath(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Prolog expert system is not available. Please ensure SWI-Prolog is installed and configured.',
                    'error' => 'SWI-Prolog executable not found',
                ], 503);
            }

            // Get symptoms from request
            $symptoms = $request->input('symptoms', []);

            // Get diagnosis and advice from Prolog service
            $result = $this->prologService->getDiagnosisAndAdvice($symptoms);

            // Return success response
            return response()->json([
                'success' => true,
                'data' => $result,
            ], 200);

        } catch (\Exception $e) {
            Log::error('Internal First Aid API Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'symptoms' => $request->input('symptoms', []),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing your request.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Health check endpoint to verify Prolog system is available
     *
     * @return JsonResponse
     */
    public function healthCheck(): JsonResponse
    {
        try {
            $swiplPath = $this->prologService->getSwiplPath();
            $prologFileExists = file_exists($this->prologService->getPrologFilePath());
            
            // Check if swipl path is actually a file, if not try to resolve it
            $resolvedPath = $swiplPath;
            if (!file_exists($swiplPath) || !is_file($swiplPath)) {
                if (is_dir($swiplPath)) {
                    $executable = PHP_OS_FAMILY === 'Windows' ? 'swipl.exe' : 'swipl';
                    $potentialPath = rtrim($swiplPath, '\\/') . DIRECTORY_SEPARATOR . $executable;
                    if (file_exists($potentialPath) && is_file($potentialPath)) {
                        $resolvedPath = $potentialPath;
                    }
                }
            }
            
            $isAvailable = $this->prologService->isPrologAvailable();

            return response()->json([
                'success' => true,
                'prolog_available' => $isAvailable,
                'prolog_file_exists' => $prologFileExists,
                'swipl_path' => $swiplPath,
                'swipl_path_resolved' => $resolvedPath,
                'swipl_path_exists' => file_exists($resolvedPath),
                'swipl_path_is_file' => is_file($resolvedPath),
                'prolog_file_path' => $this->prologService->getPrologFilePath(),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
