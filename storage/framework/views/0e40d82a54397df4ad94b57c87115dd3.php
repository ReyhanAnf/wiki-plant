<?php $__env->startSection('title', 'Discover Nature'); ?>

<?php $__env->startSection('styles'); ?>
    <style>
        .blob-bg {
            background-image: radial-gradient(#e1f8e8 2px, transparent 2px);
            background-size: 32px 32px;
        }
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob {
            animation: blob 7s infinite;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <div class="absolute inset-0 blob-bg opacity-30 pointer-events-none"></div>
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-yellow-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
        <div class="absolute top-40 -left-20 w-96 h-96 bg-brand-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>

        <div class="relative max-w-7xl mx-auto px-6 lg:px-8 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-brand-100 shadow-sm mb-8 animate-fade-in-up">
                <span class="w-2 h-2 rounded-full bg-brand-500 animate-pulse"></span>
                <span class="text-sm font-medium text-brand-900/80">Jelajahi Alam Sekitar</span>
            </div>

            <h1 class="font-serif text-5xl md:text-7xl font-semibold text-brand-900 leading-tight mb-8">
                WikiPlant <br>
                <span class="italic text-brand-500">Dengan Mudah.</span>
            </h1>

            <p class="max-w-2xl mx-auto text-lg md:text-xl text-gray-600 mb-12 leading-relaxed">
                Temukan informasi lengkap tentang tanaman di sekitar Anda hanya dengan sekali scan. Praktis, cepat, dan bermanfaat.
            </p>

            <div class="flex flex-col sm:flex-row justify-center gap-5">
                <a href="<?php echo e(route('vision.index')); ?>" class="group relative inline-flex items-center justify-center px-8 py-4 text-base font-semibold text-white bg-brand-900 rounded-full overflow-hidden shadow-xl hover:shadow-2xl transition-all duration-300">
                    <span class="absolute w-0 h-0 transition-all duration-500 ease-out bg-white rounded-full group-hover:w-56 group-hover:h-56 opacity-10"></span>
                    <span class="relative flex items-center gap-2">
                        Mulai Scan
                        <i class="ri-arrow-right-line group-hover:translate-x-1 transition-transform"></i>
                    </span>
                </a>
                <a href="#features" class="inline-flex items-center justify-center px-8 py-4 text-base font-semibold text-brand-900 bg-white border border-gray-200 rounded-full hover:bg-gray-50 hover:border-brand-200 transition-all shadow-sm hover:shadow-md">
                    Lihat Fitur
                </a>
            </div>


            <div class="mt-20 grid grid-cols-2 md:grid-cols-4 gap-8 max-w-4xl mx-auto border-t border-brand-900/5 pt-10">
                <div>
                    <div class="text-3xl font-serif font-bold text-brand-900"><?php echo e($totalPlants ?? '10+'); ?></div>
                    <div class="text-sm text-gray-500 font-medium">Tanaman</div>
                </div>
                <div>
                    <div class="text-3xl font-serif font-bold text-brand-900"><?php echo e($totalTargets ?? '50+'); ?></div>
                    <div class="text-sm text-gray-500 font-medium">Titik Scan</div>
                </div>
                <div>
                    <div class="text-3xl font-serif font-bold text-brand-900">Cepat</div>
                    <div class="text-sm text-gray-500 font-medium">Proses Scan</div>
                </div>
                <div>
                    <div class="text-3xl font-serif font-bold text-brand-900">Gratis</div>
                    <div class="text-sm text-gray-500 font-medium">Akses Penuh</div>
                </div>
            </div>
        </div>
    </section>


    <section id="features" class="py-24 bg-white relative">
        <div class="max-w-7xl mx-auto px-6">
            <div class="mb-16 md:text-center max-w-3xl mx-auto">
                <h2 class="font-serif text-3xl md:text-4xl font-semibold text-brand-900 mb-4">Fitur Utama</h2>
                <p class="text-gray-600">Kami membuat pengenalan tanaman menjadi lebih sederhana dan menyenangkan.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-6">

                <div class="md:col-span-2 bg-brand-50 rounded-3xl p-8 md:p-12 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-brand-200 rounded-full blur-3xl opacity-50 -translate-y-1/2 translate-x-1/2 group-hover:scale-110 transition-transform duration-700"></div>

                    <div class="relative z-10">
                        <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-brand-600 shadow-sm mb-6">
                            <i class="ri-smartphone-line text-2xl"></i>
                        </div>
                        <h3 class="font-serif text-2xl font-bold text-gray-900 mb-3">Scan Langsung</h3>
                        <p class="text-gray-600 max-w-md leading-relaxed">
                            Cukup buka kamera, arahkan ke QR Code tanaman, dan informasi akan langsung muncul. Tanpa perlu install aplikasi berat.
                        </p>
                    </div>
                </div>


                <div class="bg-gray-900 text-white rounded-3xl p-8 md:p-12 relative overflow-hidden group">
                    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1530968464165-7a1861cbaf9f?q=80&w=1000&auto=format&fit=crop')] bg-cover bg-center opacity-20 group-hover:opacity-30 transition-opacity duration-500"></div>
                    <div class="relative z-10 h-full flex flex-col justify-between">
                        <div class="w-14 h-14 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center text-white mb-6">
                            <i class="ri-leaf-line text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="font-serif text-2xl font-bold mb-3">Info Lengkap</h3>
                            <p class="text-gray-300 text-sm leading-relaxed">
                                Nama tanaman, jenis, hingga cara merawatnya tersedia lengkap dan mudah dipahami.
                            </p>
                        </div>
                    </div>
                </div>


                <div class="md:col-span-3 bg-white border border-gray-100 shadow-xl shadow-gray-100/50 rounded-3xl p-8 md:p-10 flex flex-col md:flex-row items-center gap-8">
                    <div class="flex-1">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-orange-100 text-orange-700 text-xs font-bold uppercase tracking-wide mb-4">
                            Fitur Baru
                        </div>
                        <h3 class="font-serif text-2xl font-bold text-gray-900 mb-3">Catat Perawatan</h3>
                        <p class="text-gray-600 leading-relaxed mb-6">
                             Kelola jadwal penyiraman dan pemberian pupuk tanaman Anda agar tetap subur dan sehat.
                        </p>
                    </div>
                    <div class="w-full md:w-1/3 bg-gray-50 rounded-2xl p-6 border border-dashed border-gray-200 text-center">
                        <i class="ri-history-line text-4xl text-gray-300 mb-2"></i>
                        <p class="text-sm text-gray-400">Riwayat Perawatan Anda</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master_public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/reyhananf/Data/Projects/Collage/kenali-tanaman/resources/views/landing.blade.php ENDPATH**/ ?>