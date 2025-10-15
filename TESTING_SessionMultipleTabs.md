# 🧪 PANDUAN TESTING SESSION MULTIPLE TABS

**Panduan lengkap untuk testing apakah fix session multiple tabs berhasil**

---

## 🎯 YANG SUDAH DILAKUKAN

✅ **Konfigurasi sudah diupdate:**
1. ✅ `SESSION_DRIVER=database` (dari file)
2. ✅ `SESSION_SAME_SITE=null` (dari lax)
3. ✅ Config cache cleared
4. ✅ Application cache cleared
5. ✅ View cache cleared

---

## 🔄 LANGKAH SELANJUTNYA

### 1. Restart Laravel Server

**PENTING:** Anda HARUS restart server untuk menerapkan perubahan!

```bash
# Jika server masih running:
# 1. Tekan Ctrl+C untuk stop server
# 2. Start lagi dengan:
php artisan serve
```

**Expected Output:**
```
   INFO  Server running on [http://127.0.0.1:8000].

  Press Ctrl+C to stop the server
```

---

### 2. Clear Browser Cache & Cookies

**SANGAT PENTING:** Clear browser sebelum testing!

**Chrome/Edge:**
```
1. Tekan Ctrl+Shift+Delete
2. Pilih "All time"
3. Centang: ✓ Cookies and other site data
             ✓ Cached images and files
4. Klik "Clear data"
```

**Atau pakai DevTools:**
```
1. F12 (buka DevTools)
2. Tab "Application"
3. Storage → "Clear site data"
4. Klik "Clear site data"
```

---

## ✅ TEST CASE 1: Login Single Tab → Buka Tab Baru

### Langkah:
1. **Buka browser baru** (Incognito/Private lebih baik)
2. **Tab 1:** Akses `http://127.0.0.1:8000/admin/login`
3. **Login** dengan kredensial admin:
   - Email: `admin@perpuskigo.com`
   - Password: `password`
4. **✅ Expected:** Redirect ke `/admin/dashboard`
5. **Tab 2:** Buka tab baru → Ketik URL: `http://127.0.0.1:8000/admin/books`
6. **✅ Expected:** Halaman Books muncul (TIDAK redirect ke login)
7. **Tab 3:** Buka tab baru → Ketik URL: `http://127.0.0.1:8000/admin/users`
8. **✅ Expected:** Halaman Users muncul (TIDAK redirect ke login)

### Hasil Yang Diharapkan:
```
✅ PASS: Semua tab tetap login
❌ FAIL: Ada tab yang redirect ke login
```

---

## ✅ TEST CASE 2: Copy-Paste URL

### Langkah:
1. **Tab 1:** Login → Dashboard admin
2. **Copy URL** dari browser: `http://127.0.0.1:8000/admin/reports`
3. **Tab 2:** Buka tab baru → **Paste URL** di address bar → Enter
4. **✅ Expected:** Halaman Reports langsung muncul (TIDAK redirect ke login)

### Hasil Yang Diharapkan:
```
✅ PASS: URL langsung buka tanpa login ulang
❌ FAIL: Redirect ke halaman login
```

---

## ✅ TEST CASE 3: Right-Click Link → Open in New Tab

### Langkah:
1. **Tab 1:** Login → Dashboard admin
2. **Right-click** pada menu "Kelola Buku" (sidebar)
3. Pilih **"Open link in new tab"** atau **"Buka link di tab baru"**
4. **✅ Expected:** Tab baru terbuka dengan halaman Books (tetap login)

### Hasil Yang Diharapkan:
```
✅ PASS: Tab baru muncul dengan halaman yang benar
❌ FAIL: Tab baru redirect ke login
```

---

## ✅ TEST CASE 4: Multiple Tabs Sekaligus (Stress Test)

### Langkah:
1. **Tab 1:** Login sebagai Admin
2. **Buka 10 tab sekaligus** dengan menekan Ctrl+Click pada menu:
   - Dashboard
   - Kelola Buku
   - Kelola User
   - Perpanjangan
   - Laporan
   - (Ulangi sampai 10 tab)
3. **Switch** antar tab secara acak
4. **Refresh (F5)** beberapa tab
5. **✅ Expected:** Semua tab tetap login, tidak ada yang redirect ke login

### Hasil Yang Diharapkan:
```
✅ PASS: Semua 10 tab berfungsi normal
❌ FAIL: Ada tab yang logout atau error
```

---

## ✅ TEST CASE 5: Refresh Tab (F5)

### Langkah:
1. **Tab 1:** Login → Dashboard
2. **Tab 2:** Buka tab baru → Books page
3. **Tab 1:** Tekan **F5** (Refresh)
4. **✅ Expected:** Tab 1 tetap di Dashboard (tidak logout)
5. **Tab 2:** Tekan **F5** (Refresh)
6. **✅ Expected:** Tab 2 tetap di Books page (tidak logout)

### Hasil Yang Diharapkan:
```
✅ PASS: Refresh tidak menyebabkan logout
❌ FAIL: Logout setelah refresh
```

---

## ✅ TEST CASE 6: Back/Forward Button

### Langkah:
1. **Tab 1:** Login → Dashboard → Kelola Buku → Kelola User
2. Klik **Back button** (←) di browser 2x
3. **✅ Expected:** Kembali ke Dashboard (tetap login)
4. Klik **Forward button** (→) 2x
5. **✅ Expected:** Ke halaman Kelola User (tetap login)

### Hasil Yang Diharapkan:
```
✅ PASS: Back/Forward berfungsi normal
❌ FAIL: Logout atau redirect ke login
```

---

## ✅ TEST CASE 7: Bookmark

### Langkah:
1. **Tab 1:** Login → Buka halaman `/admin/books`
2. **Bookmark** halaman ini (Ctrl+D)
3. **Close browser** (tutup semua tab)
4. **Buka browser lagi**
5. **Klik bookmark** yang tadi dibuat
6. **Expected:**
   - Jika dalam 120 menit: ✅ Langsung buka halaman Books (tetap login)
   - Jika > 120 menit: ❌ Redirect ke login (session expired - NORMAL)

### Hasil Yang Diharapkan:
```
✅ PASS: Bookmark berfungsi (dalam waktu session valid)
❌ FAIL: Selalu redirect ke login (session hilang)
```

---

## ✅ TEST CASE 8: Cross-Role Access

### Langkah:
1. **Tab 1:** Login sebagai **Admin** → Dashboard admin
2. **Tab 2:** Buka tab baru → Akses `/petugas/dashboard`
3. **✅ Expected:** Redirect ke `/admin/dashboard` + error message (role mismatch)
4. **Tab 1:** Cek apakah **TETAP LOGIN** sebagai admin
5. **✅ Expected:** Tab 1 tetap login, tidak logout

### Hasil Yang Diharapkan:
```
✅ PASS: Role protection berfungsi, session tidak hilang
❌ FAIL: Logout dari semua tab
```

---

## ✅ TEST CASE 9: Logout dari 1 Tab

### Langkah:
1. **Tab 1:** Login → Dashboard
2. **Tab 2:** Buka tab baru → Books page
3. **Tab 3:** Buka tab baru → Users page
4. **Tab 1:** Klik **"Logout"**
5. **✅ Expected:** Tab 1 redirect ke login page
6. **Tab 2 & 3:** Refresh atau klik menu
7. **✅ Expected:** Tab 2 & 3 juga redirect ke login (logout global)

### Hasil Yang Diharapkan:
```
✅ PASS: Logout di 1 tab = logout di semua tab (behavior normal)
❌ FAIL: Tab lain tetap login (bug!)
```

---

## ✅ TEST CASE 10: Session Timeout

### Langkah:
1. **Tab 1:** Login → Dashboard
2. **Tab 2:** Buka tab baru → Books page
3. **Tunggu 120 menit** (atau ubah `SESSION_LIFETIME` di .env ke 1 menit untuk testing cepat)
4. **Tab 1:** Refresh (F5)
5. **✅ Expected:** Redirect ke login (session expired)
6. **Tab 2:** Refresh (F5)
7. **✅ Expected:** Redirect ke login (session expired)

### Hasil Yang Diharapkan:
```
✅ PASS: Session timeout berlaku di semua tab
❌ FAIL: Ada tab yang tetap login setelah timeout
```

---

## 🔍 CARA CEK SESSION DI DATABASE

### Option 1: Pakai phpMyAdmin
```
1. Buka http://localhost/phpmyadmin
2. Pilih database: perpuskigo
3. Klik tabel: sessions
4. Lihat data session
```

### Option 2: Pakai MySQL Command Line
```sql
-- Login ke MySQL
mysql -u root -p

-- Pilih database
USE perpuskigo;

-- Lihat semua session
SELECT * FROM sessions;

-- Lihat session spesifik user
SELECT * FROM sessions WHERE user_id = 1;

-- Lihat last activity
SELECT id, user_id, FROM_UNIXTIME(last_activity) as last_access 
FROM sessions;
```

### Expected Output:
```
+------------------+---------+--------------+-------------+------+
| id               | user_id | ip_address   | user_agent  | ... |
+------------------+---------+--------------+-------------+------+
| ABC123XYZ...     | 1       | 127.0.0.1    | Chrome/...  | ... |
+------------------+---------+--------------+-------------+------+

✅ PASS: Ada row session dengan user_id yang login
❌ FAIL: Tabel kosong atau session tidak tersimpan
```

---

## 🔍 CARA CEK COOKIE DI BROWSER

### Chrome/Edge DevTools:
```
1. F12 (buka DevTools)
2. Tab "Application"
3. Sidebar: Cookies → http://127.0.0.1:8000
4. Cari cookie: laravel_session
```

### Expected Cookie:
```
Name: laravel_session
Value: eyJpdiI6... (long encrypted string)
Domain: 127.0.0.1
Path: /
Expires: Session (jika tidak pakai remember me)
HttpOnly: ✓ (true)
Secure: (kosong - karena HTTP)
SameSite: None (atau kosong)

✅ PASS: Cookie ada dengan value yang valid
❌ FAIL: Cookie tidak ada atau expired
```

---

## 📊 CHECKLIST HASIL TEST

Centang (✓) jika test berhasil:

- [ ] ✅ Test 1: Login → Tab baru (tetap login)
- [ ] ✅ Test 2: Copy-paste URL (tetap login)
- [ ] ✅ Test 3: Right-click → New tab (tetap login)
- [ ] ✅ Test 4: 10 tabs sekaligus (semua login)
- [ ] ✅ Test 5: Refresh tab (tetap login)
- [ ] ✅ Test 6: Back/Forward button (tetap login)
- [ ] ✅ Test 7: Bookmark (tetap login)
- [ ] ✅ Test 8: Cross-role access (session persisten)
- [ ] ✅ Test 9: Logout 1 tab (semua logout)
- [ ] ✅ Test 10: Session timeout (semua logout)

**Score:** ____/10

**Status:**
- ✅ 10/10 = PERFECT! Session multiple tabs berhasil 100%
- ✅ 8-9/10 = GOOD! Masih ada minor issue
- ⚠️ 5-7/10 = NEED FIX! Masih ada masalah
- ❌ <5/10 = FAIL! Perlu troubleshooting

---

## 🐛 TROUBLESHOOTING

### Jika Test Masih FAIL:

#### 1. **Pastikan Server Sudah Direstart**
```bash
# Stop server (Ctrl+C)
php artisan serve
```

#### 2. **Pastikan .env Sudah Benar**
```bash
# Cek nilai SESSION_DRIVER
php artisan tinker
>>> config('session.driver')
=> "database"  // ✅ Harus database

>>> config('session.same_site')
=> null  // ✅ Harus null
```

#### 3. **Clear Semua Cache Lagi**
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

#### 4. **Cek Tabel Sessions**
```sql
SELECT COUNT(*) FROM sessions;
-- Harus ada session setelah login
```

#### 5. **Test dengan Browser Berbeda**
```
- Chrome: Incognito mode
- Firefox: Private window
- Edge: InPrivate mode
```

#### 6. **Cek Laravel Log**
```bash
# Buka log file
tail -f storage/logs/laravel.log

# Cari error
grep -i "session\|error" storage/logs/laravel.log
```

---

## 📞 SUPPORT

Jika masih ada masalah setelah testing:
1. Cek file `BUGFIX_SessionMultipleTabs.md` (dokumentasi lengkap)
2. Cek Laravel log: `storage/logs/laravel.log`
3. Cek browser console (F12 → Console)
4. Cek network request (F12 → Network)

---

## 🎉 EXPECTED RESULT

Setelah fix ini, Anda seharusnya bisa:
- ✅ Login di 1 tab
- ✅ Buka 10+ tab sekaligus
- ✅ Semua tab tetap login
- ✅ Copy-paste URL langsung buka
- ✅ Bookmark langsung buka
- ✅ Refresh tidak logout
- ✅ Back/Forward tidak logout
- ✅ Session persisten di database
- ✅ Logout di 1 tab = logout semua (normal behavior)

**STATUS: SESSION MULTIPLE TABS SUPPORT READY! 🎊**

---

**Testing Guide by:** GitHub Copilot  
**Date:** 14 Oktober 2025
