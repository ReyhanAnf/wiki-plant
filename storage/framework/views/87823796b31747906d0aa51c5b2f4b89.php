<?php if($target->image_url): ?>
    <div class="w-full h-56 -mt-8 mx-auto rounded-xl overflow-hidden shadow-md mb-6 relative group">
        <img src="<?php echo e($target->image_url); ?>" alt="<?php echo e($target->title); ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
        <?php if($target->plant): ?>
            <div class="absolute top-2 right-2 bg-emerald-500/90 backdrop-blur-sm text-white text-xs px-2 py-1 rounded-md shadow-sm font-medium">
                <i class="ri-leaf-line mr-1"></i> Tertautkan Tanaman
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<div class="space-y-4">
    <div class="flex items-start justify-between">
        <div>
            <?php if($target->plant): ?>
                <p class="text-sm text-emerald-600 font-semibold mb-1 uppercase tracking-wider"><?php echo e($target->plant->species ?? 'Unknown Species'); ?></p>
            <?php endif; ?>
            <h1 class="text-2xl font-bold text-gray-900 leading-tight"><?php echo e($target->title); ?></h1>
        </div>
    </div>

    <?php if($target->plant): ?>
    <div class="flex items-center gap-4 text-sm text-gray-500 bg-gray-50 p-3 rounded-lg border border-gray-100">
        <div class="flex items-center gap-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-emerald-500" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />
            </svg>
            <span>Tanam: <strong><?php echo e($target->plant->planted_at ? $target->plant->planted_at : 'N/A'); ?></strong></span>
        </div>
    </div>
    <?php endif; ?>

    <div class="prose prose-emerald prose-sm text-gray-600 max-w-none">
        <?php echo $target->description; ?>

    </div>

    <?php if($target->cta_link): ?>
        <div class="pt-4 pb-4">
            <button onclick="togglePreview('<?php echo e($target->cta_link); ?>')" class="flex items-center justify-center w-full py-3.5 px-6 bg-emerald-600 text-white font-semibold text-base rounded-xl shadow-lg hover:bg-emerald-700 hover:shadow-emerald-500/25 transition-all transform hover:-translate-y-0.5 active:translate-y-0">
                <span><?php echo e($target->cta_text ?: 'View Content'); ?></span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd" />
                </svg>
            </button>

        </div>
    <?php endif; ?>

    <?php if(Auth::check()): ?>
        <div class="mt-4 pt-4 border-t border-gray-200">
            <?php if(isset($isOwned) && $isOwned): ?>
                <div class="mb-2 flex items-center justify-between">
                    <h3 class="font-semibold text-gray-800">Tindakan Pemeliharaan</h3>
                    <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-1 rounded-full"><i class="ri-home-heart-line mr-1"></i> Kebun Saya</span>
                </div>

                <?php if(isset($careInstructions) && count($careInstructions) > 0): ?>
                    <div class="grid grid-cols-2 gap-2">
                        <?php $__currentLoopData = $careInstructions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $instruction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $status = $instruction->user_status ?? ['is_done_today' => false, 'is_due' => true];
                                $isVisible = $status['is_done_today'] || $status['is_due'];
                            ?>

                            <?php if($isVisible): ?>
                                <?php if($instruction->frequency_unit == 'times_daily'): ?>
                                    
                                    <?php for($i = 1; $i <= $instruction->frequency_value; $i++): ?>
                                        <?php
                                            $isStepDone = $status['today_log_count'] >= $i;
                                            $isNextStep = $status['today_log_count'] == ($i - 1); // Only enable next step
                                        ?>

                                        <?php if($isStepDone): ?>
                                            <button disabled
                                                    class="flex items-center justify-center gap-2 p-3 rounded-xl bg-emerald-500 text-white border border-emerald-600 shadow-md opacity-80 cursor-not-allowed text-xs font-medium animate-pop">
                                                <i class="ri-check-line text-sm"></i> <?php echo e($i); ?>/<?php echo e($instruction->frequency_value); ?>

                                            </button>
                                        <?php elseif($isNextStep): ?>
                                            <button id="btn-care-<?php echo e($instruction->id); ?>-<?php echo e($i); ?>"
                                                    onclick="logCare('<?php echo e($userPlantId); ?>', '<?php echo e($instruction->action_type); ?>', '<?php echo e($instruction->id); ?>', '<?php echo e($i); ?>')"
                                                    class="flex items-center justify-center gap-2 p-3 rounded-xl bg-gray-50 border border-gray-100 shadow-sm hover:bg-emerald-50 hover:border-emerald-200 transition-all text-xs font-medium text-gray-700">
                                                <?php if($instruction->icon_url): ?>
                                                    <img src="<?php echo e($instruction->icon_url); ?>" class="w-4 h-4 opacity-70">
                                                <?php else: ?>
                                                    <span class="bg-gray-200 text-gray-600 text-[9px] w-4 h-4 flex items-center justify-center rounded-full">
                                                        <?php echo e($i); ?>

                                                    </span>
                                                <?php endif; ?>
                                                <?php echo e($instruction->action_type); ?> #<?php echo e($i); ?>

                                            </button>
                                        <?php else: ?>
                                            
                                            <button disabled
                                                    class="flex items-center justify-center gap-2 p-3 rounded-xl bg-gray-100/50 text-gray-400 border border-gray-100 shadow-none cursor-not-allowed text-xs font-medium opacity-50">
                                                <span class="bg-gray-200 text-gray-400 text-[9px] w-4 h-4 flex items-center justify-center rounded-full"><?php echo e($i); ?></span>
                                                <?php echo e($instruction->action_type); ?>

                                            </button>
                                        <?php endif; ?>
                                    <?php endfor; ?>

                                <?php else: ?>
                                    
                                    <?php if($status['is_done_today']): ?>
                                        <button disabled
                                                class="flex items-center justify-center gap-2 p-3 rounded-xl bg-emerald-500 text-white border border-emerald-600 shadow-md opacity-80 cursor-not-allowed text-sm font-medium animate-pop">
                                            <i class="ri-check-line text-lg"></i> Sudah Dilakukan
                                        </button>
                                    <?php else: ?>
                                        <button id="btn-care-<?php echo e($instruction->id); ?>"
                                                onclick="logCare('<?php echo e($userPlantId); ?>', '<?php echo e($instruction->action_type); ?>', '<?php echo e($instruction->id); ?>')"
                                                class="flex items-center justify-center gap-2 p-3 rounded-xl bg-gray-50 border border-gray-100 shadow-sm hover:bg-emerald-50 hover:border-emerald-200 transition-all text-sm font-medium text-gray-700">
                                            <?php if($instruction->icon_url): ?>
                                                <img src="<?php echo e($instruction->icon_url); ?>" class="w-5 h-5 opacity-70">
                                            <?php else: ?>
                                                <span class="bg-gray-200 text-gray-600 text-[10px] w-5 h-5 flex items-center justify-center rounded-full">
                                                    <?php echo e(substr($instruction->action_type, 0, 1)); ?>

                                                </span>
                                            <?php endif; ?>
                                            <?php echo e($instruction->action_type); ?>

                                        </button>
                                    <?php endif; ?>
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php else: ?>
                    <p class="text-sm text-gray-500 italic">Tidak ada instruksi pemeliharaan.</p>
                <?php endif; ?>

            <?php elseif($target->plant): ?>
                <button id="adopt-btn" onclick="adoptPlant('<?php echo e($target->plant->id); ?>')" class="w-full py-3 bg-gray-900 text-white font-semibold rounded-xl shadow-lg hover:bg-gray-800 transition-all flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" />
                    </svg>
                    Simpan ke Kebun Saya
                </button>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
<?php /**PATH /home/reyhananf/Data/Projects/Collage/kenali-tanaman/resources/views/vision/partials/overlay-card.blade.php ENDPATH**/ ?>