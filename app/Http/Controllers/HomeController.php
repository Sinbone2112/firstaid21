<?php

namespace App\Http\Controllers;

use App\Models\AccidentReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if (!$user->can('view_dashboard')) {
            return redirect()->route('emergency-dispatches.index');
        }
        abort_unless($user->can('view_dashboard'), 403);

        // Match seeded permissions: only users with analytics/report visibility get detailed widgets.
        $canViewDetailedStats = $user->can('view_analytics')
            || $user->can('view_accident_reports');

        // Every authenticated user sees only their own dashboard data.
        $query = AccidentReport::query()
            ->where('reporter_id', $user->id);

        // Total accident reports
        $totalReports = (clone $query)->count();

        // Detailed dashboard data is only visible to privileged roles.
        $activeEmergencies = 0;
        $resolvedIncidents = 0;
        $recentReports = 0;
        $reportsBySeverity = [];
        $reportsByType = [];
        $recentReportsList = collect();

        if ($canViewDetailedStats) {
            // Active emergencies
            $activeEmergencies = (clone $query)
                ->whereIn('status', ['pending', 'under_review', 'dispatched'])
                ->count();

            // Resolved incidents
            $resolvedIncidents = (clone $query)
                ->where('status', 'resolved')
                ->count();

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

            // Recent reports
            $recentReportsList = (clone $query)
                ->with('reporter')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
        }

        return view('home', compact(
            'totalReports',
            'canViewDetailedStats',
            'activeEmergencies',
            'resolvedIncidents',
            'recentReports',
            'reportsBySeverity',
            'reportsByType',
            'recentReportsList'
        ));
    }
}
