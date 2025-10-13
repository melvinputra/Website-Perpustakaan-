# 🚀 QUICK START GUIDE - Testing BookHive

## ✅ Prerequisites
- ✅ Server sudah berjalan di http://127.0.0.1:8000
- ✅ Database sudah di-migrate dan di-seed
- ✅ Storage link sudah dibuat

---

## 🧪 TESTING STEP-BY-STEP

### 1. 🔐 TESTING AUTHENTICATION (Semua Role)

#### A. Test Admin Login
```
URL: http://127.0.0.1:8000/admin/login

Credentials (dari seeder):
Email: admin@bookhive.com
Password: password

Expected:
✅ Redirect ke /admin/dashboard
✅ Lihat statistik: Total Buku, Total User, Total Peminjaman, Pending
✅ Navbar: "BookHive - Admin Panel"
✅ Sidebar: Kelola Buku, Kelola User, Laporan
```

#### B. Test Petugas Login
```
URL: http://127.0.0.1:8000/petugas/login

Credentials (dari seeder):
Email: petugas@bookhive.com
Password: password

Expected:
✅ Redirect ke /petugas/dashboard
✅ Badge notifikasi di navbar (angka pending borrowings)
✅ Card statistik: Pending, Active, Total Anggota
✅ Sidebar: Kelola Peminjaman, Pengumuman, Anggota, Laporan
```

#### C. Test Anggota Login
```
URL: http://127.0.0.1:8000/anggota/login

Credentials (dari seeder):
Email: anggota@bookhive.com
Password: password

Expected:
✅ Redirect ke /anggota/dashboard
✅ Lihat 3 pengumuman terbaru (jika ada)
✅ Card statistik: Buku Dipinjam, Request Pending
✅ Navbar: Katalog, Riwayat, Laporan
```

#### D. Test Register Anggota Baru
```
URL: http://127.0.0.1:8000/anggota/register

Data test:
Nama: Test User
Email: testuser@gmail.com
Password: password123
Confirm: password123
Phone: 081234567890
Address: Jl. Test No. 123

Expected:
✅ Auto-login setelah register
✅ Redirect ke /anggota/dashboard
✅ membership_date = today
```

---

### 2. 📚 TESTING ADMIN FEATURES

#### A. Test CRUD Buku

**CREATE:**
```
1. Login sebagai admin
2. Sidebar → "Kelola Buku"
3. Klik "Tambah Buku"
4. Isi form:
   - Judul: "Laravel untuk Pemula"
   - Penulis: "John Doe"
   - ISBN: "978-0-123456-78-9"
   - Penerbit: "Tech Publisher"
   - Tahun: 2024
   - Stok: 5
   - Kategori: "Teknologi"
   - Deskripsi: "Belajar Laravel dari dasar"
   - Cover: (upload gambar atau skip)
5. Klik "Simpan"

Expected:
✅ Redirect ke /admin/books
✅ Success message hijau di atas
✅ Buku baru muncul di tabel
✅ ID Buku terlihat (badge biru)
✅ Available = Stock = 5
```

**READ:**
```
1. Tetap di halaman "Kelola Buku"
2. Scroll tabel

Expected:
✅ Lihat semua buku dengan kolom:
   - No, ID Buku, Cover, Judul, Penulis, ISBN, Tahun, Kategori, Stok, Tersedia
✅ ID Buku ditampilkan dalam badge biru
✅ Cover image atau placeholder icon
✅ Pagination di bawah (jika >10 buku)
```

**UPDATE:**
```
1. Klik icon "Edit" (kuning) pada buku
2. Update data:
   - Ubah Stok dari 5 → 10
   - Ubah Kategori dari "Teknologi" → "Programming"
3. Klik "Perbarui"

Expected:
✅ Redirect kembali ke /admin/books
✅ Success message "Buku berhasil diperbarui"
✅ Lihat perubahan di tabel (Stok: 10, Kategori: Programming)
✅ Available juga update menjadi 10
```

**DELETE:**
```
1. Klik icon "Delete" (merah) pada buku
2. Confirmation dialog muncul
3. Klik OK/Confirm

Expected:
✅ Buku hilang dari tabel
✅ Success message "Buku berhasil dihapus"
✅ Cover image dihapus dari storage (jika ada)
```

#### B. Test CRUD User

**CREATE PETUGAS:**
```
1. Sidebar → "Kelola User"
2. Klik "Tambah User"
3. Isi form:
   - Nama: "Petugas Baru"
   - Email: "petugas2@bookhive.com"
   - Password: "password123"
   - Confirm: "password123"
   - Role: Petugas
   - Phone: 0812345678
   - Address: (kosongkan)
4. Submit

Expected:
✅ User baru muncul di tabel
✅ Badge "Petugas" berwarna biru (primary)
✅ Bisa login di /petugas/login
```

**CREATE ANGGOTA:**
```
1. Klik "Tambah User" lagi
2. Isi form dengan role: Anggota
3. Submit

Expected:
✅ User baru muncul
✅ Badge "Anggota" berwarna hijau (success)
✅ membership_date = today
✅ Bisa login di /anggota/login
```

**UPDATE USER:**
```
1. Klik icon "Edit" pada user
2. Ubah nama atau email
3. Password boleh dikosongkan (tidak update password)
4. Submit

Expected:
✅ Data terupdate
✅ Password tetap (jika tidak diisi)
```

**DELETE USER:**
```
1. Klik icon "Delete" pada user
2. Confirm

Expected:
✅ User dihapus dari tabel
✅ Borrowings user tersebut tetap ada (cascade: set null)
```

#### C. Test Laporan Admin
```
1. Sidebar → "Laporan"
2. Pilih month/year
3. Klik Filter

Expected:
✅ Tabel menampilkan borrowings dalam periode
✅ Info: Nama Anggota, Judul Buku, Tanggal, Status
✅ Status badge: Pending (kuning), Approved (biru), Returned (hijau), Rejected (merah)
```

---

### 3. 👔 TESTING PETUGAS FEATURES

#### A. Test Notifikasi Real-time

**Setup:**
```
1. Buka 2 browser/incognito windows
2. Window 1: Login sebagai Anggota
3. Window 2: Login sebagai Petugas
```

**Test Flow:**
```
Window 1 (Anggota):
1. Katalog → Pilih buku → Detail
2. Klik "Ajukan Peminjaman"
3. Centang S&K
4. Pilih jatuh tempo (misal: 7 hari dari sekarang)
5. Submit

Window 2 (Petugas):
1. Refresh page /petugas/dashboard
2. Lihat badge notifikasi di navbar

Expected:
✅ Badge angka bertambah +1
✅ Request muncul di tabel "Recent Borrowings"
✅ Status: Pending (badge kuning)
```

#### B. Test Approve Borrowing

```
1. Sidebar → "Kelola Peminjaman"
2. Cari borrowing dengan status "Pending"
3. Lihat info:
   - ID Anggota (badge abu)
   - Nama Anggota
   - ID Buku (badge biru)
   - Judul Buku
   - Ketersediaan Stok
4. Klik tombol "Approve" (icon check, hijau)

Expected:
✅ Success message: "Peminjaman berhasil disetujui. Buku ID: X - [Judul]"
✅ Status berubah: Pending → Approved
✅ Badge berubah: Kuning → Biru
✅ Stok buku berkurang -1
✅ processed_by = ID petugas yang approve
✅ borrow_date = today
✅ Badge notifikasi berkurang -1

Verify di Database:
✅ borrowings.status = 'approved'
✅ borrowings.processed_by = [petugas_id]
✅ books.available = [stock - 1]
```

#### C. Test Reject Borrowing

```
1. Cari borrowing dengan status "Pending" lagi
2. Klik tombol "Reject" (icon times, merah)
3. Modal muncul
4. Input alasan: "Buku sedang dalam perbaikan"
5. Submit

Expected:
✅ Success message: "Peminjaman ditolak dengan alasan: ..."
✅ Status: Rejected
✅ Badge: Merah (danger)
✅ Stok TIDAK berkurang
✅ processed_by = ID petugas
✅ notes & rejection_reason tersimpan

Verify Anggota Side:
1. Login sebagai anggota
2. Riwayat → Lihat borrowing yang ditolak
3. Klik icon info untuk lihat catatan
Expected: Melihat alasan penolakan
```

#### D. Test Return Borrowing

```
Setup: Pastikan ada borrowing dengan status "Approved"

1. Di "Kelola Peminjaman"
2. Filter/cari borrowing status "Approved"
3. Klik tombol "Kembalikan" (icon rotate-left, warning)

Expected:
✅ Success message: "Buku berhasil dikembalikan"
✅ Status: Returned
✅ Badge: Hijau (success)
✅ return_date = today
✅ Stok buku bertambah +1

Verify:
✅ books.available = [stock sebelumnya + 1]
✅ borrowings.status = 'returned'
✅ borrowings.return_date = today
```

#### E. Test Auto-Reject saat Stok Habis

```
Setup:
1. Login sebagai admin
2. Edit buku X, set stok = 1, available = 1

Test:
1. Login sebagai anggota1, request buku X
2. Login sebagai petugas, approve request tersebut
   (Stok sekarang: 0)
3. Login sebagai anggota2, request buku X yang sama
4. Login sebagai petugas, coba approve request anggota2

Expected:
✅ ERROR message: "Peminjaman ditolak karena buku tidak tersedia (stok: 0)"
✅ Status auto-berubah: Rejected
✅ rejection_reason: "Buku tidak tersedia. Stok buku sedang habis..."
✅ Stok tetap 0 (tidak minus)
```

#### F. Test CRUD Pengumuman

**CREATE:**
```
1. Sidebar → "Kelola Pengumuman"
2. Klik "Tambah Pengumuman"
3. Isi:
   - Judul: "Perpustakaan Tutup Tanggal 17 Oktober"
   - Konten: "Sehubungan dengan hari libur nasional..."
   - Centang "Aktif"
4. Submit

Expected:
✅ Pengumuman muncul di tabel
✅ created_by = ID petugas yang buat
✅ is_active = true

Verify Anggota Side:
1. Login sebagai anggota
2. Dashboard
Expected: Pengumuman muncul di bagian atas
```

**EDIT:**
```
1. Klik icon "Edit"
2. Ubah judul atau uncheck "Aktif"
3. Submit

Expected:
✅ Data terupdate
✅ Jika uncheck Aktif: tidak muncul di dashboard anggota
```

**DELETE:**
```
1. Klik icon "Delete"
2. Confirm

Expected:
✅ Pengumuman terhapus
✅ Hilang dari dashboard anggota
```

#### G. Test Lihat Anggota & Detail

```
1. Sidebar → "Daftar Anggota"

Expected:
✅ Tabel menampilkan semua user dengan role = anggota
✅ Info: Nama, Email, Phone, Alamat, Tgl Bergabung
✅ Pagination jika >15

2. Klik nama salah satu anggota

Expected:
✅ Card Info Anggota (ID, Nama, Email, Phone, Address, Membership Date)
✅ Tabel Riwayat Peminjaman anggota tersebut
✅ Status badge berbeda untuk setiap borrowing
```

#### H. Test Laporan Petugas

**Laporan Buku Belum Dikembalikan:**
```
1. Sidebar → Laporan → "Buku Belum Dikembalikan"

Expected:
✅ Card statistik:
   - Total Belum Kembali
   - Terlambat (merah)
   - Belum Terlambat (kuning)
   - Total Anggota
✅ Tabel dengan kolom:
   - ID Anggota, Nama, ID Buku, Judul, Tgl Pinjam, Jatuh Tempo, Keterlambatan, Status
✅ Row merah untuk buku terlambat
✅ Badge "X hari" untuk keterlambatan
✅ Filter: Pencarian, Status, Sorting
✅ Export buttons (Excel & PDF)

Test Filter:
1. Input search: nama anggota
2. Expected: Filter sesuai search
3. Pilih status: "Terlambat"
4. Expected: Hanya tampil yang terlambat
```

**Laporan Buku Sedang Dipinjam:**
```
1. Sidebar → Laporan → "Buku Sedang Dipinjam"

Expected:
✅ Card statistik:
   - Total Dipinjam
   - Judul Unik
   - Total Peminjam
   - Kategori Aktif
✅ Tabel dengan kolom:
   - ID Buku, Judul, Kategori, ID Anggota, Nama, Tgl Pinjam, Jatuh Tempo, Status
✅ Badge status:
   - Terlambat (merah)
   - Segera ≤3 hari (kuning)
   - Normal (hijau)
✅ Warning text untuk buku hampir jatuh tempo
✅ Filter: Pencarian, Kategori, Sorting
✅ Export buttons

Test Filter:
1. Pilih kategori: "Teknologi"
2. Expected: Hanya buku kategori Teknologi
3. Sort by: "Judul Buku"
4. Expected: Urut A-Z
```

---

### 4. 👤 TESTING ANGGOTA FEATURES

#### A. Test Browse Katalog

```
1. Navbar → "Katalog Buku"

Expected:
✅ Grid layout dengan cards (12 per halaman)
✅ Setiap card menampilkan:
   - Badge ID Buku (abu, di atas)
   - Cover image atau icon placeholder
   - Judul buku
   - Penulis
   - Badge kategori (biru)
   - Badge ketersediaan:
     * Hijau: "Tersedia: X"
     * Merah: "Tidak Tersedia"
   - Tombol "Lihat Detail"
✅ Pagination di bawah

Test Search:
1. Ketik di search box: "Laravel"
2. Klik Search
Expected: Hanya buku dengan "Laravel" di judul/penulis/ISBN

Test Filter:
1. Pilih kategori: "Fiksi"
2. Klik Filter
Expected: Hanya buku kategori Fiksi
```

#### B. Test Request Peminjaman (Happy Path)

```
1. Klik "Lihat Detail" pada buku yang available > 0
2. Di halaman detail, lihat:
   - Badge ID Buku prominent di atas judul
   - Cover besar
   - Info: Penulis, Penerbit, Tahun, ISBN, Kategori, Stok, Tersedia
   - Deskripsi
   - Tombol "Ajukan Peminjaman" (aktif, hijau)

3. Klik "Ajukan Peminjaman"
4. Modal muncul dengan:
   - Judul: "Ajukan Peminjaman Buku"
   - Box S&K (background hijau) dengan 5 poin:
     1. Buku dipinjam maks 14 hari
     2. Denda Rp 2.000/hari
     3. Wajib jaga kondisi
     4. Tidak boleh pinjamkan ke orang lain
     5. Kehilangan/kerusakan wajib diganti
   - Checkbox: "Saya telah membaca dan menyetujui..." (REQUIRED)
   - Input: Tanggal Jatuh Tempo (REQUIRED, min: besok)
   - Button: "Ajukan Peminjaman"

5. TANPA centang checkbox, klik Submit

Expected:
✅ Validation error: "Anda harus menyetujui syarat dan ketentuan"
✅ Form tidak submit

6. Centang checkbox, pilih tanggal (misal: +7 hari), klik Submit

Expected:
✅ Success message hijau: "Permintaan peminjaman berhasil dikirim..."
✅ Modal close
✅ Redirect ke halaman detail/catalog

Verify Database:
✅ borrowings table: 1 record baru
✅ status = 'pending'
✅ terms_accepted = true
✅ notified_at = now() (untuk notifikasi petugas)
✅ user_id = anggota yang request
✅ book_id = buku yang dipilih
✅ due_date = tanggal yang dipilih
```

#### C. Test Request dengan Validasi

**Duplikasi:**
```
1. Request buku X (pending)
2. Coba request buku X lagi

Expected:
✅ Error message: "Anda sudah memiliki permintaan peminjaman untuk buku ini"
✅ Form tidak submit
```

**Stok Habis:**
```
1. Klik detail buku dengan available = 0

Expected:
✅ Tombol "Ajukan Peminjaman" disabled (abu-abu)
✅ Text: "Buku Tidak Tersedia"
✅ Tidak bisa klik
```

#### D. Test Riwayat Peminjaman

```
1. Navbar → "Riwayat"

Expected:
✅ Tabel dengan kolom:
   - No, ID Buku, Buku (Judul + Penulis), Tgl Pinjam, Jatuh Tempo, Tgl Kembali, Status, Catatan
✅ ID Buku dalam badge biru
✅ Status dengan badge warna:
   - Pending: Kuning
   - Dipinjam (Approved): Biru
   - Dikembalikan (Returned): Hijau
   - Ditolak (Rejected): Merah
✅ Kolom "Catatan":
   - Jika ada notes: icon info (bisa hover/klik)
   - Jika tidak: "-"
✅ Pagination 15 per halaman

Test Lihat Catatan:
1. Cari borrowing yang ditolak (badge merah)
2. Klik icon info di kolom Catatan

Expected:
✅ Tooltip/alert menampilkan alasan penolakan dari petugas
```

#### E. Test Laporan Pribadi

```
1. Navbar → "Laporan"

Expected:
✅ Form filter: Month & Year
✅ Card statistik (atas):
   - Total Dipinjam (periode selected)
   - Dikembalikan
   - Belum Kembali
✅ Tabel detail borrowings dalam periode
✅ ID Buku visible

Test Filter:
1. Pilih bulan: Oktober 2025
2. Klik Filter

Expected:
✅ Tabel update: hanya borrowing bulan Oktober
✅ Statistik update sesuai periode
```

#### F. Test Buku Belum Dikembalikan

```
1. Navbar → "Laporan" → ada submenu?
   ATAU buat link di navbar/sidebar

URL: http://127.0.0.1:8000/anggota/belum-kembali

Expected:
✅ Tabel menampilkan borrowing dengan status = 'approved'
✅ Kolom: No, ID Buku, Buku, Tgl Pinjam, Jatuh Tempo, Status
✅ Row merah untuk buku terlambat
✅ Badge status:
   - Terlambat (merah): Jika now() > due_date
   - Segera (kuning): Jika ≤3 hari lagi
   - Normal (hijau): Jika >3 hari lagi
✅ Info keterlambatan: "Terlambat X hari"
✅ Alert warning: Info denda Rp 2.000/hari
✅ Jika kosong:
   - Icon check besar
   - Text: "Tidak Ada Buku yang Belum Dikembalikan"
   - Button: "Pinjam Buku Lagi"
```

---

### 5. 🔗 TESTING INTEGRATION (End-to-End)

#### Scenario 1: Complete Borrowing Flow

```
Step 1: Anggota Request
- Login: anggota@bookhive.com
- Catalog → Detail "Laravel 11 Guide"
- Ajukan Peminjaman (centang S&K, due: +7 hari)
- Submit
✅ Success message

Step 2: Petugas Get Notification
- Login: petugas@bookhive.com
- Dashboard: Badge +1
- Kelola Peminjaman
✅ Request baru terlihat dengan status Pending

Step 3: Petugas Approve
- Klik "Approve"
✅ Status → Approved, Stok -1

Step 4: Anggota Check Status
- Login kembali: anggota@bookhive.com
- Riwayat
✅ Status berubah: Dipinjam (badge biru)

Step 5: Physical Return (simulasi)
- Anggota bawa buku ke perpustakaan

Step 6: Petugas Process Return
- Login: petugas@bookhive.com
- Kelola Peminjaman
- Cari borrowing "Approved", klik "Kembalikan"
✅ Status → Returned, Stok +1

Step 7: Anggota Check History
- Login: anggota@bookhive.com
- Riwayat
✅ Status: Dikembalikan (badge hijau)
✅ Tanggal Kembali: Today
```

#### Scenario 2: Rejection Flow

```
Step 1: Anggota Request
- Login: anggota2@bookhive.com
- Request buku "Python Advanced"

Step 2: Petugas Reject
- Login: petugas@bookhive.com
- Kelola Peminjaman → Klik "Reject"
- Alasan: "Buku sedang dalam perbaikan cover yang rusak"
- Submit

Step 3: Anggota Check Reason
- Login: anggota2@bookhive.com
- Riwayat → Status Ditolak
- Klik icon info
✅ Lihat alasan: "Buku sedang dalam perbaikan cover yang rusak"
```

#### Scenario 3: Admin Update → Reflected in Anggota

```
Step 1: Admin Add New Book
- Login: admin@bookhive.com
- Kelola Buku → Tambah Buku
- Data: "React Mastery", Penulis: "Jane Doe", Stok: 3
- Submit

Step 2: Anggota See New Book
- Login: anggota@bookhive.com
- Katalog
✅ Buku baru "React Mastery" muncul
✅ Badge: Tersedia 3

Step 3: Anggota Request
- Request "React Mastery"

Step 4: Petugas Approve
- Approve request

Step 5: Check Stock Update
- Login: admin@bookhive.com
- Kelola Buku
✅ "React Mastery" Tersedia: 2 (dari 3)
```

#### Scenario 4: Petugas Announcement → Anggota See

```
Step 1: Petugas Create
- Login: petugas@bookhive.com
- Pengumuman → Tambah
- Judul: "Diskon Denda 50% untuk Bulan Ini"
- Konten: "Berlaku hingga akhir Oktober"
- Aktif: Centang
- Submit

Step 2: All Anggota See
- Login: anggota@bookhive.com
- Dashboard
✅ Pengumuman muncul di card bagian atas

Step 3: Petugas Deactivate
- Edit pengumuman → Uncheck "Aktif"

Step 4: Anggota Not See
- Refresh dashboard
✅ Pengumuman hilang
```

---

## ✅ CHECKLIST AKHIR

### Database Check
- [ ] Run: `php artisan migrate:fresh --seed`
- [ ] Verify: users, books, borrowings, announcements tables exist
- [ ] Check: sample data (1 admin, 1 petugas, 1 anggota, 10+ books)

### Server Check
- [ ] Server running: http://127.0.0.1:8000
- [ ] Storage link: `php artisan storage:link`
- [ ] No errors in terminal

### Routes Check
- [ ] Total 49 routes (dari php artisan route:list)
- [ ] All protected with middleware
- [ ] Landing page accessible

### Authentication Check
- [ ] 3 login pages work (admin, petugas, anggota)
- [ ] Register anggota works
- [ ] Logout works
- [ ] Role-based redirect works

### CRUD Check
- [ ] Admin: Books CRUD (Create, Read, Update, Delete)
- [ ] Admin: Users CRUD
- [ ] Petugas: Announcements CRUD
- [ ] Petugas: Borrowings Management (Approve, Reject, Return)
- [ ] Anggota: Request Borrowing

### Integration Check
- [ ] Anggota request → Petugas notified
- [ ] Petugas approve → Stock decreases
- [ ] Petugas return → Stock increases
- [ ] Admin add book → Anggota see in catalog
- [ ] Petugas create announcement → Anggota see in dashboard

### UI/UX Check
- [ ] All pages responsive
- [ ] Flash messages work
- [ ] Pagination works
- [ ] Status badges correct colors
- [ ] Icons visible (FontAwesome)
- [ ] ID tracking in all views

---

## 🎉 JIKA SEMUA TEST PASS

**Status: ✅ PRODUCTION READY**

System BookHive sudah 100% berfungsi dengan:
- 3 role fully functional
- All CRUD operations working
- Real-time notifications
- Complete workflow (request → approve/reject → return)
- Reports with filters
- Audit trail
- Terms & Conditions
- ID tracking everywhere

**Next Steps:**
1. Deploy ke production server
2. Setup backup database
3. Configure email notifications (optional)
4. Setup export Excel/PDF (library: maatwebsite/excel, barryvdh/laravel-dompdf)
5. Add more books via admin panel
6. Add more users
7. Go LIVE! 🚀

---

*Testing Guide Created: 7 Oktober 2025*
*System: BookHive v1.0*
