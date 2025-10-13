<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Announcement;

class AnggotaController extends Controller
{
    public function dashboard()
    {
        $announcements = Announcement::where('is_active', true)
            ->latest()
            ->take(3)
            ->get();

        $activeBorrowings = Borrowing::with('book')
            ->where('user_id', auth()->id())
            ->where('status', 'approved')
            ->count();

        $pendingRequests = Borrowing::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->count();

        return view('anggota.dashboard', compact('announcements', 'activeBorrowings', 'pendingRequests'));
    }

    // Catalog
    public function catalog(Request $request)
    {
        $query = Book::query();

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }

        $books = $query->latest()->paginate(12);
        $categories = Book::distinct()->pluck('category');

        return view('anggota.catalog', compact('books', 'categories'));
    }

    public function bookDetail($id)
    {
        $book = Book::findOrFail($id);
        return view('anggota.book-detail', compact('book'));
    }

    // Borrowing Request
    public function borrowBook(Request $request, $id)
    {
        $book = Book::findOrFail($id);
        
        if ($book->available < 1) {
            return back()->with('error', 'Buku tidak tersedia untuk dipinjam.');
        }

        // Check if user already has pending or active borrowing for this book
        $existingBorrowing = Borrowing::where('user_id', auth()->id())
            ->where('book_id', $book->id)
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($existingBorrowing) {
            return back()->with('error', 'Anda sudah memiliki permintaan peminjaman untuk buku ini.');
        }

        $validated = $request->validate([
            'due_date' => 'required|date|after:today',
            'terms_accepted' => 'required|accepted',
        ], [
            'terms_accepted.required' => 'Anda harus menyetujui syarat dan ketentuan.',
            'terms_accepted.accepted' => 'Anda harus menyetujui syarat dan ketentuan.',
        ]);

        // Create borrowing request with notification
        $borrowing = Borrowing::create([
            'user_id' => auth()->id(),
            'book_id' => $book->id,
            'borrow_date' => now(),
            'due_date' => $validated['due_date'],
            'status' => 'pending',
            'terms_accepted' => true,
            'notified_at' => now(), // Mark as notified
        ]);

        return back()->with('success', 'Permintaan peminjaman berhasil dikirim. Petugas akan segera memproses permintaan Anda.');
    }

    // Borrowing Request (old method - keeping for compatibility)
    public function requestBorrowing(Request $request, Book $book)
    {
        if ($book->available < 1) {
            return back()->with('error', 'Buku tidak tersedia untuk dipinjam.');
        }

        // Check if user already has pending or active borrowing for this book
        $existingBorrowing = Borrowing::where('user_id', auth()->id())
            ->where('book_id', $book->id)
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($existingBorrowing) {
            return back()->with('error', 'Anda sudah memiliki permintaan peminjaman untuk buku ini.');
        }

        $validated = $request->validate([
            'due_date' => 'required|date|after:today',
            'terms_accepted' => 'required|accepted',
        ], [
            'terms_accepted.required' => 'Anda harus menyetujui syarat dan ketentuan.',
            'terms_accepted.accepted' => 'Anda harus menyetujui syarat dan ketentuan.',
        ]);

        // Create borrowing request with notification
        $borrowing = Borrowing::create([
            'user_id' => auth()->id(),
            'book_id' => $book->id,
            'borrow_date' => now(),
            'due_date' => $validated['due_date'],
            'status' => 'pending',
            'terms_accepted' => true,
            'notified_at' => now(), // Mark as notified
        ]);

        return back()->with('success', 'Permintaan peminjaman berhasil dikirim. Petugas akan segera memproses permintaan Anda.');
    }

    // Borrowing History
    public function history()
    {
        $borrowings = Borrowing::with('book')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('anggota.history', compact('borrowings'));
    }

    // Reports
    public function report(Request $request)
    {
        $month = $request->input('month', now()->format('Y-m'));
        $year = $request->input('year', now()->format('Y'));
        
        $query = Borrowing::with('book')
            ->where('user_id', auth()->id());

        if ($month) {
            $query->whereYear('borrow_date', '=', $year)
                  ->whereMonth('borrow_date', '=', date('m', strtotime($month)));
        }

        $borrowings = $query->get();

        // Statistics
        $totalBorrowed = $borrowings->count();
        $totalReturned = $borrowings->where('status', 'returned')->count();
        $totalUnreturned = $borrowings->whereIn('status', ['pending', 'approved'])->count();

        return view('anggota.report', compact('borrowings', 'totalBorrowed', 'totalReturned', 'totalUnreturned', 'month', 'year'));
    }

    public function unreturned()
    {
        $borrowings = Borrowing::with('book')
            ->where('user_id', auth()->id())
            ->where('status', 'approved')
            ->latest()
            ->get();

        return view('anggota.unreturned', compact('borrowings'));
    }
}
