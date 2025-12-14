@extends('layouts.master') {{-- Make sure this matches your admin layout --}}

@section('title', 'AR Target Details')

@section('content')
<div class="container mx-auto p-4 sm:p-6 lg:p-8">
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        {{-- Header with Title and Actions --}}
        <div class="bg-gray-50 px-4 py-5 sm:px-6 border-b border-gray-200">
            <div class="-ml-4 -mt-4 flex justify-between items-center flex-wrap sm:flex-nowrap">
                <div class="ml-4 mt-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">
                        AR Target: {{ $target->title }}
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        UUID: {{ $target->id }}
                    </p>
                </div>
                <div class="ml-4 mt-4 flex-shrink-0">
                    <a href="{{ route('admin.ar-targets.edit', $target) }}" class="relative inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                        Edit Target
                    </a>
                </div>
            </div>
        </div>
        
        {{-- Main Content --}}
        <div class="p-4 sm:p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- Left Column: Details --}}
            <div class="md:col-span-2">
                <dl class="divide-y divide-gray-200">
                    <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">Title</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $target->title }}</dd>
                    </div>
                    <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">Description</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2 prose max-w-none">{!! $target->description !!}</dd>
                    </div>
                     <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">Image URL</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $target->image_url ?? 'N/A' }}</dd>
                    </div>
                    <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">CTA Link</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $target->cta_link ?? 'N/A' }}</dd>
                    </div>
                     <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                             @if($target->is_active)
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Inactive</span>
                            @endif
                        </dd>
                    </div>
                    <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">Views</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $target->views_count }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Right Column: QR Code --}}
            <div class="text-center">
                <h4 class="font-medium text-gray-700">Scan or Download QR Code</h4>
                <div class="mt-4 p-4 border rounded-lg inline-block">
                    {!! QrCode::size(250)->generate($target->id) !!}
                </div>
                <div class="mt-4">
                    <a href="{{ route('admin.ar-targets.download-qr', $target) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Download SVG
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
