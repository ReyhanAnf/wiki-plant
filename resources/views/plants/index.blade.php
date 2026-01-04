@extends('layouts.master')
@section('title', 'Manajemen Tanaman')

@section('css')
<!-- Sweet Alert css-->
<link href="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
{{-- Statistics Cards --}}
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
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value" data-target="{{ $totalPlants }}">{{ $totalPlants }}</span></h4>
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
                         <h4 class="fs-18 fw-semibold ff-secondary mb-4">{{ $latestPlant->name ?? 'N/A' }}</h4>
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
                        <h4 class="fs-18 fw-semibold ff-secondary mb-4">{{ $oldestPlant->name ?? 'N/A' }}</h4>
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
                     @if(auth()->user()->is_admin)
                     <div class="flex-shrink-0">
                        <a href="{{ route('plants.create') }}" class="btn btn-success" id="btn-add-plant">
                            <i class="ri-add-line align-middle me-1"></i> Tambah Tanaman
                        </a>
                    </div>
                    @endif
                </div>
            </div>

            <div class="card-body border border-dashed border-end-0 border-start-0">
                <form action="{{ route('plants.index') }}" method="GET">
                    <div class="row g-3">
                        <div class="col-xxl-5 col-sm-6">
                            <div class="search-box">
                                <input type="text" class="form-control search" name="search" placeholder="Cari nama, spesies, atau famili..." value="{{ $searchQuery ?? '' }}">
                                <i class="ri-search-line search-icon"></i>
                            </div>
                        </div>
                        <div class="col-xxl-2 col-sm-4">
                            <div>
                                <select class="form-select" name="category">
                                    <option value="">Semua Kategori</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat }}" {{ $category == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                         <div class="col-xxl-2 col-sm-4">
                            <div>
                                <select class="form-select" name="care_level">
                                    <option value="">Semua Level</option>
                                    <option value="easy" {{ $careLevel == 'easy' ? 'selected' : '' }}>Easy</option>
                                    <option value="medium" {{ $careLevel == 'medium' ? 'selected' : '' }}>Medium</option>
                                    <option value="hard" {{ $careLevel == 'hard' ? 'selected' : '' }}>Hard</option>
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
                                <a href="{{ route('plants.index') }}" class="btn btn-light w-100">Reset</a>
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
                            @forelse ($plants as $plant)
                            <tr id="plant-row-{{ $plant->id }}">
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($plant->photo_path)
                                            <img src="{{ Storage::url($plant->photo_path) }}" alt="" class="avatar-sm rounded-circle me-2">
                                        @else
                                            <div class="avatar-sm me-2">
                                                <span class="avatar-title bg-white text-success rounded-circle fs-4">
                                                    {{ substr($plant->name, 0, 1) }}
                                                </span>
                                            </div>
                                        @endif
                                        <div>
                                            <h5 class="fs-14 my-1"><a href="#" class="text-reset name">{{ $plant->name }}</a></h5>
                                            <span class="text-muted species">{{ $plant->species }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="category">
                                    @if($plant->category)
                                        <span class="badge bg-info-subtle text-info">{{ $plant->category }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="care_level">
                                    @if($plant->care_level === 'easy')
                                        <span class="badge bg-success-subtle text-success">Easy</span>
                                    @elseif($plant->care_level === 'medium')
                                        <span class="badge bg-warning-subtle text-warning">Medium</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger">Hard</span>
                                    @endif
                                </td>
                                <td class="planted_at">{{ $plant->formatted_planted_at ?? '-' }}</td>
                                @if(auth()->user()->is_admin)
                                <td>
                                    <div class="dropdown d-inline-block">
                                        <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="ri-more-fill align-middle"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <a href="{{ route('admin.plant-logs.index', ['plant_id' => $plant->id]) }}" class="dropdown-item edit-item-btn"><i class="ri-history-line align-bottom me-2 text-muted"></i> Riwayat</a>
                                            </li>
                                            <li>
                                                @if($plant->arTarget)
                                                    <a href="{{ route('admin.ar-targets.edit', $plant->arTarget->id) }}" class="dropdown-item"><i class="ri-qr-scan-2-line align-bottom me-2 text-muted"></i> Edit AR</a>
                                                @else
                                                    <a href="{{ route('admin.ar-targets.create', ['plant_id' => $plant->id]) }}" class="dropdown-item"><i class="ri-add-box-line align-bottom me-2 text-muted"></i> Buat AR</a>
                                                @endif
                                            </li>
                                            <li>
                                                <a href="{{ route('admin.plants.care.index', $plant->id) }}" class="dropdown-item"><i class="ri-heart-pulse-line align-bottom me-2 text-muted"></i> Perawatan</a>
                                            </li>
                                            <li>
                                                <a href="{{ route('plants.print', $plant->id) }}" class="dropdown-item" target="_blank"><i class="ri-printer-line align-bottom me-2 text-muted"></i> Cetak Label</a>
                                            </li>
                                            <li>
                                                <a href="{{ route('plants.edit', $plant->id) }}" class="dropdown-item btn-edit"><i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit</a>
                                            </li>
                                            <li>
                                                <a href="javascript:void(0);" class="dropdown-item remove-item-btn btn-delete" data-id="{{ $plant->id }}"><i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Hapus</a>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                                @else
                                <td>
                                    <button class="btn btn-sm btn-success text-white shadow-sm hover:shadow-md transition-all btn-adopt"
                                            data-id="{{ $plant->id }}"
                                            data-name="{{ $plant->name }}">
                                        <i class="ri-add-line mr-1"></i> Simpan ke Kebun
                                    </button>
                                </td>
                                @endif
                            </tr>
                            @empty
                            <tr id="no-data-row">
                                <td colspan="{{ auth()->user()->is_admin ? 5 : 4 }}" class="text-center">
                                    @if($searchQuery ?? false)
                                        Tanaman dengan nama "{{ $searchQuery }}" tidak ditemukan.
                                    @else
                                        Belum ada data tanaman.
                                    @endif
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $plants->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Include Modals --}}
@include('plants.partials.modal-log')

@endsection
@section('script')
{{-- Include Scripts --}}
<script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
@vite('resources/js/plant-management.js')
@endsection
