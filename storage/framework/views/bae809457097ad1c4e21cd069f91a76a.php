<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Mengubah latar belakang seluruh halaman */
        body {
            background: linear-gradient(135deg, #f5f5f5 0%, #d7ccc8 100%) !important;
            min-height: 100vh;
        }

        /* Navigasi Gradasi Cokelat Tua */
        .navbar-custom {
            background: linear-gradient(45deg, #3e2723 0%, #5d4037 100%) !important;
            border-bottom: 3px solid #8d6e63;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        /* Warna teks navigasi */
        .navbar-dark .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.8);
            transition: 0.3s;
        }

        .navbar-dark .navbar-nav .nav-link:hover {
            color: #ffffff;
            transform: translateY(-2px);
        }

        /* Tombol Logout agar senada */
        .btn-logout {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            transition: 0.3s;
        }

        .btn-logout:hover {
            background: #d32f2f;
            border-color: #d32f2f;
            color: white;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Perpustakaan Digital</a>
            <?php if(auth()->guard()->check()): ?>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="/dashboard">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="/buku">Daftar Buku</a></li>
                    
                    
                    <?php if(auth()->user()->role == 'administrator' || auth()->user()->role == 'petugas'): ?>
                    <li class="nav-item"><a class="nav-link" href="/kategori">Kategori Buku</a></li>
                    <li class="nav-item"><a class="nav-link" href="/laporan">Laporan</a></li>
                    <?php endif; ?>

                    <li class="nav-item"><a class="nav-link" href="/peminjaman">Peminjaman</a></li>

                    <?php if(auth()->user()->role == 'peminjam'): ?>
                    <li class="nav-item"><a class="nav-link" href="/koleksi">Koleksi Pribadi</a></li>
                    <?php endif; ?>
                </ul>
                <form action="<?php echo e(route('logout')); ?>" method="POST" class="d-flex">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-logout btn-sm px-3 rounded-pill" type="submit">Logout</button>
                </form>
            </div>
            <?php endif; ?>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <?php echo $__env->yieldContent('content'); ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\laragon\www\digital-perpustakaan\resources\views/layouts/app.blade.php ENDPATH**/ ?>