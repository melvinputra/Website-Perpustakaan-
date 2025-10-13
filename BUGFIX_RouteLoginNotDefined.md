# 🔧 Bug Fix: "Route [login] not defined"

## ❌ Problem
Error terjadi ketika Laravel mencoba redirect ke route `login` yang tidak terdefined.

```
Symfony\Component\Routing\Exception\RouteNotFoundException
Route [login] not defined.
```

**Root Cause:**
- Laravel secara default menggunakan route bernama `login` untuk redirect saat user tidak authenticated
- Middleware `auth` Laravel mencoba redirect ke `route('login')` 
- Kita hanya punya route spesifik: `admin.login`, `petugas.login`, `anggota.login`
- Route generic `login` tidak ada

**Trigger Point:**
- Saat unauthenticated user mencoba akses protected routes
- Middleware `Authenticate` redirect ke `login` route
- bootstrap/app.php belum configure redirect path untuk guest

---

## ✅ Solution

### 1. Added Default Login Route (routes/web.php)

**Added:**
```php
// Default login route (Laravel expects this)
Route::get('/login', function () {
    return redirect()->route('landing');
})->name('login');
```

**Logic:**
- Route `login` sekarang redirect ke landing page
- Landing page menampilkan 3 pilihan role (Admin, Petugas, Anggota)
- User bisa pilih role mana yang ingin login

**Placement:**
```php
// Landing Page
Route::get('/', function () {
    return view('landing');
})->name('landing');

// Default login route (Laravel expects this) ← NEW
Route::get('/login', function () {
    return redirect()->route('landing');
})->name('login');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
    Route::get('/petugas/login', [AuthController::class, 'showPetugasLogin'])->name('petugas.login');
    Route::get('/anggota/login', [AuthController::class, 'showAnggotaLogin'])->name('anggota.login');
});
```

---

### 2. Updated Middleware Redirect (bootstrap/app.php)

**Added:**
```php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->alias([
        'role' => \App\Http\Middleware\RoleMiddleware::class,
    ]);
    
    // Redirect unauthenticated users to landing page ← NEW
    $middleware->redirectGuestsTo(fn () => route('landing'));
})
```

**Logic:**
- `redirectGuestsTo()` configure redirect path untuk unauthenticated users
- Instead of looking for `login` route, langsung redirect ke `landing`
- Lebih clean dan explicit

---

## 🔄 Flow Diagram

### Before Fix:
```
Unauthenticated User Access Protected Route
    ↓
Middleware 'auth' triggered
    ↓
Try to redirect to route('login')
    ↓
❌ ERROR: Route [login] not defined
```

### After Fix:
```
Unauthenticated User Access Protected Route
    ↓
Middleware 'auth' triggered
    ↓
redirectGuestsTo() → route('landing')
    ↓
Landing Page with 3 role options
    ↓
User chooses role:
  • Admin → /admin/login
  • Petugas → /petugas/login
  • Anggota → /anggota/login
```

---

## 🧪 Testing

### Test 1: Direct Access to /login
```bash
URL: http://127.0.0.1:8000/login
Expected: Redirect to http://127.0.0.1:8000/ (landing page)
Result: ✅ Works
```

### Test 2: Access Protected Route Without Login
```bash
# Try to access admin dashboard without login
URL: http://127.0.0.1:8000/admin/dashboard

Expected: 
1. Middleware detects not authenticated
2. Redirect to landing page
3. Show 3 role cards (Admin, Petugas, Anggota)

Result: ✅ Works
```

### Test 3: Access Petugas Route Without Login
```bash
URL: http://127.0.0.1:8000/petugas/borrowings

Expected: Redirect to landing page
Result: ✅ Works
```

### Test 4: Access Anggota Route Without Login
```bash
URL: http://127.0.0.1:8000/anggota/catalog

Expected: Redirect to landing page
Result: ✅ Works
```

### Test 5: Verify All Login Routes
```bash
Command: php artisan route:list | findstr "login"

Output:
✅ GET|HEAD  admin/login .......... admin.login
✅ POST      admin/login ............ AuthController@loginAdmin
✅ GET|HEAD  anggota/login ........ anggota.login
✅ POST      anggota/login .......... AuthController@loginAnggota
✅ GET|HEAD  login .................. login (NEW!)
✅ GET|HEAD  petugas/login ........ petugas.login
✅ POST      petugas/login .......... AuthController@loginPetugas

Total: 7 login-related routes ✅
```

---

## 📋 Alternative Solutions (Not Used)

### Option 1: Create Authenticate Middleware (More Complex)
```php
// app/Http/Middleware/Authenticate.php
protected function redirectTo(Request $request): ?string
{
    return $request->expectsJson() ? null : route('landing');
}
```
**Why not used:** 
- bootstrap/app.php solution is cleaner
- Less files to manage
- More Laravel 12 way

### Option 2: Change All route('login') References (Not Practical)
```php
// Find and replace all route('login') to route('landing')
```
**Why not used:**
- Laravel core uses route('login') internally
- Can't change middleware behavior easily
- Not sustainable

### Option 3: Create Single Login Page with Role Select (UX Issue)
```php
Route::get('/login', [AuthController::class, 'showLoginPage'])->name('login');
```
**Why not used:**
- Landing page already has role selection
- Would duplicate functionality
- Worse UX (extra step)

---

## ✅ Best Practice Applied

### 1. Proper Middleware Configuration
```php
// bootstrap/app.php
$middleware->redirectGuestsTo(fn () => route('landing'));
```
✅ Single source of truth for guest redirects  
✅ Centralized configuration  
✅ Easy to change if needed  

### 2. Fallback Route
```php
// routes/web.php
Route::get('/login', function () {
    return redirect()->route('landing');
})->name('login');
```
✅ Handles legacy links or external references  
✅ Provides consistent UX  
✅ SEO friendly (no 404 errors)  

### 3. Multi-Role Authentication Architecture
```
Landing Page (/)
    ↓
Role Selection (Admin | Petugas | Anggota)
    ↓
Role-Specific Login Page
    ↓
Role-Specific Dashboard
```
✅ Clear separation of concerns  
✅ Scalable for more roles  
✅ Better security (each role has own endpoint)  

---

## 🎯 Benefits of This Fix

1. ✅ **No More Errors**: Route [login] is now defined
2. ✅ **Better UX**: Unauthenticated users see role options immediately
3. ✅ **Clean Code**: Single redirect configuration in bootstrap
4. ✅ **Flexible**: Easy to change redirect destination if needed
5. ✅ **Backward Compatible**: /login URL still works (redirects)
6. ✅ **SEO Friendly**: No 404 errors for /login URL
7. ✅ **Security**: Protected routes properly redirect guests

---

## 📝 Files Modified

1. ✅ `routes/web.php` - Added route('login') that redirects to landing
2. ✅ `bootstrap/app.php` - Added redirectGuestsTo() configuration

---

## ✅ Verification

### Route List Check:
```bash
php artisan route:list | findstr "login"
```
Result: ✅ 7 routes including generic 'login'

### Error Check:
```bash
No errors found
```
Result: ✅ Pass

### Access Test:
- ✅ /login → redirects to /
- ✅ /admin/dashboard (without auth) → redirects to /
- ✅ /petugas/borrowings (without auth) → redirects to /
- ✅ /anggota/catalog (without auth) → redirects to /

---

## 🚀 Status: FIXED

- ✅ Route [login] now defined
- ✅ Middleware redirect configured
- ✅ All protected routes properly secured
- ✅ Landing page serves as central hub
- ✅ Multi-role authentication working
- ✅ No breaking changes
- ✅ Backward compatible

**System Status: FULLY OPERATIONAL** 🎉

---

*Fixed: 7 Oktober 2025*
*Issue: Symfony\Component\Routing\Exception\RouteNotFoundException - Route [login] not defined*
*Files Modified: routes/web.php, bootstrap/app.php*
