<?php $__env->startSection('title', 'Riwayat Perawatan'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Riwayat Perawatan Saya</h4>
                <?php if(request('user_plant_id')): ?>
                    <a href="<?php echo e(route('garden.history')); ?>" class="btn btn-sm btn-light">Tampilkan Semua</a>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-centered table-hover align-middle table-nowrap mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Waktu</th>
                                <th>Tanaman</th>
                                <th>Aktivitas</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <?php echo e($log->performed_at->format('d M Y H:i')); ?>

                                    <br>
                                    <small class="text-muted"><?php echo e($log->performed_at->diffForHumans()); ?></small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <?php if($log->userPlant->plant->image_url): ?>
                                            <img src="<?php echo e($log->userPlant->plant->image_url); ?>" class="avatar-xs rounded-circle me-2 object-cover">
                                        <?php endif; ?>
                                        <div>
                                            <h6 class="mb-0"><?php echo e($log->userPlant->nickname ?? $log->userPlant->plant->name); ?></h6>
                                            <small class="text-muted"><?php echo e($log->userPlant->plant->species); ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php
                                        $badges = [
                                            'Watering' => 'bg-info-subtle text-info',
                                            'Fertilizing' => 'bg-success-subtle text-success',
                                            'Pruning' => 'bg-warning-subtle text-warning',
                                            'Pest Control' => 'bg-danger-subtle text-danger',
                                            // Fallback for ID locale if stored that way
                                            'Siram' => 'bg-info-subtle text-info',
                                            'Pupuk' => 'bg-success-subtle text-success',
                                        ];
                                        $badgeClass = $badges[$log->action_type] ?? 'bg-secondary-subtle text-secondary';
                                    ?>
                                    <span class="badge <?php echo e($badgeClass); ?>"><?php echo e($log->action_type); ?></span>
                                </td>
                                <td>
                                    <?php echo e($log->notes ?? '-'); ?>

                                    <?php if($log->care_instruction_id): ?>
                                        <br><small class="text-muted fst-italic">Sesuai Instruksi</small>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="4" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="ri-history-line display-4 mb-3 d-block"></i>
                                        <p>Belum ada riwayat perawatan.</p>
                                        <a href="<?php echo e(route('vision.index')); ?>" class="btn btn-sm btn-success">Mulai Rawat Tanaman</a>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    <?php echo e($logs->withQueryString()->links()); ?>

                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/reyhananf/Data/Projects/Collage/kenali-tanaman/resources/views/garden/history.blade.php ENDPATH**/ ?>