<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $table = 'kegiatan';
    
    protected $fillable = [
        'ekstrakurikuler_id',
        'judul',
        'deskripsi',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'tempat',
        'tipe',
        'wajib_hadir',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'jam_mulai' => 'datetime',
            'jam_selesai' => 'datetime',
            'wajib_hadir' => 'boolean',
        ];
    }

    // Relasi: Ekstrakurikuler
    public function ekstrakurikuler()
    {
        return $this->belongsTo(Ekstrakurikuler::class);
    }

    // Relasi: User yang membuat
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Relasi: Presensi kegiatan
    public function presensi()
    {
        return $this->hasMany(Presensi::class);
    }

    // Hitung jumlah presensi hadir
    public function jumlahHadir()
    {
        return $this->presensi()->where('status', 'hadir')->count();
    }

    // Hitung jumlah presensi izin
    public function jumlahIzin()
    {
        return $this->presensi()->where('status', 'izin')->count();
    }

    // Hitung jumlah presensi sakit
    public function jumlahSakit()
    {
        return $this->presensi()->where('status', 'sakit')->count();
    }

    // Hitung jumlah presensi alpha
    public function jumlahAlpha()
    {
        return $this->presensi()->where('status', 'alpha')->count();
    }
}
