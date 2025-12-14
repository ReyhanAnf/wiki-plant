@extends('layouts.master')

@section('title', 'Manajemen AR Target')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Manajemen AR Target</h4>
                <div class="flex-shrink-0">
                    <a href="{{ route('admin.ar-targets.create') }}" class="btn btn-primary">
                        <i class="ri-add-line align-middle me-1"></i> Tambah Target Baru
                    </a>
                </div>
            </div><!-- end card header -->

            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-centered table-hover align-middle table-nowrap mb-0">
                        <thead class="text-muted table-light">
                            <tr>
                                <th scope="col">Image</th>
                                <th scope="col">Title</th>
                                <th scope="col">Connected Plant</th>
                                <th scope="col">Views</th>
                                <th scope="col">Status</th>
                                <th scope="col" class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($targets as $target)
                                <tr>
                                    <td>
                                        <img src="{{ $target->image_url }}" alt="{{ $target->title }}" class="h-10 w-10 rounded-full object-cover border border-gray-200" style="width: 40px; height: 40px;">
                                    </td>
                                    <td>
                                        <div class="font-medium text-gray-900">{{ $target->title }}</div>
                                        <div class="text-gray-500 text-xs truncate max-w-xs">{{ $target->description }}</div>
                                    </td>
                                    <td>
                                        @if($target->plant)
                                            <span class="badge bg-success-subtle text-success">{{ $target->plant->name }}</span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary">Unlinked</span>
                                        @endif
                                    </td>
                                    <td>{{ $target->views_count }}</td>
                                    <td>
                                        @if($target->is_active)
                                            <span class="badge bg-success-subtle text-success">Active</span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        <div class="hstack gap-3 flex-wrap justify-content-end">
                                            <a href="{{ route('admin.ar-targets.show', $target) }}" class="link-success fs-15" title="Show"><i class="ri-eye-2-line"></i></a>
                                            <a href="{{ route('admin.ar-targets.download-qr', $target) }}" class="link-info fs-15" title="Download QR"><i class="ri-qr-code-line"></i></a>
                                            <a href="{{ route('vision.scan', $target->id) }}" target="_blank" class="link-secondary fs-15" title="Preview"><i class="ri-smartphone-line"></i></a>
                                            <a href="{{ route('admin.ar-targets.edit', $target) }}" class="link-warning fs-15" title="Edit"><i class="ri-edit-2-line"></i></a>
                                            <form action="{{ route('admin.ar-targets.destroy', $target) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this item?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="link-danger fs-15 border-0 bg-transparent p-0" title="Delete"><i class="ri-delete-bin-line"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">
                                        No AR Targets found. <a href="{{ route('admin.ar-targets.create') }}" class="text-primary text-decoration-underline">Create one now</a>.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $targets->links() }}
                </div>
            </div><!-- end card-body -->
        </div><!-- end card -->
    </div><!-- end col -->
</div><!-- end row -->
@endsection
