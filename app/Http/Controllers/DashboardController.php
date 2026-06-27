<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Branch;
use App\Models\DailyReport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Dashboard Owner
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        // Proteksi tambahan
        if (Auth::user()->role !== 'owner') {
            return redirect('/admin-dashboard');
        }

        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $query = DailyReport::query();

        if ($startDate) {
            $query->where('report_date', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('report_date', '<=', $endDate);
        }

        $totalCabang = Branch::count();

        $totalAdmin = User::where(
            'role',
            'admin'
        )->count();

        $totalOmzet = (clone $query)
            ->sum('omzet');

        $totalTransaksi = (clone $query)
            ->sum('total_transaksi');

        $reports = (clone $query)
            ->with('branch')
            ->latest()
            ->take(10)
            ->get();

        $chartLabels = (clone $query)
            ->orderBy('report_date')
            ->pluck('report_date');

        $chartOmzet = (clone $query)
            ->orderBy('report_date')
            ->pluck('omzet');

        $bestBranch = null;
        $bestBranchData = (clone $query)
            ->selectRaw('branch_id, SUM(omzet) as omzet')
            ->whereNotNull('branch_id')
            ->groupBy('branch_id')
            ->orderByDesc('omzet')
            ->first();

        if ($bestBranchData) {
            $bestBranch = Branch::find($bestBranchData->branch_id);
            if ($bestBranch) {
                $bestBranch->omzet = $bestBranchData->omzet;
            }
        }

        $bestProduct = (clone $query)
            ->whereNotNull('produk_terlaris')
            ->latest()
            ->first();

        $latestIssue = (clone $query)
            ->whereNotNull('kendala')
            ->latest()
            ->first();

        return view(
            'dashboard-owner',
            compact(
                'totalCabang',
                'totalAdmin',
                'totalOmzet',
                'totalTransaksi',
                'reports',
                'bestBranch',
                'bestProduct',
                'latestIssue',
                'chartLabels',
                'chartOmzet'
            )
        );
    }

    public function adminDashboard(Request $request)
    {
        // Proteksi tambahan
        if (Auth::user()->role !== 'admin') {
            return redirect('/dashboard');
        }

        $reportMonth = $request->report_month ?? now()->format('Y-m');
        [$year, $month] = array_pad(explode('-', $reportMonth), 2, null);

        if (! checkdate((int) $month, 1, (int) $year)) {
            $reportMonth = now()->format('Y-m');
            $year = now()->year;
            $month = now()->month;
        }

        $baseQuery = DailyReport::where(
            'branch_id',
            Auth::user()->branch_id
        )
            ->whereYear('report_date', $year)
            ->whereMonth('report_date', $month);

        $reports = (clone $baseQuery)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalOmzet = (clone $baseQuery)->sum('omzet');
        $totalTransaksi = (clone $baseQuery)->sum('total_transaksi');
        $totalLaporan = (clone $baseQuery)->count();
        $displayMonth = Carbon::createFromFormat('Y-m', $reportMonth)->translatedFormat('F Y');

        return view(
            'dashboard-admin',
            compact(
                'reports',
                'totalOmzet',
                'totalTransaksi',
                'totalLaporan',
                'reportMonth',
                'displayMonth'
            )
        );
    }
}
