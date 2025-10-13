# KREDENSIAL LOGIN - BOOKHIVE

## URL Aplikasi
http://127.0.0.1:8000

## Landing Page
http://127.0.0.1:8000/

## Akun Login

### 🔴 ADMIN
- **URL**: http://127.0.0.1:8000/admin/login
- **Email**: admin@bookhive.com
- **Password**: password
- **Akses**:
  - Dashboard Admin
  - Kelola Buku (CRUD)
  - Kelola User/Petugas (CRUD)
  - Laporan Peminjaman Bulanan

### 🔵 PETUGAS
- **URL**: http://127.0.0.1:8000/petugas/login
- **Email**: petugas@bookhive.com
- **Password**: password
- **Akses**:
  - Dashboard Petugas
  - Kelola Peminjaman (Approve/Reject/Return)
  - Kelola Pengumuman (CRUD)
  - Lihat Daftar Anggota & Detail

**Petugas Alternatif**:
- Email: petugas2@bookhive.com
- Password: password

### 🟢 ANGGOTA
- **URL**: http://127.0.0.1:8000/anggota/login
- **Email**: anggota1@bookhive.com (sampai anggota10@bookhive.com)
- **Password**: password
- **Akses**:
  - Dashboard Anggota
  - Katalog Buku (Search & Filter)
  - Request Peminjaman
  - Riwayat Peminjaman

**Registrasi Anggota Baru**:
- URL: http://127.0.0.1:8000/anggota/register
- Daftar akun baru dengan email Anda sendiri

## Data Dummy

Setelah menjalankan seeder, sistem akan memiliki:
- ✅ 1 Admin
- ✅ 2 Petugas
- ✅ 10 Anggota
- ✅ 10 Buku dengan berbagai kategori
- ✅ 3 Pengumuman aktif
- ✅ 16 Data peminjaman (pending, approved, returned)

## Cara Menjalankan

1. **Install Dependencies**
   ```bash
   composer install
   ```

2. **Setup Database**
   ```bash
   php artisan migrate:fresh --seed
   ```

3. **Create Storage Link**
   ```bash
   php artisan storage:link
   ```

4. **Jalankan Server**
   ```bash
   php artisan serve
   ```

5. **Akses Aplikasi**
   Buka browser: http://127.0.0.1:8000

## Fitur Utama

### Admin Panel (http://127.0.0.1:8000/admin/dashboard)
- ✅ Dashboard dengan statistik real-time
- ✅ Kelola Buku: Tambah, Edit, Hapus (dengan upload cover)
- ✅ Kelola User: Tambah Petugas/Anggota, Edit, Hapus
- ✅ Laporan Peminjaman Bulanan dengan filter
- ✅ Statistik buku paling sering dipinjam

### Petugas Panel (http://127.0.0.1:8000/petugas/dashboard)
- ✅ Dashboard dengan aktivitas terbaru
- ✅ Kelola Peminjaman: Approve, Reject (dengan notes), Return
- ✅ Kelola Pengumuman: Tambah, Edit, Hapus, Aktifkan/Nonaktifkan
- ✅ Daftar Anggota dengan detail & riwayat peminjaman

### Anggota Panel (http://127.0.0.1:8000/anggota/dashboard)
- ✅ Dashboard dengan pengumuman terbaru
- ✅ Katalog Buku dengan search & filter kategori
- ✅ Detail buku lengkap dengan cover
- ✅ Request peminjaman dengan pilih tanggal kembali
- ✅ Riwayat peminjaman dengan status lengkap

## Testing Workflow

### Skenario 1: Anggota Meminjam Buku
1. Login sebagai Anggota (anggota1@bookhive.com)
2. Buka Katalog Buku
3. Pilih buku dan klik "Lihat Detail"
4. Klik "Ajukan Peminjaman"
5. Pilih tanggal pengembalian
6. Status: **Pending** (menunggu approval)

### Skenario 2: Petugas Approve Peminjaman
1. Login sebagai Petugas (petugas@bookhive.com)
2. Buka Kelola Peminjaman
3. Klik tombol "Setujui" pada peminjaman pending
4. Status berubah menjadi **Dipinjam**
5. Stok buku berkurang otomatis

### Skenario 3: Petugas Return Buku
1. Di halaman Kelola Peminjaman
2. Klik tombol "Kembalikan" pada buku yang dipinjam
3. Status berubah menjadi **Dikembalikan**
4. Stok buku bertambah otomatis

### Skenario 4: Admin Lihat Laporan
1. Login sebagai Admin (admin@bookhive.com)
2. Buka Laporan Peminjaman
3. Filter berdasarkan bulan
4. Lihat statistik dan buku terpopuler

## Troubleshooting

### Server tidak bisa diakses
```bash
php artisan serve
```

### Error migration
```bash
php artisan migrate:fresh --seed
```

### Cover buku tidak muncul
```bash
php artisan storage:link
```

### Cache issue
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
composer dump-autoload
```

## Tech Stack

- Laravel 11/12
- Bootstrap 5
- FontAwesome 6
- SQLite/MySQL
- SB Admin 5 Template (untuk Admin & Petugas)

---

**BookHive - Perpustakaan Digital** © 2024
