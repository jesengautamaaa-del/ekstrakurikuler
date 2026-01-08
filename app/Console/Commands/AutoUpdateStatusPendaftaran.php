<?php

namespace App\Console\Commands;

use App\Models\Pendaftaran;
use Illuminate\Console\Command;

class AutoUpdateStatusPendaftaran extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ekstrakurikuler:auto-update-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Auto-update status pendaftaran pending yang sudah lama (lebih dari 30 hari) menjadi rejected';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Memulai auto-update status pendaftaran...');

        // Update pendaftaran pending lebih dari 30 hari menjadi rejected
        $updated = Pendaftaran::where('status', 'pending')
            ->where('tanggal_pendaftaran', '<', now()->subDays(30))
            ->update([
                'status' => 'rejected',
                'catatan_pembina' => 'Otomatis ditolak karena tidak ada respon dari pembina lebih dari 30 hari.',
                'tanggal_disetujui' => now(),
            ]);

        $this->info("Mengupdate {$updated} pendaftaran pending menjadi rejected (lebih dari 30 hari)");
        $this->info('Auto-update selesai!');
        
        return Command::SUCCESS;
    }
}
