<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;
    
    protected $table = 'anggota';
    
    protected $fillable = [
        'siswa_id',
        'ekstrakurikuler_id',
        'status',
        'tanggal_bergabung',
        'tanggal_keluar',
        'alasan_keluar',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_bergabung' => 'datetime',
            'tanggal_keluar' => 'datetime',
        ];
    }

    // Relasi: Siswa anggota
    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    // Relasi: Ekstrakurikuler
    public function ekstrakurikuler()
    {
        return $this->belongsTo(Ekstrakurikuler::class);
    }

    // Scope: Anggota aktif
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // Scope: Anggota nonaktif
    public function scopeNonactive($query)
    {
        return $query->where('status', 'nonactive');
    }

    // Relasi: Nilai anggota
    public function nilai()
    {
        return $this->hasMany(Nilai::class);
    }
}
