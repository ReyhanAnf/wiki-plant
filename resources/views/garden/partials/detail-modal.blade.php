<div class="row">
    <div class="col-md-5 text-center">
        <div class="mb-3">
            @if($userPlant->plant->image_url)
                <img src="{{ $userPlant->plant->image_url }}" class="img-fluid rounded-3 shadow-sm" style="max-height: 200px;">
            @else
                <div class="bg-light rounded-3 d-flex align-items-center justify-content-center" style="height: 200px;">
                    <i class="ri-plant-line text-muted display-1"></i>
                </div>
            @endif
        </div>
        <div class="mb-3">
            <h5 class="mb-1">{{ $userPlant->nickname ?? $userPlant->plant->name }}</h5>
            <p class="text-muted text-sm mb-0">{{ $userPlant->plant->species }}</p>
        </div>
    </div>
    <div class="col-md-7">
        <div class="d-flex flex-column align-items-center justify-content-center h-100 p-3 bg-light rounded-3">
            <h6 class="text-uppercase text-muted fs-11 mb-2">QR Code Tanaman</h6>
            <div class="bg-white p-2 rounded shadow-sm mb-3">
                {!! $qrCode !!}
            </div>
            <p class="text-center text-xs text-muted mb-3">
                Scan QR ini untuk mengakses menu perawatan dan informasi tanaman.
            </p>

            <div class="d-flex gap-2">
                <a href="{{ route('plants.download-qr', $userPlant->plant->id) }}" class="btn btn-sm btn-outline-primary">
                    <i class="ri-download-2-line me-1"></i> Download
                </a>
                <a href="{{ route('plants.print', $userPlant->plant->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                    <i class="ri-printer-line me-1"></i> Cetak
                </a>
            </div>
        </div>
    </div>
</div>
<div class="row mt-3">
    <div class="col-12">
        <div class="card border mb-0">
            <div class="card-body p-3">
                <h6 class="card-title text-uppercase fs-12 mb-3">Statistik Ringkas</h6>
                <div class="row text-center">
                    <div class="col-6 border-end">
                        <div class="fs-16 fw-semibold text-emerald-500">{{ $userPlant->logs()->count() }}</div>
                        <div class="text-muted fs-11">Total Perawatan</div>
                    </div>
                    <div class="col-6">
                        <div class="fs-16 fw-semibold">{{ $userPlant->adopted_at->format('d M Y') }}</div>
                        <div class="text-muted fs-11">Tanggal Adopsi</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
