<?php

namespace App\Console\Commands;

use App\Models\Pendaftaran;
use App\Models\Presensi;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CleanupDataLama extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ekstrakurikuler:cleanup-data-lama';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Membersihkan data lama yang sudah tidak diperlukan (pendaftaran rejected lebih dari 1 tahun, presensi lebih dari 2 tahun)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Memulai cleanup data lama...');

        // Hapus pendaftaran rejected lebih dari 1 tahun
        $deletedPendaftaran = Pendaftaran::where('status', 'rejected')
            ->where('updated_at', '<', now()->subYear())
            ->delete();

        $this->info("Menghapus {$deletedPendaftaran} pendaftaran rejected (lebih dari 1 tahun)");

        // Hapus presensi lebih dari 2 tahun
        $deletedPresensi = Presensi::whereHas('kegiatan', function($query) {
                $query->where('tanggal', '<', now()->subYears(2)->toDateString());
            })
            ->delete();

        $this->info("Menghapus {$deletedPresensi} presensi (lebih dari 2 tahun)");

        $this->info('Cleanup selesai!');
        
        return Command::SUCCESS;
    }
}
