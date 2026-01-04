<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title'); ?> - WikiPlant</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,600;1,600&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                fontFamily: {
                    sans: ['Outfit', 'sans-serif'],
                    serif: ['"Playfair Display"', 'serif'],
                },
                extend: {
                    colors: {
                        brand: {
                            50: '#f2fcf5',
                            100: '#e1f8e8',
                            500: '#22c55e',
                            800: '#166534',
                            900: '#14532d',
                        }
                    }
                }
            }
        }
    </script>
    <?php echo $__env->yieldContent('styles'); ?>
</head>
<body class="bg-brand-50 text-gray-800 font-sans antialiased selection:bg-brand-500 selection:text-white">

    <nav class="fixed w-full z-50 top-0 transition-all duration-300 bg-white/60 backdrop-blur-xl border-b border-white/20">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-3 group">
                <img src="<?php echo e(asset('img/logo.png')); ?>" class="w-10 h-10 object-contain group-hover:scale-110 transition-transform" alt="Logo">
                <span class="font-serif text-xl font-semibold text-brand-900 tracking-tight">WikiPlant.</span>
            </a>

            <div class="flex items-center gap-4">
                 <a href="<?php echo e(route('plants.public_index')); ?>" class="hidden md:inline-flex text-sm font-medium text-brand-900 hover:text-brand-500 transition-colors <?php echo e(request()->routeIs('plants.public_index') ? 'text-brand-500' : ''); ?>">Tanaman</a>

                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="hidden md:inline-flex text-sm font-medium text-brand-900 hover:text-brand-500 transition-colors">Dashboard</a>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="hidden md:inline-flex text-sm font-medium text-brand-900 hover:text-brand-500 transition-colors">Sign In</a>
                <?php endif; ?>

                <a href="<?php echo e(route('vision.index')); ?>" class="inline-flex items-center gap-2 bg-brand-900 text-white px-5 py-2.5 rounded-full text-sm font-medium hover:bg-brand-800 transition-all shadow-lg shadow-brand-900/20 hover:shadow-brand-900/40 transform hover:-translate-y-0.5">
                    <i class="ri-qr-scan-2-line"></i>
                    <span>Mulai Scan</span>
                </a>
            </div>
        </div>
    </nav>

    <?php echo $__env->yieldContent('content'); ?>

    <footer class="bg-white border-t border-gray-100 py-12">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-brand-900 rounded-lg flex items-center justify-center text-white">
                    <i class="ri-leaf-fill text-sm"></i>
                </div>
                <span class="font-serif font-bold text-brand-900">WikiPlant.</span>
            </div>
            <p class="text-gray-500 text-sm">Kelompok 3 - Universitas Bina Sarana Informatika Tasikmalaya. &copy; 2026</p>
        </div>
    </footer>
</body>
</html>
<?php /**PATH /home/reyhananf/Data/Projects/Collage/kenali-tanaman/resources/views/layouts/master_public.blade.php ENDPATH**/ ?>