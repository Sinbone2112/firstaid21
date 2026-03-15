<?php

namespace App\Http\Controllers;

use App\Models\AccidentReport;
use App\Models\EmergencyDispatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $query = AccidentReport::query();

        // Regular users can only see their own statistics
        if (!$user->hasRole(['admin', 'healthcare_professional', 'emergency_team'])) {
            $query->where('reporter_id', $user->id);
        }

        // Total accident reports
        $totalReports = (clone $query)->count();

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

        return view('home', compact(
            'totalReports',
            'activeEmergencies',
            'resolvedIncidents',
            'recentReports',
            'reportsBySeverity',
            'reportsByType',
            'recentReportsList'
        ));
    }
}
