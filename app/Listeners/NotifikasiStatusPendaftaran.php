<?php

namespace App\Listeners;

use App\Events\PendaftaranDisetujui;
use Illuminate\Support\Facades\Log;

class NotifikasiStatusPendaftaran
{
    /**
     * Handle the event.
     */
    public function handle(PendaftaranDisetujui $event): void
    {
        $pendaftaran = $event->pendaftaran;
        $status = $event->status;
        
        // Log untuk monitoring (dapat dikembangkan menjadi email/SMS jika diperlukan)
        $message = sprintf(
            'Pendaftaran siswa %s ke ekstrakurikuler %s telah %s',
            $pendaftaran->siswa->name,
            $pendaftaran->ekstrakurikuler->nama,
            $status === 'approved' ? 'disetujui' : 'ditolak'
        );
        
        Log::info('Pendaftaran Status Changed', [
            'pendaftaran_id' => $pendaftaran->id,
            'siswa_id' => $pendaftaran->siswa_id,
            'ekstrakurikuler_id' => $pendaftaran->ekstrakurikuler_id,
            'status' => $status,
            'message' => $message,
        ]);
    }
}
