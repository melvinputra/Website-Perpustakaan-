@extends('layouts.anggota')

@section('title', 'Katalog Buku')

@section('content')
<div class="hero-section">
    <div class="container">
        <h1><i class="fas fa-book"></i> Katalog Buku</h1>
        <p class="lead">Temukan dan pinjam buku favorit Anda</p>
    </div>
</div>

<div class="container">
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('anggota.catalog') }}" method="GET" class="row g-3">
                <div class="col-md-5">
                    <input type="text" name="search" class="form-control" placeholder="Cari judul, penulis, atau ISBN..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <select name="category" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        @forelse($books as $book)
        <div class="col-md-3 mb-4">
            <div class="card book-card">
                @if($book->cover_image)
                    <img src="{{ asset('storage/' . $book->cover_image) }}" class="card-img-top book-cover" alt="{{ $book->title }}">
                @else
                    <div class="book-cover bg-secondary d-flex align-items-center justify-content-center">
                        <i class="fas fa-book fa-5x text-white"></i>
                    </div>
                @endif
                <div class="card-body">
                    <div class="mb-2">
                        <span class="badge bg-secondary">ID: {{ $book->id }}</span>
                    </div>
                    <h6 class="card-title">{{ Str::limit($book->title, 40) }}</h6>
                    <p class="card-text small text-muted mb-1">
                        <i class="fas fa-user"></i> {{ $book->author }}
                    </p>
                    <p class="card-text small mb-2">
                        <span class="badge bg-info">{{ $book->category }}</span>
                        <span class="badge bg-{{ $book->available > 0 ? 'success' : 'danger' }}">
                            {{ $book->available > 0 ? 'Tersedia: ' . $book->available : 'Tidak Tersedia' }}
                        </span>
                    </p>
                    <a href="{{ route('anggota.book.detail', $book) }}" class="btn btn-success btn-sm w-100">
                        <i class="fas fa-eye"></i> Lihat Detail
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle"></i> Tidak ada buku ditemukan
            </div>
        </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $books->links() }}
    </div>
</div>
@endsection
