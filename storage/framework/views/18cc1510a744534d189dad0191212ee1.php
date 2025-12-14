<?php $__env->startSection('title', 'Edit AR Target'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Edit AR Target</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('admin.ar-targets.index')); ?>">AR Targets</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Edit Target: <?php echo e($target->title); ?></h4>
            </div>
            <div class="card-body">
                <form action="<?php echo e(route('admin.ar-targets.update', $target)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <?php echo $__env->make('admin.ar_targets._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <div class="row mt-4">
                        <div class="col-lg-12">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="<?php echo e(route('admin.ar-targets.index')); ?>" class="btn btn-light">Cancel</a>
                                <button type="submit" class="btn btn-primary">Update Target</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/reyhananf/Personal/Studies/projects/kenali-tanaman/resources/views/admin/ar_targets/edit.blade.php ENDPATH**/ ?>