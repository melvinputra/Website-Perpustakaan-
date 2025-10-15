# 🚀 QUICK GUIDE - PERPUSKIGO

**Panduan Cepat Menggunakan Sistem Perpustakaan**

---

## 🔑 LOGIN CREDENTIALS

Lihat file `KREDENSIAL_LOGIN.md` untuk kredensial lengkap

### Default Accounts:
- **Admin:** admin@perpuskigo.com / password
- **Petugas:** petugas@perpuskigo.com / password
- **Anggota:** anggota@perpuskigo.com / password

---

## 🎯 CARA MENGGUNAKAN SISTEM

### 1️⃣ ADMIN - Kelola Sistem

**A. Tambah Buku Baru**
1. Login sebagai Admin → `/admin/login`
2. Menu "Kelola Buku" → "Tambah Buku Baru"
3. Isi form: judul, penulis, ISBN, dll
4. Upload cover (optional)
5. Submit → Buku muncul di katalog Anggota

**B. Tambah User (Petugas/Anggota)**
1. Menu "Kelola User" → "Tambah User Baru"
2. Pilih role: **Petugas** atau **Anggota**
3. Isi form lengkap
4. Submit → User bisa login

**C. Lihat Laporan**
1. Menu "Laporan"
2. Pilih bulan/tahun
3. Lihat statistik peminjaman & top books

---

### 2️⃣ PETUGAS - Proses Transaksi

**A. Proses Peminjaman Buku**
1. Login sebagai Petugas → `/petugas/login`
2. Dashboard → 🔔 Notifikasi borrowing baru
3. Menu "Kelola Peminjaman"
4. Lihat detail request dari Anggota
5. **Approve** → Stock berkurang, status approved
6. **Reject** → Status rejected

**B. Return Buku**
1. Menu "Kelola Peminjaman"
2. Filter: "Approved" (sedang dipinjam)
3. Klik "Tandai Sudah Dikembalikan"
4. Stock otomatis bertambah

**C. Buat Pengumuman**
1. Menu "Kelola Pengumuman" → "Buat Pengumuman"
2. Isi title & content
3. ✓ Centang "Aktif" untuk publish
4. Submit → Anggota lihat di dashboard

**D. Proses Perpanjangan**
1. Menu "Perpanjangan"
2. Lihat request dari Anggota
3. **Approve** → Due date otomatis bertambah
4. **Reject** → Input alasan penolakan

**E. Lihat Data Anggota**
1. Menu "Daftar Anggota"
2. Klik "Detail" untuk lihat riwayat peminjaman

---

### 3️⃣ ANGGOTA - Pinjam Buku

**A. Browse & Pinjam Buku**
1. Login sebagai Anggota → `/anggota/login` (atau daftar di `/anggota/register`)
2. Menu "Katalog Buku"
3. Search/filter buku yang dicari
4. Klik "Detail Buku"
5. Klik "Pinjam Buku"
6. Input tanggal jatuh tempo (due_date)
7. ✓ Centang "Setuju Terms & Conditions"
8. Submit → Status: **Pending** (tunggu approval petugas)

**B. Cek Status Peminjaman**
1. Menu "Riwayat Peminjaman"
2. Lihat status: Pending / Approved / Rejected / Returned
3. Jika **Approved** → Buku bisa diambil
4. Jika **Rejected** → Coba request lagi

**C. Request Perpanjangan**
1. Menu "Buku Belum Dikembalikan"
2. Lihat buku yang sedang dipinjam
3. Klik "Request Perpanjangan"
4. Pilih durasi: 3 / 5 / 7 hari
5. Isi alasan perpanjangan
6. Submit → Status: **Pending** (tunggu approval petugas/admin)
7. Jika **Approved** → Due date otomatis bertambah

**D. Lihat Laporan Pribadi**
1. Menu "Laporan"
2. Pilih bulan/tahun
3. Lihat statistik peminjaman pribadi

---

## 🔄 WORKFLOW LENGKAP (END-TO-END)

### Scenario: Anggota Mau Pinjam Buku

```
1. ADMIN: Tambah buku "Harry Potter"
   → Buku muncul di katalog

2. ANGGOTA: Login → Browse katalog
   → Klik "Harry Potter" → "Pinjam Buku"
   → Input due_date: 7 hari dari sekarang
   → Submit → Status: Pending

3. PETUGAS: Login → Dashboard
   → 🔔 Notifikasi "1 borrowing baru"
   → Klik "Kelola Peminjaman"
   → Lihat detail request dari Anggota
   → Klik "Approve"
   → Stock "Harry Potter" berkurang 1
   → Status: Approved

4. ANGGOTA: Lihat "Riwayat Peminjaman"
   → Status: Approved ✅
   → Buku bisa diambil di perpustakaan

5. (7 hari kemudian, butuh tambahan waktu)
   ANGGOTA: Menu "Buku Belum Dikembalikan"
   → Klik "Request Perpanjangan"
   → Pilih: 3 hari tambahan
   → Input alasan: "Belum selesai baca"
   → Submit → Status: Pending

6. PETUGAS: Menu "Perpanjangan"
   → Lihat request dari Anggota
   → Klik "Approve"
   → Due date otomatis bertambah 3 hari

7. (Setelah selesai baca)
   ANGGOTA: Kembalikan buku ke perpustakaan

8. PETUGAS: Menu "Kelola Peminjaman"
   → Klik "Tandai Sudah Dikembalikan"
   → Stock "Harry Potter" bertambah 1
   → Status: Returned
```

**✅ Selesai! Workflow lengkap berjalan sempurna.**

---

## 📊 FITUR UNGGULAN

### 1. Stock Management Otomatis
- ✅ Approve borrowing → Stock **BERKURANG**
- ✅ Return buku → Stock **BERTAMBAH**
- ✅ Tidak perlu input manual

### 2. Notification System
- ✅ Borrowing baru → Badge 🔔 di dashboard petugas
- ✅ Clear otomatis setelah diproses

### 3. Extension System
- ✅ Anggota bisa request perpanjangan
- ✅ Petugas/Admin approve/reject
- ✅ Due date otomatis update
- ✅ Maksimal 2x perpanjangan per borrowing

### 4. Terms & Conditions
- ✅ Wajib disetujui sebelum pinjam buku
- ✅ Validasi checkbox required

### 5. Multi-Role Access
- ✅ Admin: Full control sistem
- ✅ Petugas: Proses transaksi
- ✅ Anggota: Browse & pinjam buku
- ✅ Semua role terisolasi dengan middleware

---

## 🔒 TIPS KEAMANAN

### Untuk Admin:
1. ✅ Ganti password default setelah pertama login
2. ✅ Jangan share kredensial admin
3. ✅ Buat akun Petugas terpisah untuk operasional
4. ✅ Backup database secara berkala

### Untuk Petugas:
1. ✅ Logout setelah selesai kerja
2. ✅ Jangan approve borrowing tanpa verifikasi
3. ✅ Cek stok buku sebelum approve

### Untuk Anggota:
1. ✅ Jangan share akun dengan orang lain
2. ✅ Kembalikan buku tepat waktu
3. ✅ Request perpanjangan sebelum jatuh tempo

---

## 🛠️ TROUBLESHOOTING

### "Buku tidak tersedia untuk dipinjam"
→ Stock buku habis. Tunggu anggota lain return buku.

### "Anda sudah memiliki permintaan peminjaman"
→ Ada pending request yang belum diproses. Tunggu approval petugas.

### "Maksimal 2x perpanjangan"
→ Sudah 2x perpanjangan disetujui. Tidak bisa request lagi.

### "Anda harus menyetujui syarat dan ketentuan"
→ Centang checkbox Terms & Conditions sebelum submit.

### Cover image tidak muncul
→ Run `php artisan storage:link` di terminal.

### Middleware error (redirect terus)
→ Clear cache: `php artisan config:clear` dan `php artisan cache:clear`

---

## 📱 MENU LENGKAP

### Admin
```
📊 Dashboard
📚 Kelola Buku (CRUD)
👥 Kelola User (CRUD)
🔄 Perpanjangan
📈 Laporan
🚪 Logout
```

### Petugas
```
📊 Dashboard
📦 Kelola Peminjaman (Approve/Reject/Return)
📢 Kelola Pengumuman (CRUD)
👨‍👩‍👧 Daftar Anggota
🔄 Perpanjangan
📈 Laporan
🚪 Logout
```

### Anggota
```
📊 Dashboard
📚 Katalog Buku (Browse/Search/Filter)
📖 Riwayat Peminjaman
📕 Buku Belum Dikembalikan
📈 Laporan Pribadi
🚪 Logout
```

---

## 🎯 SHORTCUT URLS

### Admin
- Dashboard: `/admin/dashboard`
- Books: `/admin/books`
- Users: `/admin/users`
- Extensions: `/admin/extensions`
- Reports: `/admin/reports`

### Petugas
- Dashboard: `/petugas/dashboard`
- Borrowings: `/petugas/borrowings`
- Announcements: `/petugas/announcements`
- Members: `/petugas/members`
- Extensions: `/petugas/extensions`
- Reports: `/petugas/reports`

### Anggota
- Dashboard: `/anggota/dashboard`
- Catalog: `/anggota/catalog`
- History: `/anggota/history`
- Unreturned: `/anggota/unreturned`
- Report: `/anggota/report`

---

## 🚀 QUICK START

### First Time Setup:
```bash
# 1. Install dependencies
composer install
npm install

# 2. Setup environment
cp .env.example .env
php artisan key:generate

# 3. Setup database
php artisan migrate:fresh --seed

# 4. Link storage (untuk upload image)
php artisan storage:link

# 5. Run server
php artisan serve
```

### Access System:
1. Buka browser: `http://127.0.0.1:8000`
2. Klik role yang diinginkan (Admin/Petugas/Anggota)
3. Login dengan kredensial default
4. Mulai gunakan sistem!

---

## 📞 SUPPORT

Jika ada masalah atau pertanyaan:
1. Cek file `TROUBLESHOOTING_Login.md`
2. Cek file `CHECKLIST_TESTING.md`
3. Cek log: `storage/logs/laravel.log`

---

**🎉 SELAMAT MENGGUNAKAN PERPUSKIGO! 🎉**

Sistem perpustakaan modern dengan fitur lengkap untuk Admin, Petugas, dan Anggota.

*Made with ❤️ using Laravel 11*
