# FITUR PERPANJANGAN WAKTU PEMINJAMAN

## 📋 Deskripsi
Fitur ini memungkinkan anggota untuk mengajukan perpanjangan waktu peminjaman buku, dan admin/petugas dapat memproses (menyetujui/menolak) permintaan tersebut.

---

## 🗂️ Struktur Database

### Tabel: `extension_requests`

| Kolom | Tipe | Deskripsi |
|-------|------|-----------|
| id | BIGINT | Primary key |
| borrowing_id | BIGINT | FK ke tabel borrowings |
| user_id | BIGINT | FK ke tabel users (anggota yang mengajukan) |
| requested_days | INT | Jumlah hari perpanjangan (3, 5, atau 7) |
| reason | TEXT | Alasan perpanjangan |
| status | ENUM | Status: pending, approved, rejected |
| processed_by | BIGINT | FK ke tabel users (admin/petugas yang memproses) |
| processed_at | TIMESTAMP | Waktu pemrosesan |
| rejection_reason | TEXT | Alasan penolakan (jika ditolak) |
| created_at | TIMESTAMP | Waktu permintaan dibuat |
| updated_at | TIMESTAMP | Waktu terakhir diupdate |

---

## 🔗 Routes

### Anggota
```php
POST /anggota/borrowings/{id}/request-extension
→ AnggotaController@requestExtension
→ Route: anggota.borrowings.request-extension
```

### Admin
```php
GET  /admin/extensions
→ AdminController@extensions
→ Route: admin.extensions

POST /admin/extensions/{id}/approve
→ AdminController@approveExtension
→ Route: admin.extensions.approve

POST /admin/extensions/{id}/reject
→ AdminController@rejectExtension
→ Route: admin.extensions.reject
```

### Petugas
```php
GET  /petugas/extensions
→ PetugasController@extensions
→ Route: petugas.extensions

POST /petugas/extensions/{id}/approve
→ PetugasController@approveExtension
→ Route: petugas.extensions.approve

POST /petugas/extensions/{id}/reject
→ PetugasController@rejectExtension
→ Route: petugas.extensions.reject
```

---

## 🎯 Alur Fitur

### 1️⃣ Anggota Mengajukan Perpanjangan

**Lokasi:** Halaman Riwayat Peminjaman (`/anggota/history`)

**Langkah:**
1. Anggota melihat daftar riwayat peminjaman
2. Untuk buku dengan status **"Dipinjam"** (approved & belum dikembalikan), tersedia tombol **"Perpanjang"**
3. Klik tombol → muncul modal form
4. Isi form:
   - Pilih durasi perpanjangan: **3, 5, atau 7 hari**
   - Alasan perpanjangan (wajib)
5. Submit → permintaan terkirim dengan status **"pending"**

**Validasi:**
- Hanya bisa perpanjang jika status = **approved** dan **belum dikembalikan**
- Tidak boleh ada permintaan **pending** lainnya untuk peminjaman yang sama
- Maksimal **2x perpanjangan yang disetujui** per peminjaman

---

### 2️⃣ Admin/Petugas Memproses Perpanjangan

**Lokasi:** Menu **"Perpanjangan"** di sidebar

**Langkah:**
1. Buka menu **Perpanjangan**
2. Lihat daftar permintaan dengan informasi:
   - Nama anggota
   - Judul buku
   - Tanggal jatuh tempo saat ini
   - Durasi yang diminta
   - Alasan
   - Status
3. Untuk permintaan **pending**, tersedia 2 tombol:
   - **Setujui**: Otomatis menambah `due_date` sesuai durasi yang diminta
   - **Tolak**: Muncul modal untuk input alasan penolakan

**Filter:**
- Bisa filter berdasarkan status: Semua / Menunggu / Disetujui / Ditolak

**Statistik:**
- Total permintaan menunggu
- Total permintaan disetujui
- Total permintaan ditolak

---

### 3️⃣ Anggota Melihat Hasil

**Lokasi:** Halaman Riwayat Peminjaman

**Status yang mungkin muncul:**
- **"Menunggu"** (badge kuning): Permintaan sedang diproses
- **"Max"** (badge abu-abu): Sudah mencapai batas maksimal perpanjangan (2x)
- **Tombol "Perpanjang"**: Tersedia jika belum ada permintaan pending dan belum mencapai batas

---

## 📝 Model & Relasi

### Model: `ExtensionRequest`

**Relasi:**
```php
// Relasi ke peminjaman
public function borrowing()
{
    return $this->belongsTo(Borrowing::class);
}

// Relasi ke anggota yang mengajukan
public function user()
{
    return $this->belongsTo(User::class);
}

// Relasi ke admin/petugas yang memproses
public function processedBy()
{
    return $this->belongsTo(User::class, 'processed_by');
}
```

### Update Model: `Borrowing`

**Tambahan Relasi:**
```php
// Semua extension requests untuk peminjaman ini
public function extensionRequests()
{
    return $this->hasMany(ExtensionRequest::class);
}

// Extension request terbaru
public function latestExtensionRequest()
{
    return $this->hasOne(ExtensionRequest::class)->latestOfMany();
}
```

---

## 🎨 Views

### Anggota
- **`resources/views/anggota/history.blade.php`**
  - Ditambahkan kolom "Aksi"
  - Tombol "Perpanjang" untuk buku yang sedang dipinjam
  - Modal form untuk mengajukan perpanjangan
  - Badge status perpanjangan

### Admin
- **`resources/views/admin/extensions/index.blade.php`**
  - Halaman daftar permintaan perpanjangan
  - Statistik (pending, approved, rejected)
  - Filter status
  - Tombol approve/reject
  - Modal reject dengan form alasan

### Petugas
- **`resources/views/petugas/extensions/index.blade.php`**
  - Sama seperti admin, dengan route yang berbeda

### Navigasi
- **Admin Sidebar**: Menu "Perpanjangan" di bagian Management
- **Petugas Sidebar**: Menu "Perpanjangan" di bagian Management

---

## ⚙️ Controller Methods

### AnggotaController

```php
public function requestExtension(Request $request, $id)
```
- Validasi peminjaman (harus approved & belum dikembalikan)
- Cek tidak ada permintaan pending
- Cek maksimal 2x perpanjangan yang disetujui
- Buat record extension request dengan status pending

---

### AdminController & PetugasController

```php
public function extensions(Request $request)
```
- Menampilkan daftar permintaan perpanjangan
- Filter berdasarkan status
- Hitung statistik

```php
public function approveExtension($id)
```
- Validasi status = pending
- Validasi peminjaman masih approved & belum dikembalikan
- Update `due_date` di tabel borrowings
- Update status extension request ke approved
- Set `processed_by` dan `processed_at`

```php
public function rejectExtension(Request $request, $id)
```
- Validasi status = pending
- Input alasan penolakan
- Update status extension request ke rejected
- Set `processed_by` dan `processed_at`

---

## ✅ Aturan Bisnis

1. **Durasi Perpanjangan**: Hanya boleh memilih 3, 5, atau 7 hari
2. **Maksimal Perpanjangan**: 2 kali per peminjaman
3. **Status Peminjaman**: Hanya bisa perpanjang jika status = approved dan belum dikembalikan
4. **Satu Permintaan**: Tidak boleh ada permintaan pending lainnya untuk peminjaman yang sama
5. **Alasan Wajib**: Anggota harus mengisi alasan saat mengajukan
6. **Alasan Penolakan**: Admin/Petugas harus mengisi alasan jika menolak

---

## 🧪 Testing Manual

### Skenario 1: Anggota Mengajukan Perpanjangan
1. Login sebagai anggota (anggota1@bookhive.com)
2. Buka menu "Riwayat Peminjaman"
3. Cari buku yang sedang dipinjam (status "Dipinjam")
4. Klik tombol "Perpanjang"
5. Isi form (pilih durasi 5 hari, isi alasan)
6. Submit
7. ✅ Periksa: Muncul pesan sukses & badge berubah menjadi "Menunggu"

### Skenario 2: Admin Menyetujui Perpanjangan
1. Login sebagai admin (admin@bookhive.com)
2. Buka menu "Perpanjangan"
3. Klik tombol "Setujui" pada permintaan
4. ✅ Periksa: Status berubah "Disetujui" & due_date bertambah 5 hari

### Skenario 3: Petugas Menolak Perpanjangan
1. Login sebagai petugas (petugas@bookhive.com)
2. Buka menu "Perpanjangan"
3. Klik tombol "Tolak"
4. Isi alasan penolakan
5. Submit
6. ✅ Periksa: Status berubah "Ditolak"

### Skenario 4: Validasi Maksimal Perpanjangan
1. Ajukan perpanjangan pertama → Disetujui
2. Ajukan perpanjangan kedua → Disetujui
3. Coba ajukan perpanjangan ketiga
4. ✅ Periksa: Muncul badge "Max" & tidak ada tombol perpanjang

---

## 🔧 Maintenance

### Melihat Data Extension Requests
```sql
SELECT * FROM extension_requests ORDER BY created_at DESC;
```

### Reset Perpanjangan (untuk testing)
```sql
DELETE FROM extension_requests WHERE borrowing_id = [ID];
```

### Cek Statistik
```sql
SELECT status, COUNT(*) as total 
FROM extension_requests 
GROUP BY status;
```

---

## 📦 File yang Ditambahkan/Dimodifikasi

### File Baru:
1. `database/migrations/2025_10_14_063347_create_extension_requests_table.php`
2. `app/Models/ExtensionRequest.php`
3. `resources/views/admin/extensions/index.blade.php`
4. `resources/views/petugas/extensions/index.blade.php`
5. `FITUR_PERPANJANGAN.md` (dokumentasi ini)

### File Dimodifikasi:
1. `routes/web.php` - Tambah routes extension
2. `app/Http/Controllers/AnggotaController.php` - Tambah method requestExtension
3. `app/Http/Controllers/AdminController.php` - Tambah methods extensions, approveExtension, rejectExtension
4. `app/Http/Controllers/PetugasController.php` - Tambah methods extensions, approveExtension, rejectExtension
5. `app/Models/Borrowing.php` - Tambah relasi extensionRequests
6. `resources/views/anggota/history.blade.php` - Tambah kolom aksi & modal perpanjangan
7. `resources/views/layouts/admin.blade.php` - Tambah menu "Perpanjangan"
8. `resources/views/layouts/petugas.blade.php` - Tambah menu "Perpanjangan"

---

## 🎉 Status Implementasi

✅ Database migration selesai  
✅ Model & relasi selesai  
✅ Routes selesai  
✅ Controller methods selesai  
✅ Views selesai  
✅ Navigasi selesai  
✅ Testing manual siap  

**Fitur perpanjangan waktu peminjaman 100% selesai dan siap digunakan!**

---

## 📞 Support

Jika ada pertanyaan atau masalah, silakan check:
1. Error log: `storage/logs/laravel.log`
2. Database: Pastikan migration berhasil
3. Routes: `php artisan route:list | grep extension`
4. Model: Test relasi di tinker: `php artisan tinker`

---

**Dibuat dengan ❤️ untuk BookHive - Sistem Perpustakaan Modern**
