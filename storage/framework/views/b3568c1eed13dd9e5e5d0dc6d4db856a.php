<?php $__env->startSection('title', 'Manajemen AR Target'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Manajemen AR Target</h4>
                <div class="flex-shrink-0">
                    <a href="<?php echo e(route('admin.ar-targets.create')); ?>" class="btn btn-primary">
                        <i class="ri-add-line align-middle me-1"></i> Tambah Target Baru
                    </a>
                </div>
            </div>


            <div class="card-body">
                <?php if(session('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo e(session('success')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <p class="text-muted mb-4">Total Targets: <?php echo e($targets->total()); ?></p>

                <div class="row">
                    <?php $__empty_1 = true; $__currentLoopData = $targets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $target): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="col-xl-3 col-md-6">
                            <div class="card card-height-100 border-0 shadow-lg overflow-hidden position-relative group">

                                <div class="position-absolute top-0 start-0 w-100 h-1 <?php echo e($target->is_active ? 'bg-success' : 'bg-danger'); ?>"></div>

                                <div class="card-body p-4 text-center">
                                    <div class="mx-auto mb-4 bg-light rounded-4 p-3 d-inline-block shadow-inner position-relative">

                                        <?php echo \SimpleSoftwareIO\QrCode\Facades\QrCode::size(140)->color(30, 41, 59)->generate($target->id); ?>



                                        <div class="position-absolute top-0 start-100 translate-middle">
                                            <?php if($target->is_active): ?>
                                                <span class="badge rounded-pill bg-success border border-white shadow-sm">Active</span>
                                            <?php else: ?>
                                                <span class="badge rounded-pill bg-danger border border-white shadow-sm">Inactive</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <h5 class="mb-1 text-truncate"><?php echo e($target->title); ?></h5>
                                    <p class="text-muted text-xs mb-3"><?php echo e($target->plant ? $target->plant->name : 'No Linked Plant'); ?></p>


                                    <div class="row border-top border-bottom py-2 my-3 g-0 bg-light-subtle rounded">
                                        <div class="col-6 border-end">
                                            <div class="p-1">
                                                <h6 class="mb-0 fs-14"><?php echo e($target->views_count ?? 0); ?></h6>
                                                <small class="text-muted text-uppercase fs-10">Scans</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="p-1">
                                                <h6 class="mb-0 fs-14 fw-normal text-truncate px-2"><?php echo e($target->id); ?></h6>
                                                <small class="text-muted text-uppercase fs-10">Target ID</small>
                                            </div>
                                        </div>
                                    </div>


                                    <?php if($target->image_url): ?>
                                        <div class="mb-3 d-flex justify-content-center">
                                            <img src="<?php echo e($target->image_url); ?>" alt="" class="rounded-circle border border-2 border-white shadow-sm" style="width: 32px; height: 32px; object-fit: cover;">
                                        </div>
                                    <?php endif; ?>


                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="<?php echo e(route('admin.ar-targets.download-qr', $target)); ?>" class="btn btn-soft-info btn-sm btn-icon waves-effect waves-light" title="Download QR">
                                            <i class="ri-download-2-line"></i>
                                        </a>
                                        <a href="<?php echo e(route('vision.scan', $target->id)); ?>" target="_blank" class="btn btn-soft-primary btn-sm btn-icon waves-effect waves-light" title="Preview">
                                            <i class="ri-eye-line"></i>
                                        </a>
                                        <a href="<?php echo e(route('admin.ar-targets.edit', $target)); ?>" class="btn btn-soft-warning btn-sm btn-icon waves-effect waves-light" title="Edit">
                                            <i class="ri-edit-line"></i>
                                        </a>
                                        <form action="<?php echo e(route('admin.ar-targets.destroy', $target)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Delete this target?');">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-soft-danger btn-sm btn-icon waves-effect waves-light" title="Delete">
                                                <i class="ri-delete-bin-line"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="col-12">
                            <div class="alert alert-warning text-center">
                                No AR Targets found.
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mt-4">
                    <?php echo e($targets->links()); ?>

                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/reyhananf/Data/Projects/Collage/kenali-tanaman/resources/views/admin/ar_targets/index.blade.php ENDPATH**/ ?>