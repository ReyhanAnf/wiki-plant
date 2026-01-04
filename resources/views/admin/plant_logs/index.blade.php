@extends('layouts.master')
@section('title', 'Riwayat Perawatan')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">
                    Riwayat Perawatan User
                    @if(request('plant_id'))
                        - Plant Filtered
                    @endif
                </h4>
                @if(request()->hasAny(['plant_id', 'user_id']))
                    <a href="{{ route('admin.plant-logs.index') }}" class="btn btn-sm btn-outline-secondary me-2">Clear Filter</a>
                @endif
                <a href="{{ route('admin.plant-logs.create') }}" class="btn btn-sm btn-success">
                    <i class="ri-add-line align-bottom me-1"></i> Tambah Log
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-centered table-hover align-middle table-nowrap mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>User (Petani)</th>
                                <th>Tanaman</th>
                                <th>Aktivitas</th>
                                <th>Aksi</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $log)
                            <tr>
                                <td>{{ $log->performed_at->format('d M Y H:i') }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($log->userPlant->user->avatar)
                                            <img src="{{ $log->userPlant->user->avatar }}" class="avatar-xs rounded-circle me-2">
                                        @else
                                            <div class="avatar-xs me-2">
                                                <span class="avatar-title rounded-circle bg-primary-subtle text-primary">
                                                    {{ substr($log->userPlant->user->name, 0, 1) }}
                                                </span>
                                            </div>
                                        @endif
                                        <a href="{{ route('admin.plant-logs.index', ['user_id' => $log->userPlant->user_id]) }}" class="text-body fw-medium">{{ $log->userPlant->user->name }}</a>
                                    </div>
                                </td>
                                <td>
                                    <a href="{{ route('admin.plant-logs.index', ['plant_id' => $log->userPlant->plant_id]) }}" class="fw-medium link-primary">
                                        {{ $log->userPlant->plant->name ?? 'Unknown' }}
                                    </a>
                                    @if($log->userPlant->nickname)
                                        <span class="text-muted small">({{ $log->userPlant->nickname }})</span>
                                    @endif
                                </td>
                                <td>
                                    @if(stripos($log->action_type, 'Water') !== false || stripos($log->action_type, 'Siram') !== false)
                                        <span class="badge bg-info-subtle text-info"><i class="ri-drop-line align-bottom me-1"></i> {{ $log->action_type }}</span>
                                    @elseif(stripos($log->action_type, 'Fertiliz') !== false || stripos($log->action_type, 'Pupuk') !== false)
                                        <span class="badge bg-success-subtle text-success"><i class="ri-seedling-line align-bottom me-1"></i> {{ $log->action_type }}</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">{{ $log->action_type }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.plant-logs.edit', $log->id) }}" class="btn btn-icon btn-outline-warning btn-sm">
                                            <i class="ri-edit-line"></i>
                                        </a>
                                        <form action="{{ route('admin.plant-logs.destroy', $log->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-icon btn-outline-danger btn-sm">
                                                <i class="ri-delete-bin-line"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                <td>{{ $log->notes ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">Belum ada data riwayat perawatan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $logs->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
