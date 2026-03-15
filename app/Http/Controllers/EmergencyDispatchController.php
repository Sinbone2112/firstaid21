<?php

namespace App\Http\Controllers;

use App\Models\AccidentReport;
use App\Models\EmergencyDispatch;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class EmergencyDispatchController extends Controller
{
    /**
     * Show the form for creating a new emergency dispatch.
     */
    public function create($accidentReportId): View
    {
        $accidentReport = AccidentReport::findOrFail($accidentReportId);
        $emergencyTeamMembers = \App\Models\User::role('emergency_team')->get();
        return view('emergency-dispatches.create', compact('accidentReport', 'emergencyTeamMembers'));
    }

    /**
     * List emergency dispatches.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->hasRole(['admin', 'emergency_team'])) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Emergency team access required.',
                ], 403);
            }
            abort(403, 'Unauthorized. Emergency team access required.');
        }

        $query = EmergencyDispatch::with([
            'accidentReport.reporter',
            'dispatcher',
            'assignedTeamMember',
        ]);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->input('status'));
        }

        // Filter by assigned team member
        if ($request->has('assigned_to')) {
            $query->where('assigned_team_member_id', $request->input('assigned_to'));
        }

        // Emergency team members can see their assigned dispatches
        if ($user->hasRole('emergency_team') && !$user->hasRole('admin')) {
            $query->where(function ($q) use ($user) {
                $q->where('assigned_team_member_id', $user->id)
                  ->orWhereNull('assigned_team_member_id');
            });
        }

        $dispatches = $query->orderBy('created_at', 'desc')
            ->paginate($request->input('per_page', 15));

        // Return JSON for API requests, view for web requests
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'data' => $dispatches,
            ]);
        }

        return view('emergency-dispatches.index', compact('dispatches'));
    }

    /**
     * Create emergency dispatch for an accident report.
     */
    public function store(Request $request, $accidentReportId)
    {
        $user = Auth::user();
        
        if (!$user->hasRole(['admin', 'emergency_team'])) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Emergency team access required.',
                ], 403);
            }
            abort(403, 'Unauthorized. Emergency team access required.');
        }

        $validator = Validator::make($request->all(), [
            'assigned_team_member_id' => 'nullable|exists:users,id',
            'notes' => 'nullable|string|max:2000',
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

            // Check if dispatch already exists
            if ($accidentReport->emergencyDispatch) {
                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json([
                        'success' => false,
                        'message' => 'An emergency dispatch already exists for this accident report.',
                    ], 409);
                }
                return back()->with('error', 'An emergency dispatch already exists for this accident report.');
            }

            // Create emergency dispatch
            $dispatch = EmergencyDispatch::create([
                'accident_report_id' => $accidentReport->id,
                'dispatched_by' => $user->id,
                'assigned_team_member_id' => $request->input('assigned_team_member_id'),
                'status' => 'dispatched',
                'dispatched_at' => now(),
                'notes' => $request->input('notes'),
            ]);

            // Update accident report status
            $accidentReport->update(['status' => 'dispatched']);

            // Create notifications
            $this->createDispatchNotifications($dispatch, $accidentReport);

            DB::commit();

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => true,
                    'message' => 'Emergency dispatch created successfully.',
                    'data' => $dispatch->load(['dispatcher', 'assignedTeamMember', 'accidentReport']),
                ], 201);
            }

            return redirect()->route('emergency-dispatches.show', $dispatch->id)
                ->with('success', 'Emergency dispatch created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'An error occurred while creating the dispatch.',
                    'error' => config('app.debug') ? $e->getMessage() : null,
                ], 500);
            }
            return back()->with('error', 'An error occurred while creating the dispatch.')->withInput();
        }
    }

    /**
     * Update emergency dispatch status.
     */
    public function updateStatus(Request $request, $id)
    {
        $user = Auth::user() ?? Auth::guard('sanctum')->user();
        
        if (!$user->hasRole(['admin', 'emergency_team'])) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Emergency team access required.',
                ], 403);
            }
            abort(403, 'Unauthorized. Emergency team access required.');
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,dispatched,on_the_way,arrived,resolved',
            'notes' => 'nullable|string|max:2000',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed.',
                    'errors' => $validator->errors(),
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $dispatch = EmergencyDispatch::with('accidentReport')->findOrFail($id);

            // Check authorization - assigned team member or admin
            if ($dispatch->assigned_team_member_id !== $user->id && !$user->hasRole('admin')) {
                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Unauthorized. You can only update your assigned dispatches.',
                    ], 403);
                }
                abort(403, 'Unauthorized. You can only update your assigned dispatches.');
            }

            $status = $request->input('status');
            $updateData = ['status' => $status];

            // Set timestamps based on status
            if ($status === 'on_the_way' && !$dispatch->arrived_at) {
                // Status changed to on_the_way
            } elseif ($status === 'arrived' && !$dispatch->arrived_at) {
                $updateData['arrived_at'] = now();
            } elseif ($status === 'resolved' && !$dispatch->resolved_at) {
                $updateData['resolved_at'] = now();
                $dispatch->accidentReport->update(['status' => 'resolved']);
            }

            if ($request->has('notes')) {
                $updateData['notes'] = $request->input('notes');
            }

            $dispatch->update($updateData);

            // Create notification
            Notification::create([
                'user_id' => $dispatch->accidentReport->reporter_id,
                'type' => 'dispatch_status_updated',
                'title' => 'Emergency Status Updated',
                'message' => "Emergency response status has been updated to: {$status}.",
                'notifiable_type' => EmergencyDispatch::class,
                'notifiable_id' => $dispatch->id,
            ]);

            DB::commit();

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => true,
                    'message' => 'Dispatch status updated successfully.',
                    'data' => $dispatch->load(['dispatcher', 'assignedTeamMember', 'accidentReport']),
                ]);
            }

            return redirect()
                ->route('emergency-dispatches.show', $dispatch->id)
                ->with('success', 'Dispatch status updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'An error occurred while updating the dispatch.',
                    'error' => config('app.debug') ? $e->getMessage() : null,
                ], 500);
            }

            return redirect()->back()->with('error', 'An error occurred while updating the dispatch.');
        }
    }

    /**
     * Show a specific emergency dispatch.
     */
    public function show(Request $request, $id)
    {
        $user = Auth::user();
        
        $dispatch = EmergencyDispatch::with([
            'accidentReport.reporter',
            'accidentReport.clinicalReview.healthcareProfessional',
            'dispatcher',
            'assignedTeamMember',
        ])->findOrFail($id);

        // Check authorization
        if (!$user->hasRole(['admin', 'emergency_team']) 
            && $dispatch->accidentReport->reporter_id !== $user->id) {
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
            return response()->json([
                'success' => true,
                'data' => $dispatch,
            ]);
        }

        return view('emergency-dispatches.show', compact('dispatch'));
    }

    /**
     * Create notifications when dispatch is created.
     */
    private function createDispatchNotifications(EmergencyDispatch $dispatch, AccidentReport $accidentReport): void
    {
        // Notify reporter
        Notification::create([
            'user_id' => $accidentReport->reporter_id,
            'type' => 'dispatch_started',
            'title' => 'Emergency Team Dispatched',
            'message' => 'An emergency team has been dispatched to respond to your accident report.',
            'notifiable_type' => EmergencyDispatch::class,
            'notifiable_id' => $dispatch->id,
        ]);

        // Notify assigned team member if any
        if ($dispatch->assigned_team_member_id) {
            Notification::create([
                'user_id' => $dispatch->assigned_team_member_id,
                'type' => 'dispatch_assigned',
                'title' => 'Emergency Assignment',
                'message' => 'You have been assigned to respond to an emergency.',
                'notifiable_type' => EmergencyDispatch::class,
                'notifiable_id' => $dispatch->id,
            ]);
        }
    }
}
