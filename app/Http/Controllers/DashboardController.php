<?php

namespace App\Http\Controllers;

use App\Models\AccidentReport;
use App\Models\EmergencyDispatch;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Get dashboard statistics.
     */
    public function statistics(Request $request): JsonResponse
    {
        $user = Auth::user() ?? Auth::guard('sanctum')->user();
        
        $query = AccidentReport::query();

        // Regular users can only see their own statistics
        if (!$user->hasRole(['admin', 'healthcare_professional', 'emergency_team'])) {
            $query->where('reporter_id', $user->id);
        }

        // Total accident reports
        $totalReports = (clone $query)->count();

        // Active emergencies (pending, under_review, dispatched)
        $activeEmergencies = (clone $query)
            ->whereIn('status', ['pending', 'under_review', 'dispatched'])
            ->count();

        // Resolved incidents
        $resolvedIncidents = (clone $query)
            ->where('status', 'resolved')
            ->count();

        // Response time statistics
        $responseTimeStats = $this->getResponseTimeStatistics($user);

        // Recent reports (last 7 days)
        $recentReports = (clone $query)
            ->where('created_at', '>=', now()->subDays(7))
            ->count();

        // Reports by severity
        $reportsBySeverity = (clone $query)
            ->select('severity_level', DB::raw('count(*) as count'))
            ->groupBy('severity_level')
            ->pluck('count', 'severity_level')
            ->toArray();

        // Reports by accident type
        $reportsByType = (clone $query)
            ->select('accident_type', DB::raw('count(*) as count'))
            ->groupBy('accident_type')
            ->pluck('count', 'accident_type')
            ->toArray();

        return response()->json([
            'success' => true,
            'data' => [
                'total_accident_reports' => $totalReports,
                'active_emergencies' => $activeEmergencies,
                'resolved_incidents' => $resolvedIncidents,
                'recent_reports' => $recentReports,
                'response_time_statistics' => $responseTimeStats,
                'reports_by_severity' => $reportsBySeverity,
                'reports_by_type' => $reportsByType,
            ],
        ]);
    }

    /**
     * Calculate response time statistics.
     */
    private function getResponseTimeStatistics($user): array
    {
        $dispatchQuery = EmergencyDispatch::query()
            ->whereNotNull('dispatched_at')
            ->whereNotNull('resolved_at');

        if (!$user->hasRole(['admin', 'healthcare_professional', 'emergency_team'])) {
            $dispatchQuery->whereHas('accidentReport', function ($q) use ($user) {
                $q->where('reporter_id', $user->id);
            });
        }

        $dispatches = $dispatchQuery->get();

        if ($dispatches->isEmpty()) {
            return [
                'average_response_time_minutes' => 0,
                'average_resolution_time_minutes' => 0,
                'fastest_response_minutes' => 0,
                'slowest_response_minutes' => 0,
            ];
        }

        $responseTimes = $dispatches->map(function ($dispatch) {
            return $dispatch->dispatched_at->diffInMinutes($dispatch->accidentReport->created_at);
        });

        $resolutionTimes = $dispatches->map(function ($dispatch) {
            return $dispatch->resolved_at->diffInMinutes($dispatch->dispatched_at);
        });

        return [
            'average_response_time_minutes' => round($responseTimes->avg(), 2),
            'average_resolution_time_minutes' => round($resolutionTimes->avg(), 2),
            'fastest_response_minutes' => $responseTimes->min(),
            'slowest_response_minutes' => $responseTimes->max(),
        ];
    }
}
