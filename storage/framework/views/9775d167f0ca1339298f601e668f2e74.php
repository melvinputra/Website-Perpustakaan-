

<?php $__env->startSection('title', 'Laporan Peminjaman'); ?>

<?php $__env->startSection('content'); ?>
<div class="hero-section">
    <div class="container">
        <h1><i class="fas fa-chart-line"></i> Laporan Peminjaman Saya</h1>
        <p class="lead">Lihat laporan dan statistik peminjaman buku Anda</p>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2 mb-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-filter"></i> Filter Laporan
                </div>
                <div class="card-body">
                    <form action="<?php echo e(route('anggota.report')); ?>" method="GET" class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Pilih Bulan & Tahun</label>
                            <input type="month" name="month" class="form-control" value="<?php echo e($month); ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fas fa-search"></i> Tampilkan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card border-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Peminjaman Bulan Ini</h6>
                            <h2 class="mb-0"><?php echo e($borrowings->count()); ?> <small class="text-muted">buku</small></h2>
                        </div>
                        <div>
                            <i class="fas fa-book-open fa-3x text-primary opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card border-danger">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Buku Belum Dikembalikan</h6>
                            <h2 class="mb-0"><?php echo e($unreturned->count()); ?> <small class="text-muted">buku</small></h2>
                        </div>
                        <div>
                            <i class="fas fa-exclamation-triangle fa-3x text-danger opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Buku Belum Dikembalikan -->
    <?php if($unreturned->count() > 0): ?>
    <div class="card mb-4 border-danger">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0"><i class="fas fa-exclamation-circle"></i> Buku yang Belum Dikembalikan</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-danger">
                        <tr>
                            <th>No</th>
                            <th>ID Buku</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $unreturned; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $borrowing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="<?php echo e($borrowing->due_date < now() ? 'table-danger' : ''); ?>">
                            <td><?php echo e($loop->iteration); ?></td>
                            <td><strong>#<?php echo e($borrowing->book->id); ?></strong></td>
                            <td>
                                <strong><?php echo e($borrowing->book->title); ?></strong><br>
                                <small class="text-muted"><?php echo e($borrowing->book->author); ?></small>
                            </td>
                            <td><?php echo e($borrowing->borrow_date->format('d/m/Y')); ?></td>
                            <td>
                                <?php echo e($borrowing->due_date->format('d/m/Y')); ?>

                                <?php if($borrowing->due_date < now()): ?>
                                    <br><span class="badge bg-danger">TERLAMBAT <?php echo e(now()->diffInDays($borrowing->due_date)); ?> hari</span>
                                <?php else: ?>
                                    <br><small class="text-muted"><?php echo e(now()->diffInDays($borrowing->due_date)); ?> hari lagi</small>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge bg-info">Sedang Dipinjam</span></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <div class="alert alert-warning mt-3">
                <i class="fas fa-info-circle"></i> <strong>Perhatian:</strong> Harap segera mengembalikan buku yang sudah jatuh tempo untuk menghindari denda.
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Laporan Bulanan -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="fas fa-calendar-alt"></i> Laporan Peminjaman Bulan <?php echo e(\Carbon\Carbon::parse($month)->format('F Y')); ?></h5>
        </div>
        <div class="card-body">
            <?php if($borrowings->count() > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-success">
                            <tr>
                                <th>No</th>
                                <th>ID Buku</th>
                                <th>Judul Buku</th>
                                <th>Penulis</th>
                                <th>Tgl Pinjam</th>
                                <th>Jatuh Tempo</th>
                                <th>Tgl Kembali</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $borrowings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $borrowing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($loop->iteration); ?></td>
                                <td><strong>#<?php echo e($borrowing->book->id); ?></strong></td>
                                <td><?php echo e($borrowing->book->title); ?></td>
                                <td><?php echo e($borrowing->book->author); ?></td>
                                <td><?php echo e($borrowing->borrow_date->format('d/m/Y')); ?></td>
                                <td><?php echo e($borrowing->due_date->format('d/m/Y')); ?></td>
                                <td><?php echo e($borrowing->return_date ? $borrowing->return_date->format('d/m/Y') : '-'); ?></td>
                                <td>
                                    <?php if($borrowing->status == 'pending'): ?>
                                        <span class="badge bg-warning">Pending</span>
                                    <?php elseif($borrowing->status == 'approved'): ?>
                                        <span class="badge bg-info">Dipinjam</span>
                                    <?php elseif($borrowing->status == 'returned'): ?>
                                        <span class="badge bg-success">Dikembalikan</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Ditolak</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                <!-- Summary -->
                <div class="row mt-4">
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded">
                            <h6 class="text-muted">Total Pinjam</h6>
                            <h3><?php echo e($borrowings->count()); ?></h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded">
                            <h6 class="text-muted">Disetujui</h6>
                            <h3 class="text-success"><?php echo e($borrowings->whereIn('status', ['approved', 'returned'])->count()); ?></h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded">
                            <h6 class="text-muted">Dikembalikan</h6>
                            <h3 class="text-info"><?php echo e($borrowings->where('status', 'returned')->count()); ?></h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded">
                            <h6 class="text-muted">Ditolak</h6>
                            <h3 class="text-danger"><?php echo e($borrowings->where('status', 'rejected')->count()); ?></h3>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                    <p class="text-muted">Tidak ada data peminjaman untuk bulan ini</p>
                    <a href="<?php echo e(route('anggota.catalog')); ?>" class="btn btn-success">
                        <i class="fas fa-book"></i> Mulai Pinjam Buku
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.anggota', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\perpuskigo\resources\views/anggota/report.blade.php ENDPATH**/ ?>