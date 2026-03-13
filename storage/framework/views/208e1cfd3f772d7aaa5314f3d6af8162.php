

<?php $__env->startSection('content'); ?>
<style>
    /* Container Utama dengan Background Soft agar Glassmorphism terlihat */
    .login-container {
        min-height: 85vh;
        display: flex;
        align-items: center;
        justify-content: center;
        /* Background cadangan jika background utama tidak muat */
        background: radial-gradient(circle, rgba(255,255,255,1) 0%, rgba(215,200,180,1) 100%);
    }

    /* Efek Glassmorphism Cokelat Tua */
    .card-glass {
        background: rgba(62, 39, 35, 0.85); /* Cokelat Tua (Deep Brown) dengan transparansi */
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 30px;
        color: #ffffff;
    }

    .card-header-glass {
        background: rgba(255, 255, 255, 0.1) !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 30px 30px 0 0 !important;
        padding: 30px;
        color: #f5f5f5;
        text-shadow: 1px 1px 3px rgba(0,0,0,0.3);
    }

    /* Styling Label */
    .form-label-custom {
        font-weight: 500;
        color: #d7ccc8; /* Cokelat sangat muda */
        margin-bottom: 8px;
        display: block;
        letter-spacing: 0.5px;
    }

    /* Input Field Glassmorphism Terang */
    .form-control-glass {
        background: rgba(255, 255, 255, 0.9) !important; /* Putih solid agar kontras dengan card cokelat */
        border: 1px solid #d7ccc8 !important;
        color: #3e2723 !important; /* Teks cokelat tua agar mudah dibaca */
        border-radius: 12px;
        padding: 12px 15px;
        transition: 0.3s;
    }

    .form-control-glass:focus {
        background: #ffffff !important;
        box-shadow: 0 0 15px rgba(121, 85, 72, 0.4);
        border-color: #795548 !important;
        outline: none;
    }

    .form-control-glass::placeholder {
        color: #a1887f !important;
    }

    /* Tombol Gradasi Cokelat Tua ke Cokelat Muda */
    .btn-gradasi {
        background: linear-gradient(45deg, #3e2723 0%, #8d6e63 100%);
        border: none;
        color: white !important;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 13px;
        transition: all 0.4s ease;
    }

    .btn-gradasi:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(62, 39, 35, 0.4);
        filter: brightness(1.2);
    }

    /* Link & Alert */
    .link-registrasi {
        color: #ffffff;
        text-decoration: none;
        font-weight: 700;
        border-bottom: 2px solid #d7ccc8;
        transition: 0.3s;
    }

    .link-registrasi:hover {
        color: #d7ccc8;
        border-bottom-color: #ffffff;
    }

    .alert-custom {
        background: rgba(255, 255, 255, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #ffffff;
    }
</style>

<div class="login-container">
    <div class="col-md-10 col-lg-4 px-3">
        <div class="card card-glass shadow-lg border-0">
            <div class="card-header card-header-glass text-center">
                <h4 class="mb-0 fw-bold">LOGIN APLIKASI</h4>
            </div>
            <div class="card-body p-4 p-md-5">
                
                <?php if(session('success')): ?>
                    <div class="alert alert-custom shadow-sm rounded-3 mb-4">
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>

                <?php if($errors->any()): ?>
                    <div class="alert alert-custom border-danger shadow-sm rounded-3 mb-4">
                        <?php echo e($errors->first()); ?>

                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo e(route('login')); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="mb-4">
                        <label class="form-label-custom">Username</label>
                        <input type="text" name="username" class="form-control form-control-glass" placeholder="Masukkan ID Anda" required autofocus>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label-custom">Password</label>
                        <input type="password" name="password" class="form-control form-control-glass" placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="btn btn-gradasi w-100 rounded-pill mt-2 shadow">
                        MASUK SEKARANG
                    </button>
                </form>

                <div class="mt-4 text-center">
                    <p class="text-white opacity-75">
                        Belum punya akun? 
                        <a href="<?php echo e(route('register')); ?>" class="link-registrasi">Registrasi Sekarang</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\digital-perpustakaan\resources\views/auth/login.blade.php ENDPATH**/ ?>