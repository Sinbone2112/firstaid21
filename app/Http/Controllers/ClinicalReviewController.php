<?php

namespace App\Http\Controllers;

use App\Models\AccidentReport;
use App\Models\ClinicalReview;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class ClinicalReviewController extends Controller
{
    /**
     * Show the form for creating a new clinical review.
     */
    public function create($accidentReportId): View
    {
        $accidentReport = AccidentReport::findOrFail($accidentReportId);
        return view('clinical-reviews.create', compact('accidentReport'));
    }

    /**
     * List accident reports pending review.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->hasRole(['admin', 'healthcare_professional'])) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Healthcare professional access required.',
                ], 403);
            }
            abort(403, 'Unauthorized. Healthcare professional access required.');
        }

        $query = AccidentReport::with(['reporter', 'clinicalReview'])
            ->whereDoesntHave('clinicalReview');

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->input('status'));
        }

        // Filter by severity
        if ($request->has('severity_level')) {
            $query->where('severity_level', $request->input('severity_level'));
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

        return view('clinical-reviews.index', compact('reports'));
    }

    /**
     * Create a clinical review for an accident report.
     */
    public function store(Request $request, $accidentReportId)
    {
        $user = Auth::user();
        
        if (!$user->hasRole(['admin', 'healthcare_professional'])) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Healthcare professional access required.',
                ], 403);
            }
            abort(403, 'Unauthorized. Healthcare professional access required.');
        }

        $validator = Validator::make($request->all(), [
            'clinical_statement' => 'required|string|max:5000',
            'medical_guidance' => 'required|string|max:5000',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed.',
                    'errors' => $validator->errors(),
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $accidentReport = AccidentReport::findOrFail($accidentReportId);

            // Check if review already exists
            if ($accidentReport->clinicalReview) {
                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json([
                        'success' => false,
                        'message' => 'A clinical review already exists for this accident report.',
                    ], 409);
                }
                return back()->with('error', 'A clinical review already exists for this accident report.');
            }

            // Create clinical review
            $clinicalReview = ClinicalReview::create([
                'accident_report_id' => $accidentReport->id,
                'healthcare_professional_id' => $user->id,
                'clinical_statement' => $request->input('clinical_statement'),
                'medical_guidance' => $request->input('medical_guidance'),
            ]);

            // Update accident report status
            $accidentReport->update(['status' => 'under_review']);

            // Create notification for reporter
            Notification::create([
                'user_id' => $accidentReport->reporter_id,
                'type' => 'clinical_review_added',
                'title' => 'Clinical Review Added',
                'message' => 'A healthcare professional has reviewed your accident report and added clinical guidance.',
                'notifiable_type' => AccidentReport::class,
                'notifiable_id' => $accidentReport->id,
            ]);

            DB::commit();

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => true,
                    'message' => 'Clinical review added successfully.',
                    'data' => $clinicalReview->load('healthcareProfessional'),
                ], 201);
            }

            return redirect()->route('accidents.show', $accidentReport->id)
                ->with('success', 'Clinical review added successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'An error occurred while creating the clinical review.',
                    'error' => config('app.debug') ? $e->getMessage() : null,
                ], 500);
            }
            return back()->with('error', 'An error occurred while creating the clinical review.')->withInput();
        }
    }

    /**
     * Update a clinical review.
     */
    public function update(Request $request, $id): JsonResponse
    {
        $user = Auth::user() ?? Auth::guard('sanctum')->user();
        
        if (!$user->hasRole(['admin', 'healthcare_professional'])) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Healthcare professional access required.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'clinical_statement' => 'sometimes|required|string|max:5000',
            'medical_guidance' => 'sometimes|required|string|max:5000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $clinicalReview = ClinicalReview::findOrFail($id);

        // Only the creator or admin can update
        if ($clinicalReview->healthcare_professional_id !== $user->id && !$user->hasRole('admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. You can only update your own reviews.',
            ], 403);
        }

        $clinicalReview->update($request->only(['clinical_statement', 'medical_guidance']));

        return response()->json([
            'success' => true,
            'message' => 'Clinical review updated successfully.',
            'data' => $clinicalReview->load('healthcareProfessional'),
        ]);
    }

    /**
     * Show a specific clinical review.
     */
    public function show(Request $request, $id)
    {
        $clinicalReview = ClinicalReview::with([
            'accidentReport.reporter',
            'healthcareProfessional',
        ])->findOrFail($id);

        // Return JSON for API requests, view for web requests
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'data' => $clinicalReview,
            ]);
        }

        return view('clinical-reviews.show', compact('clinicalReview'));
    }
}
