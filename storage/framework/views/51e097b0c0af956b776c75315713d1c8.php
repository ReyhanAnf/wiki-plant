<div class="row g-3">
    <div class="col-12">
        <label for="title" class="form-label">Title</label>
        <input type="text" name="title" id="title" class="form-control" value="<?php echo e(old('title', $target->title ?? '')); ?>" required placeholder="Enter target title">
        <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="col-12">
        <label for="description" class="form-label">Description (HTML supported)</label>
        <textarea id="description" name="description" rows="5" class="form-control" placeholder="Enter description"><?php echo e(old('description', $target->description ?? '')); ?></textarea>
        <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="col-md-6">
        <label for="image_url" class="form-label">Header Image URL</label>
        <input type="url" name="image_url" id="image_url" class="form-control" value="<?php echo e(old('image_url', $target->image_url ?? '')); ?>" placeholder="https://example.com/image.jpg">
        <?php $__errorArgs = ['image_url'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="col-md-6">
        <label for="cta_link" class="form-label">CTA Button Link</label>
        <input type="url" name="cta_link" id="cta_link" class="form-control" value="<?php echo e(old('cta_link', $target->cta_link ?? '')); ?>" placeholder="https://example.com/learn-more">
        <?php $__errorArgs = ['cta_link'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="col-md-6">
        <label for="cta_text" class="form-label">CTA Button Text</label>
        <input type="text" name="cta_text" id="cta_text" class="form-control" value="<?php echo e(old('cta_text', $target->cta_text ?? 'Learn More')); ?>" placeholder="Enter button text">
        <?php $__errorArgs = ['cta_text'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="col-12">
        <div class="form-check form-switch form-switch-lg">
            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" <?php if(old('is_active', $target->is_active ?? true)): echo 'checked'; endif; ?>>
            <label class="form-check-label" for="is_active">Active Status</label>
        </div>
        <p class="text-muted text-sm mt-1">Inactive targets will not appear in VisionMode.</p>
    </div>
</div>
<?php /**PATH /home/reyhananf/Personal/Studies/projects/kenali-tanaman/resources/views/admin/ar_targets/_form.blade.php ENDPATH**/ ?>