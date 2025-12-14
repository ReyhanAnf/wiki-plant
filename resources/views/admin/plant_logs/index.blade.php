@extends('layouts.master')
@section('title', 'Riwayat Perawatan')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    Riwayat Perawatan Tanaman
                    @if(request('plant_id'))
                        - {{ \App\Models\Plant::find(request('plant_id'))->name ?? 'Unknown Plant' }}
                        <a href="{{ route('admin.plant-logs.index') }}" class="btn btn-sm btn-outline-secondary ms-2">Clear Filter</a>
                    @endif
                </h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-centered table-hover align-middle table-nowrap mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Tanaman</th>
                                <th>Aktivitas</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $log)
                            <tr>
                                <td>{{ $log->created_at->format('d M Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('admin.plant-logs.index', ['plant_id' => $log->plant_id]) }}" class="fw-medium link-primary">{{ $log->plant->name }}</a>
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
                                <td>{{ $log->description ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">Belum ada data riwayat perawatan.</td>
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
