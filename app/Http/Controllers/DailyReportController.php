<?php

namespace App\Http\Controllers;

use App\Models\DailyReport;
use App\Services\DailyReportSender;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class DailyReportController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Display Reports
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = DailyReport::where(
            'branch_id',
            Auth::user()->branch_id
        );

        $filterType = $request->filter_type;
        $reportMonth = $request->report_month;
        $reportDate = $request->report_date;

        if ($filterType === 'month' && preg_match('/^\d{4}-\d{2}$/', $reportMonth)) {
            [$year, $month] = explode('-', $reportMonth);

            $query->whereYear('report_date', $year)
                ->whereMonth('report_date', $month);
        } elseif ($filterType === 'date' && $reportDate) {
            $query->whereDate('report_date', $reportDate);
        } elseif (! $filterType && $reportMonth && preg_match('/^\d{4}-\d{2}$/', $reportMonth)) {
            [$year, $month] = explode('-', $reportMonth);

            $query->whereYear('report_date', $year)
                ->whereMonth('report_date', $month);
        } elseif (! $filterType && $reportDate) {
            $query->whereDate('report_date', $reportDate);
        }

        $reports = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $filteredQuery = clone $query;

        $totalLaporan = $filteredQuery->count();
        $totalOmzet = $filteredQuery->sum('omzet');
        $totalTransaksi = $filteredQuery->sum('total_transaksi');
        $isMonthly = $filterType === 'month' || (! $filterType && $reportMonth);

        return view(
            'reports.index',
            compact(
                'reports',
                'totalLaporan',
                'totalOmzet',
                'totalTransaksi',
                'isMonthly'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Show Create Form
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $productNames = Product::orderBy('nama')->pluck('nama');

        return view('reports.create', compact('productNames'));
    }

    /*
    |--------------------------------------------------------------------------
    | Store Report
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([
            'report_date'      => 'required|date',
            'omzet'            => 'required|numeric|min:0',
            'total_transaksi'  => 'required|integer|min:0',
        ]);

        $user = Auth::user();

        DailyReport::create([
            'branch_id'         => $user->branch_id,
            'user_id'           => $user->id,

            'report_date'       => $request->report_date,
            'omzet'             => $request->omzet,
            'total_transaksi'   => $request->total_transaksi,

            'produk_terlaris'   => $request->produk_terlaris,
            'stok_menipis'      => $request->stok_menipis,
            'kondisi_customer'  => $request->kondisi_customer,
            'kendala'           => $request->kendala,
            'catatan'           => $request->catatan,
        ]);

        return redirect()
            ->route('reports.index')
            ->with(
                'success',
                'Laporan berhasil disimpan.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Display Single Report
    |--------------------------------------------------------------------------
    */

    public function show(string $id)
    {
        $report = DailyReport::findOrFail($id);

        return view(
            'reports.show',
            compact('report')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Show Edit Form
    |--------------------------------------------------------------------------
    */

    public function edit(string $id)
    {
        $report = DailyReport::findOrFail($id);

        $productNames = Product::orderBy('nama')->pluck('nama');

        return view('reports.edit', compact('report', 'productNames'));
    }

    /*
    |--------------------------------------------------------------------------
    | Update Report
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, string $id)
    {
        $request->validate([
            'report_date'      => 'required|date',
            'omzet'            => 'required|numeric|min:0',
            'total_transaksi'  => 'required|integer|min:0',
        ]);

        $report = DailyReport::findOrFail($id);

        $report->update([
            'report_date'       => $request->report_date,
            'omzet'             => $request->omzet,
            'total_transaksi'   => $request->total_transaksi,

            'produk_terlaris'   => $request->produk_terlaris,
            'stok_menipis'      => $request->stok_menipis,
            'kondisi_customer'  => $request->kondisi_customer,
            'kendala'           => $request->kendala,
            'catatan'           => $request->catatan,
        ]);

        return redirect()
            ->route('reports.index')
            ->with(
                'success',
                'Laporan berhasil diperbarui.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Report
    |--------------------------------------------------------------------------
    */

    public function destroy(string $id)
    {
        $report = DailyReport::findOrFail($id);

        $report->delete();

        return redirect()
            ->route('reports.index')
            ->with(
                'success',
                'Laporan berhasil dihapus.'
            );
    }

    public function sendNow(DailyReport $report, DailyReportSender $sender)
    {
        if ($report->branch_id !== Auth::user()->branch_id) {
            abort(403);
        }

        $delivery = $sender->send($report, Auth::id());

        if ($delivery->status === 'berhasil') {
            return back()->with(
                'success',
                'Laporan berhasil dikirim ke WhatsApp owner.'
            );
        }

        return back()->with(
            'error',
            'Gagal mengirim laporan. Detailnya tersimpan di riwayat pengiriman.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Export PDF
    |--------------------------------------------------------------------------
    */

    public function exportPdf()
    {
        $reports = DailyReport::where(
            'branch_id',
            Auth::user()->branch_id
        )
            ->latest()
            ->paginate(10);

        $pdf = Pdf::loadView(
            'reports.pdf',
            compact('reports')
        );

        return $pdf->download('laporan-harian.pdf');
    }

    public function sendMonth(Request $request, DailyReportSender $sender)
    {
        $request->validate([
            'report_month' => 'required|date_format:Y-m',
        ]);

        [$year, $month] = explode('-', $request->report_month);

        $reports = DailyReport::where(
            'branch_id',
            Auth::user()->branch_id
        )
            ->whereYear('report_date', $year)
            ->whereMonth('report_date', $month)
            ->get();

        if ($reports->isEmpty()) {
            return back()->with('error', 'Tidak ada laporan untuk bulan yang dipilih.');
        }

        $summary = [
            'total_laporan' => $reports->count(),
            'total_omzet' => $reports->sum('omzet'),
            'total_transaksi' => $reports->sum('total_transaksi'),
        ];

        $delivery = $sender->sendMonthlyRecap(
            $reports->first(),
            $summary,
            $request->report_month,
            Auth::id()
        );

        $monthLabel = now()
            ->createFromFormat('Y-m', $request->report_month)
            ->translatedFormat('F Y');

        if ($delivery->status === 'berhasil') {
            return back()->with(
                'success',
                "Berhasil mengirim rekap bulanan untuk $monthLabel ke WhatsApp owner."
            );
        }

        return back()->with(
            'error',
            'Gagal mengirim rekap bulanan. Detailnya tersimpan di riwayat pengiriman.'
        );
    }
}
