

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-md-5 mb-4">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">Detail Buku</div>
            <div class="card-body">
                <?php if(session('success')): ?>
                    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
                <?php endif; ?>
                <?php if($errors->any()): ?>
                    <div class="alert alert-danger"><?php echo e($errors->first()); ?></div>
                <?php endif; ?>
                
                <h3 class="fw-bold"><?php echo e($buku->judul); ?></h3>
                <p class="mb-2">
                    <strong>Kategori:</strong> 
                    <?php $__currentLoopData = $buku->kategori_relasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $relasi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="badge bg-info text-dark"><?php echo e($relasi->kategori->nama_kategori); ?></span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </p>
                <p class="mb-2"><strong>Penulis:</strong> <?php echo e($buku->penulis); ?></p>
                <p class="mb-2"><strong>Penerbit:</strong> <?php echo e($buku->penerbit); ?></p>
                <p class="mb-4"><strong>Tahun Terbit:</strong> <?php echo e($buku->tahun_terbit); ?></p>

                <?php if(auth()->user()->role == 'peminjam'): ?>
                <div class="d-grid gap-2 mt-4">
                    <form action="<?php echo e(route('peminjaman.store')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="buku_id" value="<?php echo e($buku->id); ?>">
                        <button type="submit" class="btn btn-success w-100 fw-bold">Pinjam Buku Ini</button>
                    </form>

                    <form action="<?php echo e(route('koleksi.store')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="buku_id" value="<?php echo e($buku->id); ?>">
                        <button type="submit" class="btn btn-warning w-100 fw-bold text-dark">Tambahkan ke Koleksi Pribadi</button>
                    </form>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <?php if(auth()->user()->role == 'peminjam'): ?>
        <div class="card shadow mb-4">
            <div class="card-header bg-white fw-bold">Berikan Ulasan & Rating</div>
            <div class="card-body">
                <form action="<?php echo e(route('ulasan.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="buku_id" value="<?php echo e($buku->id); ?>">
                    <div class="mb-3">
                        <label>Ulasan Anda</label>
                        <textarea name="ulasan" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Rating (1 - 5)</label>
                        <select name="rating" class="form-select" required>
                            <option value="5">5 - Sangat Bagus</option>
                            <option value="4">4 - Bagus</option>
                            <option value="3">3 - Cukup</option>
                            <option value="2">2 - Buruk</option>
                            <option value="1">1 - Sangat Buruk</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Kirim Ulasan</button>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <div class="card shadow">
            <div class="card-header bg-white fw-bold">Ulasan Pembaca</div>
            <div class="card-body">
                <?php $__currentLoopData = $buku->ulasan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="border-bottom mb-3 pb-2">
                    <h6 class="fw-bold mb-1"><?php echo e($u->user->nama_lengkap); ?> <span class="badge bg-secondary">Rating: <?php echo e($u->rating); ?>/5</span></h6>
                    <p class="mb-0 text-muted"><?php echo e($u->ulasan); ?></p>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php if($buku->ulasan->isEmpty()): ?>
                <p class="text-center text-muted">Belum ada ulasan untuk buku ini.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\digital-perpustakaan\resources\views/buku/detail.blade.php ENDPATH**/ ?>