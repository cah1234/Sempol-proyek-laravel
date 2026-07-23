<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Pentol HS AGS'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* Reset dan style dasar */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
        }
        /* Animasi untuk menu card */
        .menu-card {
            transition: all 0.3s ease;
        }
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        /* Modal */
        #orderModal {
            background-color: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(4px);
        }
        #orderModal.hidden {
            display: none !important;
        }
        /* Floating button */
        #floating-cart {
            animation: bounceIn 0.5s ease-out;
        }
        @keyframes  bounceIn {
            0% { transform: scale(0); opacity: 0; }
            50% { transform: scale(1.1); }
            70% { transform: scale(0.9); }
            100% { transform: scale(1); opacity: 1; }
        }
        /* Toast notification */
        .toast {
            animation: slideIn 0.3s ease-out;
        }
        @keyframes  slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        .toast-out {
            animation: slideOut 0.3s ease-in forwards;
        }
        @keyframes  slideOut {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="bg-red-600 text-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <a href="/" class="text-2xl font-bold hover:text-yellow-200 transition">
                 
            Sempol HS 
            </a>
            <div class="flex items-center space-x-4">
                <!-- Cart Button di Navbar -->
                <button onclick="openOrderModal()" class="relative hover:text-yellow-200 transition px-3 py-2 rounded-lg hover:bg-red-700">
                    <i class="fas fa-shopping-cart text-xl"></i>
                    <span id="cart-count" class="absolute -top-1 -right-1 bg-yellow-500 text-black text-xs font-bold rounded-full px-2 py-0.5 hidden">
                        0
                    </span>
                </button>
                
                <?php if(auth()->guard()->check()): ?>
                    <?php if(Auth::user()->role === 'admin'): ?>
                        <a href="<?php echo e(url('/dashboard')); ?>" class="hover:text-yellow-200">
                            <i class="fas fa-chart-line"></i>
                        </a>
                    <?php endif; ?>
                    <span class="hidden sm:inline"><?php echo e(Auth::user()->name); ?></span>
                    <form action="<?php echo e(route('logout')); ?>" method="POST" class="inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="hover:text-yellow-200">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="hover:text-yellow-200">
                        <i class="fas fa-sign-in-alt"></i>
                    </a>
                    <a href="<?php echo e(route('register')); ?>" class="bg-yellow-500 px-4 py-2 rounded hover:bg-yellow-400">
                        <i class="fas fa-user-plus"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        <?php if(session('success')): ?>
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-4">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-4">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white text-center py-6 mt-8">
        <p>&copy; 2026 Sempol & Telor Gulung. All rights reserved.</p>
        <p class="text-sm text-gray-400 mt-1">
            <i class="fas fa-phone"></i> 0856-1131-583
        </p>
    </footer>

    <!-- Floating Cart Button -->
    <div id="floating-cart" class="fixed bottom-6 right-6 z-50 hidden">
        <button onclick="openOrderModal()" 
                class="bg-red-600 text-white px-6 py-4 rounded-full shadow-2xl hover:bg-red-700 transition transform hover:scale-110 flex items-center gap-3">
            <i class="fas fa-shopping-cart text-xl"></i>
            <span class="font-semibold hidden sm:inline">Lihat Pesanan</span>
            <span id="floating-count" class="bg-yellow-500 text-black text-sm font-bold rounded-full px-3 py-1">
                0
            </span>
        </button>
    </div>
</body>
</html><?php /**PATH C:\Users\ACER\sempol-telor\resources\views/layouts/app.blade.php ENDPATH**/ ?>