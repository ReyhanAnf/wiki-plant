@extends('layouts.master')

@section('content')
<div class="container-fluid">

    <div class="row mb-3 align-items-center">
        <div class="col">
            <h2 class="page-title">
                Template Perawatan: <span class="text-muted">{{ $plant->name }}</span>
            </h2>
            <div class="text-muted mt-1">
                Tentukan "blueprint" untuk perawatan tanaman ini.
            </div>
        </div>
        <div class="col-auto ms-auto d-print-none">
            <a href="{{ route('plants.index') }}" class="btn btn-secondary">
                Kembali ke Tanaman
            </a>
        </div>
    </div>

    <div class="row">

        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white">
                    <h5 class="card-title mb-0"><i class="ri-add-line me-1"></i> Tambahkan Instruksi Perawatan</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.plants.care.store', $plant->id) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Action Type</label>
                            <select name="action_type" class="form-select" required>
                                <option value="" disabled selected>Select Action...</option>
                                <option value="Menyiram">Menyiram</option>
                                <option value="Memupuk">Memupuk</option>
                                <option value="Memangkas">Memangkas</option>
                                <option value="Cahaya">Cahaya</option>
                                <option value="Ganti Tanah">Ganti Tanah</option>
                                <option value="Cek Hama">Cek Hama</option>
                            </select>
                        </div>

                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label">Frekuensi (Angka)</label>
                                <input type="number" name="frequency_value" class="form-control" placeholder="e.g. 1, 2, 7" min="1" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Satuan</label>
                                <select name="frequency_unit" class="form-select" required>
                                    <option value="days">Hari (Sekali per X hari)</option>
                                    <option value="times_daily">Kali Sehari (X kali per hari)</option>
                                </select>
                            </div>
                            <div class="form-text mt-1">Contoh: 1 Hari = Tiap hari. 2 Kali Sehari = Pagi sore.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kesulitan</label>
                            <select name="difficulty" class="form-select" required>
                                <option value="Easy">Mudah</option>
                                <option value="Medium">Sedang</option>
                                <option value="Hard">Tidak mudah</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Instruksi</label>
                            <textarea name="instruction" class="form-control" rows="3" placeholder="e.g. Siram hanya di akar, jangan kena daun..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">URL Icon (Optional)</label>
                            <input type="url" name="icon_url" class="form-control" placeholder="https://...">
                        </div>

                        <button type="submit" class="btn btn-success w-100">Tambahkan Instruksi</button>
                    </form>
                </div>
            </div>


            <div class="card mt-3 border-0 bg-light">
                <div class="card-body text-center">
                    <h6 class="text-muted text-uppercase mb-2">Kesulitan</h6>
                    @php
                        $difficulty = $plant->difficulty;
                        $badgeClass = match($difficulty) {
                            'Low Maintenance' => 'bg-success',
                            'Medium' => 'bg-warning text-dark',
                            'Expert Only' => 'bg-danger',
                            default => 'bg-secondary'
                        };
                    @endphp
                    <span class="badge {{ $badgeClass }} fs-5 px-3 py-2 rounded-pill">
                        {{ $difficulty }}
                    </span>
                </div>
            </div>
        </div>


        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-transparent border-bottom">
                    <h5 class="card-title mb-0">Blueprint Perawatan</h5>
                </div>
                <div class="card-body bg-light-subtle p-3">
                    <div class="row row-cols-1 row-cols-md-2 g-3">
                        @forelse($careInstructions as $instruction)
                        <div class="col">
                            @php
                                $difficultyColor = match($instruction->difficulty) {
                                    'Easy' => 'success',
                                    'Medium' => 'warning',
                                    'Hard' => 'danger',
                                    default => 'secondary'
                                };
                            @endphp
                            <div class="card h-100 border-0 shadow-sm position-relative overflow-hidden group">

                                <div class="position-absolute start-0 top-0 bottom-0 w-1 bg-{{ $difficultyColor }}"></div>

                                <div class="card-body d-flex flex-column p-4">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div class="d-flex align-items-center gap-3">

                                            <div class="avatar-sm flex-shrink-0">
                                                @if($instruction->icon_url)
                                                    <img src="{{ $instruction->icon_url }}" class="img-fluid rounded-circle border border-2 border-white shadow-sm" alt="icon">
                                                @else
                                                    <div class="avatar-title bg-{{ $difficultyColor }}-subtle text-{{ $difficultyColor }} rounded-circle fs-4">
                                                        {{ substr($instruction->action_type, 0, 1) }}
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <h5 class="mb-0 text-truncate">{{ $instruction->action_type }}</h5>
                                                <small class="text-muted">
                                                    @if($instruction->frequency_unit == 'days')
                                                        Setiap <strong>{{ $instruction->frequency_value }}</strong> hari
                                                    @else
                                                        <strong>{{ $instruction->frequency_value }}</strong> kali sehari
                                                    @endif
                                                </small>
                                            </div>
                                        </div>
                                        <div class="dropdown">
                                            <a href="#" class="text-muted p-1" data-bs-toggle="dropdown">
                                                <i class="ri-more-2-fill fs-18"></i>
                                            </a>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <a class="dropdown-item edit-item-btn" href="{{ route('admin.plants.care.edit', [$plant->id, $instruction->id]) }}">
                                                        <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit
                                                    </a>
                                                </li>
                                                <li>
                                                    <form action="{{ route('admin.plants.care.destroy', [$plant->id, $instruction->id]) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item remove-item-btn text-danger">
                                                            <i class="ri-delete-bin-fill align-bottom me-2"></i> Delete
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>

                                    <div class="mt-2 bg-light rounded p-2 text-muted fst-italic fs-13 border-start border-2 border-{{ $difficultyColor }} ps-3 mb-2 flex-grow-1">
                                        "{{ Str::limit($instruction->instruction, 120) }}"
                                    </div>

                                    <div class="mt-auto pt-2 d-flex justify-content-between align-items-center">
                                         <span class="badge bg-{{ $difficultyColor }}-subtle text-{{ $difficultyColor }} border border-{{ $difficultyColor }}-subtle">
                                            {{ $instruction->difficulty }}
                                         </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12">
                            <div class="text-center py-5">
                                <div class="avatar-lg mx-auto mb-3 bg-light rounded-circle flex-center">
                                    <i class="ri-plant-line fs-1 text-muted"></i>
                                </div>
                                <h5 class="text-muted">Belum ada instruksi.</h5>
                                <p class="text-muted text-xs">Tambahkan instruksi pertama Anda di panel sebelah.</p>
                            </div>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
