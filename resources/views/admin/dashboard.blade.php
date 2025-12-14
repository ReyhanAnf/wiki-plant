@extends('layouts.master')
@section('title', 'Dashboard')

@section('content')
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
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4">{{ $totalPlants }}</h4>
                        <a href="{{ route('plants.index') }}" class="text-decoration-underline text-muted">Lihat semua tanaman</a>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-success-subtle rounded fs-3">
                            <i class="ri-plant-line text-success"></i>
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
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Total AR Target</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4">{{ $totalArTargets }}</h4>
                        <a href="{{ route('admin.ar-targets.index') }}" class="text-decoration-underline text-muted">Kelola target</a>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-warning-subtle rounded fs-3">
                            <i class="ri-camera-lens-line text-warning"></i>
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
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Total Aktivitas Perawatan</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4">{{ $totalLogs }}</h4>
                        <a href="{{ route('admin.plant-logs.index') }}" class="text-decoration-underline text-muted">Lihat riwayat</a>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-info-subtle rounded fs-3">
                            <i class="ri-file-list-3-line text-info"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Aktivitas Terbaru</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive table-card">
                    <table class="table table-hover table-centered align-middle table-nowrap mb-0">
                        <thead class="text-muted table-light">
                            <tr>
                                <th scope="col">Tanaman</th>
                                <th scope="col">Aktivitas</th>
                                <th scope="col">Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestLogs as $log)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <h5 class="fs-14 mb-1">{{ $log->plant->name }}</h5>
                                    </div>
                                </td>
                                <td>
                                    @if($log->activity_type == 'Siram')
                                        <span class="badge bg-info-subtle text-info">Siram</span>
                                    @elseif($log->activity_type == 'Pupuk')
                                        <span class="badge bg-success-subtle text-success">Pupuk</span>
                                    @elseif($log->activity_type == 'Panen')
                                        <span class="badge bg-warning-subtle text-warning">Panen</span>
                                    @elseif($log->activity_type == 'Sakit')
                                        <span class="badge bg-danger-subtle text-danger">Sakit</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">{{ $log->activity_type }}</span>
                                    @endif
                                </td>
                                <td class="text-muted">{{ $log->created_at->diffForHumans() }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center">Belum ada aktivitas.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-6">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">AR Target Populer</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive table-card">
                    <table class="table table-hover table-centered align-middle table-nowrap mb-0">
                        <thead class="text-muted table-light">
                            <tr>
                                <th scope="col">Judul</th>
                                <th scope="col">Views</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($popularTargets as $target)
                            <tr>
                                <td>{{ $target->title }}</td>
                                <td>{{ $target->views_count }}</td>
                                <td>
                                    @if($target->is_active)
                                        <span class="badge bg-success-subtle text-success">Active</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center">Belum ada data.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
