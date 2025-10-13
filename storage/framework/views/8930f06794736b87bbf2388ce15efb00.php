

<?php $__env->startSection('title', $book->title); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo e(route('anggota.dashboard')); ?>">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?php echo e(route('anggota.catalog')); ?>">Katalog</a></li>
            <li class="breadcrumb-item active"><?php echo e($book->title); ?></li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-4">
            <?php if($book->cover_image): ?>
                <img src="<?php echo e(asset('storage/' . $book->cover_image)); ?>" class="img-fluid rounded shadow" alt="<?php echo e($book->title); ?>">
            <?php else: ?>
                <div class="bg-secondary d-flex align-items-center justify-content-center rounded shadow" style="height: 500px;">
                    <i class="fas fa-book fa-10x text-white"></i>
                </div>
            <?php endif; ?>
        </div>
        <div class="col-md-8">
            <div class="mb-3">
                <span class="badge bg-secondary fs-6">ID Buku: <?php echo e($book->id); ?></span>
            </div>
            <h2><?php echo e($book->title); ?></h2>
            <hr>
            <table class="table table-borderless">
                <tr>
                    <th width="150">Penulis</th>
                    <td>: <?php echo e($book->author); ?></td>
                </tr>
                <tr>
                    <th>Penerbit</th>
                    <td>: <?php echo e($book->publisher); ?></td>
                </tr>
                <tr>
                    <th>Tahun Terbit</th>
                    <td>: <?php echo e($book->year); ?></td>
                </tr>
                <tr>
                    <th>ISBN</th>
                    <td>: <?php echo e($book->isbn); ?></td>
                </tr>
                <tr>
                    <th>Kategori</th>
                    <td>: <span class="badge bg-info"><?php echo e($book->category); ?></span></td>
                </tr>
                <tr>
                    <th>Stok Total</th>
                    <td>: <?php echo e($book->stock); ?></td>
                </tr>
                <tr>
                    <th>Tersedia</th>
                    <td>: 
                        <span class="badge bg-<?php echo e($book->available > 0 ? 'success' : 'danger'); ?>">
                            <?php echo e($book->available); ?> Buku
                        </span>
                    </td>
                </tr>
            </table>

            <?php if($book->description): ?>
            <div class="mt-3">
                <h5>Deskripsi</h5>
                <p class="text-justify"><?php echo e($book->description); ?></p>
            </div>
            <?php endif; ?>

            <div class="mt-4">
                <?php if($book->available > 0): ?>
                    <button type="button" class="btn btn-success btn-lg" data-bs-toggle="modal" data-bs-target="#borrowModal">
                        <i class="fas fa-hand-holding"></i> Ajukan Peminjaman
                    </button>
                <?php else: ?>
                    <button class="btn btn-secondary btn-lg" disabled>
                        <i class="fas fa-times"></i> Buku Tidak Tersedia
                    </button>
                <?php endif; ?>
                <a href="<?php echo e(route('anggota.catalog')); ?>" class="btn btn-outline-secondary btn-lg">
                    <i class="fas fa-arrow-left"></i> Kembali ke Katalog
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Borrow Modal -->
<div class="modal fade" id="borrowModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="<?php echo e(route('anggota.books.borrow', $book->id)); ?>" method="POST" id="borrowForm">
                <?php echo csrf_field(); ?>
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Ajukan Peminjaman Buku</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <h6><i class="fas fa-book"></i> Detail Peminjaman</h6>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label"><strong>ID Buku:</strong></label>
                            <p class="form-control-plaintext"><?php echo e($book->id); ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><strong>ISBN:</strong></label>
                            <p class="form-control-plaintext"><?php echo e($book->isbn); ?></p>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label"><strong>Judul Buku:</strong></label>
                        <p class="form-control-plaintext"><?php echo e($book->title); ?></p>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label"><strong>Penulis:</strong></label>
                            <p class="form-control-plaintext"><?php echo e($book->author); ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><strong>Ketersediaan:</strong></label>
                            <p class="form-control-plaintext">
                                <span class="badge bg-success"><?php echo e($book->available); ?> buku tersedia</span>
                            </p>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="mb-3">
                        <label class="form-label">Tanggal Pengembalian <span class="text-danger">*</span></label>
                        <input type="date" name="due_date" class="form-control" min="<?php echo e(date('Y-m-d', strtotime('+1 day'))); ?>" max="<?php echo e(date('Y-m-d', strtotime('+30 days'))); ?>" required>
                        <small class="text-muted">Pilih tanggal pengembalian (maksimal 30 hari dari sekarang)</small>
                    </div>
                    
                    <hr>
                    
                    <div class="card bg-light">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="fas fa-clipboard-list"></i> Syarat & Ketentuan Peminjaman</h6>
                        </div>
                        <div class="card-body" style="max-height: 200px; overflow-y: auto;">
                            <ol class="small">
                                <li>Anggota wajib menjaga kondisi buku yang dipinjam dengan baik.</li>
                                <li>Buku harus dikembalikan sesuai dengan tanggal yang telah ditentukan.</li>
                                <li>Keterlambatan pengembalian akan dikenakan denda sesuai ketentuan perpustakaan.</li>
                                <li>Jika buku hilang atau rusak, peminjam wajib mengganti dengan buku yang sama atau membayar ganti rugi.</li>
                                <li>Peminjam bertanggung jawab penuh atas buku yang dipinjam.</li>
                                <li>Perpustakaan berhak menolak permintaan peminjaman jika syarat tidak terpenuhi.</li>
                                <li>Anggota hanya boleh meminjam maksimal 3 buku dalam waktu bersamaan.</li>
                                <li>Buku referensi dan koleksi khusus tidak dapat dipinjam untuk dibawa pulang.</li>
                            </ol>
                        </div>
                    </div>
                    
                    <div class="form-check mt-3">
                        <input class="form-check-input" type="checkbox" name="terms_accepted" value="1" id="termsCheck" required>
                        <label class="form-check-label" for="termsCheck">
                            <strong>Saya telah membaca dan menyetujui syarat & ketentuan peminjaman buku di atas</strong>
                        </label>
                    </div>
                    
                    <div class="alert alert-warning mt-3">
                        <i class="fas fa-info-circle"></i> Permintaan peminjaman Anda akan diproses oleh petugas perpustakaan. Anda akan menerima notifikasi setelah permintaan disetujui atau ditolak.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success" id="submitBtn" disabled>
                        <i class="fas fa-paper-plane"></i> Kirim Permintaan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    // Enable submit button only when terms are accepted
    document.getElementById('termsCheck').addEventListener('change', function() {
        document.getElementById('submitBtn').disabled = !this.checked;
    });
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.anggota', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\perpuskigo\resources\views/anggota/book-detail.blade.php ENDPATH**/ ?>