

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="card shadow mb-4 d-print-none">
        <div class="card-header bg-white">
            <h4 class="mb-0">Filter Laporan</h4>
        </div>
        <div class="card-body">
            <form action="<?php echo e(url()->current()); ?>" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" name="tgl_mulai" class="form-control" value="<?php echo e(request('tgl_mulai')); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" name="tgl_selesai" class="form-control" value="<?php echo e(request('tgl_selesai')); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="">Semua Status</option>
                        <option value="dipinjam" <?php echo e(request('status') == 'dipinjam' ? 'selected' : ''); ?>>Dipinjam</option>
                        <option value="dikembalikan" <?php echo e(request('status') == 'dikembalikan' ? 'selected' : ''); ?>>Dikembalikan</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">Filter</button>
                    <a href="<?php echo e(url()->current()); ?>" class="btn btn-danger me-2">Reset</a>
                    <button onclick="window.print()" class="btn btn-secondary">Cetak</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header bg-white text-center py-3">
            <h4 class="mb-0">Laporan Seluruh Peminjaman</h4>
            <?php if(request('tgl_mulai') && request('tgl_selesai')): ?>
                <p class="mb-0 text-muted">Periode: <?php echo e(request('tgl_mulai')); ?> s/d <?php echo e(request('tgl_selesai')); ?></p>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Peminjam</th>
                            <th>Buku</th>
                            <th>Tanggal Peminjaman</th>
                            <th>Tanggal Pengembalian</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $laporan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($loop->iteration); ?></td>
                            <td><?php echo e($data->user->nama_lengkap); ?></td>
                            <td><?php echo e($data->buku->judul); ?></td>
                            <td><?php echo e($data->tanggal_peminjaman); ?></td>
                            <td><?php echo e($data->tanggal_pengembalian); ?></td>
                            <td>
                                <span class="badge <?php echo e($data->status_peminjaman == 'dipinjam' ? 'bg-warning' : 'bg-success'); ?>">
                                    <?php echo e(ucfirst($data->status_peminjaman)); ?>

                                </span>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        
                        <?php if($laporan->isEmpty()): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4">Belum ada data laporan yang sesuai filter.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        /* Sembunyikan semua elemen kecuali tabel laporan */
        .navbar, .btn, .card-header button, .d-print-none, form {
            display: none !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
        .container {
            width: 100% !important;
            max-width: 100% !important;
            padding: 0;
            margin: 0;
        }
        table {
            width: 100% !important;
            border-collapse: collapse;
        }
    }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\digital-perpustakaan\resources\views/laporan/index.blade.php ENDPATH**/ ?>