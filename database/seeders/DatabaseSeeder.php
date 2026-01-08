<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Ekstrakurikuler;
use App\Models\Anggota;
use App\Models\Pendaftaran;
use App\Models\Kegiatan;
use App\Models\Presensi;
use App\Models\Rombel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ============================================
        // HAPUS SEMUA DATA TERKAIT USER & EKSKUL
        // (urutan penting karena foreign key)
        // ============================================
        Presensi::query()->delete();
        Kegiatan::query()->delete();
        Pendaftaran::query()->delete();
        Anggota::query()->delete();
        Ekstrakurikuler::query()->delete();
        User::query()->delete();
        Rombel::query()->delete();

        // ============================================
        // ADMIN
        // ============================================
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@ekskul.test',
            'password' => Hash::make('Admin!123'),
            'role' => 'admin',
            'nomor_induk' => 'ADM100',
            'alamat' => 'Jl. Admin Utama No. 1',
            'no_telepon' => '081200000001',
            'is_active' => true,
        ]);

        // ============================================
        // PEMBINA (lebih dari 1)
        // ============================================
        $pembina1 = User::create([
            'name' => 'Ahmad Sutrisno, S.Pd',
            'email' => 'pembina.robotika@ekskul.test',
            'password' => Hash::make('Pembina!123'),
            'role' => 'pembina',
            'nomor_induk' => 'PEM001',
            'alamat' => 'Jl. Pembina No. 1',
            'no_telepon' => '081200000002',
            'is_active' => true,
        ]);

        $pembina2 = User::create([
            'name' => 'Budi Santoso, S.Pd.Kor',
            'email' => 'pembina.futsal@ekskul.test',
            'password' => Hash::make('Pembina!123'),
            'role' => 'pembina',
            'nomor_induk' => 'PEM002',
            'alamat' => 'Jl. Pembina No. 2',
            'no_telepon' => '081200000003',
            'is_active' => true,
        ]);

        $pembina3 = User::create([
            'name' => 'Siti Nurhaliza, S.Pd',
            'email' => 'pembina.pramuka@ekskul.test',
            'password' => Hash::make('Pembina!123'),
            'role' => 'pembina',
            'nomor_induk' => 'PEM003',
            'alamat' => 'Jl. Pembina No. 3',
            'no_telepon' => '081200000004',
            'is_active' => true,
        ]);

        // ============================================
        // ROMBEL (kelas + jurusan → rombel)
        // ============================================
        $rombel1 = Rombel::create([
            'kelas' => 'X',
            'jurusan' => 'IPA 1',
            'nama_rombel' => 'X IPA 1',
        ]);

        $rombel2 = Rombel::create([
            'kelas' => 'X',
            'jurusan' => 'IPS 1',
            'nama_rombel' => 'X IPS 1',
        ]);

        $rombel3 = Rombel::create([
            'kelas' => 'XI',
            'jurusan' => 'IPA 1',
            'nama_rombel' => 'XI IPA 1',
        ]);

        // ============================================
        // WALI KELAS (rombel → walikelas)
        // ============================================
        $walikelas1 = User::create([
            'name' => 'Wali Kelas X IPA 1',
            'email' => 'walikelas.xipa1@ekskul.test',
            'password' => Hash::make('Walikelas!123'),
            'role' => 'walikelas',
            'nomor_induk' => 'WKL001',
            'alamat' => 'Jl. Wali Kelas No. 1',
            'no_telepon' => '081200000010',
            'is_active' => true,
        ]);

        $walikelas2 = User::create([
            'name' => 'Wali Kelas X IPS 1',
            'email' => 'walikelas.xips1@ekskul.test',
            'password' => Hash::make('Walikelas!123'),
            'role' => 'walikelas',
            'nomor_induk' => 'WKL002',
            'alamat' => 'Jl. Wali Kelas No. 2',
            'no_telepon' => '081200000011',
            'is_active' => true,
        ]);

        // Hubungkan walikelas ke rombel
        $rombel1->update(['walikelas_id' => $walikelas1->id]);
        $rombel2->update(['walikelas_id' => $walikelas2->id]);

        // ============================================
        // SISWA (lebih dari 1, rombel → siswa)
        // ============================================
        $siswa1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'siswa.budi@ekskul.test',
            'password' => Hash::make('Siswa!123'),
            'role' => 'siswa',
            'nomor_induk' => 'SIS001',
            'kelas' => 'X',
            'jurusan' => 'IPA 1',
            'rombel_id' => $rombel1->id,
            'alamat' => 'Jl. Siswa No. 1',
            'no_telepon' => '081200000020',
            'is_active' => true,
        ]);

        $siswa2 = User::create([
            'name' => 'Siti Aisyah',
            'email' => 'siswa.siti@ekskul.test',
            'password' => Hash::make('Siswa!123'),
            'role' => 'siswa',
            'nomor_induk' => 'SIS002',
            'kelas' => 'X',
            'jurusan' => 'IPA 1',
            'rombel_id' => $rombel1->id,
            'alamat' => 'Jl. Siswa No. 2',
            'no_telepon' => '081200000021',
            'is_active' => true,
        ]);

        $siswa3 = User::create([
            'name' => 'Andi Pratama',
            'email' => 'siswa.andi@ekskul.test',
            'password' => Hash::make('Siswa!123'),
            'role' => 'siswa',
            'nomor_induk' => 'SIS003',
            'kelas' => 'X',
            'jurusan' => 'IPS 1',
            'rombel_id' => $rombel2->id,
            'alamat' => 'Jl. Siswa No. 3',
            'no_telepon' => '081200000022',
            'is_active' => true,
        ]);

        $siswa4 = User::create([
            'name' => 'Dewi Lestari',
            'email' => 'siswa.dewi@ekskul.test',
            'password' => Hash::make('Siswa!123'),
            'role' => 'siswa',
            'nomor_induk' => 'SIS004',
            'kelas' => 'XI',
            'jurusan' => 'IPA 1',
            'rombel_id' => $rombel3->id,
            'alamat' => 'Jl. Siswa No. 4',
            'no_telepon' => '081200000023',
            'is_active' => true,
        ]);

        $siswa5 = User::create([
            'name' => 'Rizki Ramadhan',
            'email' => 'siswa.rizki@ekskul.test',
            'password' => Hash::make('Siswa!123'),
            'role' => 'siswa',
            'nomor_induk' => 'SIS005',
            'kelas' => 'X',
            'jurusan' => 'IPA 1',
            'rombel_id' => $rombel1->id,
            'alamat' => 'Jl. Siswa No. 5',
            'no_telepon' => '081200000024',
            'is_active' => true,
        ]);

        // ============================================
        // EKSTRAKURIKULER (lebih dari 1, dengan jadwal)
        // ============================================
        $eks1 = Ekstrakurikuler::create([
            'nama' => 'Robotika',
            'deskripsi' => 'Ekskul robotika untuk pengembangan logika, teknologi, dan kerja tim.',
            'pembina_id' => $pembina1->id,
            'hari' => 'Sabtu',
            'jam_mulai' => '08:00',
            'jam_selesai' => '10:00',
            'tempat' => 'Lab Komputer',
            'kuota_maksimal' => 25,
            'status_pendaftaran' => true,
            'is_active' => true,
        ]);

        $eks2 = Ekstrakurikuler::create([
            'nama' => 'Futsal',
            'deskripsi' => 'Ekskul futsal untuk melatih fisik, strategi, dan sportivitas.',
            'pembina_id' => $pembina2->id,
            'hari' => 'Rabu',
            'jam_mulai' => '15:00',
            'jam_selesai' => '17:00',
            'tempat' => 'Lapangan Indoor',
            'kuota_maksimal' => 20,
            'status_pendaftaran' => true,
            'is_active' => true,
        ]);

        $eks3 = Ekstrakurikuler::create([
            'nama' => 'Pramuka',
            'deskripsi' => 'Ekskul kepramukaan untuk mengembangkan karakter dan kepemimpinan.',
            'pembina_id' => $pembina3->id,
            'hari' => 'Minggu',
            'jam_mulai' => '07:00',
            'jam_selesai' => '09:00',
            'tempat' => 'Lapangan Sekolah',
            'kuota_maksimal' => 30,
            'status_pendaftaran' => true,
            'is_active' => true,
        ]);

        $eks4 = Ekstrakurikuler::create([
            'nama' => 'Paduan Suara',
            'deskripsi' => 'Ekskul paduan suara untuk mengembangkan bakat seni vokal.',
            'pembina_id' => $pembina1->id,
            'hari' => 'Kamis',
            'jam_mulai' => '14:00',
            'jam_selesai' => '16:00',
            'tempat' => 'Aula Sekolah',
            'kuota_maksimal' => 25,
            'status_pendaftaran' => true,
            'is_active' => true,
        ]);

        // ============================================
        // OUTPUT INFORMASI LOGIN
        // ============================================
        $this->command->info('');
        $this->command->info('========================================');
        $this->command->info('DATA USER BERHASIL DIBUAT (SET BARU)');
        $this->command->info('========================================');
        $this->command->info('');
        
        $this->command->info('--- ADMIN ---');
        $this->command->info('Email: admin@ekskul.test');
        $this->command->info('Password: Admin!123');
        $this->command->info('');
        
        $this->command->info('--- PEMBINA ---');
        $this->command->info('1. Email: pembina.robotika@ekskul.test | Password: Pembina!123');
        $this->command->info('2. Email: pembina.futsal@ekskul.test | Password: Pembina!123');
        $this->command->info('3. Email: pembina.pramuka@ekskul.test | Password: Pembina!123');
        $this->command->info('');
        
        $this->command->info('--- WALI KELAS ---');
        $this->command->info('1. Email: walikelas.xipa1@ekskul.test | Password: Walikelas!123 | Rombel: X IPA 1');
        $this->command->info('2. Email: walikelas.xips1@ekskul.test | Password: Walikelas!123 | Rombel: X IPS 1');
        $this->command->info('');
        
        $this->command->info('--- SISWA ---');
        $this->command->info('1. Email: siswa.budi@ekskul.test | Password: Siswa!123 | Rombel: X IPA 1');
        $this->command->info('2. Email: siswa.siti@ekskul.test | Password: Siswa!123 | Rombel: X IPA 1');
        $this->command->info('3. Email: siswa.andi@ekskul.test | Password: Siswa!123 | Rombel: X IPS 1');
        $this->command->info('4. Email: siswa.dewi@ekskul.test | Password: Siswa!123 | Rombel: XI IPA 1');
        $this->command->info('5. Email: siswa.rizki@ekskul.test | Password: Siswa!123 | Rombel: X IPA 1');
        $this->command->info('');
        
        $this->command->info('--- EKSTRAKURIKULER ---');
        $this->command->info('1. Robotika (Pembina: Ahmad Sutrisno) | Sabtu 08:00-10:00');
        $this->command->info('2. Futsal (Pembina: Budi Santoso) | Rabu 15:00-17:00');
        $this->command->info('3. Pramuka (Pembina: Siti Nurhaliza) | Minggu 07:00-09:00');
        $this->command->info('4. Paduan Suara (Pembina: Ahmad Sutrisno) | Kamis 14:00-16:00');
        $this->command->info('');
        $this->command->info('========================================');
    }
}
