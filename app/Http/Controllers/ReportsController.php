<?php

namespace App\Http\Controllers;

use App\Models\AccidentReport;
use App\Models\EmergencyDispatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller
{
    /**
     * Get accident statistics for admin.
     */
    public function accidentStatistics(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->hasRole('admin')) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Admin access required.',
                ], 403);
            }
            abort(403, 'Unauthorized. Admin access required.');
        }

        $startDate = $request->input('start_date', now()->subMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        $query = AccidentReport::whereBetween('created_at', [$startDate, $endDate]);

        // Total reports
        $totalReports = (clone $query)->count();

        // Reports by type
        $reportsByType = (clone $query)
            ->select('accident_type', DB::raw('count(*) as count'))
            ->groupBy('accident_type')
            ->pluck('count', 'accident_type')
            ->toArray();

        // Reports by severity
        $reportsBySeverity = (clone $query)
            ->select('severity_level', DB::raw('count(*) as count'))
            ->groupBy('severity_level')
            ->pluck('count', 'severity_level')
            ->toArray();

        // Reports by status
        $reportsByStatus = (clone $query)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Daily reports trend
        $dailyTrend = (clone $query)
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('count', 'date')
            ->toArray();

        $data = [
            'total_reports' => $totalReports,
            'reports_by_type' => $reportsByType,
            'reports_by_severity' => $reportsBySeverity,
            'reports_by_status' => $reportsByStatus,
            'daily_trend' => $dailyTrend,
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
        ];

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        }

        return view('reports.accident-statistics', $data);
    }

    /**
     * Get response performance metrics.
     */
    public function responsePerformance(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->hasRole('admin')) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Admin access required.',
                ], 403);
            }
            abort(403, 'Unauthorized. Admin access required.');
        }

        $startDate = $request->input('start_date', now()->subMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        $dispatches = EmergencyDispatch::whereHas('accidentReport', function ($q) use ($startDate, $endDate) {
            $q->whereBetween('created_at', [$startDate, $endDate]);
        })
        ->whereNotNull('dispatched_at')
        ->get();

        $responseTimes = [];
        $resolutionTimes = [];

        foreach ($dispatches as $dispatch) {
            if ($dispatch->dispatched_at) {
                $responseTime = $dispatch->accidentReport->created_at->diffInMinutes($dispatch->dispatched_at);
                $responseTimes[] = $responseTime;
            }

            if ($dispatch->resolved_at && $dispatch->dispatched_at) {
                $resolutionTime = $dispatch->dispatched_at->diffInMinutes($dispatch->resolved_at);
                $resolutionTimes[] = $resolutionTime;
            }
        }

        // Performance by status
        $performanceByStatus = EmergencyDispatch::whereHas('accidentReport', function ($q) use ($startDate, $endDate) {
            $q->whereBetween('created_at', [$startDate, $endDate]);
        })
        ->select('status', DB::raw('count(*) as count'))
        ->groupBy('status')
        ->pluck('count', 'status')
        ->toArray();

        $data = [
            'average_response_time_minutes' => count($responseTimes) > 0 ? round(array_sum($responseTimes) / count($responseTimes), 2) : 0,
            'average_resolution_time_minutes' => count($resolutionTimes) > 0 ? round(array_sum($resolutionTimes) / count($resolutionTimes), 2) : 0,
            'fastest_response_minutes' => count($responseTimes) > 0 ? min($responseTimes) : 0,
            'slowest_response_minutes' => count($responseTimes) > 0 ? max($responseTimes) : 0,
            'total_dispatches' => $dispatches->count(),
            'performance_by_status' => $performanceByStatus,
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
        ];

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        }

        return view('reports.response-performance', $data);
    }

    /**
     * Get incident heatmap data (locations with accidents).
     */
    public function incidentHeatmap(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->hasRole('admin')) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Admin access required.',
                ], 403);
            }
            abort(403, 'Unauthorized. Admin access required.');
        }

        $startDate = $request->input('start_date', now()->subMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        $heatmapData = AccidentReport::whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->select(
                'latitude',
                'longitude',
                'accident_type',
                'severity_level',
                DB::raw('count(*) as count')
            )
            ->groupBy('latitude', 'longitude', 'accident_type', 'severity_level')
            ->get()
            ->map(function ($item) {
                return [
                    'latitude' => (float) $item->latitude,
                    'longitude' => (float) $item->longitude,
                    'accident_type' => $item->accident_type,
                    'severity_level' => $item->severity_level,
                    'count' => $item->count,
                ];
            })
            ->toArray();

        $data = [
            'heatmap_data' => $heatmapData,
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
        ];

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        }

        return view('reports.incident-heatmap', $data);
    }

    /**
     * Fallback: latest N incidents with coordinates (no date filter).
     */
    public function incidentLatest(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->hasRole('admin')) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Admin access required.',
                ], 403);
            }
            abort(403, 'Unauthorized. Admin access required.');
        }

        $limit = (int) $request->input('limit', 200);
        if ($limit < 1) {
            $limit = 1;
        } elseif ($limit > 1000) {
            $limit = 1000;
        }

        $items = AccidentReport::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get(['latitude', 'longitude', 'accident_type', 'severity_level'])
            ->map(function ($item) {
                return [
                    'latitude' => (float) $item->latitude,
                    'longitude' => (float) $item->longitude,
                    'accident_type' => $item->accident_type,
                    'severity_level' => $item->severity_level,
                    'count' => 1,
                ];
            })
            ->toArray();

        $data = [
            'heatmap_data' => $items,
            'period' => [
                'start_date' => null,
                'end_date' => null,
            ],
        ];

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }
}
