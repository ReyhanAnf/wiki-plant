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
            </div><!-- end card header -->

            <div class="card-body">
                <?php if(session('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo e(session('success')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-centered table-hover align-middle table-nowrap mb-0">
                        <thead class="text-muted table-light">
                            <tr>
                                <th scope="col">Image</th>
                                <th scope="col">Title</th>
                                <th scope="col">Connected Plant</th>
                                <th scope="col">Views</th>
                                <th scope="col">Status</th>
                                <th scope="col" class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $targets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $target): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td>
                                        <img src="<?php echo e($target->image_url); ?>" alt="<?php echo e($target->title); ?>" class="h-10 w-10 rounded-full object-cover border border-gray-200" style="width: 40px; height: 40px;">
                                    </td>
                                    <td>
                                        <div class="font-medium text-gray-900"><?php echo e($target->title); ?></div>
                                        <div class="text-gray-500 text-xs truncate max-w-xs"><?php echo e($target->description); ?></div>
                                    </td>
                                    <td>
                                        <?php if($target->plant): ?>
                                            <span class="badge bg-success-subtle text-success"><?php echo e($target->plant->name); ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary-subtle text-secondary">Unlinked</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo e($target->views_count); ?></td>
                                    <td>
                                        <?php if($target->is_active): ?>
                                            <span class="badge bg-success-subtle text-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger-subtle text-danger">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-right">
                                        <div class="hstack gap-3 flex-wrap justify-content-end">
                                            <a href="<?php echo e(route('admin.ar-targets.show', $target)); ?>" class="link-success fs-15" title="Show"><i class="ri-eye-2-line"></i></a>
                                            <a href="<?php echo e(route('admin.ar-targets.download-qr', $target)); ?>" class="link-info fs-15" title="Download QR"><i class="ri-qr-code-line"></i></a>
                                            <a href="<?php echo e(route('vision.scan', $target->id)); ?>" target="_blank" class="link-secondary fs-15" title="Preview"><i class="ri-smartphone-line"></i></a>
                                            <a href="<?php echo e(route('admin.ar-targets.edit', $target)); ?>" class="link-warning fs-15" title="Edit"><i class="ri-edit-2-line"></i></a>
                                            <form action="<?php echo e(route('admin.ar-targets.destroy', $target)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this item?');">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="link-danger fs-15 border-0 bg-transparent p-0" title="Delete"><i class="ri-delete-bin-line"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="5" class="text-center">
                                        No AR Targets found. <a href="<?php echo e(route('admin.ar-targets.create')); ?>" class="text-primary text-decoration-underline">Create one now</a>.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    <?php echo e($targets->links()); ?>

                </div>
            </div><!-- end card-body -->
        </div><!-- end card -->
    </div><!-- end col -->
</div><!-- end row -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/reyhananf/Personal/Studies/projects/kenali-tanaman/resources/views/admin/ar_targets/index.blade.php ENDPATH**/ ?>