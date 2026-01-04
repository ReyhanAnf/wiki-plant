<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Tanaman: <?php echo e($plant->name); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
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
</head>
<body class="bg-brand-50 min-h-screen text-gray-800 font-sans antialiased">

    <!-- Navigation Back -->
    <nav class="fixed top-0 w-full z-50 p-4">
        <div class="max-w-3xl mx-auto">
            <a href="<?php echo e(route('plants.public_index')); ?>" class="inline-flex items-center gap-2 bg-white/80 backdrop-blur-md px-4 py-2 rounded-full shadow-sm hover:bg-white transition-all text-sm font-medium text-gray-600 hover:text-brand-800">
                <i class="ri-arrow-left-line"></i> Kembali
            </a>
        </div>
    </nav>

    <div class="max-w-3xl mx-auto bg-white min-h-screen shadow-2xl relative">
        <!-- Hero Image -->
        <div class="relative h-96">
            <?php if($plant->photo_url): ?>
                <img src="<?php echo e($plant->photo_url); ?>" alt="<?php echo e($plant->name); ?>" class="w-full h-full object-cover">
            <?php else: ?>
                <div class="w-full h-full bg-brand-100 flex items-center justify-center text-brand-300">
                    <i class="ri-image-line text-6xl"></i>
                </div>
            <?php endif; ?>
            <div class="absolute inset-0 bg-gradient-to-t from-white via-transparent to-transparent"></div>

            <div class="absolute bottom-0 left-0 right-0 p-8">
                 <div class="inline-block px-3 py-1 bg-brand-500 text-white text-xs font-bold uppercase tracking-wider rounded-full mb-3 shadow-md">
                    <?php echo e($plant->category ?? 'Tanaman'); ?>

                </div>
                <h1 class="font-serif text-5xl font-bold text-brand-900 mb-1 leading-tight"><?php echo e($plant->name); ?></h1>
                <p class="text-xl text-gray-600 italic font-medium opacity-90"><?php echo e($plant->species); ?></p>
            </div>
        </div>

        <div class="px-8 pb-12 space-y-10">
            <!-- Main Details -->
            <div class="grid grid-cols-2 gap-6 p-6 bg-brand-50/50 rounded-2xl border border-brand-100">
                <div>
                    <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Keluarga (Family)</span>
                    <span class="text-lg font-semibold text-brand-900"><?php echo e($plant->family ?? '-'); ?></span>
                </div>
                 <div>
                    <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Asal (Origin)</span>
                    <span class="text-lg font-semibold text-brand-900"><?php echo e($plant->origin ?? '-'); ?></span>
                </div>
                <div>
                     <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Ditanam Sejak</span>
                    <span class="text-lg font-semibold text-brand-900"><?php echo e($plant->formatted_planted_at ?? '-'); ?></span>
                </div>
                 <div>
                     <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Suhu Ideal</span>
                    <span class="text-lg font-semibold text-brand-900"><?php echo e($plant->temperature ?? '-'); ?></span>
                </div>
            </div>

            <!-- Description -->
            <div>
                <h2 class="font-serif text-2xl font-bold text-brand-900 mb-4 flex items-center gap-2">
                    <i class="ri-book-open-line text-brand-500"></i> Deskripsi
                </h2>
                <div class="prose prose-brand max-w-none text-gray-600 leading-relaxed">
                    <p><?php echo e($plant->description ?? 'Belum ada deskripsi.'); ?></p>
                </div>
            </div>

            <!-- Care Requirements -->
            <div>
                <h2 class="font-serif text-2xl font-bold text-brand-900 mb-6 flex items-center gap-2">
                    <i class="ri-heart-pulse-line text-brand-500"></i> Kebutuhan Perawatan
                </h2>
                <div class="grid grid-cols-3 gap-4">
                    <!-- Sunlight -->
                     <div class="bg-orange-50 p-4 rounded-2xl text-center border border-orange-100">
                        <div class="w-10 h-10 bg-orange-100 text-orange-500 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="ri-sun-line text-xl"></i>
                        </div>
                        <span class="block text-xs font-bold text-gray-400 uppercase mb-1">Sinar Matahari</span>
                        <span class="font-semibold text-gray-800 text-sm">
                            <?php echo e(match($plant->sunlight) {
                                'full_sun' => 'Penuh',
                                'partial_shade' => 'Parsial',
                                'shade' => 'Teduh',
                                default => '-'
                            }); ?>

                        </span>
                    </div>

                    <!-- Watering -->
                    <div class="bg-blue-50 p-4 rounded-2xl text-center border border-blue-100">
                        <div class="w-10 h-10 bg-blue-100 text-blue-500 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="ri-drop-line text-xl"></i>
                        </div>
                        <span class="block text-xs font-bold text-gray-400 uppercase mb-1">Penyiraman</span>
                         <span class="font-semibold text-gray-800 text-sm">
                            <?php echo e(match($plant->watering) {
                                'frequent' => 'Sering',
                                'moderate' => 'Sedang',
                                'sparse' => 'Jarang',
                                default => '-'
                            }); ?>

                        </span>
                    </div>

                    <!-- Care Level -->
                    <div class="bg-green-50 p-4 rounded-2xl text-center border border-green-100">
                        <div class="w-10 h-10 bg-green-100 text-green-500 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="ri-plant-line text-xl"></i>
                        </div>
                        <span class="block text-xs font-bold text-gray-400 uppercase mb-1">Tingkat Perawatan</span>
                         <span class="font-semibold text-gray-800 text-sm capitalize">
                             <?php echo e($plant->care_level ?? '-'); ?>

                        </span>
                    </div>
                </div>
            </div>

            <!-- Notes -->
            <?php if($plant->notes): ?>
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-6 rounded-r-xl">
                 <h3 class="font-bold text-yellow-800 mb-2 flex items-center gap-2">
                    <i class="ri-sticky-note-line"></i> Catatan Tambahan
                </h3>
                <p class="text-yellow-700 text-sm italic">
                    "<?php echo e($plant->notes); ?>"
                </p>
            </div>
            <?php endif; ?>

            <!-- Live Sensor Data (Simulated) -->
            <div>
                 <h2 class="font-serif text-2xl font-bold text-brand-900 mb-6 flex items-center gap-2">
                    <i class="ri-dashboard-line text-brand-500"></i> Kondisi Saat Ini (Live)
                </h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="p-6 rounded-2xl bg-white border border-gray-100 shadow-lg shadow-gray-100/50 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-red-50 text-red-500 flex items-center justify-center text-2xl">
                             <i class="ri-temp-hot-line"></i>
                        </div>
                        <div>
                             <span class="block text-xs text-gray-400 uppercase font-bold">Suhu Lingkungan</span>
                             <span class="text-2xl font-bold text-gray-800"><?php echo e($dummyData['temperature']); ?>°C</span>
                        </div>
                    </div>
                     <div class="p-6 rounded-2xl bg-white border border-gray-100 shadow-lg shadow-gray-100/50 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center text-2xl">
                             <i class="ri-contrast-drop-line"></i>
                        </div>
                        <div>
                             <span class="block text-xs text-gray-400 uppercase font-bold">Kelembaban Tanah</span>
                             <span class="text-2xl font-bold text-gray-800"><?php echo e($dummyData['humidity']); ?>%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Plant Logs (Timeline) -->
            <?php if($plant->plantLogs->isNotEmpty()): ?>
            <div>
                <h2 class="font-serif text-2xl font-bold text-brand-900 mb-6 flex items-center gap-2">
                    <i class="ri-history-line text-brand-500"></i> Riwayat Aktivitas
                </h2>
                <div class="relative pl-4 border-l-2 border-brand-100 space-y-8">
                     <?php $__currentLoopData = $plant->plantLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="relative">
                        <div class="absolute -left-[21px] top-1 w-4 h-4 rounded-full bg-white border-4 border-brand-500"></div>
                        <div class="text-xs text-brand-600 font-bold uppercase mb-1 tracking-wider"><?php echo e($log->created_at->translatedFormat('d F Y, H:i')); ?></div>
                        <h4 class="text-lg font-bold text-gray-900 mb-1"><?php echo e($log->activity_type); ?></h4>
                         <?php if($log->description): ?>
                        <p class="text-gray-600 text-sm bg-gray-50 p-3 rounded-lg border border-gray-100 inline-block">
                             <?php echo e($log->description); ?>

                        </p>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <?php endif; ?>

            <div class="pt-8 border-t border-gray-100 text-center text-gray-400 text-sm">
                ID Tanaman: #<?php echo e($plant->id); ?> &bull; WikiPlant System
            </div>
        </div>
    </div>
</body>
</html>
<?php /**PATH /home/reyhananf/Data/Projects/Collage/kenali-tanaman/resources/views/plants/public.blade.php ENDPATH**/ ?>