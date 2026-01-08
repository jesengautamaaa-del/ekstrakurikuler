<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ekstrakurikuler extends Model
{
    use HasFactory;
    
    protected $table = 'ekstrakurikuler';
    
    protected $fillable = [
        'nama',
        'deskripsi',
        'pembina_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'tempat',
        'kuota_maksimal',
        'status_pendaftaran',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'jam_mulai' => 'datetime',
            'jam_selesai' => 'datetime',
            'kuota_maksimal' => 'integer',
            'status_pendaftaran' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    // Relasi: Pembina yang membina
    public function pembina()
    {
        return $this->belongsTo(User::class, 'pembina_id');
    }

    // Relasi: Pendaftaran untuk ekstrakurikuler ini
    public function pendaftaran()
    {
        return $this->hasMany(Pendaftaran::class);
    }

    // Relasi: Anggota ekstrakurikuler
    public function anggota()
    {
        return $this->hasMany(Anggota::class);
    }

    // Relasi: Kegiatan ekstrakurikuler
    public function kegiatan()
    {
        return $this->hasMany(Kegiatan::class);
    }

    // Hitung jumlah anggota aktif
    public function jumlahAnggotaAktif()
    {
        return $this->anggota()->where('status', 'active')->count();
    }

    // Cek apakah masih ada kuota
    public function isKuotaPenuh(): bool
    {
        if ($this->kuota_maksimal == 0) {
            return false; // Tidak terbatas
        }
        return $this->jumlahAnggotaAktif() >= $this->kuota_maksimal;
    }

    // Relasi: Nilai ekstrakurikuler
    public function nilai()
    {
        return $this->hasMany(Nilai::class);
    }
}
