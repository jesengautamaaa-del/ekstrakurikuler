<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'nomor_induk',
        'kelas',
        'jurusan',
        'rombel_id',
        'alamat',
        'no_telepon',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Cek apakah user adalah admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Cek apakah user adalah pembina (alias: instruktur)
     */
    public function isPembina(): bool
    {
        return $this->role === 'pembina';
    }

    /**
     * Cek apakah user adalah instruktur (alias dari pembina)
     */
    public function isInstruktur(): bool
    {
        return $this->isPembina();
    }

    /**
     * Cek apakah user adalah siswa
     */
    public function isSiswa(): bool
    {
        return $this->role === 'siswa';
    }

    /**
     * Cek apakah user adalah wali kelas
     */
    public function isWalikelas(): bool
    {
        return $this->role === 'walikelas';
    }

    // Relasi: Ekstrakurikuler yang dibina (untuk Pembina)
    public function ekstrakurikulerDibina()
    {
        return $this->hasMany(Ekstrakurikuler::class, 'pembina_id');
    }

    // Relasi: Pendaftaran yang dibuat (untuk Siswa)
    public function pendaftaran()
    {
        return $this->hasMany(Pendaftaran::class, 'siswa_id');
    }

    // Relasi: Anggota ekstrakurikuler (untuk Siswa)
    public function anggota()
    {
        return $this->hasMany(Anggota::class, 'siswa_id');
    }

    // Relasi: Presensi (untuk Siswa)
    public function presensi()
    {
        return $this->hasMany(Presensi::class, 'siswa_id');
    }

    // Relasi: Kegiatan yang dibuat (untuk Pembina)
    public function kegiatanDibuat()
    {
        return $this->hasMany(Kegiatan::class, 'created_by');
    }

    // Relasi: Rombel (untuk Siswa dan Wali Kelas)
    public function rombel()
    {
        return $this->belongsTo(Rombel::class, 'rombel_id');
    }

    // Relasi: Rombel yang diampu (untuk Wali Kelas)
    public function rombelDiampu()
    {
        return $this->hasOne(Rombel::class, 'walikelas_id');
    }

    // Relasi: Nilai (untuk Siswa)
    public function nilai()
    {
        return $this->hasMany(Nilai::class, 'siswa_id');
    }
}
