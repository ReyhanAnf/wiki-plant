@extends('layouts.master')
@section('title', 'Riwayat Perawatan')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Riwayat Perawatan Saya</h4>
                @if(request('user_plant_id'))
                    <a href="{{ route('garden.history') }}" class="btn btn-sm btn-light">Tampilkan Semua</a>
                @endif
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-centered table-hover align-middle table-nowrap mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Waktu</th>
                                <th>Tanaman</th>
                                <th>Aktivitas</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $log)
                            <tr>
                                <td>
                                    {{ $log->performed_at->format('d M Y H:i') }}
                                    <br>
                                    <small class="text-muted">{{ $log->performed_at->diffForHumans() }}</small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($log->userPlant->plant->image_url)
                                            <img src="{{ $log->userPlant->plant->image_url }}" class="avatar-xs rounded-circle me-2 object-cover">
                                        @endif
                                        <div>
                                            <h6 class="mb-0">{{ $log->userPlant->nickname ?? $log->userPlant->plant->name }}</h6>
                                            <small class="text-muted">{{ $log->userPlant->plant->species }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $badges = [
                                            'Watering' => 'bg-info-subtle text-info',
                                            'Fertilizing' => 'bg-success-subtle text-success',
                                            'Pruning' => 'bg-warning-subtle text-warning',
                                            'Pest Control' => 'bg-danger-subtle text-danger',
                                            // Fallback for ID locale if stored that way
                                            'Siram' => 'bg-info-subtle text-info',
                                            'Pupuk' => 'bg-success-subtle text-success',
                                        ];
                                        $badgeClass = $badges[$log->action_type] ?? 'bg-secondary-subtle text-secondary';
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ $log->action_type }}</span>
                                </td>
                                <td>
                                    {{ $log->notes ?? '-' }}
                                    @if($log->care_instruction_id)
                                        <br><small class="text-muted fst-italic">Sesuai Instruksi</small>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="ri-history-line display-4 mb-3 d-block"></i>
                                        <p>Belum ada riwayat perawatan.</p>
                                        <a href="{{ route('vision.index') }}" class="btn btn-sm btn-success">Mulai Rawat Tanaman</a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $logs->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
