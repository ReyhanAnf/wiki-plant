<?php $__env->startSection('title', 'Manajemen Tanaman'); ?>

<?php $__env->startSection('css'); ?>
<!-- Sweet Alert css-->
<link href="<?php echo e(URL::asset('build/libs/sweetalert2/sweetalert2.min.css')); ?>" rel="stylesheet" type="text/css" />
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<div class="row">
    <div class="col-xl-4 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Total Tanaman</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value" data-target="<?php echo e($totalPlants); ?>"><?php echo e($totalPlants); ?></span></h4>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-success-subtle rounded fs-3">
                            <i class="ri-leaf-line text-success"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Tanaman Terbaru</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                         <h4 class="fs-18 fw-semibold ff-secondary mb-4"><?php echo e($latestPlant->name ?? 'N/A'); ?></h4>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-info-subtle rounded fs-3">
                            <i class="ri-time-line text-info"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Tanaman Terlama</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-18 fw-semibold ff-secondary mb-4"><?php echo e($oldestPlant->name ?? 'N/A'); ?></h4>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-warning-subtle rounded fs-3">
                            <i class="ri-timer-2-line text-warning"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header border-0">
                <div class="d-flex align-items-center justify-content-between">
                     <h4 class="card-title mb-0">Daftar Tanaman</h4>
                     <?php if(auth()->user()->is_admin): ?>
                     <div class="flex-shrink-0">
                        <a href="<?php echo e(route('plants.create')); ?>" class="btn btn-success" id="btn-add-plant">
                            <i class="ri-add-line align-middle me-1"></i> Tambah Tanaman
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card-body border border-dashed border-end-0 border-start-0">
                <form action="<?php echo e(route('plants.index')); ?>" method="GET">
                    <div class="row g-3">
                        <div class="col-xxl-5 col-sm-6">
                            <div class="search-box">
                                <input type="text" class="form-control search" name="search" placeholder="Cari nama, spesies, atau famili..." value="<?php echo e($searchQuery ?? ''); ?>">
                                <i class="ri-search-line search-icon"></i>
                            </div>
                        </div>
                        <div class="col-xxl-2 col-sm-4">
                            <div>
                                <select class="form-select" name="category">
                                    <option value="">Semua Kategori</option>
                                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($cat); ?>" <?php echo e($category == $cat ? 'selected' : ''); ?>><?php echo e($cat); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>
                         <div class="col-xxl-2 col-sm-4">
                            <div>
                                <select class="form-select" name="care_level">
                                    <option value="">Semua Level</option>
                                    <option value="easy" <?php echo e($careLevel == 'easy' ? 'selected' : ''); ?>>Easy</option>
                                    <option value="medium" <?php echo e($careLevel == 'medium' ? 'selected' : ''); ?>>Medium</option>
                                    <option value="hard" <?php echo e($careLevel == 'hard' ? 'selected' : ''); ?>>Hard</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-xxl-1 col-sm-4">
                            <div>
                                <button type="submit" class="btn btn-primary w-100"> <i class="ri-equalizer-fill me-1 align-bottom"></i> Filter</button>
                            </div>
                        </div>
                         <div class="col-xxl-2 col-sm-4">
                            <div>
                                <a href="<?php echo e(route('plants.index')); ?>" class="btn btn-light w-100">Reset</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle table-nowrap mb-0" id="plant-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Nama</th>
                                <th scope="col">Kategori</th>
                                <th scope="col">Level</th>
                                <th scope="col">Planted At</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="plant-table-body">
                            <?php $__empty_1 = true; $__currentLoopData = $plants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr id="plant-row-<?php echo e($plant->id); ?>">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <?php if($plant->photo_path): ?>
                                            <img src="<?php echo e(Storage::url($plant->photo_path)); ?>" alt="" class="avatar-sm rounded-circle me-2">
                                        <?php else: ?>
                                            <div class="avatar-sm me-2">
                                                <span class="avatar-title bg-white text-success rounded-circle fs-4">
                                                    <?php echo e(substr($plant->name, 0, 1)); ?>

                                                </span>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <h5 class="fs-14 my-1"><a href="#" class="text-reset name"><?php echo e($plant->name); ?></a></h5>
                                            <span class="text-muted species"><?php echo e($plant->species); ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td class="category">
                                    <?php if($plant->category): ?>
                                        <span class="badge bg-info-subtle text-info"><?php echo e($plant->category); ?></span>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td class="care_level">
                                    <?php if($plant->care_level === 'easy'): ?>
                                        <span class="badge bg-success-subtle text-success">Easy</span>
                                    <?php elseif($plant->care_level === 'medium'): ?>
                                        <span class="badge bg-warning-subtle text-warning">Medium</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger-subtle text-danger">Hard</span>
                                    <?php endif; ?>
                                </td>
                                <td class="planted_at"><?php echo e($plant->formatted_planted_at ?? '-'); ?></td>
                                <?php if(auth()->user()->is_admin): ?>
                                <td>
                                    <div class="dropdown d-inline-block">
                                        <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="ri-more-fill align-middle"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <a href="<?php echo e(route('admin.plant-logs.index', ['plant_id' => $plant->id])); ?>" class="dropdown-item edit-item-btn"><i class="ri-history-line align-bottom me-2 text-muted"></i> Riwayat</a>
                                            </li>
                                            <li>
                                                <?php if($plant->arTarget): ?>
                                                    <a href="<?php echo e(route('admin.ar-targets.edit', $plant->arTarget->id)); ?>" class="dropdown-item"><i class="ri-qr-scan-2-line align-bottom me-2 text-muted"></i> Edit AR</a>
                                                <?php else: ?>
                                                    <a href="<?php echo e(route('admin.ar-targets.create', ['plant_id' => $plant->id])); ?>" class="dropdown-item"><i class="ri-add-box-line align-bottom me-2 text-muted"></i> Buat AR</a>
                                                <?php endif; ?>
                                            </li>
                                            <li>
                                                <a href="<?php echo e(route('admin.plants.care.index', $plant->id)); ?>" class="dropdown-item"><i class="ri-heart-pulse-line align-bottom me-2 text-muted"></i> Perawatan</a>
                                            </li>
                                            <li>
                                                <a href="<?php echo e(route('plants.print', $plant->id)); ?>" class="dropdown-item" target="_blank"><i class="ri-printer-line align-bottom me-2 text-muted"></i> Cetak Label</a>
                                            </li>
                                            <li>
                                                <a href="<?php echo e(route('plants.edit', $plant->id)); ?>" class="dropdown-item btn-edit"><i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit</a>
                                            </li>
                                            <li>
                                                <a href="javascript:void(0);" class="dropdown-item remove-item-btn btn-delete" data-id="<?php echo e($plant->id); ?>"><i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Hapus</a>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                                <?php else: ?>
                                <td>
                                    <button class="btn btn-sm btn-success text-white shadow-sm hover:shadow-md transition-all btn-adopt"
                                            data-id="<?php echo e($plant->id); ?>"
                                            data-name="<?php echo e($plant->name); ?>">
                                        <i class="ri-add-line mr-1"></i> Simpan ke Kebun
                                    </button>
                                </td>
                                <?php endif; ?>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr id="no-data-row">
                                <td colspan="<?php echo e(auth()->user()->is_admin ? 5 : 4); ?>" class="text-center">
                                    <?php if($searchQuery ?? false): ?>
                                        Tanaman dengan nama "<?php echo e($searchQuery); ?>" tidak ditemukan.
                                    <?php else: ?>
                                        Belum ada data tanaman.
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    <?php echo e($plants->appends(request()->query())->links()); ?>

                </div>
            </div>
        </div>
    </div>
</div>


<?php echo $__env->make('plants.partials.modal-log', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>

<script src="<?php echo e(URL::asset('build/libs/sweetalert2/sweetalert2.min.js')); ?>"></script>
<?php echo app('Illuminate\Foundation\Vite')('resources/js/plant-management.js'); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/reyhananf/Data/Projects/Collage/kenali-tanaman/resources/views/plants/index.blade.php ENDPATH**/ ?>