<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Tanaman: {{ $plant->name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        :root {
            --bg-color: #f8fafc;
            --card-bg-color: #ffffff;
            --border-color: #e2e8f0;
            --text-color: #334155;
            --subtle-text-color: #64748b;
            --highlight-text-color: #0f172a;
            --primary-color: #10b981;
            --primary-color-dark: #065f46;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            display: flex;
            align-items: flex-start;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 2rem 1rem;
            box-sizing: border-box;
        }
        .container {
            width: 100%;
            max-width: 520px;
        }
        .card {
            background-color: var(--card-bg-color);
            border-radius: 1rem;
            border: 1px solid var(--border-color);
            box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.05), 0 4px 6px -4px rgb(0 0 0 / 0.05);
            overflow: hidden;
        }
        .card-photo {
            height: 240px;
            width: 100%;
            object-fit: cover;
            background-color: #f1f5f9;
        }
        .card-body {
            padding: 2rem;
        }
        .card-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .plant-name {
            font-size: 2.5rem;
            font-weight: 700;
            letter-spacing: -0.025em;
            color: var(--highlight-text-color);
            margin: 0;
        }
        .plant-species {
            font-size: 1.25rem;
            color: var(--subtle-text-color);
            margin-top: 0.25rem;
        }
        .label {
            display: block;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            color: var(--subtle-text-color);
            margin-bottom: 0.5rem;
            text-align: center;
        }
        .value {
            font-size: 1.1rem;
            color: var(--highlight-text-color);
            line-height: 1.6;
        }
        .divider {
            border: 0;
            height: 1px;
            background-color: var(--border-color);
            margin: 2rem 0;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        .info-item { text-align: center; }
        .sensor-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
            text-align: center;
        }
        .sensor-item i {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            display: block;
            color: var(--primary-color);
        }
        .card-footer {
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid var(--border-color);
            text-align: center;
            font-size: 0.8rem;
            color: var(--subtle-text-color);
        }
        /* Timeline */
        .timeline {
            position: relative;
            padding-left: 1.5rem;
        }
        .timeline::before {
            content: '';
            position: absolute;
            left: 5px;
            top: 5px;
            bottom: 5px;
            width: 2px;
            background: var(--border-color);
            border-radius: 2px;
        }
        .timeline-item {
            position: relative;
            margin-bottom: 1.5rem;
        }
        .timeline-item:last-child {
            margin-bottom: 0;
        }
        .timeline-dot {
            position: absolute;
            left: -8px;
            top: 5px;
            width: 18px;
            height: 18px;
            background: var(--primary-color);
            border-radius: 50%;
            border: 3px solid var(--card-bg-color);
        }
        .timeline-date {
            font-size: 0.8rem;
            color: var(--subtle-text-color);
            margin-bottom: 0.35rem;
        }
        .timeline-content {
            background: #f8fafc;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            border: 1px solid var(--border-color);
        }
        .timeline-content strong {
            color: var(--highlight-text-color);
            font-weight: 600;
        }
        .timeline-content p {
            font-size: 0.9rem;
            color: var(--text-color);
            margin: 0.25rem 0 0 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            @if($plant->photo_url)
                <img src="{{ $plant->photo_url }}" alt="Foto {{ $plant->name }}" class="card-photo">
            @endif

            <div class="card-body">
                <div class="card-header">
                    <h1 class="plant-name">{{ $plant->name }}</h1>
                    @if($plant->species)
                        <p class="plant-species">{{ $plant->species }}</p>
                    @endif
                </div>

                <div class="info-grid">
                    <div class="info-item">
                        <span class="label">Tanggal Ditanam</span>
                        <p class="value">{{ $plant->formatted_planted_at }}</p>
                    </div>
                </div>
                
                <hr class="divider">
                
                <div>
                    <span class="label">Kondisi Saat Ini (Simulasi)</span>
                    <div class="sensor-grid mt-3">
                        <div class="sensor-item">
                            <i class="ri-temp-hot-line"></i>
                            <span class="value">{{ $dummyData['temperature'] }}°C</span>
                        </div>
                        <div class="sensor-item">
                            <i class="ri-water-flash-line"></i>
                            <span class="value">{{ $dummyData['humidity'] }}%</span>
                        </div>
                    </div>
                </div>

                @if($plant->plantLogs->isNotEmpty())
                <hr class="divider">
                <div>
                    <span class="label">Riwayat Perawatan</span>
                    <div class="timeline mt-4">
                        @foreach($plant->plantLogs as $log)
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-date">{{ $log->created_at->translatedFormat('d M Y, H:i') }} ({{ $log->created_at->diffForHumans() }})</div>
                            <div class="timeline-content">
                                <strong>{{ $log->activity_type }}</strong>
                                @if($log->description)
                                    <p>{{ $log->description }}</p>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
                
                <div class="card-footer">
                    Plant ID: {{ $plant->id }} &bull; Kenali Tanaman
                </div>
            </div>
        </div>
    </div>
</body>
</html>