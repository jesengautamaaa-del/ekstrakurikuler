<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule: Auto-update status pendaftaran setiap hari jam 00:00
Schedule::command('ekstrakurikuler:auto-update-status')
    ->daily()
    ->at('00:00')
    ->description('Auto-update status pendaftaran pending yang sudah lebih dari 30 hari');

// Schedule: Cleanup data lama setiap minggu (Senin jam 02:00)
Schedule::command('ekstrakurikuler:cleanup-data-lama')
    ->weeklyOn(1, '02:00')
    ->description('Membersihkan data lama (pendaftaran rejected > 1 tahun, presensi > 2 tahun)');
