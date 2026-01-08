<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rombel extends Model
{
    use HasFactory;
    
    protected $table = 'rombel';
    
    protected $fillable = [
        'kelas',
        'jurusan',
        'nama_rombel',
        'walikelas_id',
    ];

    // Relasi: Wali kelas yang mengampu rombel ini
    public function walikelas()
    {
        return $this->belongsTo(User::class, 'walikelas_id');
    }

    // Relasi: Siswa yang ada di rombel ini
    public function siswa()
    {
        return $this->hasMany(User::class, 'rombel_id')->where('role', 'siswa');
    }
}
