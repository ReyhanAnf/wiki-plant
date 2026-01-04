<?php $__env->startSection('title', 'Kebun Saya'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Kebun Saya</h4>
            <div class="page-title-right d-flex gap-2">
                <a href="<?php echo e(route('garden.print-all')); ?>" target="_blank" class="btn btn-info shadow-lg text-white">
                    <i class="ri-printer-line align-middle me-1"></i> Cetak Semua QR
                </a>
                <a href="<?php echo e(route('plants.index')); ?>" class="btn btn-success text-white shadow-lg">
                    <i class="ri-add-line align-middle me-1"></i> Tambah Tanaman
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <?php $__empty_1 = true; $__currentLoopData = $userPlants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $userPlant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="col-xl-3 col-md-6">
        <div class="card card-height-100 border-0 shadow-lg overflow-hidden position-relative group">

            <div class="position-absolute top-0 start-0 w-100 h-1 bg-success"></div>

            <div class="card-body p-4 text-center">
                <div class="mx-auto mb-4 bg-light rounded-4 p-1 d-inline-block shadow-inner position-relative" style="width: 120px; height: 120px;">

                    <?php if($userPlant->plant->photo_path): ?>
                        <img src="<?php echo e($userPlant->plant->photo_url); ?>" alt="" class="img-fluid rounded-4 object-cover w-100 h-100 shadow-sm">
                    <?php else: ?>
                        <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-white rounded-4">
                             <i class="ri-plant-line text-success display-4"></i>
                        </div>
                    <?php endif; ?>


                    <div class="position-absolute top-0 start-100 translate-middle">
                         <span class="badge rounded-pill bg-success border border-white shadow-sm">
                            <i class="ri-heart-3-fill align-middle me-1"></i> Adopsi
                         </span>
                    </div>
                </div>

                <h5 class="mb-1 text-truncate"><?php echo e($userPlant->nickname ?? $userPlant->plant->name); ?></h5>
                <p class="text-muted text-xs mb-3"><?php echo e($userPlant->plant->species); ?></p>


                <div class="row border-top border-bottom py-2 my-3 g-0 bg-light-subtle rounded">
                    <div class="col-12">
                        <div class="p-1">
                            <h6 class="mb-0 fs-14"><?php echo e($userPlant->adopted_at->diffForHumans()); ?></h6>
                            <small class="text-muted text-uppercase fs-10">Waktu Adopsi</small>
                        </div>
                    </div>
                </div>


                <div class="d-flex justify-content-center gap-2">
                    <a href="<?php echo e(route('vision.index')); ?>" class="btn btn-soft-success btn-sm btn-icon waves-effect waves-light" title="Rawat (Scan)">
                        <i class="ri-qr-scan-2-line"></i>
                    </a>
                    <a href="<?php echo e(route('garden.history', ['user_plant_id' => $userPlant->id])); ?>" class="btn btn-soft-info btn-sm btn-icon waves-effect waves-light" title="Riwayat">
                        <i class="ri-history-line"></i>
                    </a>
                    <button type="button" class="btn btn-soft-primary btn-sm btn-icon waves-effect waves-light btn-detail" data-id="<?php echo e($userPlant->id); ?>" title="Detail">
                        <i class="ri-file-list-3-line"></i>
                    </button>
                    <form action="<?php echo e(route('garden.destroy', $userPlant->id)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tanaman ini dari Kebun Anda?');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-soft-danger btn-sm btn-icon waves-effect waves-light" title="Hapus">
                            <i class="ri-delete-bin-line"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="col-12">
        <div class="text-center py-5">
            <div class="avatar-lg mx-auto mb-4 text-emerald-500 bg-emerald-50 rounded-full flex items-center justify-center">
                <i class="ri-plant-line display-4"></i>
            </div>
            <h3 class="text-gray-800">Kebun Kamu Masih Kosong</h3>
            <p class="text-muted mb-4">Mulai petualanganmu dengan mengadopsi tanaman baru!</p>
            <a href="<?php echo e(route('plants.index')); ?>" class="btn btn-emerald-500 btn-lg text-white shadow-md">
                <i class="ri-add-line me-2"></i> Tambah Tanaman Baru
            </a>
        </div>
    </div>
    <?php endif; ?>
</div>


<div class="modal fade" id="plantDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Tanaman</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="plantDetailContent">
                <div class="text-center py-5">
                    <div class="spinner-border text-emerald-500" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const detailModal = new bootstrap.Modal(document.getElementById('plantDetailModal'));
    const detailContent = document.getElementById('plantDetailContent');

    document.querySelectorAll('.btn-detail').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;

            // Show modal with loading state
            detailContent.innerHTML = `
                <div class="text-center py-5">
                    <div class="spinner-border text-success" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2 text-muted">Memuat detail...</p>
                </div>
            `;
            detailModal.show();

            // Fetch detail
            fetch(`/garden/${id}`)
                .then(response => response.json())
                .then(data => {
                    detailContent.innerHTML = data.html;
                })
                .catch(error => {
                    detailContent.innerHTML = `
                        <div class="text-center py-4 text-danger">
                            <i class="ri-error-warning-line display-4"></i>
                            <p>Gagal memuat data.</p>
                        </div>
                    `;
                    console.error('Error:', error);
                });
        });
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/reyhananf/Data/Projects/Collage/kenali-tanaman/resources/views/garden/index.blade.php ENDPATH**/ ?>