<?php

namespace App\Modules\Dashboard\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Analyser;
use App\Models\CalibrationRecord;
use App\Models\Center;
use App\Models\PollutionTest;
use App\Models\User;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today     = today();
        $thisMonth = now()->startOfMonth();
        $thisYear  = now()->startOfYear();

        // ── Today ────────────────────────────────────────────────────────────
        $todayTests    = PollutionTest::whereDate('test_date', $today)->count();
        $todayPassed   = PollutionTest::whereDate('test_date', $today)->where('result', 'pass')->count();
        $todayFailed   = $todayTests - $todayPassed;
        $todayRevenue  = PollutionTest::whereDate('test_date', $today)->sum('payment_amount');
        $todayPassRate = $todayTests > 0 ? round($todayPassed / $todayTests * 100, 1) : 0;

        // ── This Month ───────────────────────────────────────────────────────
        $monthTests    = PollutionTest::where('test_date', '>=', $thisMonth)->count();
        $monthPassed   = PollutionTest::where('test_date', '>=', $thisMonth)->where('result', 'pass')->count();
        $monthRevenue  = PollutionTest::where('test_date', '>=', $thisMonth)->sum('payment_amount');
        $monthPassRate = $monthTests > 0 ? round($monthPassed / $monthTests * 100, 1) : 0;

        // ── All Time ─────────────────────────────────────────────────────────
        $totalTests    = PollutionTest::count();
        $totalRevenue  = PollutionTest::sum('payment_amount');
        $totalVehicles = Vehicle::count();
        $totalPassed   = PollutionTest::where('result', 'pass')->count();
        $overallRate   = $totalTests > 0 ? round($totalPassed / $totalTests * 100, 1) : 0;

        // ── Last 7 days trend ────────────────────────────────────────────────
        $last7 = collect(range(6, 0))->map(function ($daysAgo) {
            $date   = today()->subDays($daysAgo);
            $tests  = PollutionTest::whereDate('test_date', $date)->count();
            $passed = PollutionTest::whereDate('test_date', $date)->where('result', 'pass')->count();
            $rev    = PollutionTest::whereDate('test_date', $date)->sum('payment_amount');
            return [
                'label'   => $date->format('D'),
                'date'    => $date->format('d M'),
                'tests'   => $tests,
                'passed'  => $passed,
                'failed'  => $tests - $passed,
                'revenue' => (float) $rev,
            ];
        });

        $maxDayTests   = max($last7->pluck('tests')->max(), 1);
        $maxDayRevenue = max($last7->pluck('revenue')->max(), 1);

        // ── Revenue by payment type ──────────────────────────────────────────
        $revenueByPayment = PollutionTest::whereNotNull('payment_type')
            ->where('test_date', '>=', $thisMonth)
            ->select('payment_type', DB::raw('COUNT(*) as count'), DB::raw('SUM(payment_amount) as total'))
            ->groupBy('payment_type')
            ->get()
            ->keyBy('payment_type');

        // ── Breakdown by fuel type ───────────────────────────────────────────
        $byFuel = PollutionTest::with('vehicle')
            ->where('test_date', '>=', $thisMonth)
            ->get()
            ->groupBy(fn ($t) => $t->vehicle?->fuel_type ?? 'unknown')
            ->map(fn ($g) => [
                'count'    => $g->count(),
                'passed'   => $g->where('result', 'pass')->count(),
                'revenue'  => round($g->sum('payment_amount'), 2),
            ])
            ->sortByDesc('count');

        $maxFuelCount = max($byFuel->max('count'), 1);

        // ── Breakdown by vehicle type ────────────────────────────────────────
        $byVehicleType = PollutionTest::with('vehicle')
            ->where('test_date', '>=', $thisMonth)
            ->get()
            ->groupBy(fn ($t) => $t->vehicle?->vehicle_type ?? 'OTHER')
            ->map(fn ($g) => $g->count())
            ->sortByDesc(fn ($v) => $v);

        $maxVtCount = max($byVehicleType->max(), 1);

        // ── Alerts ───────────────────────────────────────────────────────────
        $overdueAnalysers  = Analyser::overdue()->where('is_active', true)->count();
        $dueSoonAnalysers  = Analyser::dueSoon()->where('is_active', true)->count();
        $expiringCerts     = PollutionTest::where('result', 'pass')
                                ->whereDate('valid_until', '>=', today())
                                ->whereDate('valid_until', '<=', today()->addDays(30))
                                ->count();
        $expiredCerts      = PollutionTest::where('result', 'pass')
                                ->whereDate('valid_until', '<', today())
                                ->whereDate('test_date', '>=', now()->subMonths(3))
                                ->count();

        // ── Center-wise this month ───────────────────────────────────────────
        $byCenterRaw = PollutionTest::where('test_date', '>=', $thisMonth)
            ->select('center_id',
                DB::raw('COUNT(*) as tests'),
                DB::raw('SUM(CASE WHEN result="pass" THEN 1 ELSE 0 END) as passed'),
                DB::raw('SUM(payment_amount) as revenue')
            )
            ->groupBy('center_id')
            ->with('center')
            ->get();

        $byCenter    = $byCenterRaw->map(fn ($r) => [
            'name'    => $r->center?->name ?? 'Unknown',
            'tests'   => $r->tests,
            'passed'  => $r->passed,
            'revenue' => (float) $r->revenue,
            'rate'    => $r->tests > 0 ? round($r->passed / $r->tests * 100, 1) : 0,
        ])->sortByDesc('tests');

        // ── Recent tests ─────────────────────────────────────────────────────
        $recentTests = PollutionTest::with(['vehicle', 'center', 'testedBy'])
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        // ── Calibration overview ─────────────────────────────────────────────
        $calibStats = [
            'total_analysers' => Analyser::count(),
            'overdue'         => $overdueAnalysers,
            'due_soon'        => $dueSoonAnalysers,
            'last_calibration'=> CalibrationRecord::latest('calibration_date')->first()?->calibration_date?->format('d M Y') ?? '—',
        ];

        return view('dashboard.index', compact(
            'todayTests', 'todayPassed', 'todayFailed', 'todayRevenue', 'todayPassRate',
            'monthTests', 'monthPassed', 'monthRevenue', 'monthPassRate',
            'totalTests', 'totalRevenue', 'totalVehicles', 'totalPassed', 'overallRate',
            'last7', 'maxDayTests', 'maxDayRevenue',
            'revenueByPayment',
            'byFuel', 'maxFuelCount',
            'byVehicleType', 'maxVtCount',
            'overdueAnalysers', 'dueSoonAnalysers', 'expiringCerts', 'expiredCerts',
            'byCenter',
            'recentTests',
            'calibStats'
        ));
    }
}
