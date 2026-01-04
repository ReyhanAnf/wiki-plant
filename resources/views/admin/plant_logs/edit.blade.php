@extends('layouts.master')
@section('title', 'Edit Log Perawatan')

@section('content')
<div class="container-fluid">
    <div class="row mb-3 align-items-center">
        <div class="col">
            <h2 class="page-title">Edit Log Perawatan</h2>
        </div>
        <div class="col-auto ms-auto">
            <a href="{{ route('admin.plant-logs.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.plant-logs.update', $plantLog->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Tanaman User</label>
                            <select name="user_plant_id" class="form-select" required>
                                <option value="" disabled>Pilih Tanaman...</option>
                                @foreach($userPlants as $up)
                                    <option value="{{ $up->id }}" {{ $plantLog->user_plant_id == $up->id ? 'selected' : '' }}>
                                        {{ $up->user->name }} - {{ $up->plant->name }} ({{ $up->nickname ?? 'No Nickname' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Aktivitas</label>
                            <input type="text" name="action_type" class="form-control" list="actionOptions" value="{{ $plantLog->action_type }}" required>
                            <datalist id="actionOptions">
                                <option value="Menyiram">
                                <option value="Memupuk">
                                <option value="Memangkas">
                                <option value="Ganti Pot">
                            </datalist>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Dilakukan</label>
                            <input type="datetime-local" name="performed_at" class="form-control" value="{{ \Carbon\Carbon::parse($plantLog->performed_at)->format('Y-m-d\TH:i') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Catatan</label>
                            <textarea name="notes" class="form-control" rows="3">{{ $plantLog->notes }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Update Log</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
