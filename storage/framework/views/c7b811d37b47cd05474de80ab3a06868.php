

<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="hero-section">
    <div class="container">
        <h1><i class="fas fa-book-reader"></i> Selamat Datang, <?php echo e(auth()->user()->name); ?>!</h1>
        <p class="lead">Jelajahi koleksi buku digital kami dan nikmati pengalaman membaca yang lebih baik</p>
    </div>
</div>

<div class="container">
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Sedang Dipinjam</h5>
                            <h2><?php echo e($activeBorrowings); ?></h2>
                        </div>
                        <i class="fas fa-book-open fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Permintaan Pending</h5>
                            <h2><?php echo e($pendingRequests); ?></h2>
                        </div>
                        <i class="fas fa-clock fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Anggota Sejak</h5>
                            <p class="mb-0"><?php echo e(auth()->user()->membership_date ? auth()->user()->membership_date->format('d M Y') : '-'); ?></p>
                        </div>
                        <i class="fas fa-user-check fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if($announcements->count() > 0): ?>
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <i class="fas fa-bullhorn me-2"></i> Pengumuman Terbaru
        </div>
        <div class="card-body">
            <?php $__currentLoopData = $announcements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $announcement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="mb-3 <?php echo e(!$loop->last ? 'border-bottom pb-3' : ''); ?>">
                <h5 class="text-primary"><?php echo e($announcement->title); ?></h5>
                <p class="mb-1"><?php echo e($announcement->content); ?></p>
                <small class="text-muted">
                    <i class="fas fa-calendar"></i> <?php echo e($announcement->created_at->format('d F Y')); ?>

                </small>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="text-center mb-4">
        <h3>Mulai Jelajahi Koleksi Buku Kami</h3>
        <a href="<?php echo e(route('anggota.catalog')); ?>" class="btn btn-success btn-lg">
            <i class="fas fa-book"></i> Lihat Katalog Buku
        </a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.anggota', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\perpuskigo\resources\views/anggota/dashboard.blade.php ENDPATH**/ ?>