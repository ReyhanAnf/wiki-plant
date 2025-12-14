<?php if($target->image_url): ?>
    <div class="w-full h-48 -mt-10 rounded-2xl overflow-hidden shadow-lg">
        <img src="<?php echo e($target->image_url); ?>" alt="<?php echo e($target->title); ?>" class="w-full h-full object-cover">
    </div>
<?php endif; ?>

<div class="mt-6">
    <h1 class="text-3xl font-bold tracking-tight"><?php echo e($target->title); ?></h1>
    <div class="prose prose-invert prose-lg mt-4 text-white/80 max-w-none">
        <?php echo $target->description; ?>

    </div>
</div>

<?php if($target->cta_link): ?>
    <div class="mt-8">
        <a href="<?php echo e($target->cta_link); ?>" target="_blank" class="block w-full text-center py-4 px-6 bg-emerald-500 text-black font-bold text-lg rounded-xl shadow-lg hover:bg-emerald-400 transition-colors">
            <?php echo e($target->cta_text); ?>

        </a>
    </div>
<?php endif; ?><?php /**PATH /home/reyhananf/Personal/Studies/projects/kenali-tanaman/resources/views/vision/partials/overlay-card.blade.php ENDPATH**/ ?>