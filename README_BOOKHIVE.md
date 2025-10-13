# BookHive - Perpustakaan Digital

Sistem Perpustakaan Digital dengan 3 role: **Admin**, **Petugas**, dan **Anggota**.

## Fitur Utama

### 1. **Halaman Landing**
- Pilihan login untuk 3 role berbeda
- Deskripsi singkat untuk setiap role
- Tombol registrasi untuk anggota

### 2. **Role Admin**
- Dashboard dengan statistik
- Kelola Buku (CRUD)
- Kelola User/Petugas (CRUD)
- Laporan Peminjaman Bulanan
- Template: SB Admin 5 (Bootstrap)

### 3. **Role Petugas**
- Dashboard dengan aktivitas terbaru
- Proses Peminjaman & Pengembalian
- Kelola Pengumuman (CRUD)
- Lihat Detail Anggota & Riwayat Peminjaman
- Template: SB Admin 5 (Bootstrap) dengan tema biru

### 4. **Role Anggota**
- Dashboard dengan pengumuman
- Katalog Buku (search & filter)
- Request Peminjaman Buku
- Riwayat Peminjaman
- Template: Bootstrap modern dengan navbar

## Teknologi

- **Framework**: Laravel 11 / Laravel 12
- **Database**: SQLite (default) / MySQL
- **Frontend**: Bootstrap 5, FontAwesome 6
- **Authentication**: Laravel Built-in Auth

## Instalasi

### 1. Clone atau Setup Project

```bash
cd c:\laragon\www\perpuskigo
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Setup Environment

Pastikan file `.env` sudah ada dan sesuaikan database:

```env
DB_CONNECTION=sqlite
# Atau jika menggunakan MySQL:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=perpuskigo
# DB_USERNAME=root
# DB_PASSWORD=
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Jalankan Migration

```bash
php artisan migrate
```

### 6. Jalankan Seeder (Data Dummy)

```bash
php artisan db:seed
```

### 7. Create Storage Link

```bash
php artisan storage:link
```

### 8. Jalankan Server

```bash
php artisan serve
```

Buka browser: `http://localhost:8000`

## Akun Default (Setelah Seeder)

### Admin
- Email: `admin@bookhive.com`
- Password: `password`

### Petugas
- Email: `petugas@bookhive.com`
- Password: `password`

### Anggota
- Email: `anggota1@bookhive.com` hingga `anggota10@bookhive.com`
- Password: `password`

## Struktur Database

### Tabel Users
- id, name, email, password, role (admin/petugas/anggota)
- phone, address, membership_date

### Tabel Books
- id, title, author, isbn, publisher, year
- stock, available, category, description, cover_image

### Tabel Borrowings
- id, user_id, book_id
- borrow_date, due_date, return_date
- status (pending/approved/returned/rejected)
- notes, processed_by

### Tabel Announcements
- id, title, content, created_by
- is_active

## Fitur Detail

### Admin
✅ CRUD Buku lengkap dengan upload cover
✅ CRUD User (Petugas & Anggota)
✅ Laporan peminjaman per bulan
✅ Statistik buku paling sering dipinjam
✅ Dashboard dengan card statistik

### Petugas
✅ Approve/Reject permintaan peminjaman
✅ Proses pengembalian buku
✅ CRUD Pengumuman
✅ Lihat daftar anggota
✅ Detail anggota & riwayat peminjamannya
✅ Dashboard dengan aktivitas terbaru

### Anggota
✅ Katalog buku dengan search & filter kategori
✅ Detail buku lengkap
✅ Request peminjaman buku
✅ Riwayat peminjaman dengan status
✅ Lihat pengumuman terbaru
✅ Dashboard informatif

## Routes

### Public
- `/` - Landing Page
- `/admin/login` - Login Admin
- `/petugas/login` - Login Petugas
- `/anggota/login` - Login Anggota
- `/anggota/register` - Registrasi Anggota

### Admin (Prefix: /admin)
- `/admin/dashboard`
- `/admin/books` - Kelola Buku
- `/admin/users` - Kelola User
- `/admin/reports` - Laporan

### Petugas (Prefix: /petugas)
- `/petugas/dashboard`
- `/petugas/borrowings` - Kelola Peminjaman
- `/petugas/announcements` - Kelola Pengumuman
- `/petugas/members` - Lihat Anggota

### Anggota (Prefix: /anggota)
- `/anggota/dashboard`
- `/anggota/catalog` - Katalog Buku
- `/anggota/history` - Riwayat Peminjaman

## Screenshot & Demo

### Landing Page
- Pilihan role dengan card menarik
- Warna berbeda untuk setiap role (Admin: merah, Petugas: biru, Anggota: hijau)

### Admin Panel
- Sidebar gelap dengan menu lengkap
- Tabel data dengan pagination
- Form CRUD lengkap dengan validasi

### Petugas Panel
- Sidebar biru dengan menu sesuai tugas
- Tabel peminjaman dengan aksi approve/reject/return
- Modal untuk reject dengan notes

### Anggota Panel
- Navbar hijau modern
- Grid katalog buku dengan card
- Modal request peminjaman

## Pengembangan Lebih Lanjut

Fitur yang bisa ditambahkan:
- Email notification
- Export laporan ke PDF/Excel
- Denda keterlambatan
- Rating & review buku
- Wishlist buku
- Notifikasi jatuh tempo
- Dashboard analytics lebih lengkap

## Troubleshooting

### Error "Class 'RoleMiddleware' not found"
```bash
composer dump-autoload
```

### Error Storage Link
```bash
php artisan storage:link
```

### Migration Error
```bash
php artisan migrate:fresh --seed
```

## Lisensi

Project ini dibuat untuk keperluan pembelajaran dan pengembangan sistem perpustakaan digital.

---

**BookHive** - Perpustakaan Digital Modern © 2024
