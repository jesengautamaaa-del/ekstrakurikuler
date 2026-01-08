<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    use HasFactory;
    
    protected $table = 'nilai';
    
    protected $fillable = [
        'anggota_id',
        'ekstrakurikuler_id',
        'siswa_id',
        'nilai',
        'semester',
        'catatan',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'nilai' => 'decimal:2',
        ];
    }

    // Relasi: Anggota
    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    // Relasi: Ekstrakurikuler
    public function ekstrakurikuler()
    {
        return $this->belongsTo(Ekstrakurikuler::class);
    }

    // Relasi: Siswa
    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    // Relasi: Pembina yang input nilai
    public function pembina()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Helper: Konversi nilai ke huruf
    public function getNilaiHurufAttribute()
    {
        $nilai = $this->nilai;
        if ($nilai >= 90) return 'A';
        if ($nilai >= 80) return 'B';
        if ($nilai >= 70) return 'C';
        if ($nilai >= 60) return 'D';
        return 'E';
    }
}
