<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>VisionMode</title>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <style>
    <style>
        body { -webkit-tap-highlight-color: transparent; }
        #reader { width: 100%; height: 100%; object-fit: cover; }
        #reader video {
            width: 100% !important; height: 100% !important; object-fit: cover;
        }
    </style>
    </style>
</head>
<body class="bg-black text-white antialiased overflow-hidden">

    <?php if(app()->isLocal()): ?>
    
    <div id="debug-panel" class="fixed top-4 left-1/2 -translate-x-1/2 z-50 bg-white/20 backdrop-blur-md p-2 rounded-lg shadow-lg max-w-sm w-full">
        <p class="text-xs text-center text-white/70 mb-1">Debug Panel (Local Env Only)</p>
        <div class="flex gap-2">
            <input type="text" id="debug-uuid-input" placeholder="Paste AR Target UUID to test..." class="w-full bg-gray-900 text-white text-sm rounded-md border-white/30 focus:ring-emerald-500 focus:border-emerald-500 px-2 py-1">
            <button id="debug-submit-button" class="px-4 py-1 bg-emerald-500 text-black text-sm font-bold rounded-md hover:bg-emerald-400">Go</button>
        </div>
    </div>
    <?php endif; ?>

    <div id="reader" class="w-screen h-screen relative z-0"></div>

    <div id="status-text" class="fixed top-24 left-1/2 -translate-x-1/2 text-center text-lg font-medium px-4 py-2 rounded-full bg-white/10 backdrop-blur-md transition-colors duration-300">
        Point camera at a QR Code
    </div>

    <nav class="fixed bottom-0 left-0 right-0 h-24 bg-black/30 backdrop-blur-xl border-t border-white/20 [mask-image:linear-gradient(to_top,white,white,transparent)] z-50">
        <div class="flex justify-around items-center h-full max-w-md mx-auto">
             <a href="<?php echo e(route('root')); ?>" class="flex flex-col items-center gap-1 text-white/70 hover:text-white transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                    <path d="M11.47 3.84a.75.75 0 011.06 0l8.69 8.69a.75.75 0 101.06-1.06l-8.689-8.69a2.25 2.25 0 00-3.182 0l-8.69 8.69a.75.75 0 001.061 1.06l8.69-8.69z" />
                    <path d="M12 5.432l8.159 8.159c.03.03.06.058.091.086v6.198c0 1.035-.84 1.875-1.875 1.875H15a.75.75 0 01-.75-.75v-4.5a.75.75 0 00-.75-.75h-3a.75.75 0 00-.75.75V21a.75.75 0 01-.75.75H5.625a1.875 1.875 0 01-1.875-1.875v-6.198a2.29 2.29 0 00.091-.086L12 5.43z" />
                </svg>
                <span class="text-[10px] font-medium">Home</span>
            </a>

            <button class="flex flex-col items-center gap-1 text-emerald-400 transform -translate-y-4 bg-black/40 p-3 rounded-full border border-emerald-500/30 shadow-[0_0_15px_rgba(16,185,129,0.3)]" onclick="window.location.reload()">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-8 h-8"><path d="M1.5 6.375c0-1.036.84-1.875 1.875-1.875h17.25c1.035 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875H3.375A1.875 1.875 0 0 1 1.5 17.625V6.375Z" /></svg>
                <span class="text-xs font-bold">Scan</span>
            </button>

            <a href="#" class="flex flex-col items-center gap-1 text-white/30 pointer-events-none">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                   <path fill-rule="evenodd" d="M3 6.75A.75.75 0 013.75 6h16.5a.75.75 0 010 1.5H3.75A.75.75 0 013 6.75zM3 12a.75.75 0 01.75-.75h16.5a.75.75 0 010 1.5H3.75A.75.75 0 013 12zm0 5.25a.75.75 0 01.75-.75h16.5a.75.75 0 010 1.5H3.75a.75.75 0 01-.75-.75z" clip-rule="evenodd" />
                </svg>
                 <span class="text-[10px] font-medium">Menu</span>
            </a>
        </div>
    </nav>

    <div id="overlay-card" class="fixed bottom-24 left-1/2 -translate-x-1/2 w-[calc(100%-2rem)] max-w-md bg-white/95 backdrop-blur-xl rounded-2xl shadow-xl transition-all duration-500 ease-out transform translate-y-[150%] z-40 max-h-[70vh] flex flex-col pointer-events-auto">
        <div class="relative w-full h-full flex flex-col">
            <!-- Drag Handle / Visual Indicator -->
            <div class="absolute top-3 left-1/2 -translate-x-1/2 w-12 h-1.5 bg-gray-300 rounded-full"></div>

            <button id="close-button" class="absolute top-4 right-4 w-8 h-8 bg-gray-100 hover:bg-gray-200 rounded-full flex items-center justify-center text-gray-600 transition-colors z-10">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
            </button>

            <div id="overlay-content" class="pt-12 px-6 pb-6 overflow-y-auto text-gray-800">
                <!-- Content will be injected here -->
            </div>
        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const readerElement = document.getElementById('reader');
    const statusText = document.getElementById('status-text');
    const overlayCard = document.getElementById('overlay-card');
    const overlayContent = document.getElementById('overlay-content');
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

        statusText.textContent = "Code Found!";
        statusText.classList.add('bg-emerald-500/50');

        fetch(`/api/scan/${decodedText}`)
            .then(response => response.ok ? response.json() : Promise.reject('Target not found'))
            .then(data => {
                if (data.success) {
                    overlayContent.innerHTML = data.html;
                    overlayCard.classList.remove('translate-y-[150%]');
                } else { return Promise.reject(data.message); }
            })
            .catch(error => {
                console.error('Error:', error);
                statusText.textContent = "Invalid Code";
                statusText.classList.add('bg-red-500/50');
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
        statusText.textContent = "Point camera at a QR Code";
        statusText.classList.remove('bg-emerald-500/50', 'bg-red-500/50');
    };

    const startScanner = () => {
        html5QrCode = new Html5Qrcode("reader");
        // Removed qrbox to allow full screen scanning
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
                        statusText.textContent = "Camera Not Available";
                        statusText.classList.add('bg-red-500/50');
                        console.error(`Unable to start scanner: ${err2}`);
                    });
            });
    };

    closeButton.addEventListener('click', () => {
        overlayCard.classList.add('translate-y-[150%]'); // Match new class
        setTimeout(resumeScanning, 300);
    });

    Html5Qrcode.getCameras().then(devices => {
        if (devices && devices.length) startScanner();
        else {
             statusText.textContent = "No camera found.";
             statusText.classList.add('bg-red-500/50');
        }
    }).catch(err => {
        statusText.textContent = "Camera access is required.";
        statusText.classList.add('bg-red-500/50');
    });

    // --- DEBUG PANEL LOGIC ---
    const debugInput = document.getElementById('debug-uuid-input');
    const debugButton = document.getElementById('debug-submit-button');

    if (debugInput && debugButton) {
        debugButton.addEventListener('click', () => {
            const uuid = debugInput.value.trim();
            if (uuid) {
                onScanSuccess(uuid);
            } else {
                debugInput.focus();
            }
        });

        debugInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                debugButton.click();
            }
        });
    }
});
</script>
</body>
</html>
<?php /**PATH /home/reyhananf/Personal/Studies/projects/kenali-tanaman/resources/views/vision/index.blade.php ENDPATH**/ ?>