

<?php $__env->startSection('content'); ?>
<div class="card shadow">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Data Buku</h4>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahBukuModal">
            Tambah Buku Baru
        </button>
    </div>
    <div class="card-body">
        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun Terbit</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $buku; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($loop->iteration); ?></td>
                    <td><?php echo e($item->judul); ?></td>
                    <td><?php echo e($item->penulis); ?></td>
                    <td><?php echo e($item->penerbit); ?></td>
                    <td><?php echo e($item->tahun_terbit); ?></td>
                    <td>
                        <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editBukuModal<?php echo e($item->id); ?>">
                            Edit
                        </button>

                        <form action="<?php echo e(route('buku.destroy', $item->id)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>

                <div class="modal fade" id="editBukuModal<?php echo e($item->id); ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Buku</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                
                            </div>
                            <form action="<?php echo e(route('buku.update', $item->id)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PUT'); ?>
                                <div class="modal-body text-dark"> <div class="mb-3">
        <label class="form-label fw-bold">Judul Buku</label>
        <input type="text" name="judul" class="form-control" placeholder="Masukkan judul buku (contoh: Harry Potter)" required>
    </div>
    
    <div class="mb-3">
        <label class="form-label fw-bold">Penulis</label>
        <input type="text" name="penulis" class="form-control" placeholder="Masukkan nama penulis buku" required>
    </div>
    
    <div class="mb-3">
        <label class="form-label fw-bold">Penerbit</label>
        <input type="text" name="penerbit" class="form-control" placeholder="Masukkan nama penerbit" required>
    </div>
    
    <div class="mb-3">
        <label class="form-label fw-bold">Tahun Terbit</label>
        <input type="number" name="tahun_terbit" class="form-control" placeholder="Contoh: 2024" required>
    </div> 
</div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="tambahBukuModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Buku Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo e(route('buku.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
               <div class="modal-body text-dark">
        <div class="mb-3">
            <label class="fw-bold">Judul Buku</label>
            <input type="text" name="judul" class="form-control" placeholder="Masukkan Judul Buku" required>
        </div>
        <div class="mb-3">
            <label class="fw-bold">Penulis</label>
            <input type="text" name="penulis" class="form-control" placeholder="Nama Penulis" required>
        </div>
        <div class="mb-3">
            <label class="fw-bold">Penerbit</label>
            <input type="text" name="penerbit" class="form-control" placeholder="Nama Penerbit" required>
        </div>
        <div class="mb-3">
            <label class="fw-bold">Tahun Terbit</label>
            <input type="number" name="tahun_terbit" class="form-control" placeholder="Contoh: 2024" required>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Buku</button>
    </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\digital-perpustakaan\resources\views/buku/index.blade.php ENDPATH**/ ?>