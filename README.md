# Sistem Manajemen Ekstrakurikuler Sekolah

Aplikasi web berbasis Laravel murni untuk manajemen ekstrakurikuler sekolah dengan 3 aktor utama: Admin, Pembina, dan Siswa.

## Fitur Utama

### 1. Authentication & Authorization
- Sistem login/logout menggunakan Laravel Auth bawaan
- Middleware role-based access control (Admin, Pembina, Siswa)
- Session management
- Flash message untuk feedback pengguna

### 2. Fitur Admin
- **Dashboard**: Overview statistik pengguna, ekstrakurikuler, pendaftaran
- **Manajemen User**: CRUD untuk Pembina dan Siswa
- **Manajemen Ekstrakurikuler**: CRUD ekstrakurikuler, assign pembina
- **Monitoring**: Lihat pendaftaran terbaru dan ekstrakurikuler populer

### 3. Fitur Pembina
- **Dashboard**: Overview ekstrakurikuler yang dibina, pendaftaran pending, kegiatan
- **Manajemen Ekstrakurikuler**: Edit ekstrakurikuler yang dibina
- **Manajemen Pendaftaran**: Approve/reject pendaftaran siswa dengan catatan
- **Manajemen Anggota**: Lihat daftar anggota aktif, nonaktifkan anggota
- **Manajemen Kegiatan**: CRUD kegiatan ekstrakurikuler (latihan, kompetisi, dll)
- **Presensi**: Input presensi anggota untuk setiap kegiatan (hadir, izin, sakit, alpha)

### 4. Fitur Siswa
- **Dashboard**: Overview pendaftaran dan ekstrakurikuler yang diikuti
- **Daftar Ekstrakurikuler**: Lihat ekstrakurikuler tersedia untuk pendaftaran
- **Pendaftaran**: Daftar ke ekstrakurikuler dengan alasan (opsional)
- **Status Pendaftaran**: Lihat status pendaftaran (pending, approved, rejected)
- **Kegiatan**: Lihat kegiatan dari ekstrakurikuler yang diikuti dan presensi

## Struktur Database

### Tabel: users
- id, name, email, password, role (admin/pembina/siswa)
- nomor_induk (NIS untuk siswa, NIP untuk pembina)
- kelas (hanya untuk siswa)
- alamat, no_telepon, is_active
- timestamps

### Tabel: ekstrakurikuler
- id, nama, deskripsi
- pembina_id (FK ke users)
- hari, jam_mulai, jam_selesai, tempat
- kuota_maksimal (0 = tidak terbatas)
- status_pendaftaran (buka/tutup)
- is_active
- timestamps

### Tabel: pendaftaran
- id, siswa_id (FK), ekstrakurikuler_id (FK)
- status (pending/approved/rejected)
- alasan (dari siswa)
- catatan_pembina
- tanggal_pendaftaran, tanggal_disetujui
- disetujui_oleh (FK)
- timestamps

### Tabel: anggota
- id, siswa_id (FK), ekstrakurikuler_id (FK)
- status (active/nonactive/keluar)
- tanggal_bergabung, tanggal_keluar
- alasan_keluar
- timestamps

### Tabel: kegiatan
- id, ekstrakurikuler_id (FK)
- judul, deskripsi
- tanggal, jam_mulai, jam_selesai, tempat
- tipe (latihan/kompetisi/pertemuan/event/lainnya)
- wajib_hadir (boolean)
- created_by (FK)
- timestamps

### Tabel: presensi
- id, kegiatan_id (FK), siswa_id (FK)
- status (hadir/izin/sakit/alpha)
- keterangan
- waktu_absen
- dilaporkan_oleh (FK)
- timestamps

## Instalasi & Setup

### Opsi 1: Setup Otomatis (Windows)
Jalankan script `setup_complete.bat` yang akan:
- Membuat database otomatis
- Setup file .env
- Menjalankan migration dan seeder

```bash
setup_complete.bat
```

### Opsi 2: Setup Manual

1. **Clone repository**
```bash
cd "G:\My Drive\ekstrakurikuler"
```

2. **Install dependencies**
```bash
composer install
npm install
```

3. **Setup Database**
   - **Menggunakan Script**: Jalankan `setup_database.bat` atau `setup_database.ps1`
   - **Manual**: Lihat file `SETUP_DATABASE.md` untuk panduan lengkap
   - **SQL Script**: Import file `database/create_database.sql` ke MySQL

4. **Setup environment**
```bash
cp .env.example .env
php artisan key:generate
```

5. **Konfigurasi database di .env**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ekstrakurikuler_db
DB_USERNAME=root
DB_PASSWORD=password_anda
```

6. **Jalankan migration dan seeder**
```bash
php artisan migrate
php artisan db:seed
```

6. **Jalankan server development**
```bash
php artisan serve
```

Aplikasi akan tersedia di `http://localhost:8000`

## Data Login Default

Setelah menjalankan seeder, gunakan kredensial berikut:

- **Admin**: 
  - Email: `admin@sekolah.id`
  - Password: `password`

- **Pembina**: 
  - Email: `pembina1@sekolah.id`
  - Password: `password`
  - Email: `pembina2@sekolah.id`
  - Password: `password`

- **Siswa**: 
  - Email: `siswa1@sekolah.id`
  - Password: `password`
  - Email: `siswa2@sekolah.id`
  - Password: `password`

## Alur Aplikasi

### Alur Pendaftaran Siswa
1. Siswa login → Dashboard
2. Klik "Daftar Ekstrakurikuler" → Lihat daftar ekstrakurikuler tersedia
3. Klik "Daftar" pada ekstrakurikuler → Isi form pendaftaran (alasan opsional)
4. Submit → Status menjadi "Pending"
5. Pembina review → Approve/Reject dengan catatan
6. Jika Approved → Otomatis menjadi anggota aktif
7. Siswa dapat lihat status di "Status Pendaftaran"

### Alur Kegiatan & Presensi
1. Pembina login → Dashboard
2. Pilih ekstrakurikuler → Buat kegiatan baru
3. Setelah kegiatan dibuat → Input presensi anggota
4. Pilih status presensi (hadir/izin/sakit/alpha) untuk setiap anggota
5. Simpan → Presensi tersimpan
6. Siswa dapat lihat kegiatan dan presensi mereka di "Kegiatan"

### Alur Manajemen User (Admin)
1. Admin login → Dashboard
2. Klik "Manajemen User" → Lihat daftar semua user
3. Klik "Tambah User" → Isi form (role: Pembina/Siswa)
4. Submit → User baru dibuat
5. Edit/Delete user sesuai kebutuhan

## Arsitektur & Best Practices

### Struktur Folder
```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   ├── Auth/
│   │   ├── Pembina/
│   │   └── Siswa/
│   ├── Middleware/
│   └── Requests/
├── Models/
└── Providers/
```

### Controller Pattern
- Resource Controllers untuk CRUD operations
- Separated controllers per role (Admin, Pembina, Siswa)
- Form Request Validation untuk validasi input
- Proper authorization checks di setiap method

### Model Relationships
- User → hasMany Ekstrakurikuler (pembina)
- User → hasMany Pendaftaran (siswa)
- User → hasMany Anggota (siswa)
- Ekstrakurikuler → belongsTo User (pembina)
- Ekstrakurikuler → hasMany Pendaftaran, Anggota, Kegiatan
- Kegiatan → hasMany Presensi
- Presensi → belongsTo Kegiatan, Siswa

### Validation
- Form Request classes untuk setiap form
- Validasi role-specific authorization
- Custom validation messages
- Proper error handling

### Security
- CSRF protection
- Password hashing dengan bcrypt
- Role-based middleware
- Authorization checks di controller
- SQL injection protection (Eloquent ORM)

## Testing

### Manual Testing
1. **Login Test**: Coba login dengan setiap role
2. **Pendaftaran Flow**: Daftar sebagai siswa, approve sebagai pembina
3. **Kegiatan & Presensi**: Buat kegiatan, input presensi
4. **User Management**: Tambah/edit/hapus user sebagai admin
5. **Validation**: Coba submit form kosong, invalid data

### Feature Test (Laravel)
```bash
php artisan test
```

Contoh test yang tersedia:
- Login functionality
- Pendaftaran creation
- Approval process
- Kegiatan creation
- Presensi input

## Teknologi yang Digunakan

- **Framework**: Laravel 11
- **Database**: MySQL/MariaDB
- **Frontend**: Blade Templates + Tailwind CSS
- **Authentication**: Laravel Auth (Session-based)
- **Validation**: Form Request
- **ORM**: Eloquent

## Catatan Penting

1. **Password Default**: Semua user default menggunakan password `password`. Pastikan untuk mengubahnya di production.

2. **Database**: Pastikan database sudah dibuat sebelum menjalankan migration.

3. **Storage**: Pastikan folder `storage/` dan `bootstrap/cache/` writable.

4. **Queue & Scheduler**: Untuk fitur otomatis (jika ditambahkan), jalankan:
```bash
php artisan queue:work
php artisan schedule:work
```

## Pengembangan Lanjutan

Fitur yang bisa ditambahkan:
- Export data (Excel/PDF)
- Notifikasi email saat pendaftaran disetujui/ditolak
- Scheduler untuk auto-update status
- Laporan kehadiran bulanan
- Dashboard analytics lebih detail
- Upload foto/logo ekstrakurikuler
- Chat system antara pembina dan anggota

## Kontribusi

Sistem ini dibangun dengan Laravel murni tanpa package eksternal untuk pembelajaran dan demonstrasi best practices Laravel.

## Lisensi

Project ini dibuat untuk tujuan edukasi.

---

**Dibuat dengan ❤️ menggunakan Laravel**
