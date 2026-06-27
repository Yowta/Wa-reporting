<?php

namespace App\Services;

use App\Models\DailyReport;
use App\Models\DailyReportDelivery;
use Illuminate\Support\Facades\Http;
use Throwable;

class DailyReportSender
{
    public function send(DailyReport $report, ?int $userId = null): DailyReportDelivery
    {
        return $this->sendMessage(
            $report,
            $this->message($report),
            $userId
        );
    }

    public function sendMonthlyRecap(DailyReport $referenceReport, array $summary, string $month, ?int $userId = null): DailyReportDelivery
    {
        return $this->sendMessage(
            $referenceReport,
            $this->monthlyRecapMessage($summary, $month),
            $userId
        );
    }

    private function sendMessage(DailyReport $report, string $message, ?int $userId = null): DailyReportDelivery
    {
        $targetPhone = config('services.fonnte.phone');

        try {
            $response = Http::withHeaders([
                'Authorization' => config('services.fonnte.token'),
            ])->post(
                'https://api.fonnte.com/send',
                [
                    'target' => $targetPhone,
                    'message' => $message,
                ]
            );

            return DailyReportDelivery::create([
                'daily_report_id' => $report->id,
                'user_id' => $userId,
                'target_phone' => $targetPhone,
                'status' => $response->successful() ? 'berhasil' : 'gagal',
                'response_status' => $response->status(),
                'response_body' => $response->body(),
                'sent_at' => now(),
            ]);
        } catch (Throwable $exception) {
            return DailyReportDelivery::create([
                'daily_report_id' => $report->id,
                'user_id' => $userId,
                'target_phone' => $targetPhone,
                'status' => 'gagal',
                'error_message' => $exception->getMessage(),
                'sent_at' => now(),
            ]);
        }
    }

    public function message(DailyReport $report): string
    {
        return
            "SMART REPORTING\n\n" .
            "Tanggal\n" .
            $report->report_date . "\n\n" .
            "Omzet\n" .
            "Rp " . number_format($report->omzet, 0, ',', '.') . "\n\n" .
            "Total Transaksi\n" .
            $report->total_transaksi . "\n\n" .
            "Produk Terlaris\n" .
            ($report->produk_terlaris ?: '-') . "\n\n" .
            "Stok Menipis\n" .
            ($report->stok_menipis ?: '-') . "\n\n" .
            "Kondisi Customer\n" .
            ($report->kondisi_customer ?: '-') . "\n\n" .
            "Kendala\n" .
            ($report->kendala ?: '-') . "\n\n" .
            "Catatan\n" .
            ($report->catatan ?: '-');
    }

    private function monthlyRecapMessage(array $summary, string $month): string
    {
        $monthLabel = now()
            ->createFromFormat('Y-m', $month)
            ->translatedFormat('F Y');

        $averageOmzet = $summary['total_laporan'] > 0
            ? round($summary['total_omzet'] / $summary['total_laporan'])
            : 0;

        $averageTransaksi = $summary['total_laporan'] > 0
            ? round($summary['total_transaksi'] / $summary['total_laporan'])
            : 0;

        return
            "SMART REPORTING\n\n" .
            "REKAP BULANAN: " . $monthLabel . "\n\n" .
            "Total Laporan\n" .
            $summary['total_laporan'] . "\n\n" .
            "Total Omzet\n" .
            "Rp " . number_format($summary['total_omzet'], 0, ',', '.') . "\n\n" .
            "Total Transaksi\n" .
            $summary['total_transaksi'] . "\n\n" .
            "Rata-rata Omzet/Hari\n" .
            "Rp " . number_format($averageOmzet, 0, ',', '.') . "\n\n" .
            "Rata-rata Transaksi/Hari\n" .
            $averageTransaksi . "\n\n" .
            "Catatan\n" .
            "Laporan ini adalah rekap bulanan dari laporan harian.";
    }
}
