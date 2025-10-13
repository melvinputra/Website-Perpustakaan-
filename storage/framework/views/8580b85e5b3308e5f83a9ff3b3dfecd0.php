

<?php $__env->startSection('title', 'Riwayat Peminjaman'); ?>

<?php $__env->startSection('content'); ?>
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
                        <?php $__empty_1 = true; $__currentLoopData = $borrowings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $borrowing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($loop->iteration + ($borrowings->currentPage() - 1) * $borrowings->perPage()); ?></td>
                            <td class="text-center">
                                <span class="badge bg-info"><?php echo e($borrowing->book->id); ?></span>
                            </td>
                            <td>
                                <strong><?php echo e($borrowing->book->title); ?></strong><br>
                                <small class="text-muted"><?php echo e($borrowing->book->author); ?></small>
                            </td>
                            <td><?php echo e($borrowing->borrow_date->format('d/m/Y')); ?></td>
                            <td><?php echo e($borrowing->due_date->format('d/m/Y')); ?></td>
                            <td><?php echo e($borrowing->return_date ? $borrowing->return_date->format('d/m/Y') : '-'); ?></td>
                            <td>
                                <?php if($borrowing->status == 'pending'): ?>
                                    <span class="badge bg-warning">
                                        <i class="fas fa-clock"></i> Pending
                                    </span>
                                <?php elseif($borrowing->status == 'approved'): ?>
                                    <span class="badge bg-info">
                                        <i class="fas fa-book-open"></i> Dipinjam
                                    </span>
                                <?php elseif($borrowing->status == 'returned'): ?>
                                    <span class="badge bg-success">
                                        <i class="fas fa-check"></i> Dikembalikan
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times"></i> Ditolak
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($borrowing->notes): ?>
                                    <button type="button" class="btn btn-sm btn-info" data-bs-toggle="tooltip" title="<?php echo e($borrowing->notes); ?>">
                                        <i class="fas fa-info-circle"></i>
                                    </button>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="text-center">
                                <div class="py-4">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Belum ada riwayat peminjaman</p>
                                    <a href="<?php echo e(route('anggota.catalog')); ?>" class="btn btn-success">
                                        <i class="fas fa-book"></i> Mulai Pinjam Buku
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if($borrowings->count() > 0): ?>
            <div class="mt-3">
                <?php echo e($borrowings->links()); ?>

            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.anggota', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\perpuskigo\resources\views/anggota/history.blade.php ENDPATH**/ ?>