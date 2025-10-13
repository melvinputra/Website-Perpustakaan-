@extends('layouts.petugas')

@section('title', 'Detail Anggota')

@section('content')
<h1 class="mt-4">Detail Anggota</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('petugas.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('petugas.members') }}">Daftar Anggota</a></li>
    <li class="breadcrumb-item active">Detail Anggota</li>
</ol>

<div class="row">
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <i class="fas fa-user me-1"></i>
                Informasi Anggota
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <th>Nama</th>
                        <td>{{ $member->name }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $member->email }}</td>
                    </tr>
                    <tr>
                        <th>Telepon</th>
                        <td>{{ $member->phone ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>{{ $member->address ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tgl Bergabung</th>
                        <td>{{ $member->membership_date ? $member->membership_date->format('d F Y') : '-' }}</td>
                    </tr>
                </table>
                <a href="{{ route('petugas.members') }}" class="btn btn-secondary w-100">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-history me-1"></i>
                Riwayat Peminjaman
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($borrowings as $borrowing)
                        <tr>
                            <td>{{ $borrowing->book->title }}</td>
                            <td>{{ $borrowing->borrow_date->format('d/m/Y') }}</td>
                            <td>{{ $borrowing->due_date->format('d/m/Y') }}</td>
                            <td>{{ $borrowing->return_date ? $borrowing->return_date->format('d/m/Y') : '-' }}</td>
                            <td>
                                @if($borrowing->status == 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($borrowing->status == 'approved')
                                    <span class="badge bg-info">Dipinjam</span>
                                @elseif($borrowing->status == 'returned')
                                    <span class="badge bg-success">Dikembalikan</span>
                                @else
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">Belum ada riwayat peminjaman</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                
                <div class="mt-3">
                    {{ $borrowings->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
