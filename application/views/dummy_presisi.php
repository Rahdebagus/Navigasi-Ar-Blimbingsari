<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
 | dummy_presisi.php — AR Guide
 |
 | Marker-attached models (standard MindAR pattern) — the model appears
 | exactly where the marker is, which is the real AR experience.
 |
 | The UI is a non-blocking bottom sheet + top bar overlay, so the 3D
 | model has full camera-view real estate and never "falls out of" any
 | container.
 |
 | Driven by the DB: target_index + model_3d come from objek_wisata.
 */

// ---- Safe defaults so the view never trips on a missing controller var ----
$ar_objects        = isset($ar_objects)    && is_array($ar_objects)    ? $ar_objects    : [];
$mind_src          = isset($mind_src)      && is_string($mind_src)     ? $mind_src      : 'assets/marker/targets.mind';
$mind_filename     = isset($mind_filename) && is_string($mind_filename)? $mind_filename : 'targets.mind';
$model_base        = isset($model_base)    && is_string($model_base)   ? $model_base    : 'assets/pemandu/';
$show_marker_debug = isset($show_marker_debug) ? (bool) $show_marker_debug : true;

// Resolve full disk path of the active .mind file. If it isn't present, we
// surface a JS warning instead of letting MindAR fail with a cryptic 404.
$mind_disk_path  = FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $mind_src);
$mind_file_ready = is_file($mind_disk_path);

// Runtime always loads assets/marker/targets.mind. target_index from the DB
// MUST match the marker's position inside that compiled file. One row per slot.
// Skip rows whose .glb file isn't on disk so a-frame doesn't 404 + spam errors.
$ar_for_view = [];
foreach ($ar_objects as $obj) {
    if (empty($obj->model_3d)) continue;
    $glb_path = FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $model_base) . $obj->model_3d;
    if (!is_file($glb_path)) continue;
    $ar_for_view[(int) $obj->target_index] = $obj;
}
ksort($ar_for_view);
?>
<!DOCTYPE html>
<html lang="<?= get_current_lang() === 'english' ? 'en' : 'id' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <title><?= get_text('AR Pemandu', 'AR Guide') ?> — GKPB Pniel Blimbingsari</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <script src="https://aframe.io/releases/1.5.0/aframe.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/mind-ar@1.2.5/dist/mindar-image-aframe.prod.js"></script>

    <style>
        /* IMPORTANT: keep html/body transparent so MindAR's camera video
           (appended to <body> at z-index: -2) remains visible. */
        html, body {
            margin: 0; padding: 0; width: 100%; height: 100%;
            overflow: hidden;
            background: transparent !important;
        }

        /* a-scene fills the viewport. alpha:true keeps its canvas transparent
           so the underlying video (z-index -2) shows through. */
        a-scene {
            position: fixed !important;
            inset: 0;
            width: 100vw !important; height: 100vh !important;
            z-index: 1;
        }
        a-scene .a-canvas,
        a-scene canvas {
            background: transparent !important;
            width: 100vw !important;
            height: 100vh !important;
            top: 0 !important;
            left: 0 !important;
            position: fixed !important;
        }

        /* MindAR appends a <video> tag directly to <body> for the camera feed.
           Force it fullscreen + centered with object-fit: cover so it fills the
           viewport instead of sitting top-left at native aspect ratio. */
        body > video,
        video[autoplay] {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            width: 100vw !important;
            height: 100vh !important;
            object-fit: cover !important;
            object-position: center center !important;
            z-index: 0 !important;
            transform: none !important;
        }

        /* UI overlay layers above the scene */
        .ui-layer { position: fixed; left: 0; right: 0; z-index: 40; pointer-events: none; }
        .ui-layer > * { pointer-events: auto; }

        /* Slide-up animation for info card */
        #posterContent {
            transform: translateY(120%);
            transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.3s;
            opacity: 0;
        }
        #posterContent.is-open { transform: translateY(0); opacity: 1; }

        /* Soft pulsing reticle for the AR viewport hint */
        @keyframes pulseRing {
            0%, 100% { box-shadow: 0 0 0 0 rgba(255,255,255,0.45); }
            50%      { box-shadow: 0 0 0 14px rgba(255,255,255,0); }
        }
        .viewport-hint { animation: pulseRing 2.4s ease-in-out infinite; }

        /* Scrollbar for description */
        .poster-desc::-webkit-scrollbar { width: 4px; }
        .poster-desc::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.2); border-radius: 4px; }

        /* Hide MindAR's built-in scanning overlay if any sneaks through */
        .mindar-ui-overlay { background: transparent !important; }
    </style>
</head>
<body class="font-sans antialiased">

    <!-- ============== TOP BAR ============== -->
    <div class="ui-layer top-0 px-4 pt-4">
        <div class="max-w-2xl mx-auto flex justify-between items-center">
            <a href="<?= base_url('navigasi') ?>"
               class="bg-black/40 backdrop-blur-md text-white p-3 rounded-full hover:bg-white hover:text-orange-900 transition duration-300 shadow-lg">
                <i class="fa-solid fa-arrow-left"></i>
            </a>

            <div class="flex gap-2">
                <a href="<?= base_url('language/switch/indonesian') ?>"
                   class="text-[11px] px-3 py-2 rounded-full font-black tracking-wider shadow-lg transition duration-300
                          <?= get_current_lang() === 'indonesian' ? 'bg-white text-orange-900' : 'bg-black/40 backdrop-blur-md text-white hover:bg-black/60' ?>">
                    🇮🇩 ID
                </a>
                <a href="<?= base_url('language/switch/english') ?>"
                   class="text-[11px] px-3 py-2 rounded-full font-black tracking-wider shadow-lg transition duration-300
                          <?= get_current_lang() === 'english' ? 'bg-white text-orange-900' : 'bg-black/40 backdrop-blur-md text-white hover:bg-black/60' ?>">
                    🇬🇧 EN
                </a>
            </div>
        </div>
    </div>

    <!-- ============== STATUS BADGE (top center) ============== -->
    <div id="guide" class="ui-layer top-20 text-center px-4">
        <div class="inline-flex items-center gap-2 bg-black/55 backdrop-blur-md text-white px-4 py-2 rounded-full text-xs font-bold shadow-lg">
            <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
            <span id="guideText"><?= get_text('Membuka Kamera...', 'Opening Camera...') ?></span>
        </div>
    </div>

    <!-- ============== AR SCENE ============== -->
    <a-scene
        mindar-image="imageTargetSrc: <?= base_url(!empty($mind_src) ? $mind_src : 'assets/marker/targets.mind') ?>; autoStart: true; uiLoading: no; uiError: no; uiScanning: no; maxTrack: 1;"
        color-space="sRGB"
        renderer="colorManagement: true, physicallyCorrectLights, alpha: true"
        vr-mode-ui="enabled: false"
        device-orientation-permission-ui="enabled: false">

        <a-assets>
            <?php foreach ($ar_for_view as $idx => $obj): ?>
                <a-asset-item
                    id="modelAsset<?= $idx ?>"
                    src="<?= base_url('assets/pemandu/' . $obj->model_3d) ?>">
                </a-asset-item>
            <?php endforeach; ?>
        </a-assets>

        <a-camera position="0 0 0" look-controls="enabled: false"></a-camera>

        <!-- Marker-attached models. We emit one tracker per DB row only.
             Emitting targetIndex values higher than what's in targets.mind
             can make MindAR refuse to start, so we stay strict here. -->
        <?php foreach ($ar_for_view as $idx => $obj): ?>
            <a-entity mindar-image-target="targetIndex: <?= $idx ?>">
                <a-entity
                    class="ar-model"
                    data-idx="<?= $idx ?>"
                    gltf-model="#modelAsset<?= $idx ?>"
                    scale="0.4 0.4 0.4"
                    position="0 0 0"
                    rotation="0 0 0">
                </a-entity>
            </a-entity>
        <?php endforeach; ?>

        <a-light type="ambient"     intensity="1.2"></a-light>
        <a-light type="directional" position="0 5 3" intensity="0.8"></a-light>
    </a-scene>

    <!-- ============== VIEWPORT HINT (pulsing reticle while scanning) ============== -->
    <div id="viewportHint" class="ui-layer top-1/2 -translate-y-1/2 flex justify-center px-4 pointer-events-none">
        <div class="viewport-hint w-56 h-56 md:w-72 md:h-72 rounded-3xl border-2 border-white/40"></div>
    </div>

    <!-- ============== BOTTOM INFO CARD ============== -->
    <div id="posterContent" class="ui-layer bottom-0 px-3 pb-4">
        <div class="max-w-2xl mx-auto bg-white/95 backdrop-blur-2xl rounded-[2rem] shadow-2xl border border-white/40 overflow-hidden">
            <div class="flex justify-center pt-3 pb-2">
                <div class="w-12 h-1.5 rounded-full bg-gray-300"></div>
            </div>

            <div class="px-6 pb-6">
                <div class="flex items-center gap-2 mb-1 flex-wrap">
                    <span id="posterCategory"
                          class="bg-orange-100 text-orange-900 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-[0.18em]">
                        Sejarah
                    </span>
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">
                        <i class="fa-solid fa-camera-retro mr-1"></i> AR
                    </span>
                    <?php if ($show_marker_debug): ?>
                        <span id="posterMarkerIdx"
                              class="hidden bg-gray-900 text-amber-300 px-2 py-0.5 rounded-full text-[10px] font-mono tracking-widest"
                              title="Detected targetIndex from the .mind file">
                            Marker #—
                        </span>
                    <?php endif; ?>
                </div>

                <h2 id="posterTitle"
                    class="text-2xl md:text-3xl font-black text-gray-800 uppercase tracking-tighter leading-tight">
                    —
                </h2>

                <p id="posterDesc"
                   class="poster-desc text-gray-600 text-sm leading-relaxed mt-3 max-h-32 overflow-y-auto pr-1">
                    —
                </p>

                <p class="mt-4 text-[10px] text-gray-400 italic flex items-center gap-2">
                    <i class="fa-solid fa-hand-pointer"></i>
                    <?= get_text(
                        'Geser jari untuk memutar • Cubit 2 jari untuk perbesar/perkecil',
                        'Swipe to rotate • Pinch 2 fingers to scale'
                    ) ?>
                </p>
            </div>
        </div>
    </div>

<script>
(function () {
    // -------- LANG --------
    var LANG = {
        aimCamera:    "<?= get_text('Arahkan kamera ke marker', 'Aim camera at the marker') ?>",
        targetFound:  "<?= get_text('Target Ditemukan', 'Target Detected') ?>",
        scanning:     "<?= get_text('Mendeteksi marker...', 'Scanning for marker...') ?>"
    };

    // -------- DATA (from DB) --------
    <?php
    $ar_map = [];
    foreach ($ar_for_view as $idx => $obj) {
        $ar_map[$idx] = [
            'nama_id'       => $obj->nama_id,
            'nama_eng'      => $obj->nama_eng,
            'deskripsi_id'  => $obj->deskripsi_id,
            'deskripsi_eng' => $obj->deskripsi_eng,
            'kategori'      => $obj->kategori,
        ];
    }
    ?>
    var arObjectsData = <?= json_encode($ar_map, JSON_UNESCAPED_UNICODE) ?>;
    var currentLang   = "<?= get_current_lang() ?>";

    function categoryText(kat) {
        var map = {
            'sejarah':    { id: 'Sejarah',    eng: 'History' },
            'budaya':     { id: 'Budaya',     eng: 'Culture' },
            'religi':     { id: 'Religi',     eng: 'Religion' },
            'arsitektur': { id: 'Arsitektur', eng: 'Architecture' },
            'alam':       { id: 'Alam',       eng: 'Nature' },
            'kuliner':    { id: 'Kuliner',    eng: 'Culinary' }
        };
        var key = (kat || '').toLowerCase().trim();
        if (map[key]) return currentLang === 'english' ? map[key].eng : map[key].id;
        return kat || '';
    }

    var dataTarget = {};
    Object.keys(arObjectsData).forEach(function (idx) {
        var o = arObjectsData[idx];
        dataTarget[idx] = {
            title:    currentLang === 'english' ? o.nama_eng      : o.nama_id,
            desc:     currentLang === 'english' ? o.deskripsi_eng : o.deskripsi_id,
            category: categoryText(o.kategori)
        };
    });

    // -------- DOM refs --------
    var sceneEl     = document.querySelector('a-scene');
    var guideText   = document.getElementById('guideText');
    var poster      = document.getElementById('posterContent');
    var posterTitle = document.getElementById('posterTitle');
    var posterDesc  = document.getElementById('posterDesc');
    var posterCat   = document.getElementById('posterCategory');
    var posterMark  = document.getElementById('posterMarkerIdx');
    var viewportHint= document.getElementById('viewportHint');
    var markerEls   = document.querySelectorAll('[mindar-image-target]');

    var activeIndex = -1;

    // -------- Pre-flight: warn if the compiled .mind file is missing --------
    <?php if (!$mind_file_ready): ?>
    console.warn('[AR] Missing marker file on disk: <?= htmlspecialchars($mind_src, ENT_QUOTES) ?>. ' +
                 'Rebuild assets/marker/targets.mind from the admin (Mindar Objects -> Rebuild).');
    if (guideText) guideText.textContent = '<?= get_text('File marker belum dibangun', 'Marker file not built yet') ?>';
    <?php endif; ?>

    // -------- Camera-ready hint --------
    sceneEl.addEventListener('renderstart', function () {
        guideText.textContent = LANG.aimCamera;
        console.log('[AR] MindAR renderstart — camera up, ready to scan.');
        console.log('[AR] Markers registered in DOM:', Array.from(markerEls).map(function (e) {
            return e.getAttribute('mindar-image-target');
        }));
        console.log('[AR] DB->view mapping (target_index → title):', dataTarget);
    });

    sceneEl.addEventListener('arReady',  function () { console.log('[AR] arReady fired — tracker initialised.'); });
    sceneEl.addEventListener('arError',  function (e) { console.error('[AR] arError', e); guideText.textContent = 'AR Error — see console'; });

    // -------- Marker events --------
    markerEls.forEach(function (target) {
        var attr  = target.getAttribute('mindar-image-target');
        var idxStr= (typeof attr === 'string')
            ? (/(targetIndex)\s*:\s*(\d+)/.exec(attr) || [])[2]
            : (attr && attr.targetIndex != null ? attr.targetIndex : null);
        var idx = parseInt(idxStr, 10);
        if (isNaN(idx)) return;

        target.addEventListener('targetFound', function () {
            console.log('[AR] targetFound — index', idx);
            activeIndex = idx;
            var data = dataTarget[idx];
            if (data) {
                posterTitle.textContent = data.title || '—';
                posterDesc.textContent  = data.desc  || '';
                posterCat.textContent   = data.category || '';
            } else {
                // No DB row matches this detected targetIndex — surface it clearly.
                posterTitle.textContent = '(Unmapped marker #' + idx + ')';
                posterDesc.textContent  = currentLang === 'english'
                    ? 'No database row has target_index = ' + idx + '. Update the DB to match the compiled .mind order.'
                    : 'Tidak ada baris database dengan target_index = ' + idx + '. Perbarui DB agar sesuai urutan .mind.';
                posterCat.textContent = '—';
            }
            if (posterMark) {
                posterMark.textContent = 'Marker #' + idx;
                posterMark.classList.remove('hidden');
            }
            poster.classList.add('is-open');
            if (viewportHint) viewportHint.style.display = 'none';
            guideText.textContent = LANG.targetFound;
        });

        target.addEventListener('targetLost', function () {
            console.log('[AR] targetLost — index', idx);
            if (activeIndex === idx) {
                activeIndex = -1;
                poster.classList.remove('is-open');
                if (viewportHint) viewportHint.style.display = '';
                guideText.textContent = LANG.scanning;
            }
        });
    });

    // -------- Swipe-to-rotate + Pinch-to-scale the currently visible model --------
    var dragging = false, pX = 0, pY = 0;
    var modelScales = {};  // Store scale per model index
    var pinching = false, lastPinchDist = 0;
    var MIN_SCALE = 0.3, MAX_SCALE = 3.0;

    function getDistance(x1, y1, x2, y2) {
        var dx = x2 - x1, dy = y2 - y1;
        return Math.sqrt(dx * dx + dy * dy);
    }

    function getModelScale(idx) {
        return modelScales[idx] !== undefined ? modelScales[idx] : 1.0;
    }

    function setModelScale(idx, scale) {
        scale = Math.max(MIN_SCALE, Math.min(scale, MAX_SCALE));
        modelScales[idx] = scale;
        var el = document.querySelector('.ar-model[data-idx="' + idx + '"]');
        if (el && el.object3D) {
            var baseScale = 0.4;  // Original scale from view
            el.object3D.scale.set(baseScale * scale, baseScale * scale, baseScale * scale);
        }
    }

    function resetModelScale(idx) {
        modelScales[idx] = 1.0;
        setModelScale(idx, 1.0);
    }

    function start(x, y) { dragging = true;  pX = x; pY = y; pinching = false; }
    function end()       { dragging = false; pinching = false; lastPinchDist = 0; }
    function move(x, y) {
        if (!dragging || activeIndex < 0 || pinching) return;
        var el = document.querySelector('.ar-model[data-idx="' + activeIndex + '"]');
        if (!el || !el.object3D) return;
        el.object3D.rotation.y += (x - pX) * 0.01;
        el.object3D.rotation.x += (y - pY) * 0.01;
        pX = x; pY = y;
    }

    function startPinch(x1, y1, x2, y2) {
        pinching = true;
        dragging = false;
        lastPinchDist = getDistance(x1, y1, x2, y2);
    }

    function movePinch(x1, y1, x2, y2) {
        if (!pinching || activeIndex < 0) return;
        var currentDist = getDistance(x1, y1, x2, y2);
        if (lastPinchDist > 0) {
            var scaleFactor = currentDist / lastPinchDist;
            var newScale = getModelScale(activeIndex) * scaleFactor;
            setModelScale(activeIndex, newScale);
        }
        lastPinchDist = currentDist;
    }

    function endPinch() {
        pinching = false;
        lastPinchDist = 0;
    }

    window.addEventListener('touchstart', function (e) {
        if (e.touches.length === 2) {
            e.preventDefault();
            var t1 = e.touches[0], t2 = e.touches[1];
            startPinch(t1.clientX, t1.clientY, t2.clientX, t2.clientY);
        } else if (e.touches.length === 1) {
            var t = e.touches[0];
            start(t.clientX, t.clientY);
        }
    }, { passive: false });

    window.addEventListener('touchmove', function (e) {
        if (e.touches.length === 2) {
            e.preventDefault();
            var t1 = e.touches[0], t2 = e.touches[1];
            movePinch(t1.clientX, t1.clientY, t2.clientX, t2.clientY);
        } else if (e.touches.length === 1 && !pinching) {
            var t = e.touches[0];
            move(t.clientX, t.clientY);
        }
    }, { passive: false });

    window.addEventListener('touchend', function (e) {
        if (pinching) {
            endPinch();
        } else {
            end();
        }
    });

    window.addEventListener('mousedown',  function (e) { start(e.clientX, e.clientY); });
    window.addEventListener('mousemove',  function (e) { move(e.clientX, e.clientY);  });
    window.addEventListener('mouseup',    end);

    // Reset scale when marker found (go to default scale)
    markerEls.forEach(function (target) {
        var attr  = target.getAttribute('mindar-image-target');
        var idxStr= (typeof attr === 'string')
            ? (/(targetIndex)\s*:\s*(\d+)/.exec(attr) || [])[2]
            : (attr && attr.targetIndex != null ? attr.targetIndex : null);
        var idx = parseInt(idxStr, 10);
        if (isNaN(idx)) return;

        target.addEventListener('targetFound', function () {
            resetModelScale(idx);
        });

        target.addEventListener('targetLost', function () {
            resetModelScale(idx);
        });
    });
})();
</script>

</body>
</html>
