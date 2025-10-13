

<?php $__env->startSection('title', 'Katalog Buku'); ?>

<?php $__env->startSection('content'); ?>
<div class="hero-section">
    <div class="container">
        <h1><i class="fas fa-book"></i> Katalog Buku</h1>
        <p class="lead">Temukan dan pinjam buku favorit Anda</p>
    </div>
</div>

<div class="container">
    <div class="card mb-4">
        <div class="card-body">
            <form action="<?php echo e(route('anggota.catalog')); ?>" method="GET" class="row g-3">
                <div class="col-md-5">
                    <input type="text" name="search" class="form-control" placeholder="Cari judul, penulis, atau ISBN..." value="<?php echo e(request('search')); ?>">
                </div>
                <div class="col-md-4">
                    <select name="category" class="form-select">
                        <option value="">Semua Kategori</option>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($category); ?>" <?php echo e(request('category') == $category ? 'selected' : ''); ?>>
                                <?php echo e($category); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
        <?php $__empty_1 = true; $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="col-md-3 mb-4">
            <div class="card book-card">
                <?php if($book->cover_image): ?>
                    <img src="<?php echo e(asset('storage/' . $book->cover_image)); ?>" class="card-img-top book-cover" alt="<?php echo e($book->title); ?>">
                <?php else: ?>
                    <div class="book-cover bg-secondary d-flex align-items-center justify-content-center">
                        <i class="fas fa-book fa-5x text-white"></i>
                    </div>
                <?php endif; ?>
                <div class="card-body">
                    <div class="mb-2">
                        <span class="badge bg-secondary">ID: <?php echo e($book->id); ?></span>
                    </div>
                    <h6 class="card-title"><?php echo e(Str::limit($book->title, 40)); ?></h6>
                    <p class="card-text small text-muted mb-1">
                        <i class="fas fa-user"></i> <?php echo e($book->author); ?>

                    </p>
                    <p class="card-text small mb-2">
                        <span class="badge bg-info"><?php echo e($book->category); ?></span>
                        <span class="badge bg-<?php echo e($book->available > 0 ? 'success' : 'danger'); ?>">
                            <?php echo e($book->available > 0 ? 'Tersedia: ' . $book->available : 'Tidak Tersedia'); ?>

                        </span>
                    </p>
                    <a href="<?php echo e(route('anggota.book.detail', $book)); ?>" class="btn btn-success btn-sm w-100">
                        <i class="fas fa-eye"></i> Lihat Detail
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-12">
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle"></i> Tidak ada buku ditemukan
            </div>
        </div>
        <?php endif; ?>
    </div>

    <div class="d-flex justify-content-center mt-4">
        <?php echo e($books->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.anggota', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\perpuskigo\resources\views/anggota/catalog.blade.php ENDPATH**/ ?>