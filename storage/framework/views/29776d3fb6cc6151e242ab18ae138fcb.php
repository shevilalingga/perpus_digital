

<?php $__env->startSection('content'); ?>
<div class="card shadow">
    <div class="card-header bg-white">
        <h4 class="mb-0">Daftar Peminjaman Aktif (Admin & Petugas)</h4>
    </div>
    <div class="card-body">
        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Peminjam</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tenggat Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $peminjaman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($loop->iteration); ?></td>
                        <td><?php echo e($p->user->nama_lengkap); ?></td>
                        <td><?php echo e($p->buku->judul); ?></td>
                        <td><?php echo e($p->tanggal_peminjaman); ?></td>
                        <td><?php echo e($p->tanggal_pengembalian); ?></td>
                        <td>
                            <?php if($p->status_peminjaman == 'dipinjam'): ?>
                                <span class="badge bg-warning text-dark">Dipinjam</span>
                            <?php else: ?>
                                <span class="badge bg-success">Dikembalikan</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($p->status_peminjaman == 'dipinjam'): ?>
                            <form action="<?php echo e(route('peminjaman.kembalikan', $p->id)); ?>" method="POST" onsubmit="return confirm('Konfirmasi pengembalian buku dari pengguna ini?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PUT'); ?>
                                <button type="submit" class="btn btn-success btn-sm">Tandai Kembali</button>
                            </form>
                            <?php else: ?>
                            <span class="text-muted">Selesai</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php if($peminjaman->isEmpty()): ?>
                    <tr>
                        <td colspan="7" class="text-center">Saat ini tidak ada data peminjaman.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\digital-perpustakaan\resources\views/peminjaman/index_admin.blade.php ENDPATH**/ ?>