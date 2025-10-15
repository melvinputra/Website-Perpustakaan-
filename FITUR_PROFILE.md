# Fitur Profile dan Edit Profile

## 📋 Ringkasan

Fitur Profile dan Edit Profile telah berhasil ditambahkan untuk role **Anggota** dan **Petugas**.

## ✨ Fitur yang Ditambahkan

### 1. **Database Migration**
- Menambahkan kolom `profile_photo` pada tabel `users`
- Migration: `2025_10_15_035344_add_profile_photo_to_users_table.php`

### 2. **Model User**
- Menambahkan `profile_photo` ke dalam `$fillable`
- Accessor `getProfilePhotoUrlAttribute()` untuk mendapatkan URL foto profil
- Fallback ke default avatar jika tidak ada foto

### 3. **Controller Methods**

#### AnggotaController:
- `profile()` - Menampilkan halaman profil anggota
- `updateProfile()` - Update data profil (nama, email, phone, address, foto)
- `updatePassword()` - Mengubah password dengan validasi password lama

#### PetugasController:
- `profile()` - Menampilkan halaman profil petugas
- `updateProfile()` - Update data profil (nama, email, phone, address, foto)
- `updatePassword()` - Mengubah password dengan validasi password lama

### 4. **Routes**

#### Anggota:
```php
Route::get('/profile', [AnggotaController::class, 'profile'])->name('anggota.profile');
Route::put('/profile', [AnggotaController::class, 'updateProfile'])->name('anggota.profile.update');
Route::put('/profile/password', [AnggotaController::class, 'updatePassword'])->name('anggota.profile.password');
```

#### Petugas:
```php
Route::get('/profile', [PetugasController::class, 'profile'])->name('petugas.profile');
Route::put('/profile', [PetugasController::class, 'updateProfile'])->name('petugas.profile.update');
Route::put('/profile/password', [PetugasController::class, 'updatePassword'])->name('petugas.profile.password');
```

### 5. **Views**

#### Anggota (`resources/views/anggota/profile.blade.php`):
- Profile header dengan foto profil
- Form edit profil (nama, email, phone, address, foto)
- Form ubah password
- Sidebar informasi akun
- Preview foto saat upload
- Statistik peminjaman

#### Petugas (`resources/views/petugas/profile.blade.php`):
- Profile header dengan foto profil
- Form edit profil (nama, email, phone, address, foto)
- Form ubah password
- Sidebar informasi akun
- Preview foto saat upload
- Statistik pengumuman

### 6. **Navigation**
- Link "Profil Saya" ditambahkan di sidebar Anggota
- Link "Profil Saya" ditambahkan di sidebar Petugas

## 🎨 Fitur UI/UX

1. **Profile Header**
   - Gradient background (ungu untuk anggota, hijau untuk petugas)
   - Foto profil melingkar dengan border putih
   - Nama dan email user
   - Badge role dan tanggal bergabung

2. **Form Edit Profile**
   - Input nama lengkap (required)
   - Input email (required, unique)
   - Input nomor HP (optional)
   - Textarea alamat (optional)
   - Upload foto profil dengan preview real-time
   - Validasi: JPG, JPEG, PNG, max 2MB

3. **Form Ubah Password**
   - Input password saat ini (required)
   - Input password baru (required, min 8 karakter)
   - Konfirmasi password baru (required)
   - Validasi password lama sebelum update

4. **Sidebar Informasi**
   - ID User
   - Status akun
   - Tanggal bergabung
   - Statistik (peminjaman untuk anggota, pengumuman untuk petugas)
   - Tips keamanan

## 🔒 Validasi & Security

1. **Validasi Form Profile:**
   - Nama: required, max 255 karakter
   - Email: required, valid email, unique (kecuali user sendiri)
   - Phone: optional, max 15 karakter
   - Address: optional, max 500 karakter
   - Foto: optional, image (jpeg/png/jpg), max 2MB

2. **Validasi Form Password:**
   - Current password: required, harus sesuai dengan password lama
   - New password: required, min 8 karakter, confirmed
   - Hash password menggunakan Hash::make()

3. **Upload Foto:**
   - Foto disimpan di `storage/app/public/profile-photos/`
   - Foto lama otomatis dihapus saat upload foto baru
   - Accessible via symbolic link `public/storage/`

## 📂 File Storage

```
storage/
  app/
    public/
      profile-photos/     <- Foto profil user
        
public/
  storage/               <- Symbolic link
  images/
    default-avatar.svg   <- Default avatar
```

## 🚀 Cara Menggunakan

### Untuk Anggota:
1. Login sebagai anggota
2. Klik "Profil Saya" di sidebar
3. Edit data profil atau upload foto
4. Klik "Simpan Perubahan"
5. Untuk ubah password, scroll ke form "Ubah Password"

### Untuk Petugas:
1. Login sebagai petugas
2. Klik "Profil Saya" di sidebar
3. Edit data profil atau upload foto
4. Klik "Simpan Perubahan"
5. Untuk ubah password, scroll ke form "Ubah Password"

## ✅ Testing

Untuk testing fitur ini:

1. **Test Upload Foto:**
   - Upload foto dengan format valid (JPG, PNG)
   - Upload foto dengan ukuran > 2MB (harus error)
   - Upload file non-image (harus error)

2. **Test Edit Profile:**
   - Update nama, email, phone, address
   - Coba gunakan email yang sudah ada (harus error)
   - Submit form kosong (harus error untuk required fields)

3. **Test Change Password:**
   - Input password lama yang salah (harus error)
   - Input password baru < 8 karakter (harus error)
   - Password confirmation tidak match (harus error)
   - Ubah password dengan data valid (harus berhasil)

4. **Test Preview:**
   - Preview foto sebelum upload
   - Header foto harus update setelah pilih file

## 🎯 Fitur Tambahan yang Bisa Dikembangkan

1. Crop foto profil sebelum upload
2. Password strength indicator
3. Email verification saat ubah email
4. Two-factor authentication
5. Activity log (login history, profile changes)
6. Export data profil (GDPR compliance)

## 📝 Notes

- Storage link sudah dibuat: `php artisan storage:link`
- Migration sudah dijalankan
- Default avatar SVG sudah dibuat
- Sesuai dengan desain dan pattern yang sudah ada di sistem
- Responsive design untuk mobile dan desktop
