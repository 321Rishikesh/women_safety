<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = Report::selectRaw('
            COUNT(*) as total,
            SUM(CASE WHEN status IN ("submitted", "in_review", "escalated") THEN 1 ELSE 0 END) as active,
            SUM(CASE WHEN status = "resolved" THEN 1 ELSE 0 END) as resolved,
            SUM(CASE WHEN severity = "critical" AND status != "resolved" THEN 1 ELSE 0 END) as critical
        ')->first();

        $totalReports = $stats->total ?? 0;
        $activeReports = $stats->active ?? 0;
        $resolvedReports = $stats->resolved ?? 0;
        $criticalReports = $stats->critical ?? 0;

        $resolutionRate = $totalReports > 0
            ? (int) round(($resolvedReports / $totalReports) * 100)
            : 0;

        $recentReports = Report::with('reviewer')->latest()->take(8)->get();
        $priorityAlerts = Report::query()
            ->where(function ($query) {
                $query
                    ->where('status', 'submitted')
                    ->orWhere('severity', 'critical');
            })
            ->latest()
            ->take(5)
            ->get();

        $hotspots = Report::query()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->selectRaw('ROUND(latitude, 5) as latitude')
            ->selectRaw('ROUND(longitude, 5) as longitude')
            ->selectRaw('MAX(location_text) as location_text')
            ->selectRaw('COUNT(*) as total_reports')
            ->selectRaw("SUM(CASE WHEN severity = 'critical' THEN 1 ELSE 0 END) as critical_reports")
            ->groupBy(DB::raw('ROUND(latitude, 5)'), DB::raw('ROUND(longitude, 5)'))
            ->orderByDesc('total_reports')
            ->limit(20)
            ->get();

        $statusBreakdown = Report::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $severityBreakdown = Report::query()
            ->selectRaw('severity, COUNT(*) as total')
            ->groupBy('severity')
            ->pluck('total', 'severity');

        $incidentBreakdown = Report::query()
            ->selectRaw('incident_type, COUNT(*) as total')
            ->groupBy('incident_type')
            ->orderByDesc('total')
            ->limit(5)
            ->pluck('total', 'incident_type');

        $weeklyTrend = collect(range(6, 0))
            ->map(function ($daysAgo) {
                $date = Carbon::today()->subDays($daysAgo);

                return [
                    'label' => $date->format('D'),
                    'date' => $date->format('d M'),
                    'key' => $date->toDateString(),
                    'total' => 0,
                ];
            });

        $weeklyCounts = Report::query()
            ->whereDate('created_at', '>=', Carbon::today()->subDays(6))
            ->selectRaw('DATE(created_at) as report_date, COUNT(*) as total')
            ->groupBy('report_date')
            ->pluck('total', 'report_date');

        $weeklyTrend = $weeklyTrend->map(function ($day) use ($weeklyCounts) {
            return [
                ...$day,
                'total' => (int) ($weeklyCounts[$day['key']] ?? 0),
            ];
        });

        $peakDailyReports = max(1, $weeklyTrend->max('total'));

        $anonymousReports = Report::query()->where('anonymous', true)->count();
        $reviewedReports = Report::query()->whereNotNull('reviewed_at')->count();
        $anonymousShare = $totalReports > 0 ? (int) round(($anonymousReports / $totalReports) * 100) : 0;
        $reviewCoverage = $totalReports > 0 ? (int) round(($reviewedReports / $totalReports) * 100) : 0;
        $hotspotCount = $hotspots->where('total_reports', '>=', 2)->count();

        return view('dashboard', compact(
            'totalReports',
            'activeReports',
            'resolvedReports',
            'criticalReports',
            'resolutionRate',
            'recentReports',
            'priorityAlerts',
            'hotspots',
            'statusBreakdown',
            'severityBreakdown',
            'incidentBreakdown',
            'weeklyTrend',
            'peakDailyReports',
            'anonymousShare',
            'reviewCoverage',
            'hotspotCount',
        ));
    }
}
