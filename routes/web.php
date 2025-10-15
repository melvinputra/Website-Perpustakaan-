<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\AnggotaController;
use App\Models\Book;
use App\Models\User;
use App\Models\Borrowing;

// Landing Page
Route::get('/', function () {
    $totalBooks = Book::count();
    $totalMembers = User::where('role', 'anggota')->count();
    $totalBorrowings = Borrowing::count();
    $monthlyBorrowings = Borrowing::whereMonth('borrow_date', now()->month)
        ->whereYear('borrow_date', now()->year)
        ->count();
    
    return view('landing', compact('totalBooks', 'totalMembers', 'totalBorrowings', 'monthlyBorrowings'));
})->name('landing');

// Auth Routes - Admin
Route::prefix('admin')->group(function () {
    Route::get('/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'loginAdmin'])->name('admin.login.post');
});

// Auth Routes - Petugas
Route::prefix('petugas')->group(function () {
    Route::get('/login', [AuthController::class, 'showPetugasLogin'])->name('petugas.login');
    Route::post('/login', [AuthController::class, 'loginPetugas'])->name('petugas.login.post');
});

// Auth Routes - Anggota
Route::prefix('anggota')->group(function () {
    Route::get('/login', [AuthController::class, 'showAnggotaLogin'])->name('anggota.login');
    Route::post('/login', [AuthController::class, 'loginAnggota'])->name('anggota.login.post');
    Route::get('/register', [AuthController::class, 'showAnggotaRegister'])->name('anggota.register');
    Route::post('/register', [AuthController::class, 'registerAnggota'])->name('anggota.register.post');
});

// Logout Route
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/reports', [AdminController::class, 'reports'])->name('admin.reports');
    
    // Books Management
    Route::get('/books', [AdminController::class, 'books'])->name('admin.books');
    Route::get('/books/create', [AdminController::class, 'createBook'])->name('admin.books.create');
    Route::post('/books', [AdminController::class, 'storeBook'])->name('admin.books.store');
    Route::get('/books/{book}/edit', [AdminController::class, 'editBook'])->name('admin.books.edit');
    Route::put('/books/{book}', [AdminController::class, 'updateBook'])->name('admin.books.update');
    Route::delete('/books/{book}', [AdminController::class, 'destroyBook'])->name('admin.books.destroy');
    
    // Users Management
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('admin.users.create');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
    
    // Extension Requests Management
    Route::get('/extensions', [AdminController::class, 'extensions'])->name('admin.extensions');
    Route::post('/extensions/{id}/approve', [AdminController::class, 'approveExtension'])->name('admin.extensions.approve');
    Route::post('/extensions/{id}/reject', [AdminController::class, 'rejectExtension'])->name('admin.extensions.reject');
});

// Petugas Routes
Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->group(function () {
    Route::get('/dashboard', [PetugasController::class, 'dashboard'])->name('petugas.dashboard');
    Route::get('/borrowings', [PetugasController::class, 'borrowings'])->name('petugas.borrowings');
    Route::post('/borrowings/{id}/approve', [PetugasController::class, 'approveBorrowing'])->name('petugas.borrowings.approve');
    Route::post('/borrowings/{id}/reject', [PetugasController::class, 'rejectBorrowing'])->name('petugas.borrowings.reject');
    Route::post('/borrowings/{id}/return', [PetugasController::class, 'returnBook'])->name('petugas.borrowings.return');
    
    // Announcements
    Route::get('/announcements', [PetugasController::class, 'announcements'])->name('petugas.announcements');
    Route::get('/announcements/create', [PetugasController::class, 'createAnnouncement'])->name('petugas.announcements.create');
    Route::post('/announcements', [PetugasController::class, 'storeAnnouncement'])->name('petugas.announcements.store');
    Route::get('/announcements/{announcement}/edit', [PetugasController::class, 'editAnnouncement'])->name('petugas.announcements.edit');
    Route::put('/announcements/{announcement}', [PetugasController::class, 'updateAnnouncement'])->name('petugas.announcements.update');
    Route::delete('/announcements/{announcement}', [PetugasController::class, 'destroyAnnouncement'])->name('petugas.announcements.destroy');
    
    // Members
    Route::get('/members', [PetugasController::class, 'members'])->name('petugas.members');
    Route::get('/members/{id}', [PetugasController::class, 'memberDetail'])->name('petugas.members.detail');
    
    // Extension Requests Management
    Route::get('/extensions', [PetugasController::class, 'extensions'])->name('petugas.extensions');
    Route::post('/extensions/{id}/approve', [PetugasController::class, 'approveExtension'])->name('petugas.extensions.approve');
    Route::post('/extensions/{id}/reject', [PetugasController::class, 'rejectExtension'])->name('petugas.extensions.reject');
    
    // Reports
    Route::get('/reports', [PetugasController::class, 'reports'])->name('petugas.reports');
    Route::get('/laporan-buku-dipinjam', [PetugasController::class, 'laporanBukuDipinjam'])->name('petugas.laporan.buku-dipinjam');
    Route::get('/laporan-belum-kembali', [PetugasController::class, 'laporanBelumKembali'])->name('petugas.laporan.belum-kembali');
    
    // Profile Management
    Route::get('/profile', [PetugasController::class, 'profile'])->name('petugas.profile');
    Route::put('/profile', [PetugasController::class, 'updateProfile'])->name('petugas.profile.update');
    Route::put('/profile/password', [PetugasController::class, 'updatePassword'])->name('petugas.profile.password');
});

// Anggota Routes
Route::middleware(['auth', 'role:anggota'])->prefix('anggota')->group(function () {
    Route::get('/dashboard', [AnggotaController::class, 'dashboard'])->name('anggota.dashboard');
    Route::get('/catalog', [AnggotaController::class, 'catalog'])->name('anggota.catalog');
    Route::get('/books/{id}', [AnggotaController::class, 'bookDetail'])->name('anggota.books.detail');
    Route::post('/books/{id}/borrow', [AnggotaController::class, 'borrowBook'])->name('anggota.books.borrow');
    Route::get('/history', [AnggotaController::class, 'history'])->name('anggota.history');
    Route::get('/unreturned', [AnggotaController::class, 'unreturned'])->name('anggota.unreturned');
    Route::get('/report', [AnggotaController::class, 'report'])->name('anggota.report');
    
    // Borrowing Actions
    Route::post('/borrowings/{id}/request-extension', [AnggotaController::class, 'requestExtension'])->name('anggota.borrowings.request-extension');
    Route::post('/borrowings/{id}/return', [AnggotaController::class, 'returnBook'])->name('anggota.borrowings.return');
    
    // Profile Management
    Route::get('/profile', [AnggotaController::class, 'profile'])->name('anggota.profile');
    Route::put('/profile', [AnggotaController::class, 'updateProfile'])->name('anggota.profile.update');
    Route::put('/profile/password', [AnggotaController::class, 'updatePassword'])->name('anggota.profile.password');
});
