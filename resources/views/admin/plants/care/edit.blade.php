@extends('layouts.master')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-3 align-items-center">
        <div class="col">
            <h2 class="page-title">
                Edit Instruksi Perawatan: <span class="text-muted">{{ $plant->name }}</span>
            </h2>
        </div>
        <div class="col-auto ms-auto d-print-none">
            <a href="{{ route('admin.plants.care.index', $plant->id) }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning text-dark">
                    <h5 class="card-title mb-0"><i class="ri-edit-line me-1"></i> Edit Instruksi</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.plants.care.update', [$plant->id, $careInstruction->id]) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Action Type</label>
                            <select name="action_type" class="form-select" required>
                                <option value="" disabled>Select Action...</option>
                                @foreach(['Menyiram', 'Memupuk', 'Memangkas', 'Cahaya', 'Ganti Tanah', 'Cek Hama'] as $action)
                                    <option value="{{ $action }}" {{ $careInstruction->action_type == $action ? 'selected' : '' }}>{{ $action }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label">Frekuensi (Angka)</label>
                                <input type="number" name="frequency_value" class="form-control" value="{{ $careInstruction->frequency_value }}" min="1" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Satuan</label>
                                <select name="frequency_unit" class="form-select" required>
                                    <option value="days" {{ $careInstruction->frequency_unit == 'days' ? 'selected' : '' }}>Hari (Sekali per X hari)</option>
                                    <option value="times_daily" {{ $careInstruction->frequency_unit == 'times_daily' ? 'selected' : '' }}>Kali Sehari (X kali per hari)</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kesulitan</label>
                            <select name="difficulty" class="form-select" required>
                                <option value="Easy" {{ $careInstruction->difficulty == 'Easy' ? 'selected' : '' }}>Mudah</option>
                                <option value="Medium" {{ $careInstruction->difficulty == 'Medium' ? 'selected' : '' }}>Sedang</option>
                                <option value="Hard" {{ $careInstruction->difficulty == 'Hard' ? 'selected' : '' }}>Tidak mudah</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Instruksi</label>
                            <textarea name="instruction" class="form-control" rows="3">{{ $careInstruction->instruction }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">URL Icon (Optional)</label>
                            <input type="url" name="icon_url" class="form-control" value="{{ $careInstruction->icon_url }}">
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Update Instruksi</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
