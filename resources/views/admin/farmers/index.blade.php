@extends('layouts.master')
@section('title', 'Manajemen Petani')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Daftar Petani (User)</h4>
                <a href="{{ route('admin.farmers.create') }}" class="btn btn-sm btn-success"><i class="ri-add-line"></i> Tambah Petani</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-centered table-hover align-middle table-nowrap mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Bergabung</th>
                                <th>Total Tanaman</th>
                                <th style="width: 120px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($farmers as $farmer)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($farmer->avatar)
                                            <img src="{{ $farmer->avatar }}" class="avatar-xs rounded-circle me-2">
                                        @else
                                            <div class="avatar-xs me-2">
                                                <span class="avatar-title rounded-circle bg-primary-subtle text-primary">
                                                    {{ substr($farmer->name, 0, 1) }}
                                                </span>
                                            </div>
                                        @endif
                                        <h6 class="mb-0">{{ $farmer->name }}</h6>
                                    </div>
                                </td>
                                <td>{{ $farmer->email }}</td>
                                <td>{{ $farmer->created_at->format('d M Y') }}</td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-secondary">{{ $farmer->user_plants_count }} Tanaman</span>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.farmers.edit', $farmer->id) }}" class="btn btn-sm btn-info text-white"><i class="ri-pencil-line"></i> Edit</a>
                                        <form action="{{ route('admin.farmers.destroy', $farmer->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus petani ini? Data tanaman mereka juga akan terhapus.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"><i class="ri-delete-bin-line"></i> Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">Belum ada petani terdaftar.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $farmers->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
