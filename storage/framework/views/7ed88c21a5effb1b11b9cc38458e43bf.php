<?php $__env->startSection('title', 'Daftar Tanaman'); ?>

<?php $__env->startSection('content'); ?>
<div class="relative pt-32 pb-20 lg:pt-40 lg:pb-32 overflow-hidden bg-brand-50 min-h-screen">
    <div class="absolute inset-0 blob-bg opacity-30 pointer-events-none"></div>

    <div class="relative max-w-7xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-16">
             <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-brand-100 shadow-sm mb-6">
                <span class="w-2 h-2 rounded-full bg-brand-500 animate-pulse"></span>
                <span class="text-sm font-medium text-brand-900/80">Koleksi Tanaman</span>
            </div>
            <h1 class="font-serif text-4xl md:text-5xl font-bold text-brand-900 mb-6">Jelajahi Flora Kami</h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto mb-10">
                Temukan berbagai jenis tanaman dan pindai QR Code untuk informasi mendalam.
            </p>

            <form action="<?php echo e(route('plants.public_index')); ?>" method="GET" class="max-w-2xl mx-auto relative">
                <input type="text"
                       name="search"
                       value="<?php echo e($search ?? ''); ?>"
                       placeholder="Cari nama tanaman, spesies, atau keluarga..."
                       class="w-full pl-12 pr-4 py-4 rounded-full border border-gray-200 focus:border-brand-500 focus:ring-2 focus:ring-brand-200 outline-none transition-all shadow-lg shadow-gray-100/50 text-gray-700 placeholder:text-gray-400">
                <div class="absolute left-5 top-1/2 -translate-y-1/2 text-gray-400">
                    <i class="ri-search-line text-xl"></i>
                </div>
                <?php if(request('search')): ?>
                    <a href="<?php echo e(route('plants.public_index')); ?>" class="absolute right-4 top-1/2 -translate-y-1/2 px-3 py-1 text-xs font-semibold text-gray-500 bg-gray-100 hover:bg-gray-200 rounded-full transition-colors">
                        Reset
                    </a>
                <?php endif; ?>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php $__currentLoopData = $plants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-white rounded-3xl shadow-xl shadow-gray-100/50 overflow-hidden group hover:-translate-y-2 transition-transform duration-300 border border-gray-100 flex flex-col h-full">
                <div class="relative h-64 overflow-hidden bg-gray-100">
                    <?php if($plant?->arTarget?->image_url): ?>
                        <img src="<?php echo e($plant?->arTarget?->image_url); ?>" alt="<?php echo e($plant->name); ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                            <i class="ri-image-line text-4xl"></i>
                        </div>
                    <?php endif; ?>
                    <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-semibold uppercase tracking-wider text-brand-800 shadow-sm">
                        <?php echo e($plant->category ?? 'Tanaman'); ?>

                    </div>
                </div>

                <div class="p-8 flex-grow flex flex-col">
                    <h3 class="font-serif text-2xl font-bold text-brand-900 mb-2"><?php echo e($plant->name); ?></h3>
                    <p class="text-sm text-brand-600 italic mb-4 font-medium"><?php echo e($plant->species); ?></p>

                    <p class="text-gray-600 text-sm line-clamp-3 mb-6 flex-grow">
                        <?php echo e($plant->description ?? 'Deskripsi belum tersedia.'); ?>

                    </p>

                    <div class="mt-auto pt-6 border-t border-gray-100 flex items-center justify-between">
                         <div class="flex flex-col gap-1">
                            <span class="text-xs text-gray-500 font-medium uppercase tracking-wide">Scan Me</span>
                             <div class="p-2 bg-white rounded-xl border border-gray-100 shadow-sm inline-block">
                                <?php echo $plant->qr_code_svg; ?>

                            </div>
                        </div>

                        <a href="<?php echo e(route('plants.public', $plant)); ?>" class="inline-flex items-center gap-2 text-brand-600 font-semibold hover:text-brand-800 transition-colors group/link">
                            Detail Tanaman
                            <i class="ri-arrow-right-line group-hover/link:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="mt-16">
            <?php echo e($plants->links('pagination::tailwind')); ?>

        </div>
    </div>
</div>

<style>
    .blob-bg {
        background-image: radial-gradient(#e1f8e8 2px, transparent 2px);
        background-size: 32px 32px;
    }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master_public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/reyhananf/Data/Projects/Collage/kenali-tanaman/resources/views/plants/public_index.blade.php ENDPATH**/ ?>