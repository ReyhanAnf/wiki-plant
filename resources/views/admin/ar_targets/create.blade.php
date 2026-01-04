@extends('layouts.master')

@section('title', 'Create New AR Target')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Create New AR Target</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.ar-targets.index') }}">AR Targets</a></li>
                    <li class="breadcrumb-item active">Create</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Target Details</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.ar-targets.store') }}" method="POST">
                    @csrf
                    @if(isset($plantId))
                        <input type="hidden" name="plant_id" value="{{ $plantId }}">
                        <div class="alert alert-info alert-dismissible alert-label-icon label-arrow fade show" role="alert">
                            <i class="ri-plant-line label-icon"></i><strong>Info</strong> - Creating AR Target for Plant ID: <strong>{{ $plant->name ?? $plantId }}</strong>
                        </div>
                    @else
                         <div class="mb-3">
                            <label for="plant_select" class="form-label">Select Plant</label>
                            <select class="form-select" id="plant_select" name="plant_id">
                                <option value="">-- Choose Plant to Auto-fill --</option>
                                @foreach($plants as $p)
                                    <option value="{{ $p->id }}"
                                        data-name="{{ $p->name }}"
                                        data-description="{{ $p->description }}"
                                        data-image="{{ $p->photo_path ? asset(\Illuminate\Support\Facades\Storage::url($p->photo_path)) : '' }}">
                                        {{ $p->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text">Selecting a plant will auto-fill the details below.</div>
                        </div>
                    @endif

                    @include('admin.ar_targets._form')

                    <div class="row mt-4">
                        <div class="col-lg-12">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.ar-targets.index') }}" class="btn btn-light">Cancel</a>
                                <button type="submit" class="btn btn-primary">Create Target</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@section('script')
<script>
    document.getElementById('plant_select')?.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            const name = selectedOption.dataset.name;
            const description = selectedOption.dataset.description;
            const image = selectedOption.dataset.image;

            document.getElementById('title').value = name || '';
            document.getElementById('description').value = description || '';
            if (image) {
                document.getElementById('image_url').value = image;
            }
        }
    });
</script>
@endsection
@endsection
