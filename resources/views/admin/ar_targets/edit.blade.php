@extends('layouts.master')

@section('title', 'Edit AR Target')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Edit AR Target</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.ar-targets.index') }}">AR Targets</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Edit Target: {{ $target->title }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.ar-targets.update', $target) }}" method="POST">
                    @csrf
                    @method('PUT')

                    @include('admin.ar_targets._form')

                    <div class="row mt-4">
                        <div class="col-lg-12">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.ar-targets.index') }}" class="btn btn-light">Cancel</a>
                                <button type="submit" class="btn btn-primary">Update Target</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
