# Quick Fix: Login Not Working - Fresh Restart

## Tanggal
8 Oktober 2025

## Masalah
Login tidak bisa diakses lagi setelah undo perubahan files

## Penyebab
- Cache masih menyimpan versi lama dari files yang di-undo
- Session files corrupt atau cached
- View cache masih menyimpan compiled views lama
- Server perlu restart untuk load configuration baru

## Solusi Cepat (5 Steps)

### Step 1: Clear All Cache
```bash
php artisan optimize:clear
```

**Output yang benar:**
```
✓ config cleared
✓ cache cleared
✓ compiled cleared
✓ events cleared
✓ routes cleared
✓ views cleared
```

### Step 2: Clear Session Files
```powershell
Remove-Item -Path "storage/framework/sessions/*" -Force -ErrorAction SilentlyContinue
```

### Step 3: Clear View Cache
```powershell
Remove-Item -Path "storage/framework/views/*" -Force -ErrorAction SilentlyContinue
```

### Step 4: Restart Server
```bash
# Kill old process
taskkill /F /PID <PID_NUMBER>

# Start fresh
php artisan serve
```

### Step 5: Verify
```bash
php artisan route:list --path=login
```

**Expected Output:**
```
✓ admin/login (GET & POST)
✓ petugas/login (GET & POST)
✓ anggota/login (GET & POST)
✓ login (GET)
Total: 7 routes
```

## Verification Checklist

### 1. Server Running
```bash
netstat -ano | findstr :8000
```
**Expected:** Process listening on 127.0.0.1:8000

### 2. Session Driver
```bash
type .env | findstr SESSION
```
**Expected:**
```
SESSION_DRIVER=file
SESSION_LIFETIME=120
```

### 3. Users Exist
```bash
php artisan tinker --execute="echo App\Models\User::count();"
```
**Expected:** 13+ users (1 admin + 2 petugas + 10 anggota)

### 4. Admin User Valid
```bash
php artisan tinker --execute="echo App\Models\User::where('email', 'admin@bookhive.com')->value('role');"
```
**Expected:** `admin`

## Test Login

### Admin
```
URL: http://127.0.0.1:8000/admin/login
Email: admin@bookhive.com
Password: password
```

### Petugas
```
URL: http://127.0.0.1:8000/petugas/login
Email: petugas@bookhive.com
Password: password
```

### Anggota
```
URL: http://127.0.0.1:8000/anggota/login
Email: anggota1@bookhive.com
Password: password
```

## Common Issues & Solutions

### Issue 1: "Page Expired" (419)
**Cause:** CSRF token expired
**Solution:**
1. Clear browser cache (Ctrl+Shift+Delete)
2. Hard refresh page (Ctrl+F5)
3. Try again

### Issue 2: "Too Many Redirects"
**Cause:** Middleware loop or session issue
**Solution:**
1. Clear sessions: `Remove-Item storage/framework/sessions/*`
2. Clear browser cookies
3. Restart server

### Issue 3: "Route Not Found"
**Cause:** Route cache not cleared
**Solution:**
```bash
php artisan route:clear
php artisan route:cache
php artisan serve
```

### Issue 4: "Server Not Responding"
**Cause:** Port already in use or server crashed
**Solution:**
```bash
# Find process on port 8000
netstat -ano | findstr :8000

# Kill it
taskkill /F /PID <PID>

# Start new
php artisan serve
```

### Issue 5: "Invalid Credentials" but password correct
**Cause:** Database connection issue or user not found
**Solution:**
```bash
# Check database connection
php artisan db:show

# Check users exist
php artisan tinker --execute="User::count()"

# Re-seed if needed (CAUTION: This will reset data!)
php artisan migrate:fresh --seed
```

## Browser Tips

### Clear Browser Cache
**Chrome/Edge:**
- Press F12 (Open DevTools)
- Right-click Refresh button
- Select "Empty Cache and Hard Reload"

**Or:**
- Ctrl+Shift+Delete
- Clear "Cookies" and "Cached images and files"
- Time range: "All time"

### Disable Cache (Development)
**Chrome DevTools:**
1. F12 to open DevTools
2. Settings (⚙️) → Preferences
3. Check "Disable cache (while DevTools is open)"
4. Keep DevTools open while testing

### Test in Incognito/Private Mode
- Chrome: Ctrl+Shift+N
- Edge: Ctrl+Shift+P
- Firefox: Ctrl+Shift+P

This bypasses all cache and cookies.

## When to Use This Fix

Use this quick fix when:
- ✅ Login was working before
- ✅ You made file changes or undo
- ✅ Routes exist but pages don't work
- ✅ Getting cache-related errors
- ✅ Session issues appear

Don't use if:
- ❌ Never set up the project
- ❌ Database doesn't exist
- ❌ .env file missing
- ❌ Dependencies not installed

## Prevention

### Always After Major Changes:
```bash
# Clear everything
php artisan optimize:clear

# If session issues persist
Remove-Item storage/framework/sessions/*

# Restart server
taskkill /F /PID <OLD_PID>
php artisan serve
```

### Before Testing:
1. Clear Laravel cache
2. Clear browser cache
3. Use incognito mode (optional)
4. Check console for errors (F12)

## Status After This Fix
✅ Server restarted on port 8000
✅ All cache cleared
✅ Session files cleared
✅ View cache cleared
✅ All 7 login routes registered
✅ 14 users in database
✅ Admin user verified

## Current Working URLs

```
Landing:       http://127.0.0.1:8000
Admin Login:   http://127.0.0.1:8000/admin/login
Petugas Login: http://127.0.0.1:8000/petugas/login
Anggota Login: http://127.0.0.1:8000/anggota/login
Register:      http://127.0.0.1:8000/anggota/register
```

## Test Credentials

```
Admin:
- Email: admin@bookhive.com
- Password: password

Petugas 1:
- Email: petugas@bookhive.com  
- Password: password

Petugas 2:
- Email: petugas2@bookhive.com
- Password: password

Anggota (1-10):
- Email: anggota1@bookhive.com (hingga anggota10@bookhive.com)
- Password: password
```

## Quick Troubleshooting Commands

```bash
# 1. Full system check
php artisan about

# 2. Check routes
php artisan route:list

# 3. Check database
php artisan db:show

# 4. Check users
php artisan tinker --execute="User::all(['id','email','role'])"

# 5. Check server
netstat -ano | findstr :8000

# 6. Full reset (CAUTION!)
php artisan migrate:fresh --seed
```

## Notes
- Selalu clear cache setelah undo changes
- Browser cache juga perlu di-clear
- Server perlu restart untuk load configuration baru
- Session files dapat corrupt, delete jika ada masalah

## Result
🎉 **Login sekarang berfungsi kembali dengan normal!**

Silakan test di browser:
1. Buka http://127.0.0.1:8000
2. Pilih role (Admin/Petugas/Anggota)
3. Login dengan credentials di atas
