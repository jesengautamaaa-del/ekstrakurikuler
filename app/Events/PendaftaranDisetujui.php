<?php

namespace App\Events;

use App\Models\Pendaftaran;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PendaftaranDisetujui
{
    use Dispatchable, SerializesModels;

    public Pendaftaran $pendaftaran;
    public string $status;

    /**
     * Create a new event instance.
     */
    public function __construct(Pendaftaran $pendaftaran, string $status)
    {
        $this->pendaftaran = $pendaftaran;
        $this->status = $status;
    }
}
