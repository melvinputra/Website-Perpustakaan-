<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\User;
use App\Models\Borrowing;
use App\Models\ExtensionRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalBooks = Book::count();
        $totalUsers = User::where('role', '!=', 'admin')->count();
        $totalBorrowings = Borrowing::count();
        $pendingBorrowings = Borrowing::where('status', 'pending')->count();

        return view('admin.dashboard', compact('totalBooks', 'totalUsers', 'totalBorrowings', 'pendingBorrowings'));
    }

    // Books Management
    public function books()
    {
        $books = Book::latest()->paginate(10);
        return view('admin.books.index', compact('books'));
    }

    public function createBook()
    {
        return view('admin.books.create');
    }

    public function storeBook(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|unique:books,isbn',
            'publisher' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'stock' => 'required|integer|min:0',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|max:2048',
        ]);

        $validated['available'] = $validated['stock'];

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        Book::create($validated);
        return redirect()->route('admin.books')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function editBook(Book $book)
    {
        return view('admin.books.edit', compact('book'));
    }

    public function updateBook(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|unique:books,isbn,' . $book->id,
            'publisher' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'stock' => 'required|integer|min:0',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|max:2048',
        ]);

        // Update available based on stock change
        $stockDiff = $validated['stock'] - $book->stock;
        $validated['available'] = max(0, $book->available + $stockDiff);

        if ($request->hasFile('cover_image')) {
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $book->update($validated);
        return redirect()->route('admin.books')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroyBook(Book $book)
    {
        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }
        $book->delete();
        return redirect()->route('admin.books')->with('success', 'Buku berhasil dihapus.');
    }

    // Users Management
    public function users()
    {
        $users = User::where('role', '!=', 'admin')->latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function createUser()
    {
        return view('admin.users.create');
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:petugas,anggota',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        if ($validated['role'] === 'anggota') {
            $validated['membership_date'] = now();
        }

        User::create($validated);
        return redirect()->route('admin.users')->with('success', 'User berhasil ditambahkan.');
    }

    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6|confirmed',
            'role' => 'required|in:petugas,anggota',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);
        return redirect()->route('admin.users')->with('success', 'User berhasil diperbarui.');
    }

    public function destroyUser(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User berhasil dihapus.');
    }

    // Reports
    public function reports(Request $request)
    {
        $month = $request->input('month', now()->format('Y-m'));
        
        $borrowings = Borrowing::with(['user', 'book', 'processedBy'])
            ->whereYear('borrow_date', '=', date('Y', strtotime($month)))
            ->whereMonth('borrow_date', '=', date('m', strtotime($month)))
            ->latest()
            ->get();

        $mostBorrowedBooks = Book::withCount(['borrowings' => function ($query) use ($month) {
            $query->whereYear('borrow_date', '=', date('Y', strtotime($month)))
                  ->whereMonth('borrow_date', '=', date('m', strtotime($month)));
        }])
        ->orderBy('borrowings_count', 'desc')
        ->take(10)
        ->get();

        return view('admin.reports', compact('borrowings', 'mostBorrowedBooks', 'month'));
    }

    // Extension Requests Management
    public function extensions(Request $request)
    {
        $query = ExtensionRequest::with(['borrowing.book', 'user', 'processedBy']);
        
        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        
        $extensions = $query->latest()->paginate(15);
        
        // Count statistics
        $pendingCount = ExtensionRequest::where('status', 'pending')->count();
        $approvedCount = ExtensionRequest::where('status', 'approved')->count();
        $rejectedCount = ExtensionRequest::where('status', 'rejected')->count();
        
        return view('admin.extensions.index', compact('extensions', 'pendingCount', 'approvedCount', 'rejectedCount'));
    }

    public function approveExtension($id)
    {
        $extension = ExtensionRequest::with('borrowing')->findOrFail($id);
        
        if ($extension->status !== 'pending') {
            return back()->with('error', 'Permintaan perpanjangan ini sudah diproses.');
        }
        
        $borrowing = $extension->borrowing;
        
        // Validasi: peminjaman harus masih approved dan belum dikembalikan
        if ($borrowing->status !== 'approved' || $borrowing->return_date !== null) {
            return back()->with('error', 'Peminjaman ini tidak dapat diperpanjang karena sudah dikembalikan atau batal.');
        }
        
        // Update due_date dengan menambahkan hari yang diminta
        $newDueDate = Carbon::parse($borrowing->due_date)->addDays($extension->requested_days);
        
        $borrowing->update([
            'due_date' => $newDueDate,
        ]);
        
        // Update extension request status
        $extension->update([
            'status' => 'approved',
            'processed_by' => auth()->id(),
            'processed_at' => now(),
        ]);
        
        return back()->with('success', 'Permintaan perpanjangan disetujui. Tanggal jatuh tempo baru: ' . $newDueDate->format('d/m/Y'));
    }

    public function rejectExtension(Request $request, $id)
    {
        $extension = ExtensionRequest::findOrFail($id);
        
        if ($extension->status !== 'pending') {
            return back()->with('error', 'Permintaan perpanjangan ini sudah diproses.');
        }
        
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);
        
        $extension->update([
            'status' => 'rejected',
            'processed_by' => auth()->id(),
            'processed_at' => now(),
            'rejection_reason' => $validated['rejection_reason'],
        ]);
        
        return back()->with('success', 'Permintaan perpanjangan ditolak.');
    }
}
