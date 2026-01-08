<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    use HasFactory;
    
    protected $table = 'pendaftaran';
    
    protected $fillable = [
        'siswa_id',
        'ekstrakurikuler_id',
        'status',
        'alasan',
        'catatan_pembina',
        'tanggal_pendaftaran',
        'tanggal_disetujui',
        'disetujui_oleh',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pendaftaran' => 'datetime',
            'tanggal_disetujui' => 'datetime',
        ];
    }

    // Relasi: Siswa yang mendaftar
    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    // Relasi: Ekstrakurikuler yang didaftar
    public function ekstrakurikuler()
    {
        return $this->belongsTo(Ekstrakurikuler::class);
    }

    // Relasi: User yang menyetujui
    public function disetujuiOleh()
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }

    // Scope: Pendaftaran pending
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    // Scope: Pendaftaran approved
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    // Scope: Pendaftaran rejected
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }
}
