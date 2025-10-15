# 🔗 KONEKSI FITUR ANTAR ROLE - PERPUSKIGO

**Diagram Alur Kerja Sistem Perpustakaan**

---

## 📊 ALUR KERJA 1: REGISTRASI & LOGIN

```
┌─────────────────────────────────────────────────────────────┐
│ LANDING PAGE (/)                                            │
│ - Pilih Role: Admin / Petugas / Anggota                    │
└─────────────────────────────────────────────────────────────┘
                        │
        ┌───────────────┼───────────────┐
        │               │               │
        ▼               ▼               ▼
┌──────────────┐ ┌──────────────┐ ┌──────────────┐
│ Admin Login  │ │ Petugas Login│ │ Anggota Login│
│ /admin/login │ │ /petugas/... │ │ /anggota/... │
└──────────────┘ └──────────────┘ └──────────────┘
        │               │               │
        │               │               ├──> Belum punya akun?
        │               │               │    → /anggota/register
        │               │               │    → Auto role = anggota
        │               │               │
        ▼               ▼               ▼
┌──────────────┐ ┌──────────────┐ ┌──────────────┐
│ Admin        │ │ Petugas      │ │ Anggota      │
│ Dashboard    │ │ Dashboard    │ │ Dashboard    │
└──────────────┘ └──────────────┘ └──────────────┘
```

---

## 📊 ALUR KERJA 2: ADMIN MENGELOLA USER

```
┌─────────────────────────────────────────────────────────────┐
│ ADMIN: Kelola User (Petugas & Anggota)                      │
└─────────────────────────────────────────────────────────────┘
                        │
        ┌───────────────┴───────────────┐
        ▼                               ▼
┌──────────────────────┐     ┌──────────────────────┐
│ CREATE USER          │     │ MANAGE USER          │
│ /admin/users/create  │     │ /admin/users         │
│                      │     │                      │
│ 1. Input data        │     │ 1. List all users    │
│ 2. Pilih role:       │     │ 2. Edit user         │
│    - Petugas ✓       │     │ 3. Update role       │
│    - Anggota ✓       │     │ 4. Delete user       │
│ 3. Set password      │     │ 5. Reset password    │
│ 4. Auto create       │     │                      │
│    membership_date   │     │                      │
│    (jika anggota)    │     │                      │
└──────────────────────┘     └──────────────────────┘
            │                           │
            └───────────┬───────────────┘
                        ▼
            ┌───────────────────────┐
            │ User Berhasil Dibuat  │
            │ - Petugas: bisa login │
            │   ke /petugas/login   │
            │ - Anggota: bisa login │
            │   ke /anggota/login   │
            └───────────────────────┘
```

**🔗 KONEKSI:**
- Admin **MEMBUAT** akun Petugas → Petugas bisa **LOGIN** dan proses transaksi
- Admin **MEMBUAT** akun Anggota → Anggota bisa **LOGIN** dan pinjam buku

---

## 📊 ALUR KERJA 3: ADMIN MENGELOLA BUKU

```
┌─────────────────────────────────────────────────────────────┐
│ ADMIN: Kelola Buku                                          │
└─────────────────────────────────────────────────────────────┘
                        │
        ┌───────────────┴───────────────┐
        ▼                               ▼
┌──────────────────────┐     ┌──────────────────────┐
│ CREATE BOOK          │     │ MANAGE BOOK          │
│ /admin/books/create  │     │ /admin/books         │
│                      │     │                      │
│ 1. Input data buku   │     │ 1. List all books    │
│ 2. Upload cover      │     │ 2. Edit book         │
│ 3. Set stock         │     │ 3. Update stock      │
│ 4. Auto calculate    │     │ 4. Delete book       │
│    available = stock │     │ 5. Upload new cover  │
└──────────────────────┘     └──────────────────────┘
            │                           │
            └───────────┬───────────────┘
                        ▼
            ┌───────────────────────┐
            │ Buku Berhasil Dibuat  │
            │ - Tersedia di katalog │
            │ - Anggota bisa pinjam │
            └───────────────────────┘
                        │
                        ▼
            ┌───────────────────────┐
            │ ANGGOTA: Browse Catalog│
            │ /anggota/catalog      │
            │ - Lihat semua buku    │
            │ - Search & filter     │
            │ - Lihat detail        │
            └───────────────────────┘
```

**🔗 KONEKSI:**
- Admin **TAMBAH** buku → Buku muncul di **KATALOG ANGGOTA**
- Admin **UPDATE** stock → Stok otomatis update di katalog

---

## 📊 ALUR KERJA 4: PEMINJAMAN BUKU (CORE WORKFLOW)

```
┌─────────────────────────────────────────────────────────────┐
│ STEP 1: ANGGOTA REQUEST PEMINJAMAN                          │
└─────────────────────────────────────────────────────────────┘
        │
        ▼
┌──────────────────────────────────────────────────────────────┐
│ ANGGOTA: /anggota/catalog                                    │
│ 1. Browse buku                                               │
│ 2. Klik "Detail Buku"                                        │
│ 3. Klik "Pinjam Buku"                                        │
│ 4. Input due_date                                            │
│ 5. ✓ Setujui Terms & Conditions                             │
│ 6. Submit request                                            │
│                                                              │
│ POST /anggota/books/{id}/borrow                              │
│ → Create Borrowing (status: pending, notified_at: now())    │
└──────────────────────────────────────────────────────────────┘
        │
        │ ✉️ Notification
        ▼
┌─────────────────────────────────────────────────────────────┐
│ STEP 2: PETUGAS MENERIMA NOTIFIKASI                         │
└─────────────────────────────────────────────────────────────┘
        │
        ▼
┌──────────────────────────────────────────────────────────────┐
│ PETUGAS: /petugas/dashboard                                  │
│ - 🔔 Badge notification (ada borrowing baru!)                │
│ - List 5 borrowing terbaru                                   │
│                                                              │
│ PETUGAS: /petugas/borrowings                                 │
│ - Filter: All / Pending / Approved / Rejected / Returned    │
│ - Lihat detail request dari Anggota                         │
└──────────────────────────────────────────────────────────────┘
        │
        ├──────────────┬──────────────┐
        ▼              ▼              ▼
┌─────────────┐ ┌─────────────┐ ┌─────────────┐
│ APPROVE     │ │ REJECT      │ │ (Tunggu)    │
│ ✓           │ │ ✗           │ │             │
└─────────────┘ └─────────────┘ └─────────────┘
        │              │              
        │              │              
        ▼              ▼              
┌──────────────────────────────────────────────────────────────┐
│ POST /petugas/borrowings/{id}/approve                        │
│ → Update status = approved                                   │
│ → Update processed_by = auth()->id()                         │
│ → Kurangi book.available (-1)                                │
│ → Clear notified_at                                          │
└──────────────────────────────────────────────────────────────┘
        │              │
        │              │ POST /petugas/borrowings/{id}/reject
        │              │ → Update status = rejected
        │              │ → Update processed_by = auth()->id()
        │              │ → Clear notified_at
        │              │
        ▼              ▼
┌─────────────────────────────────────────────────────────────┐
│ STEP 3: ANGGOTA LIHAT STATUS                                │
└─────────────────────────────────────────────────────────────┘
        │
        ▼
┌──────────────────────────────────────────────────────────────┐
│ ANGGOTA: /anggota/history                                    │
│ - Lihat semua riwayat peminjaman                            │
│ - Status: APPROVED ✅ / REJECTED ❌ / PENDING ⏳             │
│                                                              │
│ ANGGOTA: /anggota/unreturned                                 │
│ - Lihat buku yang sedang dipinjam (approved)                │
│ - Info due_date & hari tersisa                              │
└──────────────────────────────────────────────────────────────┘
        │
        │ (Setelah baca buku)
        ▼
┌─────────────────────────────────────────────────────────────┐
│ STEP 4: ANGGOTA KEMBALIKAN BUKU                             │
└─────────────────────────────────────────────────────────────┘
        │
        ▼
┌──────────────────────────────────────────────────────────────┐
│ PETUGAS: /petugas/borrowings                                 │
│ - Filter: Approved (sedang dipinjam)                        │
│ - Klik "Tandai Sudah Dikembalikan"                          │
│                                                              │
│ POST /petugas/borrowings/{id}/return                         │
│ → Update status = returned                                   │
│ → Set return_date = now()                                    │
│ → Tambah book.available (+1)                                 │
└──────────────────────────────────────────────────────────────┘
        │
        ▼
┌─────────────────────────────────────────────────────────────┐
│ SELESAI ✅                                                   │
│ - Buku kembali ke stock                                     │
│ - Anggota bisa pinjam buku lain                             │
└─────────────────────────────────────────────────────────────┘
```

**🔗 KONEKSI LENGKAP:**
1. Anggota **REQUEST** → Petugas **NOTIFIED**
2. Petugas **APPROVE** → Stock **BERKURANG**
3. Petugas **REJECT** → Anggota **LIHAT STATUS**
4. Petugas **RETURN** → Stock **BERTAMBAH**
5. Semua aksi dicatat dengan `processed_by` (ID Petugas)

---

## 📊 ALUR KERJA 5: PERPANJANGAN PEMINJAMAN

```
┌─────────────────────────────────────────────────────────────┐
│ STEP 1: ANGGOTA REQUEST PERPANJANGAN                        │
└─────────────────────────────────────────────────────────────┘
        │
        ▼
┌──────────────────────────────────────────────────────────────┐
│ ANGGOTA: /anggota/unreturned                                 │
│ - Lihat buku yang sedang dipinjam                           │
│ - Klik "Request Perpanjangan"                               │
│ - Pilih durasi: 3 / 5 / 7 hari                              │
│ - Input alasan perpanjangan                                 │
│                                                              │
│ POST /anggota/borrowings/{id}/request-extension              │
│ → Create ExtensionRequest (status: pending)                 │
│                                                              │
│ ✅ Validasi:                                                 │
│   - Maksimal 2x perpanjangan approved                       │
│   - Tidak boleh ada request pending lain                    │
│   - Hanya untuk status approved & belum returned            │
└──────────────────────────────────────────────────────────────┘
        │
        ▼
┌─────────────────────────────────────────────────────────────┐
│ STEP 2: PETUGAS/ADMIN PROSES REQUEST                        │
└─────────────────────────────────────────────────────────────┘
        │
        ▼
┌──────────────────────────────────────────────────────────────┐
│ PETUGAS: /petugas/extensions                                 │
│ ADMIN: /admin/extensions                                     │
│                                                              │
│ - Filter: Pending / Approved / Rejected                     │
│ - Lihat detail request: user, buku, durasi, alasan          │
└──────────────────────────────────────────────────────────────┘
        │
        ├──────────────┬──────────────┐
        ▼              ▼              
┌─────────────┐ ┌─────────────┐
│ APPROVE     │ │ REJECT      │
│ ✓           │ │ ✗           │
└─────────────┘ └─────────────┘
        │              │
        ▼              ▼
┌──────────────────────────────────────────────────────────────┐
│ POST /petugas/extensions/{id}/approve                        │
│ → Update extension.status = approved                         │
│ → Update extension.processed_by = auth()->id()               │
│ → Update borrowing.due_date += requested_days                │
│ → Set extension.processed_at = now()                         │
└──────────────────────────────────────────────────────────────┘
        │              │
        │              │ POST /petugas/extensions/{id}/reject
        │              │ → Update extension.status = rejected
        │              │ → Input rejection_reason
        │              │ → Update processed_by & processed_at
        │              │
        ▼              ▼
┌─────────────────────────────────────────────────────────────┐
│ ANGGOTA: /anggota/history                                    │
│ - Lihat status perpanjangan                                 │
│ - Jika APPROVED: due_date otomatis bertambah                │
│ - Jika REJECTED: lihat alasan penolakan                     │
└─────────────────────────────────────────────────────────────┘
```

**🔗 KONEKSI:**
- Anggota **REQUEST EXTENSION** → Petugas/Admin **APPROVE/REJECT**
- Jika approved: `due_date` otomatis **BERTAMBAH**
- Maksimal 2x perpanjangan per peminjaman

---

## 📊 ALUR KERJA 6: PENGUMUMAN

```
┌─────────────────────────────────────────────────────────────┐
│ STEP 1: PETUGAS BUAT PENGUMUMAN                             │
└─────────────────────────────────────────────────────────────┘
        │
        ▼
┌──────────────────────────────────────────────────────────────┐
│ PETUGAS: /petugas/announcements/create                       │
│ - Input title                                                │
│ - Input content (HTML support)                               │
│ - ✓ is_active (show/hide)                                    │
│ - Submit                                                     │
│                                                              │
│ POST /petugas/announcements                                  │
│ → Create Announcement (is_active: true)                      │
└──────────────────────────────────────────────────────────────┘
        │
        ▼
┌─────────────────────────────────────────────────────────────┐
│ STEP 2: ANGGOTA LIHAT PENGUMUMAN                            │
└─────────────────────────────────────────────────────────────┘
        │
        ▼
┌──────────────────────────────────────────────────────────────┐
│ ANGGOTA: /anggota/dashboard                                  │
│ - Lihat 3 pengumuman terbaru (is_active = true)             │
│ - Info: title, content, tanggal publish                     │
└──────────────────────────────────────────────────────────────┘
```

**🔗 KONEKSI:**
- Petugas **BUAT** pengumuman → Anggota **LIHAT** di dashboard
- Petugas bisa **UPDATE/DELETE** pengumuman
- Petugas bisa **TOGGLE is_active** untuk show/hide

---

## 📊 ALUR KERJA 7: LAPORAN & STATISTIK

```
┌─────────────────────────────────────────────────────────────┐
│ ADMIN: /admin/reports                                        │
│ - Laporan peminjaman per bulan                              │
│ - Top 10 buku paling banyak dipinjam                        │
│ - Filter: bulan/tahun                                       │
│ - Data lengkap: user, buku, petugas, tanggal                │
└─────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────┐
│ PETUGAS: /petugas/reports                                    │
│ - Laporan buku belum dikembalikan                           │
│ - Laporan buku sedang dipinjam                              │
│ - Laporan peminjaman per bulan                              │
│ - Laporan buku terlambat (overdue)                          │
└─────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────┐
│ PETUGAS: /petugas/laporan-buku-dipinjam                      │
│ - Search: by book title/author/ID                           │
│ - Filter: by category                                       │
│ - Sort: borrow_date / book_title / member_name              │
└─────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────┐
│ PETUGAS: /petugas/laporan-belum-kembali                      │
│ - Search: by member name/ID / book ID/title                 │
│ - Filter: terlambat / belum_terlambat                       │
│ - Sort: borrow_date / return_date / member_name             │
└─────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────┐
│ ANGGOTA: /anggota/report                                     │
│ - Laporan peminjaman pribadi                                │
│ - Filter: per bulan/tahun                                   │
│ - Statistik: total dipinjam, dikembalikan, belum kembali    │
└─────────────────────────────────────────────────────────────┘
```

---

## 🔗 MATRIX KONEKSI FITUR

| Fitur | Admin | Petugas | Anggota | Koneksi |
|-------|-------|---------|---------|---------|
| **Books CRUD** | ✅ Create/Read/Update/Delete | ❌ | ❌ | Admin kelola → Anggota lihat di katalog |
| **Users CRUD** | ✅ Create/Read/Update/Delete | ❌ | ❌ | Admin buat akun Petugas & Anggota |
| **Borrowing Approve** | ❌ | ✅ Approve/Reject/Return | ❌ | Petugas proses request dari Anggota |
| **Borrowing Request** | ❌ | ❌ | ✅ Request | Anggota kirim → Petugas terima notif |
| **Announcements** | ❌ | ✅ Create/Read/Update/Delete | ✅ Read only | Petugas buat → Anggota lihat |
| **Extensions** | ✅ Approve/Reject | ✅ Approve/Reject | ✅ Request | Anggota request → Petugas/Admin proses |
| **Members View** | ✅ Via Users | ✅ View + History | ❌ | Petugas lihat data semua Anggota |
| **Reports** | ✅ Full access | ✅ Full access | ✅ Personal only | Setiap role punya laporan sendiri |
| **Catalog** | ❌ | ❌ | ✅ Browse & Search | Anggota browse buku dari Admin |

---

## 🎯 KESIMPULAN

### ✅ Semua Fitur TERHUBUNG dengan Sempurna:

1. **Admin → Petugas/Anggota**
   - Admin buat akun → User bisa login

2. **Admin → Katalog**
   - Admin tambah buku → Muncul di katalog anggota

3. **Anggota → Petugas**
   - Anggota request peminjaman → Petugas dapat notifikasi
   - Petugas approve/reject → Anggota lihat status

4. **Anggota → Petugas/Admin**
   - Anggota request perpanjangan → Petugas/Admin approve/reject
   - Jika approved → due_date otomatis bertambah

5. **Petugas → Anggota**
   - Petugas buat pengumuman → Anggota lihat di dashboard
   - Petugas proses return → Stock buku kembali

6. **Stock Management**
   - Admin set stock → Auto calculate available
   - Petugas approve → Stock berkurang
   - Petugas return → Stock bertambah

---

**🎉 SEMUA FITUR NYALA DAN TERHUBUNG SEMPURNA! 🎉**

Backend Laravel Perpuskigo sudah production-ready dengan workflow lengkap dari Admin → Petugas → Anggota.
