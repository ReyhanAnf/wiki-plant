<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>VisionMode</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <style>
    <style>
        body {
            -webkit-tap-highlight-color: transparent;
            height: 100dvh; /* Use dynamic viewport height for mobile browsers */
            width: 100%;
            overflow: hidden;
        }
        #reader {
            width: 100%;
            height: 100vh;
            position: absolute;
            top: 0;
            left: 0;
            z-index: 0;
            overflow: hidden;
        }

        #reader video {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
        }

        .pulsing {
            animation: pulse 1.5s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        #overlay-card {
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }
        #overlay-card.show {
            transform: translate(-50%, 0);
        }

        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #10b981;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }

        @keyframes pop {
            0% { transform: scale(0.95); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        .animate-pop {
            animation: pop 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes shine {
            100% { left: 125%; }
        }
        .shine-effect {
            position: relative;
            overflow: hidden;
        }
        .shine-effect::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            animation: shine 1.5s infinite;
        }
    </style>
</head>
<body class="bg-black text-white antialiased overflow-hidden">

    @if(app()->isLocal())
    @if(app()->isLocal())

    <div id="debug-panel" class="fixed top-4 left-1/2 -translate-x-1/2 z-50 bg-white/20 backdrop-blur-md p-3 rounded-xl shadow-2xl max-w-sm w-full border border-white/30">
        <p class="text-xs text-center text-white/70 mb-2 font-semibold">Panel Debug (Hanya untuk Lingkungan Local)</p>
        <div class="flex gap-2">
            <input type="text" id="debug-uuid-input" placeholder="Paste AR Target UUID to test..." class="w-full bg-gray-900 text-white text-sm rounded-lg border-white/30 focus:ring-emerald-500 focus:border-emerald-500 px-3 py-2 transition-all">
            <button id="debug-submit-button" class="px-4 py-2 bg-emerald-500 text-black text-sm font-bold rounded-lg hover:bg-emerald-400 transition-all shadow-lg">Go</button>
        </div>
    </div>
    <div id="toast-notification" class="fixed top-24 left-1/2 -translate-x-1/2 z-[70] hidden transition-all duration-300 transform translate-y-[-20px] opacity-0">
        <div class="bg-emerald-600 text-white px-6 py-3 rounded-full shadow-xl flex items-center gap-3 border border-emerald-400/50 backdrop-blur-md">
            <i class="ri-checkbox-circle-line text-xl"></i>
            <span class="font-medium" id="toast-message">Tindakan Dilakukan!</span>
        </div>
    </div>
    @endif

    <div id="reader" class="w-screen h-screen relative z-0"></div>

    <div id="status-text" class="fixed top-8 left-1/2 -translate-x-1/2 text-center text-[10px] uppercase tracking-widest font-semibold px-4 py-1.5 rounded-full bg-black/40 backdrop-blur-md transition-all duration-300 border border-white/10 z-10 w-max opacity-80">
        <span class="flex items-center justify-center gap-2 text-white/90">
            SCAN QR-CODE
        </span>
    </div>

    <nav class="fixed bottom-0 left-0 right-0 h-20 bg-black/60 backdrop-blur-xl border-t border-white/10 z-50 pb-2">
        <div class="flex justify-around items-end h-full max-w-md mx-auto pb-3">
            <a href="{{ route('home') }}" class="flex flex-col items-center gap-1 text-white/70 hover:text-white transition-all duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                    <path d="M11.47 3.84a.75.75 0 011.06 0l8.69 8.69a.75.75 0 101.06-1.06l-8.689-8.69a2.25 2.25 0 00-3.182 0l-8.69 8.69a.75.75 0 001.061 1.06l8.69-8.69z" />
                    <path d="M12 5.432l8.159 8.159c.03.03.06.058.091.086v6.198c0 1.035-.84 1.875-1.875 1.875H15a.75.75 0 01-.75-.75v-4.5a.75.75 0 00-.75-.75h-3a.75.75 0 00-.75.75V21a.75.75 0 01-.75.75H5.625a1.875 1.875 0 01-1.875-1.875v-6.198a2.29 2.29 0 00.091-.086L12 5.43z" />
                </svg>
                <span class="text-[10px] font-medium">Beranda</span>
            </a>

            <button class="flex flex-col items-center gap-1 text-emerald-400 transform -translate-y-6 bg-black/80 p-3 rounded-full border border-emerald-500/50 shadow-[0_0_20px_rgba(16,185,129,0.3)] touch-manipulation active:scale-95 transition-all duration-200" onclick="window.location.reload()">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-8 h-8">
                    <path d="M1.5 6.375c0-1.036.84-1.875 1.875-1.875h17.25c1.035 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875H3.375A1.875 1.875 0 0 1 1.5 17.625V6.375Z" />
                </svg>
                <span class="text-[10px] font-bold mt-[-2px]">SCAN</span>
            </button>

            <a href="#" class="flex flex-col items-center gap-1 text-white/30 pointer-events-none opacity-50">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                    <path fill-rule="evenodd" d="M3 6.75A.75.75 0 013.75 6h16.5a.75.75 0 010 1.5H3.75A.75.75 0 013 6.75zM3 12a.75.75 0 01.75-.75h16.5a.75.75 0 010 1.5H3.75A.75.75 0 013 12zm0 5.25a.75.75 0 01.75-.75h16.5a.75.75 0 010 1.5H3.75a.75.75 0 01-.75-.75z" clip-rule="evenodd" />
                </svg>
                <span class="text-[10px] font-medium">Menu</span>
            </a>
        </div>
    </nav>

    <div id="overlay-card" class="fixed bottom-24 left-1/2 -translate-x-1/2 w-[calc(100%-2rem)] max-w-md bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl transition-all duration-700 ease-out transform translate-y-[150%] z-40 max-h-[70vh] flex flex-col pointer-events-auto border border-white/20 overflow-y-auto">
        <div class="relative w-full h-full flex flex-col">
        <div class="relative w-full h-full flex flex-col">

            <div class="absolute top-3 left-1/2 -translate-x-1/2 w-12 h-1.5 bg-gray-300 rounded-full"></div>

            <button id="close-button" class="absolute top-4 right-4 w-8 h-8 bg-gray-100 hover:bg-gray-200 rounded-full flex items-center justify-center text-gray-600 transition-all duration-200 hover:scale-110 z-10 shadow-md">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>

            <div id="overlay-content" class="pt-12 px-6 pb-6 overflow-y-auto text-gray-800 flex-1 w-full relative min-h-0">
            <div id="overlay-content" class="pt-12 px-6 pb-6 overflow-y-auto text-gray-800 flex-1 w-full relative min-h-0">

                <div id="loading-state" class="flex flex-col items-center justify-center py-8 hidden">
                    <div class="spinner"></div>
                    <p class="text-gray-600 mt-4 font-medium">Memuat...</p>
                </div>
                </div>

            </div>
        </div>
    </div>


    <div id="preview-modal" class="fixed inset-0 z-[60] hidden flex flex-col bg-black/90 backdrop-blur-md transition-opacity duration-300">
        <div class="relative flex-1 w-full h-full flex flex-col">
        <div class="relative flex-1 w-full h-full flex flex-col">

            <div class="flex items-center justify-between px-4 py-4 bg-black/40 backdrop-blur-md border-b border-white/10">
                <h3 class="text-white font-semibold text-lg">Preview Konten</h3>
                <button onclick="closePreview()" class="p-2 bg-white/10 rounded-full hover:bg-white/20 text-white transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>


            <div class="flex-1 relative w-full h-full bg-white">
                <iframe id="preview-frame" class="w-full h-full" frameborder="0" allowfullscreen></iframe>
                <div id="preview-loader" class="absolute inset-0 flex items-center justify-center bg-gray-100 z-10">
                    <div class="spinner"></div>
                </div>
            </div>


            <div class="p-4 bg-white border-t border-gray-200">
                <a id="preview-external-link" href="#" target="_blank" class="block w-full text-center py-3 bg-emerald-600 text-white font-bold rounded-xl shadow-lg hover:bg-emerald-500 transition-colors">
                    Buka di Browser
                </a>
            </div>
        </div>
    </div>

    <audio id="success-sound" src="https://www.soundjay.com/misc/sounds/magic-chime-01.mp3" preload="auto"></audio>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // ... existing DOMContentLoaded logic ...
    const readerElement = document.getElementById('reader');
    const statusText = document.getElementById('status-text');
    const overlayCard = document.getElementById('overlay-card');
    const overlayContent = document.getElementById('overlay-content');
    const loadingState = document.getElementById('loading-state');
    const closeButton = document.getElementById('close-button');
    const body = document.body;

    let isScanning = false;
    let html5QrCode;

    const onScanSuccess = (decodedText, decodedResult) => {
        if (isScanning) return;
        isScanning = true;

        // Pause camera only if it was actually running
        if (html5QrCode && html5QrCode.isScanning) {
            html5QrCode.pause();
        }
        body.classList.remove('scanning');

        if (navigator.vibrate) navigator.vibrate(200);

        statusText.innerHTML = '<span class="flex items-center justify-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-emerald-400"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg> Ditemukan!</span>';
        statusText.classList.remove('hidden', 'translate-y-[-20px]', 'opacity-0');
        statusText.classList.add('bg-emerald-500/50', 'pulsing');

        // Show loading state
        overlayContent.innerHTML = '';
        loadingState.classList.remove('hidden');
        overlayCard.classList.add('show');


        const plantUrlMatch = decodedText.match(/plants\/public\/(\d+)/);
        let fetchUrl = `/api/scan/${decodedText}`;

        if (plantUrlMatch) {
            const plantId = plantUrlMatch[1];
            fetchUrl = `/api/scan/plant/${plantId}`;
        }

        fetch(fetchUrl)
            .then(response => response.ok ? response.json() : Promise.reject('Target not found'))
            .then(data => {
                if (data.success) {
                    loadingState.classList.add('hidden');
                    overlayContent.innerHTML = data.html;
                } else { return Promise.reject(data.message); }
            })
            .catch(error => {
                console.error('Error:', error);
                loadingState.classList.add('hidden');
                statusText.innerHTML = '<span class="flex items-center justify-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-red-400"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg> Invalid Code</span>';
                statusText.classList.remove('hidden', 'translate-y-[-20px]', 'opacity-0');
                statusText.classList.add('bg-red-500/50');
                statusText.classList.remove('pulsing');
                overlayCard.classList.remove('show');
                setTimeout(resumeScanning, 1500);
            });
    };

    const resumeScanning = () => {
        isScanning = false;
        // Resume camera only if it exists and was scanning
        if (html5QrCode && html5QrCode.isScanning) {
            html5QrCode.resume();
        }
        body.classList.add('scanning');
        // Reset status text to default minimized state
        statusText.innerHTML = '<span class="flex items-center justify-center gap-2 text-white/90">SCAN QR-CODE</span>';
        statusText.className = 'fixed top-8 left-1/2 -translate-x-1/2 text-center text-[10px] uppercase tracking-widest font-semibold px-4 py-1.5 rounded-full bg-black/40 backdrop-blur-md transition-all duration-300 border border-white/10 z-10 w-max opacity-80';
    };

    const startScanner = () => {
        html5QrCode = new Html5Qrcode("reader");
        // Improved config for mobile devices
        const config = {
            fps: 10,
            aspectRatio: window.innerWidth / window.innerHeight,
        };

        html5QrCode.start({ facingMode: { exact: "environment" } }, config, onScanSuccess)
            .then(() => {
                body.classList.add('scanning');
                isScanning = false;
            })
            .catch(err => {
                console.warn("Exact environment camera failed, trying default.");
                html5QrCode.start({ facingMode: "environment" }, config, onScanSuccess)
                    .catch(err2 => {
                        statusText.innerHTML = '<span class="flex items-center justify-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-red-400"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" /></svg> Camera Not Available</span>';
                        statusText.classList.add('bg-red-500/50');
                        console.error(`Unable to start scanner: ${err2}`);
                    });
            });
    };

    closeButton.addEventListener('click', () => {
        overlayCard.classList.remove('show');
        setTimeout(resumeScanning, 300);
    });

    Html5Qrcode.getCameras().then(devices => {
        if (devices && devices.length) startScanner();
        else {
            statusText.innerHTML = '<span class="flex items-center justify-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-red-400"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" /></svg> No camera found.</span>';
            statusText.classList.add('bg-red-500/50');
        }
    }).catch(err => {
        statusText.innerHTML = '<span class="flex items-center justify-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-red-400"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg> Camera required.</span>';
        statusText.classList.add('bg-red-500/50');
    });


    window.adoptPlant = function(plantId) {
        if (!plantId) return;
        const btn = document.getElementById('adopt-btn');
        if(btn) btn.disabled = true;

        fetch('{{ route("garden.adopt") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ plant_id: plantId })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const statusHtml = '<span class="flex items-center justify-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-emerald-400"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg> ' + data.message + '</span>';

                const statusHtml = '<span class="flex items-center justify-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-emerald-400"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg> ' + data.message + '</span>';
                statusText.innerHTML = statusHtml;
                statusText.classList.add('bg-emerald-500/50', 'pulsing');

                setTimeout(() => { closePreview(); overlayCard.classList.remove('show'); resumeScanning(); }, 2000);
            } else {
                alert(data.message);
                if(btn) btn.disabled = false;
            }
        })
        .catch(err => {
            console.error(err);
            if (err.status === 401) alert("Please login first!");
            if(btn) btn.disabled = false;
        });
    };

    window.logCare = function(userPlantId, actionType, instructionId, stepIndex = null) {
        console.log("Logging Care:", { userPlantId, actionType, instructionId, stepIndex });

        console.log("Logging Care:", { userPlantId, actionType, instructionId, stepIndex });

        let btnId = `btn-care-${instructionId || actionType}`;
        if (stepIndex) {
            btnId += `-${stepIndex}`;
        }

        const btn = document.getElementById(btnId);
        const originalContent = btn ? btn.innerHTML : '';
        const originalClasses = btn ? btn.className : '';

        if (btn) {
        if (btn) {
            btn.classList.add('scale-95', 'opacity-80');

            btn.disabled = true;
        }

        fetch('{{ route("garden.care.log") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                user_plant_id: userPlantId,
                action_type: actionType,
                care_instruction_id: instructionId
            })
        })
        .then(res => {
            if (!res.ok) throw new Error(res.statusText);
            return res.json();
        })
        .then(data => {
            if (data.success) {
                if (btn) {
            if (data.success) {
                if (btn) {

                    btn.classList.remove('scale-95', 'opacity-80', 'bg-gray-50', 'border-gray-100', 'text-gray-700');
                    btn.classList.add('bg-emerald-500', 'text-white', 'border-emerald-600', 'shadow-md', 'animate-pop');
                    if (stepIndex) {
                     if (stepIndex) {

                         btn.innerHTML = `<i class="ri-check-line text-sm"></i>`;
                    } else {
                        btn.innerHTML = `<i class="ri-check-line text-lg"></i> <span>Sudah Dilakukan</span>`;
                    }

                    const audio = document.getElementById('success-sound');
                    if (audio) {
                        audio.currentTime = 0;
                        audio.play().catch(e => console.log("Audio play failed:", e));
                    }

                    showToast(`${actionType} Dilakukan!`);

                         setTimeout(() => {
                         setTimeout(() => {
                        }, 1000);

                        }, 1000);
                    }
                }
            } else {
                console.error("Log failed:", data.message);
                if (btn) {
                    btn.classList.remove('scale-95', 'opacity-80');
                    btn.disabled = false;
                    alert("Failed to log action: " + data.message);
                }
            }
        })
        .catch(err => {
            console.error("Network/Server Error:", err);
            if (btn) {
            if (btn) {

                setTimeout(() => {
                    btn.classList.remove('scale-95', 'opacity-80');
                    btn.disabled = false;
                    alert("Error logging action. Check console.");
                }, 500);
            }
        });
    };

    function showToast(message) {
        const toast = document.getElementById('toast-notification');
        const msgEl = document.getElementById('toast-message');
        if(toast && msgEl) {
            msgEl.textContent = message;
            toast.classList.remove('hidden');
            toast.classList.remove('hidden');

            void toast.offsetWidth;
            toast.classList.remove('translate-y-[-20px]', 'opacity-0');

            setTimeout(() => {
                toast.classList.add('translate-y-[-20px]', 'opacity-0');
                setTimeout(() => toast.classList.add('hidden'), 300);
            }, 2000);
        }
    }


    const debugInput = document.getElementById('debug-uuid-input');
    const debugButton = document.getElementById('debug-submit-button');
    if (debugInput && debugButton) {
        debugButton.addEventListener('click', () => {
             const uuid = debugInput.value.trim();
             if (uuid) onScanSuccess(uuid);
             else debugInput.focus();
        });
        debugInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') debugButton.click();
        });
    }
});


window.togglePreview = function(url) {
    const modal = document.getElementById('preview-modal');
    const frame = document.getElementById('preview-frame');
    const externalLink = document.getElementById('preview-external-link');
    const loader = document.getElementById('preview-loader');

    if (!modal || !frame) return;

    // Simple YouTube/Vimeo embed conversion
    let embedUrl = url;
    if (url.includes('youtube.com/watch?v=')) {
        const videoId = url.split('v=')[1].split('&')[0];
        embedUrl = `https://www.youtube.com/embed/${videoId}?autoplay=1`;
    } else if (url.includes('youtu.be/')) {
        const videoId = url.split('youtu.be/')[1].split('?')[0];
        embedUrl = `https://www.youtube.com/embed/${videoId}?autoplay=1`;
    }

    frame.src = embedUrl;
    externalLink.href = url;
    modal.classList.remove('hidden');

    modal.classList.remove('hidden');

    loader.classList.remove('hidden');
    frame.onload = () => {
        loader.classList.add('hidden');
    };
};

window.closePreview = function() {
    const modal = document.getElementById('preview-modal');
    const frame = document.getElementById('preview-frame');

    if (modal) modal.classList.add('hidden');
    if (modal) modal.classList.add('hidden');
    if (frame) frame.src = '';

};
</script>
</body>
</html>
