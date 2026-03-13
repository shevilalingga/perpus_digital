

<?php $__env->startSection('content'); ?>
<div class="card shadow">
    <div class="card-header bg-white">
        <h4 class="mb-0">Koleksi Pribadi Saya</h4>
    </div>
    <div class="card-body">
        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <div class="row">
            <?php $__currentLoopData = $koleksi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-4 mb-3">
                <div class="card border-warning h-100">
                    <div class="card-body">
                        <h5 class="card-title fw-bold"><?php echo e($item->buku->judul); ?></h5>
                        <p class="card-text text-muted mb-1"><?php echo e($item->buku->penulis); ?></p>
                        <p class="card-text text-muted"><?php echo e($item->buku->tahun_terbit); ?></p>
                        
                        <div class="d-flex justify-content-between mt-3">
                            <a href="<?php echo e(route('buku.show', $item->buku_id)); ?>" class="btn btn-outline-primary btn-sm">Lihat Buku</a>
                            
                            <form action="<?php echo e(route('koleksi.destroy', $item->id)); ?>" method="POST" onsubmit="return confirm('Keluarkan buku ini dari koleksi?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-danger btn-sm">Hapus Koleksi</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <?php if($koleksi->isEmpty()): ?>
        <div class="text-center mt-4">
            <h5 class="text-muted">Koleksi Anda masih kosong.</h5>
            <p>Silakan cari buku dan tambahkan ke koleksi pribadi Anda.</p>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\digital-perpustakaan\resources\views/koleksi/index.blade.php ENDPATH**/ ?>