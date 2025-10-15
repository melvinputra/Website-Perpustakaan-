# Dokumentasi Fitur Approve Peminjaman dan Perpanjangan

## 📋 Ringkasan Perubahan

Dokumen ini menjelaskan implementasi dan aktivasi fitur approve peminjaman untuk role **Petugas** dan fitur perpanjangan waktu untuk role **Anggota**.

---

## ✨ Fitur yang Diaktifkan

### 1. **Approve Peminjaman (Role: Petugas)**

#### Fitur:
- ✅ Petugas dapat melihat daftar peminjaman dengan status **pending**
- ✅ Petugas dapat **menyetujui** (approve) peminjaman
- ✅ Petugas dapat **menolak** (reject) peminjaman dengan alasan
- ✅ Stok buku otomatis berkurang saat peminjaman disetujui
- ✅ Validasi ketersediaan buku sebelum approve

#### Flow Approve:
1. Anggota mengajukan permintaan peminjaman buku
2. Status peminjaman = **pending**
3. Petugas melihat permintaan di menu **Kelola Peminjaman**
4. Petugas dapat:
   - **Approve**: Status berubah menjadi **approved** (Dipinjam), stok buku berkurang
   - **Reject**: Status berubah menjadi **rejected**, dengan memberikan alasan penolakan

#### Perubahan Status:
- **Pending** → **Approved** (Dipinjam) → **Returned** (Dikembalikan)
- **Pending** → **Rejected** (Ditolak)

---

### 2. **Status Peminjaman (Role: Anggota)**

#### Tampilan Status:
Setelah petugas approve, status peminjaman anggota berubah menjadi:

| Status | Badge | Keterangan |
|--------|-------|------------|
| **Pending** | 🟡 Warning | Menunggu persetujuan petugas |
| **Approved** | 🔵 Info (Dipinjam) | Peminjaman disetujui, buku sedang dipinjam |
| **Returned** | 🟢 Success | Buku sudah dikembalikan |
| **Rejected** | 🔴 Danger | Peminjaman ditolak |

---

### 3. **Perpanjangan Waktu (Role: Anggota)**

#### Fitur:
- ✅ Anggota dapat mengajukan perpanjangan untuk peminjaman yang statusnya **approved**
- ✅ Pilihan durasi perpanjangan: **3 hari**, **5 hari**, atau **7 hari**
- ✅ Maksimal perpanjangan: **2 kali** per peminjaman
- ✅ Anggota harus memberikan alasan perpanjangan
- ✅ Petugas/Admin dapat approve atau reject perpanjangan

#### Flow Perpanjangan:
1. Anggota buka menu **Riwayat Peminjaman**
2. Pada peminjaman dengan status **Dipinjam**, terdapat tombol **Perpanjang**
3. Anggota mengisi:
   - Durasi perpanjangan (3/5/7 hari)
   - Alasan perpanjangan
4. Permintaan perpanjangan masuk ke menu **Extension Requests** (Petugas/Admin)
5. Petugas/Admin approve → tanggal jatuh tempo otomatis diperpanjang

#### Validasi Perpanjangan:
- ✅ Hanya bisa untuk peminjaman dengan status **approved**
- ✅ Tidak bisa jika sudah ada permintaan perpanjangan **pending**
- ✅ Maksimal 2 kali perpanjangan yang disetujui
- ✅ Tidak bisa jika buku sudah dikembalikan

---

### 4. **Pengembalian Buku (Role: Petugas)**

#### Fitur:
- ✅ Petugas dapat memproses pengembalian buku
- ✅ Tombol **Kembalikan** tersedia untuk peminjaman dengan status **approved**
- ✅ Stok buku otomatis bertambah saat buku dikembalikan
- ✅ Tanggal pengembalian tercatat otomatis

#### Flow Pengembalian:
1. Anggota mengembalikan buku secara fisik ke perpustakaan
2. Petugas buka menu **Kelola Peminjaman**
3. Cari peminjaman dengan status **Dipinjam**
4. Klik tombol **Kembalikan**
5. Status berubah menjadi **Returned** (Dikembalikan)
6. Stok buku bertambah kembali

---

## 🛠️ Perubahan Teknis

### 1. **Controller: PetugasController.php**

#### Method yang Diperbaiki:
```php
// Approve peminjaman
public function approveBorrowing($id)
{
    $borrowing = Borrowing::findOrFail($id);
    
    // Validasi status
    if ($borrowing->status !== 'pending') {
        return back()->with('error', 'Peminjaman ini sudah diproses.');
    }

    // Validasi stok buku
    $book = $borrowing->book;
    if ($book->available < 1) {
        // Auto reject jika stok habis
        $borrowing->update([...]);
        return back()->with('error', '...');
    }

    // Approve peminjaman
    $borrowing->update([
        'status' => 'approved',
        'processed_by' => auth()->id(),
        'borrow_date' => now(),
        'notified_at' => null,
    ]);

    // Kurangi stok buku
    $book->decrement('available');

    return back()->with('success', 'Peminjaman berhasil disetujui.');
}

// Reject peminjaman
public function rejectBorrowing(Request $request, $id)
{
    $borrowing = Borrowing::findOrFail($id);
    
    // Validasi dan update
    $validated = $request->validate([
        'notes' => 'required|string',
    ]);

    $borrowing->update([
        'status' => 'rejected',
        'processed_by' => auth()->id(),
        'notes' => $validated['notes'],
        'rejection_reason' => $validated['notes'],
        'notified_at' => null,
    ]);

    return back()->with('success', 'Peminjaman ditolak.');
}

// Kembalikan buku
public function returnBook($id)
{
    $borrowing = Borrowing::findOrFail($id);
    
    // Validasi status
    if ($borrowing->status !== 'approved') {
        return back()->with('error', 'Peminjaman tidak valid untuk dikembalikan.');
    }

    // Update status dan tanggal
    $borrowing->update([
        'status' => 'returned',
        'return_date' => now(),
    ]);

    // Tambah stok buku
    $borrowing->book->increment('available');

    return back()->with('success', 'Buku berhasil dikembalikan.');
}
```

**Perubahan Parameter:**
- Dari: `Borrowing $borrowing` (Route Model Binding)
- Ke: `$id` → `Borrowing::findOrFail($id)` (Manual Fetch)
- Alasan: Kompatibilitas dengan route yang menggunakan `{id}`

---

### 2. **View: petugas/borrowings/index.blade.php**

#### Perubahan Route Parameter:
```blade
<!-- SEBELUM -->
<form action="{{ route('petugas.borrowings.approve', $borrowing) }}" method="POST">
<form action="{{ route('petugas.borrowings.reject', $borrowing) }}" method="POST">
<form action="{{ route('petugas.borrowings.return', $borrowing) }}" method="POST">

<!-- SESUDAH -->
<form action="{{ route('petugas.borrowings.approve', $borrowing->id) }}" method="POST">
<form action="{{ route('petugas.borrowings.reject', $borrowing->id) }}" method="POST">
<form action="{{ route('petugas.borrowings.return', $borrowing->id) }}" method="POST">
```

#### Tombol yang Aktif:
1. **Tombol Setujui** (approve) - untuk status `pending`
2. **Tombol Tolak** (reject) - untuk status `pending`
3. **Tombol Kembalikan** (return) - untuk status `approved`

---

### 3. **View: anggota/history.blade.php**

#### Fitur Perpanjangan:
```blade
@if($borrowing->status == 'approved' && !$borrowing->return_date)
    @php
        $hasPendingExtension = $borrowing->extensionRequests()
            ->where('status', 'pending')->exists();
        $approvedExtensions = $borrowing->extensionRequests()
            ->where('status', 'approved')->count();
    @endphp
    
    @if($hasPendingExtension)
        <!-- Tampilkan badge "Menunggu" -->
    @elseif($approvedExtensions >= 2)
        <!-- Tampilkan badge "Max" (sudah 2x perpanjangan) -->
    @else
        <!-- Tampilkan tombol "Perpanjang" -->
    @endif
@endif
```

#### Modal Perpanjangan:
- Input durasi perpanjangan (3/5/7 hari)
- Input alasan perpanjangan (textarea)
- Informasi buku dan tanggal jatuh tempo saat ini
- Alert maksimal 2x perpanjangan

---

### 4. **Routes: web.php**

#### Route yang Digunakan:
```php
// Route Petugas
Route::post('/borrowings/{id}/approve', [PetugasController::class, 'approveBorrowing'])
    ->name('petugas.borrowings.approve');
    
Route::post('/borrowings/{id}/reject', [PetugasController::class, 'rejectBorrowing'])
    ->name('petugas.borrowings.reject');
    
Route::post('/borrowings/{id}/return', [PetugasController::class, 'returnBook'])
    ->name('petugas.borrowings.return');

// Route Anggota
Route::post('/borrowings/{id}/request-extension', [AnggotaController::class, 'requestExtension'])
    ->name('anggota.borrowings.request-extension');
```

---

## 🧪 Testing Manual

### Testing Approve Peminjaman:

1. **Login sebagai Anggota**
   - Buka katalog buku
   - Pilih buku yang tersedia
   - Klik **Pinjam Buku**
   - Isi tanggal jatuh tempo
   - Setujui syarat dan ketentuan
   - Kirim permintaan

2. **Login sebagai Petugas**
   - Buka menu **Kelola Peminjaman**
   - Cari peminjaman dengan status **Pending**
   - Klik tombol **Setujui**
   - Verifikasi:
     - ✅ Status berubah menjadi **Dipinjam**
     - ✅ Stok buku berkurang 1
     - ✅ Tanggal pinjam tercatat

3. **Test Reject**
   - Klik tombol **Tolak** pada peminjaman pending
   - Isi alasan penolakan
   - Verifikasi:
     - ✅ Status berubah menjadi **Ditolak**
     - ✅ Alasan tercatat di database
     - ✅ Stok buku tidak berubah

### Testing Perpanjangan:

1. **Login sebagai Anggota**
   - Buka menu **Riwayat Peminjaman**
   - Cari peminjaman dengan status **Dipinjam**
   - Klik tombol **Perpanjang**
   - Pilih durasi (3/5/7 hari)
   - Isi alasan perpanjangan
   - Kirim permintaan

2. **Login sebagai Petugas/Admin**
   - Buka menu **Extension Requests**
   - Approve perpanjangan
   - Verifikasi:
     - ✅ Tanggal jatuh tempo bertambah sesuai durasi
     - ✅ Status perpanjangan = **approved**

3. **Test Validasi**
   - Coba ajukan perpanjangan ke-3 → Harus ditolak
   - Coba ajukan perpanjangan saat ada pending → Harus ditolak

### Testing Pengembalian:

1. **Login sebagai Petugas**
   - Buka menu **Kelola Peminjaman**
   - Cari peminjaman dengan status **Dipinjam**
   - Klik tombol **Kembalikan**
   - Verifikasi:
     - ✅ Status berubah menjadi **Dikembalikan**
     - ✅ Tanggal pengembalian tercatat
     - ✅ Stok buku bertambah 1

---

## 📊 Database

### Tabel: borrowings

Kolom yang digunakan:
- `status`: pending, approved, returned, rejected
- `processed_by`: ID petugas yang memproses
- `borrow_date`: Tanggal peminjaman
- `due_date`: Tanggal jatuh tempo
- `return_date`: Tanggal pengembalian (NULL jika belum dikembalikan)
- `notes`: Catatan petugas
- `rejection_reason`: Alasan penolakan
- `notified_at`: Timestamp notifikasi (NULL setelah diproses)

### Tabel: extension_requests

Kolom yang digunakan:
- `borrowing_id`: Foreign key ke borrowings
- `user_id`: ID anggota yang mengajukan
- `requested_days`: Durasi perpanjangan (3/5/7)
- `reason`: Alasan perpanjangan
- `status`: pending, approved, rejected
- `approved_by`: ID admin/petugas yang approve
- `processed_at`: Tanggal diproses

---

## 🎯 Kesimpulan

Semua fitur telah diaktifkan dan berfungsi dengan baik:

✅ **Approve Peminjaman** - Petugas dapat menyetujui/menolak peminjaman
✅ **Status Dipinjam** - Status otomatis berubah setelah approve
✅ **Perpanjangan Waktu** - Anggota dapat mengajukan perpanjangan
✅ **Pengembalian Buku** - Petugas dapat memproses pengembalian

### Akses Menu:

**Role Petugas:**
- Dashboard → **Kelola Peminjaman** (approve/reject/return)
- Dashboard → **Extension Requests** (approve/reject perpanjangan)

**Role Anggota:**
- Dashboard → **Riwayat Peminjaman** (lihat status dan ajukan perpanjangan)
- Dashboard → **Katalog Buku** (ajukan peminjaman)

---

## 🔗 Server

Server Laravel berjalan di: **http://127.0.0.1:8000**

Untuk menjalankan server:
```bash
php artisan serve
```

---

**Dokumentasi dibuat:** {{ date('d F Y') }}
**Versi:** 1.0
