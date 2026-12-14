<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ascent Facecam</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Face API -->
    <script defer src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        .mono { font-family: 'JetBrains Mono', monospace; }
        
        body {
            background: linear-gradient(135deg, #f0f4f8 0%, #e2e8f0 100%);
            min-height: 100vh;
        }

        /* Animated Laser Scan Bar */
        @keyframes scanLaser {
            0% { top: 0%; opacity: 0.2; }
            50% { opacity: 1; }
            100% { top: 100%; opacity: 0.2; }
        }
        .scanner-laser {
            position: absolute;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, transparent 0%, #2563eb 25%, #6366f1 50%, #8b5cf6 75%, transparent 100%);
            box-shadow: 0 0 14px 3px rgba(37, 99, 235, 0.4);
            animation: scanLaser 2.2s ease-in-out infinite alternate;
            z-index: 20;
            pointer-events: none;
        }

        /* Lens Corner Borders */
        .hud-corner {
            position: absolute;
            width: 22px;
            height: 22px;
            border-color: #3b82f6;
            pointer-events: none;
            z-index: 25;
        }
        .hud-tl { top: 14px; left: 14px; border-top: 3px solid; border-left: 3px solid; border-top-left-radius: 6px; }
        .hud-tr { top: 14px; right: 14px; border-top: 3px solid; border-right: 3px solid; border-top-right-radius: 6px; }
        .hud-bl { bottom: 14px; left: 14px; border-bottom: 3px solid; border-left: 3px solid; border-bottom-left-radius: 6px; }
        .hud-br { bottom: 14px; right: 14px; border-bottom: 3px solid; border-right: 3px solid; border-bottom-right-radius: 6px; }
    </style>
</head>
<body class="flex flex-col items-center justify-between p-4 sm:p-6 text-slate-800 select-none">

    <!-- Top Navigation Card -->
    <header class="w-full max-w-lg bg-white/90 backdrop-blur-md rounded-2xl p-4 shadow-sm border border-slate-200/80 flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center shadow-md shadow-blue-500/20">
                <i data-lucide="camera" class="w-5 h-5"></i>
            </div>
            <div>
                <h1 class="text-base font-bold text-slate-900 leading-tight">Ascent Facecam</h1>
                <p class="text-xs text-slate-500 font-medium">Student & Staff Attendance</p>
            </div>
        </div>

        <div id="liveBadge" class="flex items-center space-x-2 px-3 py-1 rounded-full bg-slate-100 border border-slate-200 text-slate-600 text-xs mono">
            <span class="w-2 h-2 rounded-full bg-slate-400" id="badgeDot"></span>
            <span id="badgeText">STANDBY</span>
        </div>
    </header>

    <!-- Scanner Section -->
    <main class="w-full max-w-lg my-4 flex flex-col items-center">
        
        <div class="relative w-full aspect-[4/3] rounded-2xl overflow-hidden bg-slate-900 border border-slate-200 shadow-xl flex items-center justify-center">
            
            <video id="webcam" autoplay muted playsinline class="w-full h-full object-cover"></video>
            <canvas id="overlay" class="absolute top-0 left-0 w-full h-full pointer-events-none"></canvas>

            <!-- Lens Reticles -->
            <div class="hud-corner hud-tl"></div>
            <div class="hud-corner hud-tr"></div>
            <div class="hud-corner hud-bl"></div>
            <div class="hud-corner hud-br"></div>
            <div id="laserLine" class="scanner-laser hidden"></div>

            <!-- Standby Overlay -->
            <div id="cameraOffScreen" class="absolute inset-0 flex flex-col items-center justify-center bg-slate-50 p-6 text-center z-10">
                <div class="w-14 h-14 rounded-2xl bg-white border border-slate-200 flex items-center justify-center mb-2 shadow-sm text-slate-400">
                    <i data-lucide="scan" class="w-7 h-7"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-800" id="uiStatusTitle">Ready to Scan</h3>
                <p class="text-xs text-slate-500 mt-0.5" id="uiStatusDesc">Press Start Camera to begin scanning.</p>
            </div>

            <!-- Attendance Success Modal Screen -->
            <div id="successOverlay" class="absolute inset-0 bg-white/95 backdrop-blur-md flex flex-col items-center justify-center p-6 text-center z-30 hidden">
                <div class="w-16 h-16 rounded-full bg-emerald-100 border-4 border-emerald-50 text-emerald-600 flex items-center justify-center mb-3 shadow-inner">
                    <i data-lucide="check-circle" class="w-9 h-9 stroke-[2.5]"></i>
                </div>
                
                <div class="flex items-center space-x-2 mb-1">
                    <span id="modalPunchBadge" class="text-xs px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-bold uppercase tracking-wider mono">
                        Punch In Success
                    </span>
                    <span id="modalRoleBadge" class="text-xs px-2 py-0.5 rounded-full bg-blue-100 text-blue-800 font-bold uppercase tracking-wider mono">
                        Student
                    </span>
                </div>
                
                <h2 id="modalStudentName" class="text-lg font-extrabold text-slate-900 mb-1 truncate max-w-full">
                    Person Name
                </h2>
                
                <p id="modalTime" class="text-xs text-slate-500 mono mb-5">
                    Recorded at 10:30 AM
                </p>

                <button onclick="dismissSuccessAndRestart()" class="flex items-center space-x-2 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs shadow-md shadow-blue-500/20 active:scale-95 transition-all">
                    <i data-lucide="camera" class="w-4 h-4"></i>
                    <span>Scan Next Person</span>
                </button>
            </div>
        </div>

        <!-- Status Card -->
        <div class="w-full mt-3 bg-white rounded-xl p-3 border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div class="flex items-center space-x-2.5">
                <div class="p-1.5 rounded-lg bg-blue-50 text-blue-600">
                    <i data-lucide="info" class="w-4 h-4"></i>
                </div>
                <p id="statusMsg" class="text-xs font-medium text-slate-600">Initializing system...</p>
            </div>
            <span id="registeredCountBadge" class="text-xs px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 font-semibold mono">Loading...</span>
        </div>

        <!-- Controls -->
        <div class="w-full grid grid-cols-2 sm:grid-cols-3 gap-2.5 mt-3">
            <button id="btnStart" disabled onclick="startScanner()" class="col-span-1 flex items-center justify-center space-x-2 py-3 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs shadow-sm transition-all active:scale-95 disabled:opacity-50">
                <i data-lucide="play" class="w-4 h-4 fill-current"></i>
                <span>Start Camera</span>
            </button>

            <button id="btnStop" onclick="stopScanner()" disabled class="col-span-1 flex items-center justify-center space-x-2 py-3 px-4 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 font-semibold text-xs shadow-sm transition-all active:scale-95 disabled:opacity-50">
                <i data-lucide="square" class="w-4 h-4 fill-current"></i>
                <span>Stop</span>
            </button>

            <button id="btnFlip" onclick="switchCamera()" class="col-span-2 sm:col-span-1 flex items-center justify-center space-x-2 py-3 px-4 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 font-semibold text-xs shadow-sm transition-all active:scale-95">
                <i data-lucide="switch-camera" class="w-4 h-4"></i>
                <span>Flip Camera</span>
            </button>
        </div>
    </main>

    <!-- Footer -->
    <footer class="text-slate-400 text-xs mt-2">
        Ascent Institute Attendance System
    </footer>

    <script>
        lucide.createIcons();

        const video = document.getElementById('webcam');
        const overlayCanvas = document.getElementById('overlay');
        const statusMsg = document.getElementById('statusMsg');
        const laserLine = document.getElementById('laserLine');
        const offScreen = document.getElementById('cameraOffScreen');
        const btnStart = document.getElementById('btnStart');
        const btnStop = document.getElementById('btnStop');
        const liveBadge = document.getElementById('liveBadge');
        const badgeDot = document.getElementById('badgeDot');
        const badgeText = document.getElementById('badgeText');
        const countBadge = document.getElementById('registeredCountBadge');

        // Modal Elements
        const successOverlay = document.getElementById('successOverlay');
        const modalPunchBadge = document.getElementById('modalPunchBadge');
        const modalRoleBadge = document.getElementById('modalRoleBadge');
        const modalStudentName = document.getElementById('modalStudentName');
        const modalTime = document.getElementById('modalTime');

        let isRunning = false;
        let scanInterval = null;
        let faceMatcher = null;
        let profileMap = {}; 
        let stream = null;
        let currentFacingMode = "user";
        let isProcessingPunch = false;
        let cooldownList = {}; 

        const MODEL_URL = 'https://raw.githubusercontent.com/justadudewhohacks/face-api.js/master/weights';

        async function bootstrap() {
            try {
                statusMsg.innerText = "Loading face recognition AI models...";

                await Promise.all([
                    faceapi.nets.ssdMobilenetv1.loadFromUri(MODEL_URL),
                    faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL),
                    faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL)
                ]);

                statusMsg.innerText = "Fetching student & teacher profiles...";
                const descriptors = await loadReferenceFaces();

                if (descriptors.length === 0) {
                    statusMsg.innerText = "No valid photos found in database.";
                    countBadge.innerText = "0 Enrolled";
                    return;
                }

                faceMatcher = new faceapi.FaceMatcher(descriptors, 0.65);
                countBadge.innerText = `${descriptors.length} Enrolled`;
                statusMsg.innerText = "Ready. Tap Start Camera to begin.";
                btnStart.disabled = false;
            } catch (err) {
                console.error(err);
                statusMsg.innerText = "Initialization failed: " + err.message;
            }
        }

        async function loadReferenceFaces() {
            try {
                const response = await fetch("{{ route('face.enquiry.photos') }}");
                const profiles = await response.json();
                const descriptors = [];

                let loadedCount = 0;
                const totalCount = profiles.length;

                for (const person of profiles) {
                    loadedCount++;
                    statusMsg.innerText = `Processing photo ${loadedCount} of ${totalCount} (${person.name})...`;

                    try {
                        const img = await faceapi.fetchImage(person.photo_url);
                        const detection = await faceapi.detectSingleFace(img).withFaceLandmarks().withFaceDescriptor();

                        if (detection) {
                            const uniqueLabel = `${person.type}_${person.id}__${person.name}`;
                            profileMap[uniqueLabel] = {
                                id: person.id,
                                type: person.type,
                                name: person.name,
                                role: person.role || (person.type === 'teacher' ? 'Teacher' : 'Student')
                            };

                            descriptors.push(
                                new faceapi.LabeledFaceDescriptors(uniqueLabel, [detection.descriptor])
                            );
                        }
                    } catch (e) {
                        console.warn(`Could not process photo for ${person.name}:`, e);
                    }
                }
                return descriptors;
            } catch (e) {
                console.error(e);
                return [];
            }
        }

        async function startScanner() {
            if (!faceMatcher) return;

            successOverlay.classList.add('hidden');

            try {
                stream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: currentFacingMode,
                        width: { ideal: 640 },
                        height: { ideal: 480 }
                    }
                });

                video.srcObject = stream;
                isRunning = true;

                btnStart.disabled = true;
                btnStop.disabled = false;
                laserLine.classList.remove('hidden');
                offScreen.classList.add('hidden');

                badgeDot.className = "w-2 h-2 rounded-full bg-emerald-500 animate-pulse";
                badgeText.className = "text-emerald-700 font-semibold";
                badgeText.innerText = "LIVE SCAN";
                statusMsg.innerText = "Scanning active camera stream...";

                video.onloadedmetadata = () => {
                    startDetectionLoop();
                };
            } catch (err) {
                alert("Camera access denied or unavailable: " + err.message);
                stopScanner();
            }
        }

        function stopScanner() {
            isRunning = false;
            if (scanInterval) clearInterval(scanInterval);

            if (stream) {
                stream.getTracks().forEach(t => t.stop());
                video.srcObject = null;
            }

            const ctx = overlayCanvas.getContext('2d');
            ctx.clearRect(0, 0, overlayCanvas.width, overlayCanvas.height);

            laserLine.classList.add('hidden');
            offScreen.classList.remove('hidden');

            btnStart.disabled = false;
            btnStop.disabled = true;

            badgeDot.className = "w-2 h-2 rounded-full bg-slate-400";
            badgeText.className = "text-slate-600";
            badgeText.innerText = "STANDBY";
        }

        async function switchCamera() {
            currentFacingMode = currentFacingMode === "user" ? "environment" : "user";
            if (isRunning) {
                stopScanner();
                await startScanner();
            }
        }

        function startDetectionLoop() {
            const displaySize = { 
                width: video.videoWidth || video.clientWidth || 640, 
                height: video.videoHeight || video.clientHeight || 480 
            };
            faceapi.matchDimensions(overlayCanvas, displaySize);

            scanInterval = setInterval(async () => {
                if (!isRunning || isProcessingPunch) return;

                const detections = await faceapi.detectAllFaces(video)
                    .withFaceLandmarks()
                    .withFaceDescriptors();

                const resizedDetections = faceapi.resizeResults(detections, displaySize);
                const ctx = overlayCanvas.getContext('2d');
                ctx.clearRect(0, 0, overlayCanvas.width, overlayCanvas.height);

                if (resizedDetections.length === 0) return;

                const results = resizedDetections.map(d => faceMatcher.findBestMatch(d.descriptor));

                results.forEach((result, i) => {
                    const box = resizedDetections[i].detection.box;
                    const isUnknown = result.label === 'unknown';
                    
                    let displayName = 'Unknown';
                    let matchedProfile = null;

                    if (!isUnknown && profileMap[result.label]) {
                        matchedProfile = profileMap[result.label];
                        displayName = `${matchedProfile.name} (${Math.round((1 - result.distance) * 100)}%)`;
                    }

                    // 1. Draw Box
                    ctx.strokeStyle = isUnknown ? '#ef4444' : '#10b981';
                    ctx.lineWidth = 3;
                    ctx.strokeRect(box.x, box.y, box.width, box.height);

                    // 2. Draw Name Badge
                    ctx.fillStyle = isUnknown ? '#ef4444' : '#10b981';
                    const textWidth = ctx.measureText(displayName).width;
                    ctx.fillRect(box.x, box.y - 26, textWidth + 16, 26);

                    ctx.fillStyle = '#ffffff';
                    ctx.font = 'bold 13px sans-serif';
                    ctx.fillText(displayName, box.x + 8, box.y - 8);

                    // 3. Mark Attendance
                    if (!isUnknown && matchedProfile && !isProcessingPunch) {
                        recordAttendance(matchedProfile.id, matchedProfile.type, matchedProfile.name, matchedProfile.role);
                    }
                });
            }, 200);
        }

        // Post Attendance to Laravel API
        async function recordAttendance(personId, personType, personName, personRole) {
            const cacheKey = `${personType}_${personId}`;
            const nowTime = Date.now();
            
            if (cooldownList[cacheKey] && (nowTime - cooldownList[cacheKey] < 30000)) {
                return; // 30s debounce
            }

            isProcessingPunch = true;
            statusMsg.innerText = `Recording attendance for ${personName}...`;

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

                const response = await fetch("{{ route('face.mark.attendance') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": csrfToken
                    },
                    body: JSON.stringify({
                        id: personId,
                        type: personType
                    })
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || `Server Error (${response.status})`);
                }

                cooldownList[cacheKey] = nowTime;

                if (data.status === 'success') {
                    stopScanner();
                    showSuccessModal(data.name, data.type, data.role || personRole, data.time);
                    statusMsg.innerText = data.message;
                } else if (data.status === 'cooldown') {
                    statusMsg.innerText = data.message;
                    isProcessingPunch = false;
                } else {
                    statusMsg.innerText = data.message || "Attendance failed.";
                    isProcessingPunch = false;
                }
            } catch (err) {
                console.error("Attendance submission error:", err);
                statusMsg.innerText = "Error: " + err.message;
                isProcessingPunch = false;
            }
        }

        function showSuccessModal(name, type, role, time) {
            modalStudentName.innerText = name;
            modalPunchBadge.innerText = `${type} Success`;
            modalRoleBadge.innerText = role || (type === 'teacher' ? 'Teacher' : 'Student');
            modalTime.innerText = `Recorded at ${time}`;

            successOverlay.classList.remove('hidden');
            offScreen.classList.add('hidden');
        }

        function dismissSuccessAndRestart() {
            successOverlay.classList.add('hidden');
            isProcessingPunch = false;
            startScanner();
        }

        window.addEventListener('DOMContentLoaded', bootstrap);
    </script>
</body>
</html>