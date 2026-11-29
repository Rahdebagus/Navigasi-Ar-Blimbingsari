<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<title><?= get_text('Navigasi GPS AR', 'GPS AR Navigation') ?></title>

<script src="https://aframe.io/releases/1.3.0/aframe.min.js"></script>
<script src="https://raw.githack.com/AR-js-org/AR.js/master/aframe/build/aframe-ar.js"></script>
<script src="https://unpkg.com/aframe-look-at-component@0.8.0/dist/aframe-look-at-component.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<style>
    :root {
        --safe-top:    env(safe-area-inset-top, 0px);
        --safe-bottom: env(safe-area-inset-bottom, 0px);
    }
    body { font-family: 'Plus Jakarta Sans', sans-serif; }

    .glass {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.3);
    }
    .status-badge { background: rgba(0, 0, 0, 0.6); backdrop-filter: blur(8px); }

    /* ---- Bottom navigation card: responsive, capped height, safe-area ---- */
    .nav-card {
        position: fixed;
        left: 0; right: 0; bottom: 0;
        z-index: 100;
        padding: 18px 16px calc(14px + var(--safe-bottom));
        background: #fff;
        border-radius: 24px 24px 0 0;
        box-shadow: 0 -10px 30px rgba(0,0,0,0.22);
        max-height: 42vh;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
    }
    .nav-card-inner { max-width: 28rem; margin: 0 auto; }

    /* Status badge: respect notch/top safe-area */
    .status-wrap { top: calc(14px + var(--safe-top)); }

    /* Compact text on narrow phones so destination + distance fit on one row */
    .dest-title { font-size: 1.1rem;  line-height: 1.15; }
    .dist-info  { font-size: 1.75rem; line-height: 1; }
    @media (min-width: 380px) {
        .dest-title { font-size: 1.35rem; }
        .dist-info  { font-size: 2rem; }
    }
    @media (min-width: 480px) {
        .dest-title { font-size: 1.5rem; }
        .dist-info  { font-size: 2.25rem; }
    }

    /* Scan button — sits BELOW the flex row, not inside it */
    .btn-scan {
        display: none;       /* shown by JS on arrival */
        width: 100%;
        margin-top: 12px;
        padding: 14px 18px;
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: #fff;
        font-weight: 800;
        font-size: 13px;
        letter-spacing: 1px;
        text-transform: uppercase;
        text-align: center;
        border: none;
        border-radius: 16px;
        box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.4);
        cursor: pointer;
        transition: transform 0.15s ease;
    }
    .btn-scan.is-visible { display: block; }
    .btn-scan:active     { transform: scale(0.96); }

    /* Reserve space at the bottom of the camera area so the card never
       sits ON TOP of the AR nav-arrow on tall phones. */
    .ar-stage { padding-bottom: 42vh; box-sizing: border-box; }

    /* Compass arrow sits above the fixed card, regardless of phone height. */
    .nav-arrow-pos {
        bottom: calc(34vh + 8px + var(--safe-bottom));
    }
    @media (min-height: 800px) {
        .nav-arrow-pos { bottom: calc(30vh + 12px + var(--safe-bottom)); }
    }

    /* ====== Polished bottom card (Google-Maps-ish) ====== */
    .nav-card {
        max-height: 36vh;
        padding: 14px 14px calc(12px + var(--safe-bottom));
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        border-radius: 22px 22px 0 0;
        box-shadow: 0 -12px 28px rgba(15, 23, 42, 0.18);
    }
    .nav-card-inner { padding: 2px 2px; }
    .nav-card .destination-card {
        border: 1px solid rgba(15, 23, 42, 0.06);
        background: #fff;
        box-shadow: 0 1px 0 rgba(15, 23, 42, 0.04);
    }
    /* Top accent bar inside the destination card */
    #progress-bar { height: 3px; background: linear-gradient(90deg, #3b82f6, #1d4ed8); }

    /* Slight pulse on the instruction icon */
    @keyframes navPulse {
        0%, 100% { transform: scale(1); }
        50%      { transform: scale(1.08); }
    }
    .nav-card .instruction-icon { animation: navPulse 1.4s ease-in-out infinite; }

    /* Better one-line truncation on very narrow phones */
    .dest-title { letter-spacing: -0.02em; }

    /* ====== Floating nav arrow: true center fix ====== */
    .nav-arrow-center {
        position: fixed;
        left: 50%;
        transform: translateX(-50%);
        z-index: 150;
        pointer-events: none;
    }

    /* ====== Direction arrow indicator in nav card ====== */
    .dir-arrow-wrap {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35),
                    inset 0 1px 0 rgba(255,255,255,0.15);
        position: relative;
        overflow: hidden;
    }
    .dir-arrow-wrap::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(160deg, rgba(255,255,255,0.18) 0%, transparent 50%);
        border-radius: inherit;
        pointer-events: none;
    }
    .dir-arrow-svg {
        width: 26px;
        height: 26px;
        color: #fff;
        transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        filter: drop-shadow(0 1px 2px rgba(0,0,0,0.2));
        position: relative;
        z-index: 1;
    }
    .dir-arrow-svg.dir-up        { transform: rotate(0deg); }
    .dir-arrow-svg.dir-right     { transform: rotate(90deg); }
    .dir-arrow-svg.dir-down      { transform: rotate(180deg); }
    .dir-arrow-svg.dir-left      { transform: rotate(-90deg); }

    /* ====== Compass strip in nav card ====== */
    .compass-strip {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0;
        margin-top: 10px;
        padding: 7px 10px;
        border-radius: 10px;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
    }
    .compass-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        flex: 1;
        position: relative;
        padding: 2px 0;
        transition: all 0.3s ease;
    }
    .compass-item .compass-letter {
        font-size: 11px;
        font-weight: 800;
        color: #94a3b8;
        line-height: 1;
        transition: color 0.3s ease, transform 0.3s ease;
    }
    .compass-item .compass-word {
        font-size: 7px;
        font-weight: 700;
        color: #cbd5e1;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-top: 1px;
        line-height: 1;
        transition: color 0.3s ease;
    }
    /* Active compass item */
    .compass-item.is-active .compass-letter {
        color: #2563eb;
        transform: scale(1.25);
    }
    .compass-item.is-active .compass-word {
        color: #2563eb;
    }
    /* Dot separators */
    .compass-dot {
        width: 3px;
        height: 3px;
        border-radius: 50%;
        background: #cbd5e1;
        flex-shrink: 0;
        margin: 0 2px;
    }

    /* Responsive sizing */
    @media (min-width: 380px) {
        .dir-arrow-wrap { width: 52px; height: 52px; border-radius: 15px; }
        .dir-arrow-svg  { width: 28px; height: 28px; }
        .compass-item .compass-letter { font-size: 12px; }
        .compass-item .compass-word { font-size: 8px; }
    }
    @media (min-width: 480px) {
        .dir-arrow-wrap { width: 56px; height: 56px; }
        .dir-arrow-svg  { width: 30px; height: 30px; }
    }
    @media (max-width: 360px) {
        .nav-card { max-height: 38vh; padding: 12px 12px calc(10px + var(--safe-bottom)); }
        .dest-title { font-size: 1rem; }
        .dist-info  { font-size: 1.6rem; }
        .dir-arrow-wrap { width: 42px; height: 42px; border-radius: 12px; }
        .dir-arrow-svg  { width: 22px; height: 22px; }
        .compass-strip { padding: 5px 6px; margin-top: 8px; }
        .compass-item .compass-letter { font-size: 10px; }
        .compass-item .compass-word { font-size: 6px; }
    }
</style>
</head>

<body class="m-0 bg-black overflow-hidden font-sans">

<div class="flex flex-col h-screen w-full">

        <div class="relative flex-1 bg-gray-900 overflow-hidden">
            
            <a-scene
                embedded
                vr-mode-ui="enabled:false"
                renderer="precision: mediump; antialias: true"
                arjs="sourceType: webcam; videoTexture: true; debugUIEnabled: false; facingMode: environment;"
                class="absolute inset-0 w-full h-full"
            >
                <a-assets>
                    <img id="pin" src="<?= base_url('assets/lokasi.png') ?>">
                </a-assets>

                <?php foreach($waypoints as $i => $w): ?>
                <a-entity class="marker-ar" gps-projected-entity-place="latitude:<?= $w->lat ?>; longitude:<?= $w->lng ?>;" scale="0 0 0">
                    <a-image 
                    src="#pin" 
                    width="3" 
                    height="3" 
                    material="shader:flat; transparent:true"
                    look-at="[gps-projected-camera]"
                    animation="property: position; to: 0 0.5 0; dir: alternate; dur: 1000; loop: true; easing: easeInOutSine">
                </a-image>
                </a-entity>
                <?php endforeach; ?>

                <a-entity id="ring-guide-container"></a-entity>
                <a-camera gps-projected-camera rotation-reader></a-camera>
                
            </a-scene>

            <div class="absolute top-6 w-full flex justify-center pointer-events-none z-50">
                <div class="bg-black/40 backdrop-blur-md px-4 py-2 rounded-full flex items-center gap-2 text-white border border-white/10 shadow-lg">
                    <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                    <span id="status" class="text-xs font-semibold uppercase tracking-wider"><?= get_text('Mencari GPS...', 'Searching GPS...') ?></span>
                </div>
            </div>

         <!-- Floating nav arrow: outer wrapper is centered, inner rotates -->
            <div class="nav-arrow-center nav-arrow-pos">
                <div id="nav-arrow" class="transition-transform duration-300">
                    <div class="relative flex items-center justify-center">
                        <div class="absolute w-28 h-28 bg-blue-500/25 rounded-full blur-2xl animate-pulse"></div>
                        <div class="absolute w-20 h-20 bg-blue-500/30 rounded-full blur-xl"></div>
                        <svg 
                            class="w-20 h-20 text-blue-500 drop-shadow-[0_10px_15px_rgba(0,0,0,0.4)]" 
                            style="filter: drop-shadow(0px 0px 1px rgba(59,130,246,0.9));"
                            fill="currentColor" 
                            viewBox="0 0 24 24"
                        >
                            <path d="M12 2L4.5 20.29l.71.71L12 18l6.79 3 .71-.71z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="nav-card">
            <div class="nav-card-inner">

                <div class="destination-card relative overflow-hidden rounded-2xl p-4 border border-gray-100">
                    <div class="absolute top-0 left-0 h-1 bg-blue-600 transition-all duration-500" id="progress-bar" style="width: 0%"></div>

                    <!-- Row 1: destination + distance -->
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex-1 min-w-0">
                            <p class="text-[10px] text-blue-500 font-bold uppercase tracking-widest mb-1">
                                <?= get_text('Tujuan Anda', 'Your Destination') ?>
                            </p>
                            <h1 class="dest-title text-gray-900 font-black italic tracking-tight truncate">
                                <?= strtoupper($nama_tujuan) ?>
                            </h1>
                        </div>
                        <div class="text-right border-l border-gray-200 pl-3 flex-shrink-0">
                            <div id="dist-info" class="dist-info font-black text-blue-600 tracking-tighter">--</div>
                            <div class="text-[9px] text-gray-400 font-bold mt-1 uppercase">Meter</div>
                        </div>
                    </div>

                    <!-- Row 2: direction arrow + instructions -->
                    <div class="mt-3 pt-3 border-t border-gray-200/60 flex items-center gap-3">
                        <div class="dir-arrow-wrap">
                            <svg id="dir-arrow-icon" class="dir-arrow-svg dir-up" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 19V5"></path>
                                <path d="M5 12l7-7 7 7"></path>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-[10px] text-gray-400 font-bold leading-none mb-0.5 uppercase">
                                <?= get_text('Petunjuk', 'Instructions') ?>
                            </p>
                            <p id="instruction-text" class="text-sm font-black text-gray-700 uppercase tracking-tight truncate">
                                <?= get_text('Ikuti Jalur di Layar', 'Follow the Route on Screen') ?>
                            </p>
                        </div>
                    </div>

                    <!-- Row 3: compass strip -->
                    <div class="compass-strip" id="compass-strip">
                        <div class="compass-item is-active" data-dir="north">
                            <span class="compass-letter">N</span>
                            <span class="compass-word"><?= get_text('Utara', 'North') ?></span>
                        </div>
                        <div class="compass-dot"></div>
                        <div class="compass-item" data-dir="east">
                            <span class="compass-letter">E</span>
                            <span class="compass-word"><?= get_text('Timur', 'East') ?></span>
                        </div>
                        <div class="compass-dot"></div>
                        <div class="compass-item" data-dir="south">
                            <span class="compass-letter">S</span>
                            <span class="compass-word"><?= get_text('Selatan', 'South') ?></span>
                        </div>
                        <div class="compass-dot"></div>
                        <div class="compass-item" data-dir="west">
                            <span class="compass-letter">W</span>
                            <span class="compass-word"><?= get_text('Barat', 'West') ?></span>
                        </div>
                    </div>
                </div>

                <!-- Scan button: BELOW the card body, only shown on arrival (.is-visible) -->
                <button id="btn-pindah-scan"
                        class="btn-scan"
                        onclick="navigator.vibrate?.(50); window.location.href='<?= base_url('navigasi/dummy_presisi') ?>'">
                    <?= get_text('Mulai Scan Objek', 'Start Object Scan') ?>
                </button>

            </div>
        </div>
    </div>

</div>

<!-- ================= LANG ================= -->
<script>
var LANG = {
    heading_to: "<?= get_text('Menuju Titik', 'Heading to Point') ?>",
    arrived:    "<?= get_text('🎉 ANDA SUDAH SAMPAI!', '🎉 YOU HAVE ARRIVED!') ?>"
};
</script>

<!-- ================= SCRIPT ================= -->
<script>
    const waypoints = <?= json_encode($waypoints) ?>;

    let currentIndex = 0;
    let isSwitching = false;
    let deviceHeading = 0;
    let insideRadiusCount = 0;

    const ARRIVE_RADIUS = 5;   // lebih ketat
    const REQUIRED_STABLE = 5; // harus stabil 5x


    const arrow = document.getElementById('nav-arrow');

    function syncMarkers(){
        document.querySelectorAll('.marker-ar').forEach((m,i)=>{
            m.setAttribute(
                'scale',
                i === currentIndex ? '0.8 0.8 0.8' : '0 0 0'
            );
        });
    }

    function getDistance(lat1,lon1,lat2,lon2){
        const R = 6371e3;
        const φ1 = lat1 * Math.PI/180;
        const φ2 = lat2 * Math.PI/180;
        const Δφ = (lat2-lat1) * Math.PI/180;
        const Δλ = (lon2-lon1) * Math.PI/180;
        const a = Math.sin(Δφ/2)**2 +
            Math.cos(φ1)*Math.cos(φ2)*Math.sin(Δλ/2)**2;
        return Math.round(R * 2 * Math.atan2(Math.sqrt(a),Math.sqrt(1-a)));
    }

    function getBearing(lat1,lon1,lat2,lon2){
        const toRad=d=>d*Math.PI/180;
        const y=Math.sin(toRad(lon2-lon1))*Math.cos(toRad(lat2));
        const x=Math.cos(toRad(lat1))*Math.sin(toRad(lat2)) -
                Math.sin(toRad(lat1))*Math.cos(toRad(lat2))*Math.cos(toRad(lon2-lon1));
        return (Math.atan2(y,x)*180/Math.PI+360)%360;
    }

    let lastLat = null;
    let lastLng = null;

    function isReallyMoving(lat, lng) {
        if (lastLat === null) {
            lastLat = lat;
            lastLng = lng;
            return true;
        }

        const d = getDistance(lat, lng, lastLat, lastLng);

        // ⛔ jika geser < 2 meter → anggap DIAM
        if (d < 2) return false;

        lastLat = lat;
        lastLng = lng;
        return true;
    }

    // ================= SMOOTH JARAK =================
    let smoothDist = null;

    function smoothDistance(newDist) {
        if (smoothDist === null) return smoothDist = newDist;
        smoothDist = smoothDist * 0.8 + newDist * 0.2;
        return Math.round(smoothDist);
    }


    // ================= COMPASS / HEADING =================
    // Cross-platform compass:
    //   * Android Chrome    -> deviceorientationabsolute (alpha)
    //   * iOS Safari        -> deviceorientation (webkitCompassHeading) + needs
    //                          DeviceOrientationEvent.requestPermission() AFTER
    //                          a user gesture. We trigger that on first tap.
    //   * Fallback          -> regular deviceorientation alpha
    let hasRawHeading = false;

    function onOrientation(e) {
        let h = null;
        if (typeof e.webkitCompassHeading === 'number' && !isNaN(e.webkitCompassHeading)) {
            // iOS gives compass-corrected heading directly (0 = North, clockwise).
            h = e.webkitCompassHeading;
        } else if (e.alpha !== null) {
            // Android alpha is 0 at North but CCW. Flip to clockwise.
            h = 360 - e.alpha;
        }
        if (h !== null) {
            deviceHeading = ((h % 360) + 360) % 360;
            hasRawHeading = true;
        }
    }

    if ('ondeviceorientationabsolute' in window) {
        window.addEventListener('deviceorientationabsolute', onOrientation, true);
    }
    window.addEventListener('deviceorientation', onOrientation, true);

    // iOS 13+ needs an explicit permission grant after a user gesture.
    const needsIOSPermission =
        typeof DeviceOrientationEvent !== 'undefined' &&
        typeof DeviceOrientationEvent.requestPermission === 'function';

    function requestCompassPermissionOnce() {
        if (!needsIOSPermission || hasRawHeading) return;
        DeviceOrientationEvent.requestPermission().then(state => {
            if (state === 'granted') {
                window.addEventListener('deviceorientation', onOrientation, true);
            }
        }).catch(() => {});
    }
    // Any tap anywhere on the page acts as the gesture — no extra UI.
    window.addEventListener('touchend', requestCompassPermissionOnce, { once: true, passive: true });
    window.addEventListener('click',    requestCompassPermissionOnce, { once: true });

    // ================= ARROW ROTATION STATE =================
    let targetBearing  = 0;   // bearing from user → current waypoint (deg, 0=N, CW)
    let smoothedYaw    = 0;   // smoothed final arrow angle (deg)
    let smoothedYawInit = false;
    let lastBearing    = 0;   // kept for back-compat with existing code paths


    window.addEventListener('gps-camera-update-position', e => {
        if (currentIndex >= waypoints.length) return;

        const uLat = e.detail.position.latitude;
        const uLng = e.detail.position.longitude;
        const t = waypoints[currentIndex];

        // ================= CEK GERAK =================
        const moving = isReallyMoving(uLat, uLng);

        // ================= JARAK =================
        const rawDist = getDistance(uLat, uLng, t.lat, t.lng);
        const dist = smoothDistance(rawDist);
        buildRings(dist);

        document.getElementById('status').innerText = LANG.heading_to + ' ' + (currentIndex + 1);
        document.getElementById('dist-info').innerText = dist + ' m';

        // ================= DETEKSI SAMPAI =================
        if (dist <= ARRIVE_RADIUS) {
            insideRadiusCount++;
        } else {
            insideRadiusCount = 0;
        }

        // Cek jika sudah stabil di lokasi
        if (insideRadiusCount >= REQUIRED_STABLE) {
            
            // JIKA INI ADALAH TITIK TERAKHIR
            if (currentIndex === waypoints.length - 1) {
                // 1. Tampilkan Tombol Scan (pakai class toggle, bukan style.display
                //    supaya tidak bentrok dengan CSS .btn-scan)
                document.getElementById('btn-pindah-scan').classList.add('is-visible');

                // 2. Update Status
                document.getElementById('status').innerText = LANG.arrived;

                // 3. Sembunyikan Panah Navigasi agar fokus ke tombol
                arrow.classList.add('hidden');

                navigator.vibrate?.([200, 100, 200]);
            } 
            // JIKA MASIH ADA TITIK BERIKUTNYA (Auto continue untuk titik transit)
            else if (!isSwitching) {
                isSwitching = true;
                navigator.vibrate?.(200);
                setTimeout(() => {
                    currentIndex++;
                    insideRadiusCount = 0;
                    smoothDist = null;
                    syncMarkers();
                    isSwitching = false;
                }, 600);
            }
        }

        // ================= BEARING (Arah Panah) =================
        // Only compute & store the absolute bearing to the target here.
        // The rAF loop below applies the actual rotation (heading - bearing)
        // every frame so the arrow keeps tracking even when the user is
        // standing still and just rotating the phone.
        targetBearing = getBearing(uLat, uLng, t.lat, t.lng);
        lastBearing   = targetBearing; // back-compat
    });

    document.addEventListener('DOMContentLoaded', syncMarkers);

    /* ===============================================================
     *  REALTIME ARROW ROTATION
     *  Continuously sets arrow rotation = targetBearing - deviceHeading,
     *  even when the user is standing still and only the phone rotates.
     *  Smoothed via shortest-arc lerp so it doesn't shake on noisy
     *  compass / GPS readings.
     * =============================================================== */
    function normalize360(deg) { return ((deg % 360) + 360) % 360; }

    // Shortest-arc lerp between two angles (handles 359° -> 1° wrap).
    function lerpAngle(a, b, t) {
        let diff = ((b - a + 540) % 360) - 180;   // -180..180
        return normalize360(a + diff * t);
    }

    const SMOOTH_FACTOR = 0.18;  // 0..1 — higher = snappier, lower = smoother
    const STRAIGHT_THRESHOLD_DEG = 20;   // ±20° = "Lurus"
    const ARRIVED_DIST_M         = 3;    // <= 3m to current waypoint AND it's the last = arrived

    // Hysteresis state — avoid flicker between Lurus/Kiri/Kanan when angle
    // sits right on the boundary.
    let lastInstruction = '';
    const instructionEl = document.getElementById('instruction-text');

    function setInstructionFromAngle(angle0to360) {
        let label;

        // 1) Arrived at the FINAL destination wins over everything.
        if (currentIndex >= waypoints.length - 1 &&
            typeof smoothDist === 'number' &&
            smoothDist !== null &&
            smoothDist <= ARRIVED_DIST_M) {
            label = '<?= get_text('Sampai Tujuan', 'You Have Arrived') ?>';
        } else {
            // 2) Otherwise read the smoothed yaw to decide direction.
            // Convert 0..360 to signed -180..180 (negative = left, positive = right).
            const rel = angle0to360 > 180 ? angle0to360 - 360 : angle0to360;

            if (Math.abs(rel) <= STRAIGHT_THRESHOLD_DEG) {
                label = '<?= get_text('Lurus', 'Go Straight') ?>';
            } else if (rel > 0) {
                label = '<?= get_text('Belok Kanan', 'Turn Right') ?>';
            } else {
                label = '<?= get_text('Belok Kiri', 'Turn Left') ?>';
            }
        }

        if (label !== lastInstruction) {
            lastInstruction = label;
            if (instructionEl) instructionEl.textContent = label;
            updateDirectionArrow(label);
        }
    }

    function tickArrow() {
        // Final arrow angle relative to phone's facing direction.
        const want = normalize360(targetBearing - deviceHeading);

        if (!smoothedYawInit) {
            smoothedYaw = want;
            smoothedYawInit = true;
        } else {
            smoothedYaw = lerpAngle(smoothedYaw, want, SMOOTH_FACTOR);
        }

        if (arrow) {
            arrow.style.transform =
                'rotate(' + smoothedYaw.toFixed(1) + 'deg)';
        }
        setInstructionFromAngle(smoothedYaw);
        requestAnimationFrame(tickArrow);
    }
    requestAnimationFrame(tickArrow);

    /* ===============================================================
     *  DIRECTION ARROW + COMPASS STRIP in NAV CARD
     *  Updates the arrow icon rotation AND highlights the active
     *  cardinal direction in the compass strip.
     * =============================================================== */
    const dirArrowIcon   = document.getElementById('dir-arrow-icon');
    const compassItems   = document.querySelectorAll('#compass-strip .compass-item');

    function updateDirectionArrow(label) {
        if (!dirArrowIcon) return;

        dirArrowIcon.classList.remove('dir-up', 'dir-right', 'dir-left', 'dir-down');

        const lower = label.toLowerCase();
        let arrowClass = 'dir-up';
        let activeDir  = 'north';

        if (lower.includes('kanan') || lower.includes('right')) {
            arrowClass = 'dir-right';
            activeDir  = 'east';
        } else if (lower.includes('kiri') || lower.includes('left')) {
            arrowClass = 'dir-left';
            activeDir  = 'west';
        } else if (lower.includes('putar') || lower.includes('u-turn') || lower.includes('balik')) {
            arrowClass = 'dir-down';
            activeDir  = 'south';
        }

        dirArrowIcon.classList.add(arrowClass);

        // Highlight active compass item
        compassItems.forEach(item => {
            if (item.dataset.dir === activeDir) {
                item.classList.add('is-active');
            } else {
                item.classList.remove('is-active');
            }
        });
    }

    /* ===============================================================
     *  PARALLEL GEOLOCATION WATCHER
     *  Runs alongside AR.js's gps-camera-update-position so the arrow
     *  keeps pointing at the target even if AR.js's GPS pauses (which
     *  happens when WebGL throttles in background tabs, or indoors).
     *
     *  Note: browser GPS is unreliable indoors — accuracy can be
     *  20-50m through walls/roofs. If the arrow seems to spin in odd
     *  directions, you're probably inside; step outside to confirm.
     * =============================================================== */
    if ('geolocation' in navigator) {
        navigator.geolocation.watchPosition(
            (pos) => {
                if (currentIndex >= waypoints.length) return;
                const uLat = pos.coords.latitude;
                const uLng = pos.coords.longitude;
                const t    = waypoints[currentIndex];
                targetBearing = getBearing(uLat, uLng, t.lat, t.lng);
            },
            (err) => {
                console.warn('[GPS] watchPosition error:', err && err.message);
            },
            { enableHighAccuracy: true, maximumAge: 1000, timeout: 15000 }
        );
    }
</script>


<script>

/* ===============================================================
 *  WAYPOINT-FOLLOWING ROUTE PATH (Google-Maps-like)
 *
 *  We sample dots along the polyline:
 *      camera -> waypoint[currentIndex] -> waypoint[currentIndex+1] -> ...
 *
 *  Each dot is placed at an ABSOLUTE world position (a child of
 *  #ring-guide-container, which itself stays at the world origin with
 *  no transform). So the path bends correctly at each waypoint and
 *  stays geographically anchored — when the user rotates the camera,
 *  the dots stay put in the real world, just like Google Maps AR walk.
 *
 *  Rebuild triggers:
 *    1. currentIndex changes (advanced to next waypoint)
 *    2. Camera position has drifted > REBUILD_DRIFT metres from the
 *       point we last anchored the first segment at
 *    3. First successful GPS fix after page load
 * =============================================================== */
const DOT_SPACING      = 1.5;   // metres between dots along the path
const MAX_DOTS         = 60;    // hard cap so very long routes don't explode the DOM
const REBUILD_DRIFT    = 3.0;   // rebuild the leading segment when user walks this far
const ARRIVE_HIDE_DIST = 2.5;   // hide the final dots once we're this close to dest

let pathBuiltIndex   = -1;
let pathBuiltAnchorX = null;
let pathBuiltAnchorZ = null;
let pathDotsCount    = 0;

function _addDot(parent, worldX, worldY, worldZ, opacity, delay) {
    const wrap = document.createElement('a-entity');
    // Absolute world position. -90° X lays the circle flat on the ground.
    wrap.setAttribute('position', worldX.toFixed(3) + ' ' + worldY.toFixed(3) + ' ' + worldZ.toFixed(3));
    wrap.setAttribute('rotation', '-90 0 0');

    const c = document.createElement('a-circle');
    c.setAttribute('radius', '0.3');
    c.setAttribute('color',  '#3B82F6');
    c.setAttribute('material', 'shader: flat; transparent: true; opacity: ' + opacity.toFixed(2));
    c.setAttribute('animation',
        'property: scale; from: 0.85 0.85 0.85; to: 1.15 1.15 1.15; ' +
        'dur: 1000; delay: ' + delay + '; dir: alternate; loop: true; easing: easeInOutSine');
    wrap.appendChild(c);
    parent.appendChild(wrap);
}

function rebuildRoutePolyline() {
    const ringContainer = document.getElementById('ring-guide-container');
    const camera        = document.querySelector('[gps-projected-camera]');
    if (!ringContainer || !camera) return;

    // Make sure the container has NO inherited transform — we use world coords.
    ringContainer.object3D.position.set(0, 0, 0);
    ringContainer.object3D.rotation.set(0, 0, 0);
    ringContainer.innerHTML = '';
    pathDotsCount = 0;

    const markers = document.querySelectorAll('.marker-ar');
    if (!markers.length || currentIndex >= markers.length) return;

    const camPos = camera.object3D.position;
    const groundY = camPos.y - 1.2;

    // Collect polyline points in WORLD space:
    //   [ camera, marker[currentIndex], marker[currentIndex+1], ..., last ]
    const pts = [];
    pts.push({ x: camPos.x, z: camPos.z });
    for (let i = currentIndex; i < markers.length; i++) {
        const p = markers[i].object3D.position;
        pts.push({ x: p.x, z: p.z });
    }

    // Walk each segment, dropping a dot every DOT_SPACING m along it.
    let delay = 0;
    let opacityIdx = 0;
    let carryOver = DOT_SPACING; // distance until next dot, measured along path

    for (let s = 0; s < pts.length - 1; s++) {
        const a = pts[s], b = pts[s + 1];
        const dx = b.x - a.x, dz = b.z - a.z;
        const segLen = Math.hypot(dx, dz);
        if (segLen < 0.05) continue;
        const nx = dx / segLen, nz = dz / segLen;

        let t = carryOver;
        while (t <= segLen) {
            if (pathDotsCount >= MAX_DOTS) break;

            const wx = a.x + nx * t;
            const wz = a.z + nz * t;
            const op = Math.max(0.2, 1 - pathDotsCount / 12);   // fade with distance
            _addDot(ringContainer, wx, groundY, wz, op, delay);

            pathDotsCount++;
            delay += 150;
            opacityIdx++;
            t += DOT_SPACING;
        }
        // remember leftover distance so dots stay evenly spaced across the bend
        carryOver = t - segLen;
        if (pathDotsCount >= MAX_DOTS) break;
    }

    // Remember anchor so we know when to rebuild for user drift
    pathBuiltIndex   = currentIndex;
    pathBuiltAnchorX = camPos.x;
    pathBuiltAnchorZ = camPos.z;
}

function maybeRebuildRoute(distance) {
    const camera = document.querySelector('[gps-projected-camera]');
    if (!camera) return;
    const camPos = camera.object3D.position;

    let needRebuild = false;

    if (pathBuiltIndex !== currentIndex) {
        needRebuild = true;
    } else if (pathBuiltAnchorX !== null) {
        const drift = Math.hypot(camPos.x - pathBuiltAnchorX, camPos.z - pathBuiltAnchorZ);
        if (drift > REBUILD_DRIFT) needRebuild = true;
    } else {
        needRebuild = true;
    }

    if (needRebuild) rebuildRoutePolyline();

    // Toggle visibility on the container when we're basically there.
    const ringContainer = document.getElementById('ring-guide-container');
    if (ringContainer) ringContainer.object3D.visible = distance > ARRIVE_HIDE_DIST;
}

// Back-compat alias so the existing GPS-handler call site keeps working.
function buildRings(distance) { maybeRebuildRoute(distance); }

</script>


</body>
</html>
