# 🎯 Quick Test Guide - Fitur Profile

## Test untuk Anggota

### 1. Login sebagai Anggota
Gunakan kredensial anggota yang ada:
```
Email: anggota@test.com
Password: password
```

### 2. Akses Halaman Profile
- Klik menu **"Profil Saya"** di sidebar
- URL: `http://localhost/perpuskigo/anggota/profile`

### 3. Test Edit Profile
✅ Update nama
✅ Update email (pastikan unique)
✅ Update nomor HP
✅ Update alamat
✅ Upload foto profil (JPG/PNG, max 2MB)

### 4. Test Change Password
✅ Input password lama yang benar
✅ Input password baru (min 8 karakter)
✅ Konfirmasi password baru
✅ Submit dan coba login dengan password baru

---

## Test untuk Petugas

### 1. Login sebagai Petugas
Gunakan kredensial petugas yang ada:
```
Email: petugas@test.com
Password: password
```

### 2. Akses Halaman Profile
- Klik menu **"Profil Saya"** di sidebar
- URL: `http://localhost/perpuskigo/petugas/profile`

### 3. Test Edit Profile
✅ Update nama
✅ Update email (pastikan unique)
✅ Update nomor HP
✅ Update alamat
✅ Upload foto profil (JPG/PNG, max 2MB)

### 4. Test Change Password
✅ Input password lama yang benar
✅ Input password baru (min 8 karakter)
✅ Konfirmasi password baru
✅ Submit dan coba login dengan password baru

---

## Test Cases Validasi

### ✅ Test Upload Foto
- [ ] Upload foto JPG (valid)
- [ ] Upload foto PNG (valid)
- [ ] Upload foto > 2MB (harus error)
- [ ] Upload file TXT (harus error)
- [ ] Preview foto sebelum upload

### ✅ Test Email Validation
- [ ] Email format valid
- [ ] Email unique (tidak boleh sama dengan user lain)
- [ ] Email boleh sama dengan email sendiri (tidak diubah)

### ✅ Test Password Validation
- [ ] Password lama salah → Error
- [ ] Password baru < 8 karakter → Error
- [ ] Konfirmasi password tidak match → Error
- [ ] Password valid → Success

### ✅ Test UI/UX
- [ ] Foto profil muncul di header
- [ ] Preview foto real-time saat pilih file
- [ ] Alert success muncul setelah update
- [ ] Alert error muncul jika ada validasi error
- [ ] Form responsive di mobile

---

## Expected Results

### ✅ Setelah Update Profile:
```
✓ Alert success: "Profil berhasil diperbarui!"
✓ Data terupdate di database
✓ Foto profil muncul di header
✓ Foto lama terhapus (jika ada)
```

### ✅ Setelah Change Password:
```
✓ Alert success: "Password berhasil diubah!"
✓ Password lama tidak bisa digunakan
✓ Password baru bisa untuk login
✓ Password di-hash dengan aman
```

---

## Troubleshooting

### ❌ Foto tidak muncul?
Pastikan storage link sudah dibuat:
```bash
php artisan storage:link
```

### ❌ Upload foto error?
Cek permission folder:
```bash
chmod -R 775 storage/app/public
```

### ❌ Email "already taken"?
Email sudah digunakan user lain. Gunakan email berbeda.

### ❌ Password validation failed?
- Pastikan password lama benar
- Password baru minimal 8 karakter
- Konfirmasi password harus sama

---

## 🎉 Success Indicators

✅ Menu "Profil Saya" muncul di sidebar
✅ Halaman profile dapat diakses
✅ Form edit profile berfungsi
✅ Upload foto profil berhasil
✅ Change password berhasil
✅ Validasi error ditampilkan dengan benar
✅ Alert success/error muncul
✅ Responsive di mobile
