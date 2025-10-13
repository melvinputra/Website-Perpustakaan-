@extends('layouts.anggota')

@section('title', 'Riwayat Peminjaman')

@section('content')
<div class="hero-section">
    <div class="container">
        <h1><i class="fas fa-history"></i> Riwayat Peminjaman</h1>
        <p class="lead">Lihat semua aktivitas peminjaman buku Anda</p>
    </div>
</div>

<div class="container">
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-success">
                        <tr>
                            <th>No</th>
                            <th>ID Buku</th>
                            <th>Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($borrowings as $borrowing)
                        <tr>
                            <td>{{ $loop->iteration + ($borrowings->currentPage() - 1) * $borrowings->perPage() }}</td>
                            <td class="text-center">
                                <span class="badge bg-info">{{ $borrowing->book->id }}</span>
                            </td>
                            <td>
                                <strong>{{ $borrowing->book->title }}</strong><br>
                                <small class="text-muted">{{ $borrowing->book->author }}</small>
                            </td>
                            <td>{{ $borrowing->borrow_date->format('d/m/Y') }}</td>
                            <td>{{ $borrowing->due_date->format('d/m/Y') }}</td>
                            <td>{{ $borrowing->return_date ? $borrowing->return_date->format('d/m/Y') : '-' }}</td>
                            <td>
                                @if($borrowing->status == 'pending')
                                    <span class="badge bg-warning">
                                        <i class="fas fa-clock"></i> Pending
                                    </span>
                                @elseif($borrowing->status == 'approved')
                                    <span class="badge bg-info">
                                        <i class="fas fa-book-open"></i> Dipinjam
                                    </span>
                                @elseif($borrowing->status == 'returned')
                                    <span class="badge bg-success">
                                        <i class="fas fa-check"></i> Dikembalikan
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times"></i> Ditolak
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($borrowing->notes)
                                    <button type="button" class="btn btn-sm btn-info" data-bs-toggle="tooltip" title="{{ $borrowing->notes }}">
                                        <i class="fas fa-info-circle"></i>
                                    </button>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                <div class="py-4">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Belum ada riwayat peminjaman</p>
                                    <a href="{{ route('anggota.catalog') }}" class="btn btn-success">
                                        <i class="fas fa-book"></i> Mulai Pinjam Buku
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($borrowings->count() > 0)
            <div class="mt-3">
                {{ $borrowings->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
</script>
@endpush
@endsection
