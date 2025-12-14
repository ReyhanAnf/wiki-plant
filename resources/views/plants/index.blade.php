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
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Daftar Tanaman</h4>
                <div class="d-flex gap-2">
                    <form action="{{ route('plants.index') }}" method="GET" class="d-flex">
                        <div class="input-group">
                            <input type="text" class="form-control" name="search" placeholder="Cari nama/spesies..." value="{{ $searchQuery ?? '' }}">
                            <button class="btn btn-success" type="submit"><i class="ri-search-line"></i></button>
                        </div>
                    </form>
                    @if(auth()->user()->is_admin)
                    <div class="flex-shrink-0">
                        <button type="button" class="btn btn-primary" id="btn-add-plant">
                            <i class="ri-add-line align-middle me-1"></i> Tambah Tanaman
                        </button>
                    </div>
                    @endif
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle table-nowrap mb-0" id="plant-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Nama</th>
                                <th scope="col">Spesies</th>
                                <th scope="col">Tanggal Tanam</th>
                                @if(auth()->user()->is_admin)
                                <th scope="col">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody id="plant-table-body">
                            @forelse ($plants as $plant)
                            <tr id="plant-row-{{ $plant->id }}">
                                <td class="fw-medium name">{{ $plant->name }}</td>
                                <td class="species">{{ $plant->species }}</td>
                                <td class="planted_at">{{ $plant->formatted_planted_at }}</td>
                                @if(auth()->user()->is_admin)
                                <td>
                                    <div class="d-flex gap-2">
                                        <!-- Logs Button -->
                                        <div class="logs">
                                            <a href="{{ route('admin.plant-logs.index', ['plant_id' => $plant->id]) }}" class="btn btn-sm btn-info" title="Riwayat"><i class="ri-history-line"></i> Riwayat</a>
                                        </div>
                                        <!-- AR Button -->
                                        <div class="ar">
                                            @if($plant->arTarget)
                                                <a href="{{ route('admin.ar-targets.edit', $plant->arTarget->id) }}" class="btn btn-sm btn-success" title="Edit AR"><i class="ri-ar-box-fill"></i> AR</a>
                                            @else
                                                <a href="{{ route('admin.ar-targets.create', ['plant_id' => $plant->id]) }}" class="btn btn-sm btn-warning" title="Buat AR"><i class="ri-add-box-line"></i> AR</a>
                                            @endif
                                        </div>
                                        <!-- Print Button -->
                                        <div class="print">
                                            <a href="{{ route('plants.print', $plant->id) }}" class="btn btn-sm btn-secondary" target="_blank" title="Cetak Label"><i class="ri-printer-line"></i></a>
                                        </div>
                                        <!-- Edit Button -->
                                        <div class="edit">
                                            <button class="btn btn-sm btn-success edit-item-btn"
                                            data-bs-toggle="modal" data-bs-target="#showModal"
                                            data-id="{{ $plant->id }}"
                                            data-name="{{ $plant->name }}"
                                            data-species="{{ $plant->species }}"
                                            data-description="{{ $plant->description }}"
                                            data-planting_date="{{ $plant->planting_date }}" title="Edit"><i class="ri-edit-2-line"></i></button>
                                        </div>
                                        <!-- Delete Button -->
                                        <div class="remove">
                                            <button class="btn btn-sm btn-danger remove-item-btn" data-bs-toggle="modal" data-bs-target="#deleteRecordModal" data-id="{{ $plant->id }}" title="Hapus"><i class="ri-delete-bin-5-line"></i></button>
                                        </div>
                                    </div>
                                </td>
                                @endif
                            </tr>
                            @empty
                            <tr id="no-data-row">
                                <td colspan="{{ auth()->user()->is_admin ? 4 : 3 }}" class="text-center">
                                    @if($searchQuery)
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
                    {{ $plants->appends(['search' => $searchQuery])->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Include Modals --}}
@include('plants.partials.modal-plant')
@include('plants.partials.modal-log')

@endsection
@section('script')
{{-- Include Scripts --}}
<script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
@vite('resources/js/plant-management.js')
@endsection
