<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Presensi extends Model
{
    protected $table = 'presensi';
    
    protected $fillable = [
        'kegiatan_id',
        'siswa_id',
        'status',
        'keterangan',
        'waktu_absen',
        'dilaporkan_oleh',
    ];

    protected function casts(): array
    {
        return [
            'waktu_absen' => 'datetime',
        ];
    }

    // Relasi: Kegiatan
    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }

    // Relasi: Siswa
    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    // Relasi: User yang melaporkan
    public function dilaporkanOleh()
    {
        return $this->belongsTo(User::class, 'dilaporkan_oleh');
    }

    // Scope: Presensi hadir
    public function scopeHadir($query)
    {
        return $query->where('status', 'hadir');
    }

    // Scope: Presensi izin
    public function scopeIzin($query)
    {
        return $query->where('status', 'izin');
    }

    // Scope: Presensi sakit
    public function scopeSakit($query)
    {
        return $query->where('status', 'sakit');
    }

    // Scope: Presensi alpha
    public function scopeAlpha($query)
    {
        return $query->where('status', 'alpha');
    }
}
