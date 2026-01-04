<!DOCTYPE html>
<html>
<head>
    <title>Cetak Semua QR Code - Kebun Saya</title>
    <link href="{{ URL::asset('build/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <style>
        body { background: #fff; color: #000; font-family: sans-serif; }
        .qr-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; padding: 20px; }
        .qr-item { border: 1px dashed #ccc; padding: 15px; text-align: center; page-break-inside: avoid; }
        .qr-item img, .qr-item svg { width: 120px; height: 120px; margin-bottom: 10px; }
        .plant-name { font-weight: bold; font-size: 14px; margin-bottom: 5px; }
        .plant-species { font-size: 12px; color: #666; }
        @media print {
            .no-print { display: none; }
            .qr-item { border: 1px solid #000; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="container-fluid no-print py-3 border-bottom d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Pratinjau Cetak</h5>
        <button onclick="window.close()" class="btn btn-secondary btn-sm">Tutup</button>
    </div>

    <div class="text-center py-4">
        <h3>QR Code Kebun Saya</h3>
        <p>Dicetak pada: {{ now()->format('d M Y H:i') }}</p>
    </div>

    <div class="qr-grid">
        @foreach($userPlants as $userPlant)
        <div class="qr-item">
            <div class="plant-name">{{ $userPlant->nickname ?? $userPlant->plant->name }}</div>
            <div class="plant-species">{{ $userPlant->plant->species }}</div>
            <div class="my-2">
                @if($userPlant->plant->arTarget)
                    {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(120)->margin(0)->generate($userPlant->plant->arTarget->id) !!}
                @else
                    <div style="width: 120px; height: 120px; border: 1px solid #ddd; background: #f9f9f9; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px;">
                        <span style="font-size: 10px; color: #999;">No AR Target</span>
                    </div>
                @endif
            </div>
            <div style="font-size: 10px;">
                @if($userPlant->plant->arTarget)
                   ID: {{ Str::limit($userPlant->plant->arTarget->id, 8) }}
                @else
                   Plant ID: {{ $userPlant->plant->id }}
                @endif
            </div>
        </div>
        @endforeach
    </div>
</body>
</html>
