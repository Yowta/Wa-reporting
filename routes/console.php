<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\DailyReport;
use App\Services\DailyReportSender;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// SCHEDULER UNTUK KIRIM WA OTOMATIS JAM 21:00 (9 MALAM)
Artisan::command('schedule:run', function () {
    //
})->everyMinute();
