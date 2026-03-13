

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow border-0 border-start border-primary border-5">
            <div class="card-body">
                <h2 class="fw-bold">Selamat Datang, <?php echo e($user->nama_lengkap); ?>!</h2>
                <p class="mb-0 text-muted">Anda login sebagai: <span class="badge bg-primary fs-6"><?php echo e(strtoupper($user->role)); ?></span></p>
            </div>
        </div>
    </div>

    <?php if(auth()->user()->role == 'administrator' || auth()->user()->role == 'petugas'): ?>
    
    <div class="col-md-12">
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card shadow">
            <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                <span class="mb-0 h5">Pantauan Ulasan Pengguna Terkini</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Nama Peminjam</th>
                                <th>Buku yang Diulas</th>
                                <th>Isi Ulasan</th>
                                <th>Rating</th>
                                <th>Waktu Ulasan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(isset($ulasan)): ?>
                                <?php $__currentLoopData = $ulasan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($loop->iteration); ?></td>
                                    <td class="fw-bold"><?php echo e($u->user->nama_lengkap); ?></td>
                                    <td><?php echo e($u->buku->judul); ?></td>
                                    <td><?php echo e($u->ulasan); ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-warning text-dark fs-6">
                                            ⭐ <?php echo e($u->rating); ?> / 5
                                        </span>
                                    </td>
                                    <td><?php echo e($u->created_at->format('d M Y, H:i')); ?></td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                
                                <?php if($ulasan->isEmpty()): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-3">Belum ada ulasan dari pengguna saat ini.</td>
                                </tr>
                                <?php endif; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\digital-perpustakaan\resources\views/dashboard.blade.php ENDPATH**/ ?>