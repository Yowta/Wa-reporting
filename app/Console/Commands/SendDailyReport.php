<?php

namespace App\Console\Commands;

use App\Models\DailyReport;
use App\Services\DailyReportSender;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('send:daily-report')]
#[Description('Send daily report to owner via WhatsApp')]
class SendDailyReport extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(DailyReportSender $sender)
    {
        $report = DailyReport::latest()->first();

        if (!$report) {
            $this->error('Tidak ada laporan ditemukan.');

            return Command::FAILURE;
        }

        $delivery = $sender->send($report);

        if ($delivery->status === 'berhasil') {
            $this->info('WhatsApp berhasil dikirim.');

            return Command::SUCCESS;
        }

        $this->error('Gagal mengirim WhatsApp.');

        return Command::FAILURE;
    }
}
