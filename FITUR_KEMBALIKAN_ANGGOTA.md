# Fitur Kembalikan Buku untuk Role Anggota

## 📋 Deskripsi

Fitur ini memungkinkan **anggota** untuk mengembalikan buku secara mandiri melalui portal anggota tanpa harus menunggu petugas memproses pengembalian.

---

## ✨ Fitur yang Ditambahkan

### **Kembalikan Buku (Role: Anggota)**

#### Lokasi Menu:
📍 **Riwayat Peminjaman** → Kolom **Aksi** → Tombol **Kembalikan**

#### Fitur:
- ✅ Anggota dapat mengembalikan buku sendiri dari portal
- ✅ Tombol "Kembalikan" tersedia untuk peminjaman dengan status **Dipinjam**
- ✅ Stok buku otomatis bertambah saat dikembalikan
- ✅ Tanggal pengembalian tercatat otomatis
- ✅ Status peminjaman berubah menjadi **Dikembalikan**
- ✅ Validasi: hanya pemilik peminjaman yang bisa mengembalikan

#### Flow Pengembalian:
1. Anggota login ke portal
2. Buka menu **Riwayat Peminjaman**
3. Cari buku dengan status **Dipinjam**
4. Klik tombol **Kembalikan** (ikon undo hijau)
5. Konfirmasi pengembalian
6. Status berubah menjadi **Dikembalikan**
7. Stok buku bertambah secara otomatis

---

## 🎨 Tampilan UI

### Kolom Aksi - Dua Tombol:

| Tombol | Icon | Warna | Fungsi |
|--------|------|-------|---------|
| **Perpanjang** | 📅 calendar-plus | Biru (Primary) | Ajukan perpanjangan waktu |
| **Kembalikan** | 🔄 undo | Hijau (Success) | Kembalikan buku |

**Kondisi Tampilan:**
- Kedua tombol muncul jika status = **Dipinjam** dan belum dikembalikan
- Tombol "Perpanjang" berubah menjadi badge jika:
  - Ada perpanjangan pending → Badge "Menunggu" (warning)
  - Sudah 2x perpanjangan → Badge "Max" (secondary)

---

## 🛠️ Perubahan Teknis

### 1. **Controller: AnggotaController.php**

#### Method Baru: `returnBook()`

```php
// Return Book by Member
public function returnBook($id)
{
    $borrowing = Borrowing::findOrFail($id);
    
    // Validasi: hanya pemilik peminjaman yang bisa mengembalikan
    if ($borrowing->user_id !== auth()->id()) {
        return back()->with('error', 'Anda tidak memiliki akses untuk mengembalikan buku ini.');
    }
    
    // Validasi: hanya bisa return jika status approved dan belum dikembalikan
    if ($borrowing->status !== 'approved' || $borrowing->return_date !== null) {
        return back()->with('error', 'Peminjaman ini tidak dapat dikembalikan.');
    }
    
    // Update status dan tanggal pengembalian
    $borrowing->update([
        'status' => 'returned',
        'return_date' => now(),
    ]);
    
    // Tambah stok buku kembali
    $borrowing->book->increment('available');
    
    return back()->with('success', 'Buku berhasil dikembalikan. Terima kasih telah mengembalikan buku tepat waktu!');
}
```

**Validasi:**
- ✅ Cek ownership: hanya pemilik yang bisa mengembalikan
- ✅ Cek status: hanya approved yang bisa dikembalikan
- ✅ Cek return_date: tidak boleh sudah dikembalikan sebelumnya

---

### 2. **Routes: web.php**

#### Route Baru:
```php
// Borrowing Actions
Route::post('/borrowings/{id}/request-extension', [AnggotaController::class, 'requestExtension'])
    ->name('anggota.borrowings.request-extension');

Route::post('/borrowings/{id}/return', [AnggotaController::class, 'returnBook'])
    ->name('anggota.borrowings.return');
```

**Route Name:** `anggota.borrowings.return`  
**Method:** POST  
**Parameter:** `{id}` (borrowing ID)

---

### 3. **View: anggota/history.blade.php**

#### Perubahan Layout Kolom Aksi:

**Header Tabel:**
```blade
<th style="width: 220px; text-align: center;">Aksi</th>
```
- Width diperbesar dari 120px → **220px** untuk menampung dua tombol

**Body Tabel:**
```blade
<td style="text-align: center;">
    @if($borrowing->status == 'approved' && !$borrowing->return_date)
        <div style="display: flex; gap: 6px; justify-content: center; flex-wrap: wrap;">
            <!-- Tombol Perpanjang (kondisional) -->
            @if(!$hasPendingExtension && $approvedExtensions < 2)
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#extendModal{{ $borrowing->id }}">
                    <i class="fas fa-calendar-plus"></i> Perpanjang
                </button>
            @endif
            
            <!-- Tombol Kembalikan -->
            <form action="{{ route('anggota.borrowings.return', $borrowing->id) }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Apakah Anda yakin ingin mengembalikan buku ini?')">
                    <i class="fas fa-undo"></i> Kembalikan
                </button>
            </form>
        </div>
    @else
        <span style="color: #cbd5e1;">-</span>
    @endif
</td>
```

**Styling:**
- Flexbox layout untuk tombol berdampingan
- Gap 6px antar tombol
- Wrap jika tidak cukup ruang
- Konfirmasi sebelum mengembalikan

---

## 🧪 Testing Manual

### Test Scenario 1: Pengembalian Normal

**Steps:**
1. Login sebagai anggota
2. Pastikan ada peminjaman dengan status **Dipinjam**
3. Buka menu **Riwayat Peminjaman**
4. Lihat tombol **Kembalikan** (hijau dengan icon undo)
5. Klik tombol **Kembalikan**
6. Konfirmasi alert dialog
7. **Expected Result:**
   - ✅ Muncul notifikasi sukses
   - ✅ Status berubah menjadi **Dikembalikan**
   - ✅ Tanggal kembali terisi
   - ✅ Tombol aksi hilang (menjadi "-")
   - ✅ Stok buku bertambah 1

### Test Scenario 2: Validasi Ownership

**Steps:**
1. Login sebagai Anggota A
2. Copy URL pengembalian buku milik Anggota B
3. Paste dan akses URL tersebut
4. **Expected Result:**
   - ❌ Error: "Anda tidak memiliki akses untuk mengembalikan buku ini."
   - ✅ Peminjaman tidak berubah

### Test Scenario 3: Validasi Double Return

**Steps:**
1. Kembalikan buku (sukses)
2. Coba kembalikan lagi (gunakan back browser atau reload)
3. **Expected Result:**
   - ❌ Error: "Peminjaman ini tidak dapat dikembalikan."
   - ✅ Stok tidak bertambah lagi

### Test Scenario 4: Validasi Status

**Steps:**
1. Coba kembalikan buku dengan status **Pending**
2. Coba kembalikan buku dengan status **Rejected**
3. **Expected Result:**
   - ❌ Error: "Peminjaman ini tidak dapat dikembalikan."
   - ✅ Tombol kembalikan tidak muncul di UI

---

## 📊 Database Changes

### Tabel: `borrowings`

**Kolom yang di-update saat pengembalian:**

| Kolom | Before | After |
|-------|--------|-------|
| `status` | approved | **returned** |
| `return_date` | NULL | **now()** |

### Tabel: `books`

**Kolom yang di-update:**

| Kolom | Action |
|-------|--------|
| `available` | **+1** (increment) |

---

## 🔄 Perbedaan dengan Pengembalian oleh Petugas

| Aspek | Petugas | Anggota |
|-------|---------|---------|
| **Menu** | Kelola Peminjaman | Riwayat Peminjaman |
| **Route** | `petugas.borrowings.return` | `anggota.borrowings.return` |
| **Validasi** | Status approved saja | Status approved + ownership |
| **Akses** | Semua peminjaman | Hanya milik sendiri |
| **Icon Tombol** | 🔄 (purple) | 🔄 (green) |

**Kedua method sama-sama:**
- Update status menjadi `returned`
- Set `return_date` = now()
- Increment stok buku

---

## ✅ Checklist Testing

- [ ] Tombol "Kembalikan" muncul untuk status Dipinjam
- [ ] Tombol tidak muncul untuk status lain
- [ ] Konfirmasi dialog muncul saat klik tombol
- [ ] Pengembalian berhasil dengan notifikasi sukses
- [ ] Status berubah menjadi "Dikembalikan"
- [ ] Tanggal kembali tercatat dengan benar
- [ ] Stok buku bertambah 1
- [ ] Validasi ownership berfungsi
- [ ] Tidak bisa kembalikan buku milik orang lain
- [ ] Tidak bisa kembalikan buku yang sudah dikembalikan
- [ ] Layout responsif dengan dua tombol

---

## 🎯 Benefit Fitur

1. **Kemudahan Anggota:**
   - Tidak perlu menunggu petugas online
   - Proses pengembalian lebih cepat
   - Self-service 24/7

2. **Efisiensi Operasional:**
   - Mengurangi beban kerja petugas
   - Otomasi proses pengembalian
   - Real-time update stok buku

3. **Transparansi:**
   - Anggota bisa langsung lihat status berubah
   - Riwayat lengkap di satu tempat
   - Tanggal pengembalian tercatat otomatis

---

## 📱 Contoh Use Case

**Skenario:** Anggota meminjam buku "Laskar Pelangi" dan ingin mengembalikannya.

1. **Login Portal Anggota** → http://perpuskigo.test/anggota/history
2. **Lihat Riwayat** → Status: Dipinjam
3. **Aksi:**
   - Tombol 🔵 **Perpanjang** → Jika ingin perpanjang waktu
   - Tombol 🟢 **Kembalikan** → Jika ingin kembalikan buku
4. **Klik Kembalikan** → Konfirmasi
5. **Selesai!** → Status berubah "Dikembalikan"

---

## 🌐 URL Testing

- **Halaman Riwayat:** http://perpuskigo.test/anggota/history
- **Route Pengembalian:** `POST /anggota/borrowings/{id}/return`

---

**Dokumentasi dibuat:** 15 Oktober 2025  
**Fitur:** Kembalikan Buku oleh Anggota  
**Status:** ✅ Aktif dan Siap Digunakan
