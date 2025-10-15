# ✅ CHECKLIST TESTING - PERPUSKIGO

**Panduan untuk Testing Manual Semua Fitur**

---

## 🔐 1. TESTING AUTHENTICATION

### A. Admin Login
- [ ] Buka `/admin/login`
- [ ] Login dengan kredensial admin (cek `KREDENSIAL_LOGIN.md`)
- [ ] ✅ Berhasil redirect ke `/admin/dashboard`
- [ ] ✅ Lihat statistik: total buku, users, borrowings, pending

### B. Petugas Login
- [ ] Buka `/petugas/login`
- [ ] Login dengan kredensial petugas
- [ ] ✅ Berhasil redirect ke `/petugas/dashboard`
- [ ] ✅ Lihat badge notifikasi jika ada borrowing baru

### C. Anggota Login
- [ ] Buka `/anggota/login`
- [ ] Login dengan kredensial anggota
- [ ] ✅ Berhasil redirect ke `/anggota/dashboard`
- [ ] ✅ Lihat pengumuman dari petugas (jika ada)

### D. Anggota Register
- [ ] Buka `/anggota/register`
- [ ] Isi form registrasi lengkap
- [ ] ✅ Auto set role = anggota
- [ ] ✅ Auto set membership_date = sekarang
- [ ] ✅ Berhasil redirect ke `/anggota/dashboard`

---

## 📚 2. TESTING ADMIN - BOOKS CRUD

### Create Book
- [ ] Login sebagai Admin
- [ ] Buka `/admin/books`
- [ ] Klik "Tambah Buku Baru"
- [ ] Isi semua field:
  - [ ] Title (required)
  - [ ] Author (required)
  - [ ] ISBN (required, unique)
  - [ ] Publisher (required)
  - [ ] Year (required, 1900 - tahun depan)
  - [ ] Stock (required, min: 0)
  - [ ] Category (required)
  - [ ] Description (optional)
  - [ ] Cover Image (optional, max 2MB)
- [ ] ✅ Submit → "Buku berhasil ditambahkan"
- [ ] ✅ Available = Stock (auto calculated)
- [ ] ✅ Cover image ter-upload ke `storage/app/public/covers/`

### Read/List Books
- [ ] Buka `/admin/books`
- [ ] ✅ Lihat semua buku
- [ ] ✅ Pagination 10 per halaman
- [ ] ✅ Info: title, author, category, stock, available
- [ ] ✅ Action buttons: Edit, Delete

### Update Book
- [ ] Klik "Edit" pada salah satu buku
- [ ] Ubah beberapa field
- [ ] Upload cover image baru (optional)
- [ ] ✅ Submit → "Buku berhasil diperbarui"
- [ ] ✅ Cover lama terhapus jika upload baru
- [ ] ✅ Available di-recalculate jika stock berubah

### Delete Book
- [ ] Klik "Delete" pada salah satu buku
- [ ] Konfirmasi delete
- [ ] ✅ Buku terhapus
- [ ] ✅ Cover image terhapus dari storage

---

## 👥 3. TESTING ADMIN - USERS CRUD

### Create User (Petugas)
- [ ] Login sebagai Admin
- [ ] Buka `/admin/users/create`
- [ ] Isi form:
  - [ ] Name (required)
  - [ ] Email (required, unique)
  - [ ] Password (required, min: 6)
  - [ ] Password Confirmation (required, must match)
  - [ ] **Role: Petugas** ✓
  - [ ] Phone (optional)
  - [ ] Address (optional)
- [ ] ✅ Submit → "User berhasil ditambahkan"
- [ ] ✅ Password di-hash dengan bcrypt
- [ ] ✅ membership_date = NULL (karena role petugas)

### Create User (Anggota)
- [ ] Buka `/admin/users/create`
- [ ] Isi form seperti di atas
- [ ] **Role: Anggota** ✓
- [ ] ✅ Submit → "User berhasil ditambahkan"
- [ ] ✅ membership_date = sekarang (auto set)

### Read/List Users
- [ ] Buka `/admin/users`
- [ ] ✅ Lihat semua user kecuali admin
- [ ] ✅ Pagination 10 per halaman
- [ ] ✅ Badge role: Petugas (biru) / Anggota (hijau)

### Update User
- [ ] Klik "Edit" pada salah satu user
- [ ] Ubah beberapa field
- [ ] Ubah role (petugas → anggota atau sebaliknya)
- [ ] Password: kosongkan (tidak ubah) atau isi baru
- [ ] ✅ Submit → "User berhasil diperbarui"
- [ ] ✅ Password tidak berubah jika field kosong

### Delete User
- [ ] Klik "Delete" pada salah satu user
- [ ] Konfirmasi delete
- [ ] ✅ User terhapus

### Testing Koneksi Admin → Petugas/Anggota
- [ ] Admin create user dengan role **Petugas**
- [ ] Logout sebagai Admin
- [ ] Login dengan akun Petugas yang baru dibuat
- [ ] ✅ Berhasil login ke `/petugas/dashboard`
- [ ] ✅ Bisa akses semua fitur petugas

- [ ] Ulangi untuk role **Anggota**
- [ ] ✅ Berhasil login ke `/anggota/dashboard`
- [ ] ✅ Bisa akses semua fitur anggota

---

## 📖 4. TESTING ANGGOTA - CATALOG & BORROWING

### Browse Catalog
- [ ] Login sebagai Anggota
- [ ] Buka `/anggota/catalog`
- [ ] ✅ Lihat semua buku (pagination 12 per halaman)
- [ ] ✅ Search by title/author/isbn
- [ ] ✅ Filter by category
- [ ] ✅ Info stock & available terlihat

### Book Detail
- [ ] Klik "Detail" pada salah satu buku
- [ ] ✅ Lihat detail lengkap: cover, description, stock, available
- [ ] ✅ Tombol "Pinjam Buku" muncul jika stock > 0

### Request Borrowing
- [ ] Klik "Pinjam Buku"
- [ ] Input due_date (harus > hari ini)
- [ ] ✅ Centang "Terms & Conditions" (wajib!)
- [ ] Submit
- [ ] ✅ "Permintaan peminjaman berhasil dikirim"
- [ ] ✅ Status: pending
- [ ] ✅ notified_at = sekarang

### Testing Koneksi Anggota → Petugas
- [ ] Anggota request borrowing
- [ ] Logout sebagai Anggota
- [ ] Login sebagai Petugas
- [ ] Buka `/petugas/dashboard`
- [ ] ✅ Badge notifikasi bertambah
- [ ] ✅ Borrowing baru muncul di list

---

## 👮 5. TESTING PETUGAS - BORROWING MANAGEMENT

### Approve Borrowing
- [ ] Login sebagai Petugas
- [ ] Buka `/petugas/borrowings`
- [ ] Filter: Pending
- [ ] Lihat detail borrowing dari anggota
- [ ] Klik "Approve"
- [ ] ✅ Status berubah ke "Approved"
- [ ] ✅ book.available berkurang 1
- [ ] ✅ processed_by = ID petugas
- [ ] ✅ notified_at di-clear (badge hilang)

### Reject Borrowing
- [ ] Request borrowing baru dari anggota
- [ ] Login sebagai Petugas
- [ ] Buka `/petugas/borrowings`
- [ ] Klik "Reject"
- [ ] ✅ Status berubah ke "Rejected"
- [ ] ✅ book.available tidak berubah
- [ ] ✅ processed_by = ID petugas

### Return Book
- [ ] Buka `/petugas/borrowings`
- [ ] Filter: Approved (sedang dipinjam)
- [ ] Klik "Tandai Sudah Dikembalikan"
- [ ] ✅ Status berubah ke "Returned"
- [ ] ✅ return_date = sekarang
- [ ] ✅ book.available bertambah 1

### Testing Koneksi Petugas → Anggota
- [ ] Petugas approve/reject borrowing
- [ ] Logout sebagai Petugas
- [ ] Login sebagai Anggota (yang request)
- [ ] Buka `/anggota/history`
- [ ] ✅ Status borrowing terupdate (Approved/Rejected)
- [ ] ✅ Info petugas yang memproses terlihat

---

## 📢 6. TESTING PETUGAS - ANNOUNCEMENTS

### Create Announcement
- [ ] Login sebagai Petugas
- [ ] Buka `/petugas/announcements/create`
- [ ] Isi form:
  - [ ] Title (required)
  - [ ] Content (required, support HTML)
  - [ ] ✓ is_active (centang untuk publish)
- [ ] Submit
- [ ] ✅ "Pengumuman berhasil dibuat"

### Update Announcement
- [ ] Klik "Edit" pada pengumuman
- [ ] Ubah title/content
- [ ] Toggle is_active
- [ ] Submit
- [ ] ✅ "Pengumuman berhasil diperbarui"

### Delete Announcement
- [ ] Klik "Delete"
- [ ] Konfirmasi
- [ ] ✅ Pengumuman terhapus

### Testing Koneksi Petugas → Anggota
- [ ] Petugas create announcement (is_active = true)
- [ ] Logout sebagai Petugas
- [ ] Login sebagai Anggota
- [ ] Buka `/anggota/dashboard`
- [ ] ✅ Pengumuman muncul (max 3 terbaru)

---

## 🔄 7. TESTING EXTENSION REQUEST (PERPANJANGAN)

### Anggota Request Extension
- [ ] Login sebagai Anggota
- [ ] Pastikan ada borrowing dengan status **Approved**
- [ ] Buka `/anggota/unreturned`
- [ ] Klik "Request Perpanjangan"
- [ ] Pilih durasi: 3/5/7 hari
- [ ] Isi alasan perpanjangan
- [ ] Submit
- [ ] ✅ "Permintaan perpanjangan berhasil dikirim"
- [ ] ✅ Status extension: pending

### Validasi Extension
- [ ] Coba request perpanjangan 3x untuk 1 borrowing
- [ ] ✅ Error: "Maksimal 2x perpanjangan"
- [ ] Coba request perpanjangan untuk borrowing yang sudah ada pending
- [ ] ✅ Error: "Sudah ada permintaan pending"

### Petugas/Admin Approve Extension
- [ ] Login sebagai Petugas atau Admin
- [ ] Buka `/petugas/extensions` atau `/admin/extensions`
- [ ] Filter: Pending
- [ ] Lihat detail request
- [ ] Klik "Approve"
- [ ] ✅ Status: Approved
- [ ] ✅ borrowing.due_date bertambah sesuai requested_days
- [ ] ✅ processed_by = ID petugas/admin
- [ ] ✅ processed_at = sekarang

### Petugas/Admin Reject Extension
- [ ] Request extension baru
- [ ] Login sebagai Petugas/Admin
- [ ] Klik "Reject"
- [ ] Input alasan penolakan (required)
- [ ] Submit
- [ ] ✅ Status: Rejected
- [ ] ✅ rejection_reason tersimpan

### Testing Koneksi Extension
- [ ] Anggota request extension
- [ ] Petugas approve
- [ ] Logout, login kembali sebagai Anggota
- [ ] Buka `/anggota/unreturned`
- [ ] ✅ due_date sudah bertambah
- [ ] ✅ Hitung hari tersisa terupdate

---

## 📊 8. TESTING REPORTS

### Admin Reports
- [ ] Login sebagai Admin
- [ ] Buka `/admin/reports`
- [ ] Filter: pilih bulan/tahun
- [ ] ✅ Lihat laporan peminjaman per bulan
- [ ] ✅ Lihat top 10 buku paling banyak dipinjam

### Petugas Reports
- [ ] Login sebagai Petugas
- [ ] Buka `/petugas/reports`
- [ ] ✅ Lihat buku belum dikembalikan
- [ ] ✅ Lihat buku sedang dipinjam
- [ ] ✅ Lihat buku overdue (terlambat)

- [ ] Buka `/petugas/laporan-buku-dipinjam`
- [ ] Search by book title
- [ ] Filter by category
- [ ] Sort by: borrow_date / book_title / member_name
- [ ] ✅ Hasil search/filter/sort benar

- [ ] Buka `/petugas/laporan-belum-kembali`
- [ ] Search by member name
- [ ] Filter: terlambat / belum_terlambat
- [ ] Sort by: borrow_date / return_date / member_name
- [ ] ✅ Hasil search/filter/sort benar

### Anggota Reports
- [ ] Login sebagai Anggota
- [ ] Buka `/anggota/report`
- [ ] Filter: pilih bulan/tahun
- [ ] ✅ Lihat laporan peminjaman pribadi
- [ ] ✅ Statistik: total dipinjam, dikembalikan, belum kembali

---

## 👥 9. TESTING MEMBERS MANAGEMENT (PETUGAS)

### View Members
- [ ] Login sebagai Petugas
- [ ] Buka `/petugas/members`
- [ ] ✅ Lihat daftar semua anggota (pagination 15)
- [ ] ✅ Info: nama, email, phone, membership_date

### Member Detail
- [ ] Klik "Detail" pada salah satu anggota
- [ ] ✅ Lihat info lengkap anggota
- [ ] ✅ Lihat riwayat peminjaman anggota tersebut
- [ ] ✅ Pagination 10 per halaman

---

## 🔒 10. TESTING MIDDLEWARE & AUTHORIZATION

### Role Protection
- [ ] Logout
- [ ] Coba akses `/admin/dashboard` tanpa login
- [ ] ✅ Redirect ke `/admin/login`

- [ ] Login sebagai **Anggota**
- [ ] Coba akses `/admin/dashboard`
- [ ] ✅ Redirect ke `/anggota/dashboard` + error message
- [ ] ✅ "Anda tidak memiliki akses ke halaman tersebut"

- [ ] Coba akses `/petugas/borrowings`
- [ ] ✅ Redirect ke `/anggota/dashboard` + error message

### Cross-Role Access
- [ ] Login sebagai **Petugas**
- [ ] Coba akses `/admin/books`
- [ ] ✅ Redirect ke `/petugas/dashboard`
- [ ] Coba akses `/anggota/catalog`
- [ ] ✅ Redirect ke `/petugas/dashboard`

---

## 🎨 11. TESTING UI & UX

### Dashboard
- [ ] ✅ Semua statistik muncul dengan benar
- [ ] ✅ Card/widget responsive
- [ ] ✅ Icon Font Awesome muncul

### Sidebar Navigation
- [ ] ✅ Sidebar bisa collapse/expand
- [ ] ✅ Active menu highlight benar
- [ ] ✅ Semua link navigasi berfungsi

### Forms
- [ ] ✅ Validation error muncul (required, email, dll)
- [ ] ✅ Success message muncul setelah submit
- [ ] ✅ Form input type benar (text, email, password, number, date, file)

### Tables
- [ ] ✅ Pagination berfungsi
- [ ] ✅ Sort by column (jika ada)
- [ ] ✅ Search/filter berfungsi
- [ ] ✅ Action buttons (edit, delete) berfungsi

### Upload Image
- [ ] ✅ Preview image sebelum upload
- [ ] ✅ Validasi max size (2MB)
- [ ] ✅ Validasi file type (image only)
- [ ] ✅ Image tersimpan di `storage/app/public/covers/`
- [ ] ✅ Image muncul di frontend dengan `asset('storage/covers/...')`

---

## 🔗 12. TESTING KONEKSI DATABASE

### Check Relationships
- [ ] ✅ User hasMany Borrowings
- [ ] ✅ Book hasMany Borrowings
- [ ] ✅ Borrowing belongsTo User
- [ ] ✅ Borrowing belongsTo Book
- [ ] ✅ Borrowing belongsTo User (processedBy)
- [ ] ✅ ExtensionRequest belongsTo Borrowing
- [ ] ✅ ExtensionRequest belongsTo User
- [ ] ✅ ExtensionRequest belongsTo User (processedBy)

### Check Cascading
- [ ] Delete Book yang punya Borrowing
- [ ] ✅ Borrowing tetap ada (tidak cascade)
- [ ] Delete User yang punya Borrowing
- [ ] ✅ Borrowing tetap ada (processed_by bisa null)

---

## 📝 13. TESTING EDGE CASES

### Stock Management
- [ ] Buku stock = 1, available = 1
- [ ] Anggota request borrowing
- [ ] Petugas approve
- [ ] ✅ available = 0
- [ ] Anggota lain coba request borrowing yang sama
- [ ] ✅ Error: "Buku tidak tersedia"

### Duplicate Borrowing
- [ ] Anggota request borrowing untuk Buku A
- [ ] Sebelum diproses, request lagi untuk Buku A
- [ ] ✅ Error: "Anda sudah memiliki permintaan peminjaman"

### Extension Limits
- [ ] Borrowing di-approve
- [ ] Request extension 1x → approve
- [ ] Request extension 2x → approve
- [ ] Request extension 3x
- [ ] ✅ Error: "Maksimal 2x perpanjangan"

### Date Validation
- [ ] Request borrowing dengan due_date = kemarin
- [ ] ✅ Error: "due_date harus setelah hari ini"

### Terms & Conditions
- [ ] Request borrowing tanpa centang T&C
- [ ] ✅ Error: "Anda harus menyetujui syarat dan ketentuan"

---

## ✅ SUMMARY CHECKLIST

### Must Pass All:
- [ ] Authentication (Admin, Petugas, Anggota) ✓
- [ ] Admin CRUD Books ✓
- [ ] Admin CRUD Users ✓
- [ ] Anggota browse catalog & request borrowing ✓
- [ ] Petugas approve/reject/return borrowing ✓
- [ ] Petugas CRUD announcements ✓
- [ ] Anggota request extension ✓
- [ ] Petugas/Admin approve/reject extension ✓
- [ ] Reports (Admin, Petugas, Anggota) ✓
- [ ] Middleware protection ✓
- [ ] Stock management otomatis ✓
- [ ] Koneksi antar role berfungsi ✓

### Critical Workflows:
- [ ] **Workflow 1:** Admin create book → Anggota lihat di catalog ✓
- [ ] **Workflow 2:** Admin create user → User bisa login ✓
- [ ] **Workflow 3:** Anggota request → Petugas approve → Stock berkurang ✓
- [ ] **Workflow 4:** Petugas return → Stock bertambah ✓
- [ ] **Workflow 5:** Anggota request extension → Petugas approve → due_date bertambah ✓
- [ ] **Workflow 6:** Petugas create announcement → Anggota lihat di dashboard ✓

---

**🎉 JIKA SEMUA CHECKLIST PASS → SYSTEM PRODUCTION-READY! 🎉**

---

## 🐛 TROUBLESHOOTING

### Jika ada error:
1. Cek `.env` (DB_CONNECTION, DB_DATABASE, dll)
2. Run `php artisan migrate:fresh --seed` (reset database)
3. Run `php artisan storage:link` (untuk upload image)
4. Run `php artisan config:clear` dan `php artisan cache:clear`
5. Cek file `storage/logs/laravel.log`

### Jika image tidak muncul:
1. Cek symbolic link: `ls -la public/storage`
2. Run `php artisan storage:link` jika belum
3. Cek permission folder `storage/app/public/covers/`

### Jika middleware error:
1. Cek `app/Http/Kernel.php` → `$middlewareAliases`
2. Pastikan `'role' => \App\Http\Middleware\RoleMiddleware::class` terdaftar
3. Run `php artisan config:clear`
