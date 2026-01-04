@extends('layouts.master')
@section('title', 'Tambah Tanaman')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Tambah Tanaman</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('plants.index') }}">Tanaman</a></li>
                    <li class="breadcrumb-item active">Tambah</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Form Tambah Tanaman</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('plants.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Tabs -->
                    <ul class="nav nav-tabs nav-tabs-custom nav-success nav-justified mb-3" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#basic-info" role="tab">
                                <i class="ri-file-list-line me-1 align-bottom"></i> Basic Info
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#details" role="tab">
                                <i class="ri-plant-line me-1 align-bottom"></i> Details
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#maintenance" role="tab">
                                <i class="ri-tools-line me-1 align-bottom"></i> Maintenance
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content text-muted">
                        <!-- Basic Info Tab -->
                        <div class="tab-pane active" id="basic-info" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-lg-6">
                                    <label for="name" class="form-label">Nama Tanaman</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required placeholder="Contoh: Monstera Deliciosa">
                                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-lg-6">
                                    <label for="species" class="form-label">Spesies (Latin)</label>
                                    <input type="text" class="form-control @error('species') is-invalid @enderror" id="species" name="species" value="{{ old('species') }}" placeholder="Contoh: Monstera deliciosa Liebm.">
                                    @error('species') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-lg-6">
                                    <label for="family" class="form-label">Keluarga (Family)</label>
                                    <input type="text" class="form-control @error('family') is-invalid @enderror" id="family" name="family" value="{{ old('family') }}" placeholder="Contoh: Araceae">
                                     @error('family') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-lg-6">
                                    <label for="category" class="form-label">Kategori</label>
                                    <input type="text" class="form-control @error('category') is-invalid @enderror" id="category" name="category" value="{{ old('category') }}" placeholder="Contoh: Tanaman Hias, Herbal">
                                    @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-lg-12">
                                    <label for="photo" class="form-label">Foto Tanaman</label>
                                    <input type="file" class="form-control @error('photo') is-invalid @enderror" id="photo" name="photo" accept="image/*">
                                    @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Details Tab -->
                        <div class="tab-pane" id="details" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-lg-6">
                                    <label for="origin" class="form-label">Asal (Origin)</label>
                                    <input type="text" class="form-control @error('origin') is-invalid @enderror" id="origin" name="origin" value="{{ old('origin') }}" placeholder="Contoh: Amerika Tengah">
                                    @error('origin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-lg-6">
                                    <label for="temperature" class="form-label">Suhu Ideal</label>
                                    <input type="text" class="form-control @error('temperature') is-invalid @enderror" id="temperature" name="temperature" value="{{ old('temperature') }}" placeholder="Contoh: 18-30°C">
                                    @error('temperature') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-lg-12">
                                    <label for="description" class="form-label">Deskripsi Lengkap</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" placeholder="Jelaskan tentang tanaman ini...">{{ old('description') }}</textarea>
                                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Maintenance Tab -->
                        <div class="tab-pane" id="maintenance" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-lg-4">
                                    <label for="care_level" class="form-label">Level Perawatan</label>
                                    <select class="form-select @error('care_level') is-invalid @enderror" id="care_level" name="care_level" required>
                                        <option value="easy" {{ old('care_level') == 'easy' ? 'selected' : '' }}>Easy (Mudah)</option>
                                        <option value="medium" {{ old('care_level', 'medium') == 'medium' ? 'selected' : '' }}>Medium (Sedang)</option>
                                        <option value="hard" {{ old('care_level') == 'hard' ? 'selected' : '' }}>Hard (Sulit)</option>
                                    </select>
                                    @error('care_level') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-lg-4">
                                    <label for="sunlight" class="form-label">Kebutuhan Cahaya</label>
                                    <select class="form-select @error('sunlight') is-invalid @enderror" id="sunlight" name="sunlight" required>
                                        <option value="full_sun" {{ old('sunlight') == 'full_sun' ? 'selected' : '' }}>Full Sun (Langsung)</option>
                                        <option value="partial_shade" {{ old('sunlight', 'partial_shade') == 'partial_shade' ? 'selected' : '' }}>Partial Shade (Teduh)</option>
                                        <option value="shade" {{ old('sunlight') == 'shade' ? 'selected' : '' }}>Shade (Gelap)</option>
                                    </select>
                                    @error('sunlight') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-lg-4">
                                    <label for="watering" class="form-label">Penyiraman</label>
                                    <select class="form-select @error('watering') is-invalid @enderror" id="watering" name="watering" required>
                                        <option value="frequent" {{ old('watering') == 'frequent' ? 'selected' : '' }}>Frequent (Sering)</option>
                                        <option value="moderate" {{ old('watering', 'moderate') == 'moderate' ? 'selected' : '' }}>Moderate (Sedang)</option>
                                        <option value="sparse" {{ old('watering') == 'sparse' ? 'selected' : '' }}>Sparse (Jarang)</option>
                                    </select>
                                     @error('watering') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-lg-6">
                                    <label for="planted_at" class="form-label">Tanggal Tanam (Opsional)</label>
                                    <input type="date" class="form-control @error('planted_at') is-invalid @enderror" id="planted_at" name="planted_at" value="{{ old('planted_at') }}">
                                     @error('planted_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-lg-12">
                                    <label for="notes" class="form-label">Catatan Tambahan</label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="2" placeholder="Catatan khusus perawatan...">{{ old('notes') }}</textarea>
                                     @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 gap-2 d-flex justify-content-end">
                        <a href="{{ route('plants.index') }}" class="btn btn-light">Kembali</a>
                        <button type="submit" class="btn btn-success">Simpan Tanaman</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
