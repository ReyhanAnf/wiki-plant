<?php $__env->startSection('title', 'Riwayat Perawatan'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    Riwayat Perawatan Tanaman
                    <?php if(request('plant_id')): ?>
                        - <?php echo e(\App\Models\Plant::find(request('plant_id'))->name ?? 'Unknown Plant'); ?>

                        <a href="<?php echo e(route('admin.plant-logs.index')); ?>" class="btn btn-sm btn-outline-secondary ms-2">Clear Filter</a>
                    <?php endif; ?>
                </h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-centered table-hover align-middle table-nowrap mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Tanaman</th>
                                <th>Aktivitas</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($log->created_at->format('d M Y H:i')); ?></td>
                                <td>
                                    <a href="<?php echo e(route('admin.plant-logs.index', ['plant_id' => $log->plant_id])); ?>" class="fw-medium link-primary"><?php echo e($log->plant->name); ?></a>
                                </td>
                                <td>
                                    <?php if($log->activity_type == 'Siram'): ?>
                                        <span class="badge bg-info-subtle text-info">Siram</span>
                                    <?php elseif($log->activity_type == 'Pupuk'): ?>
                                        <span class="badge bg-success-subtle text-success">Pupuk</span>
                                    <?php elseif($log->activity_type == 'Panen'): ?>
                                        <span class="badge bg-warning-subtle text-warning">Panen</span>
                                    <?php elseif($log->activity_type == 'Sakit'): ?>
                                        <span class="badge bg-danger-subtle text-danger">Sakit</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary-subtle text-secondary"><?php echo e($log->activity_type); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo e($log->description ?? '-'); ?></td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="4" class="text-center">Belum ada data riwayat perawatan.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    <?php echo e($logs->links()); ?>

                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/reyhananf/Personal/Studies/projects/kenali-tanaman/resources/views/admin/plant_logs/index.blade.php ENDPATH**/ ?>