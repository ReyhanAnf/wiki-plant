<div class="app-menu navbar-menu">

    <div class="navbar-brand-box">
        <!-- Dark Logo-->
        <a href="<?php echo e(route('home')); ?>" class="logo logo-dark">
            <span class="logo-sm">
                <img src="<?php echo e(asset('img/logo.png')); ?>" alt="" height="22">
            </span>
            <span class="logo-lg">
                <span class="d-flex align-items-center gap-2 justify-content-center py-4">
                    <img src="<?php echo e(asset('img/logo.png')); ?>" alt="" height="24">
                    <h4 class="mb-0 fw-bold text-dark">WikiPlant</h4>
                </span>
            </span>
        </a>
        <!-- Light Logo-->
        <a href="<?php echo e(route('home')); ?>" class="logo logo-light">
            <span class="logo-sm">
                <img src="<?php echo e(asset('img/logo.png')); ?>" alt="" height="22">
            </span>
            <span class="logo-lg">
                <span class="d-flex align-items-center gap-2 justify-content-center py-4">
                    <img src="<?php echo e(asset('img/logo.png')); ?>" alt="" height="24">
                    <h4 class="mb-0 fw-bold text-white">WikiPlant</h4>
                </span>
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">

            <div id="two-column-menu">
            </div>
            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title"><span data-key="t-menu">Menu</span></li>

                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo e(Request::routeIs('garden.index') ? 'active' : ''); ?>" href="<?php echo e(route('garden.index')); ?>">
                        <i class="ri-plant-line"></i> <span>Kebun Saya</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo e(Request::routeIs('garden.history') ? 'active' : ''); ?>" href="<?php echo e(route('garden.history')); ?>">
                        <i class="ri-history-line"></i> <span>Riwayat Perawatan</span>
                    </a>
                </li>

                <?php if(auth()->user()->is_admin): ?>
                <li class="menu-title"><span data-key="t-admin">Admin</span></li>

                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo e(Request::routeIs('admin.dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('admin.dashboard')); ?>">
                        <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Dashboards</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo e(Request::routeIs('admin.farmers*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.farmers.index')); ?>">
                        <i class="ri-group-line"></i> <span>Manajemen Petani</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo e(Request::routeIs('plants*') ? 'active' : ''); ?>" href="<?php echo e(route('plants.index')); ?>">
                        <i class="ri-plant-line"></i> <span>Manajemen Tanaman</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo e(Request::routeIs('admin.ar-targets*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.ar-targets.index')); ?>">
                        <i class="ri-camera-lens-line"></i> <span>Manajemen AR Target</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link <?php echo e(Request::routeIs('admin.plant-logs*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.plant-logs.index')); ?>">
                        <i class="ri-file-list-3-line"></i> <span>Log Perawatan (Admin)</span>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>

    <div class="sidebar-background"></div>
</div>
<div class="vertical-overlay"></div>

<?php /**PATH /home/reyhananf/Data/Projects/Collage/kenali-tanaman/resources/views/layouts/sidebar.blade.php ENDPATH**/ ?>
