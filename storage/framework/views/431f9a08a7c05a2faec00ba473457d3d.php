<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kenali Tanaman - AR Plant Identifier</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        .hero-pattern {
            background-color: #ecfdf5;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23059669' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">

    <!-- Navbar -->
    <nav class="bg-white/80 backdrop-blur-md fixed w-full z-20 top-0 left-0 border-b border-gray-100">
        <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
            <a href="#" class="flex items-center gap-2">
                <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center text-emerald-600">
                    <i class="ri-leaf-fill text-xl"></i>
                </div>
                <span class="self-center text-xl font-bold whitespace-nowrap text-emerald-900">KenaliTanaman</span>
            </a>
            <div class="flex md:order-2 gap-2">
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-white bg-emerald-600 hover:bg-emerald-700 focus:ring-4 focus:outline-none focus:ring-emerald-300 font-medium rounded-lg text-sm px-4 py-2 text-center mr-3 md:mr-0">Dashboard</a>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="text-emerald-600 hover:text-emerald-700 font-medium rounded-lg text-sm px-4 py-2 text-center mr-3 md:mr-0">Login</a>
                <?php endif; ?>
                <a href="<?php echo e(route('vision.index')); ?>" class="text-white bg-emerald-600 hover:bg-emerald-700 focus:ring-4 focus:outline-none focus:ring-emerald-300 font-medium rounded-lg text-sm px-4 py-2 text-center md:mr-0 flex items-center gap-2">
                    <i class="ri-qr-scan-2-line"></i> Scan Title
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-pattern pt-32 pb-20 lg:pt-40 lg:pb-28">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center px-4 py-2 rounded-full bg-emerald-100 text-emerald-800 mb-8">
                <span class="text-xs font-semibold tracking-wide uppercase">Powered by Augmented Reality</span>
            </div>
            <h1 class="text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl md:text-6xl mb-6">
                Jelajahi Dunia Hijau <br class="hidden md:block" />
                <span class="text-emerald-600">Dengan Sekali Scan</span>
            </h1>
            <p class="max-w-2xl mx-auto text-lg text-gray-600 mb-10">
                Temukan informasi lengkap mengenai tanaman di sekitarmu hanya dengan memindai kode QR. Edukasi lingkungan kini lebih interaktif dan menyenangkan.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="<?php echo e(route('vision.index')); ?>" class="inline-flex items-center justify-center px-8 py-3 text-base font-medium text-white bg-emerald-600 border border-transparent rounded-lg hover:bg-emerald-700 md:text-lg shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                    <i class="ri-camera-lens-line mr-2"></i> Mulai Scan Sekarang
                </a>
                <a href="#features" class="inline-flex items-center justify-center px-8 py-3 text-base font-medium text-emerald-700 bg-white border border-emerald-200 rounded-lg hover:bg-emerald-50 md:text-lg transition-colors">
                    Pelajari Lebih Lanjut
                </a>
            </div>

            <div class="mt-12 flex justify-center gap-8 text-gray-500 text-sm font-medium">
                <div class="flex items-center gap-2">
                    <i class="ri-checkbox-circle-fill text-emerald-500"></i> <?php echo e($totalPlants ?? '10+'); ?> Tanaman
                </div>
                <div class="flex items-center gap-2">
                    <i class="ri-checkbox-circle-fill text-emerald-500"></i> <?php echo e($totalTargets ?? '50+'); ?> AR Target
                </div>
                <div class="flex items-center gap-2">
                    <i class="ri-checkbox-circle-fill text-emerald-500"></i> Informasi Akurat
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Kenapa Menggunakan KenaliTanaman?</h2>
                <p class="text-gray-600 max-w-xl mx-auto">Kami menggabungkan teknologi dan edukasi untuk memberikan pengalaman pengenalan tanaman yang modern.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                <!-- Feature 1 -->
                <div class="p-6 bg-gray-50 rounded-2xl hover:bg-emerald-50 transition-colors duration-300 border border-transparent hover:border-emerald-100">
                    <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center text-emerald-600 mb-4">
                        <i class="ri-smartphone-line text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Augmented Reality</h3>
                    <p class="text-gray-600">Scan kode QR pada tanaman dan lihat informasi muncul secara otomatis di layar Anda melalui teknologi web-based AR.</p>
                </div>

                <!-- Feature 2 -->
                <div class="p-6 bg-gray-50 rounded-2xl hover:bg-emerald-50 transition-colors duration-300 border border-transparent hover:border-emerald-100">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600 mb-4">
                        <i class="ri-database-2-line text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Database Lengkap</h3>
                    <p class="text-gray-600">Dapatkan informasi detail mulai dari nama latin, cara perawatan, hingga manfaat dari setiap tanaman yang terdaftar.</p>
                </div>

                <!-- Feature 3 -->
                <div class="p-6 bg-gray-50 rounded-2xl hover:bg-emerald-50 transition-colors duration-300 border border-transparent hover:border-emerald-100">
                    <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center text-orange-600 mb-4">
                        <i class="ri-history-line text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Riwayat Perawatan</h3>
                    <p class="text-gray-600">Admin dapat memantau kesehatan tanaman dengan mencatat aktivitas penyiraman, pemupukan, dan pemanenan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="flex items-center gap-2 mb-4 md:mb-0">
                    <div class="w-8 h-8 bg-emerald-500 rounded-full flex items-center justify-center text-white">
                        <i class="ri-leaf-fill"></i>
                    </div>
                    <span class="text-lg font-bold">KenaliTanaman</span>
                </div>
                <div class="text-gray-400 text-sm">
                    &copy; 2024 KenaliTanaman. All rights reserved.
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
<?php /**PATH /home/reyhananf/Personal/Studies/projects/kenali-tanaman/resources/views/landing.blade.php ENDPATH**/ ?>