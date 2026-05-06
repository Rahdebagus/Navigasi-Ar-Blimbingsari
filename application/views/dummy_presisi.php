<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <title>AR Pemandu - Camera Fix</title>
    
    <script src="https://aframe.io/releases/1.2.0/aframe.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/mind-ar@1.2.2/dist/mindar-image-aframe.prod.js"></script>

    <style>
        /* Pastikan body transparan agar video kamera tidak terblokir */
        html, body {
            margin: 0; padding: 0; width: 100%; height: 100%;
            overflow: hidden; background: none !important;
        }

        /* 1. POSTER BACKGROUND: Muncul di belakang 3D saat scan berhasil */
        #posterContent {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            display: none; 
            z-index: 1; /* Di lapisan paling bawah */
            background: #f3e6c8;
        }

        .poster-wrapper {
            height: 100%; width: 100%;
            display: flex; flex-direction: column;
            justify-content: space-between; 
            padding: 30px 20px;
            box-sizing: border-box;
            border: 15px solid #caa74f;
            background: radial-gradient(circle, #fdf5e6 0%, #f3e6c8 100%);
            position: relative;
        }

        .poster-wrapper::after {
            content: ""; position: absolute;
            top: 8px; left: 8px; right: 8px; bottom: 8px;
            border: 2px solid #caa74f; pointer-events: none;
        }

        .header-section { text-align: center; }
        .poster-series { font-family: serif; font-size: 14px; letter-spacing: 2px; color: #8b7355; margin-bottom: 5px; }
        .poster-title { font-family: serif; font-size: 24px; font-weight: bold; color: #2c2c2c; border-bottom: 3px double #caa74f; padding-bottom: 10px; margin: 0; }

        .footer-section {
            padding: 15px; border-top: 3px double #caa74f;
            background: rgba(255, 255, 255, 0.2);
        }
        .poster-desc { font-family: serif; text-align: justify; font-size: 15px; line-height: 1.5; color: #333; margin: 0; }

        /* 2. A-SCENE: Lapisan atas tapi transparan (alpha: true) */
        a-scene {
            position: fixed !important; top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: 10; /* Di atas poster */
        }

        /* Video kamera MindAR biasanya punya z-index rendah secara otomatis */

        #guide {
            position: fixed; top: 20px; width: 100%; text-align: center; z-index: 1000;
        }
        .guide-text {
            background: rgba(0,0,0,0.6); color: white; padding: 10px 20px; border-radius: 30px; font-family: sans-serif;
        }
    </style>
</head>
<body>

    <div id="guide">
        <div class="guide-text">Membuka Kamera...</div>
    </div>

    <div id="posterContent">
        <div class="poster-wrapper">
            <div class="header-section">
                <div class="poster-series">ROMAN ANTIQUITY SERIES #01</div>
                <h1 class="poster-title">AUGUSTUS DARI PRIMA PORTA</h1>
            </div>
            <div style="flex-grow: 1;"></div>
            <div class="footer-section">
                <p class="poster-desc">
                    <b>Deskripsi:</b> Patung marmer setinggi 2,08 meter ini melambangkan kekuasaan Kaisar Augustus. Ditemukan pada tahun 1863 di Villa Livia.
                </p>
            </div>
        </div>
    </div>

    <a-scene 
        mindar-image="imageTargetSrc: <?php echo base_url('assets/targetterbaru.mind'); ?>; autoStart: true; uiLoading: no; uiError: no; uiScanning: no;" 
        color-space="sRGB" 
        renderer="colorManagement: true, physicallyCorrectLights, alpha: true" 
        vr-mode-ui="enabled: false"
        device-orientation-permission-ui="enabled: false">
        
        <a-assets>

            <a-asset-item 
                id="modelPatungMalaikat"
                src="<?php echo base_url('assets/pemandu/patungmalaikat.glb'); ?>">
            </a-asset-item>

            <a-asset-item 
                id="modelKulkul"
                src="<?php echo base_url('assets/pemandu/kulkul.glb'); ?>">
            </a-asset-item>

            <a-asset-item 
                id="modelUkiran"
                src="<?php echo base_url('assets/pemandu/ukiranperjanjian.glb'); ?>">
            </a-asset-item>

            <a-asset-item 
                id="modelKerawitan"
                src="<?php echo base_url('assets/pemandu/kerawitan.glb'); ?>">
            </a-asset-item>

            <a-asset-item 
                id="modelAtap"
                src="<?php echo base_url('assets/pemandu/atapbertumpak.glb'); ?>">
            </a-asset-item>

        </a-assets>

        <a-camera position="0 0 0" look-controls="enabled: false"></a-camera>

        <a-entity mindar-image-target="targetIndex: 0">
            <a-entity 
                gltf-model="#modelPatungMalaikat"
                scale="0.4 0.4 0.4"
                position="0 0 0">
            </a-entity>
        </a-entity>

        <a-entity mindar-image-target="targetIndex: 1">
            <a-entity 
                gltf-model="#modelKulkul"
                scale="0.4 0.4 0.4"
                position="0 0 0">
            </a-entity>
        </a-entity>

        <a-entity mindar-image-target="targetIndex: 2">
            <a-entity 
                gltf-model="#modelUkiran"
                scale="0.4 0.4 0.4"
                position="0 0 0">
            </a-entity>
        </a-entity>

        <a-entity mindar-image-target="targetIndex: 3">
            <a-entity 
                gltf-model="#modelKerawitan"
                scale="0.4 0.4 0.4"
                position="0 0 0">
            </a-entity>
        </a-entity>

        <a-entity mindar-image-target="targetIndex: 4">
            <a-entity 
                gltf-model="#modelAtap"
                scale="0.4 0.4 0.4"
                position="0 0 0">
            </a-entity>
        </a-entity>

        <a-light type="ambient" intensity="1.2"></a-light>
        <a-light type="directional" position="0 5 3" intensity="0.8"></a-light>
    </a-scene>

<script>
    const targets = document.querySelectorAll('[mindar-image-target]');
    const content = document.getElementById("posterContent");
    const guide = document.getElementById("guide");
    const sceneEl = document.querySelector('a-scene');

    // DATA TIAP TARGET
    const dataTarget = {

    0: {
        title: "Patung Malaikat",
        desc: "Patung malaikat merupakan simbol penjaga yang melambangkan perlindungan dan kedamaian di lingkungan gereja."
    },

    1: {
        title: "Kulkul",
        desc: "Kulkul merupakan alat komunikasi tradisional Bali yang digunakan untuk memberikan tanda atau panggilan kepada masyarakat."
    },

    2: {
        title: "Ukiran Perjanjian",
        desc: "Ukiran Perjanjian menggambarkan nilai sejarah, budaya, dan pesan spiritual yang diwariskan kepada jemaat."
    },

    3: {
        title: "Bale Kerawitan",
        desc: "Bale Kerawitan merupakan tempat aktivitas seni dan budaya yang menjadi simbol harmoni dan kebersamaan."
    },

    4: {
        title: "Atap Betumpak",
        desc: "Atap Betumpak adalah arsitektur khas Bali yang mencerminkan nilai tradisional dan filosofi budaya lokal."
    }

};


    // UI kamera ready
    sceneEl.addEventListener('renderstart', () => {
        guide.innerHTML = '<div class="guide-text">Arahkan kamera ke target</div>';
    });

    // 🔥 LOOP SEMUA TARGET
    targets.forEach((target, index) => {

        target.addEventListener("targetFound", () => {

            const data = dataTarget[index];

            document.querySelector(".poster-title").innerText = data.title;
            document.querySelector(".poster-desc").innerText = data.desc;

            content.style.display = "block";
            guide.style.display = "none";

            const overlay = document.querySelector('.mindar-ui-overlay');
            if (overlay) overlay.style.display = 'none';
        });

        target.addEventListener("targetLost", () => {
            content.style.display = "none";
            guide.style.display = "block";
        });

    });

    // =========================
    // ROTASI MODEL (OPTIONAL)
    // =========================
    let isDragging = false;
    let pX = 0, pY = 0;

    const start = (x, y) => { isDragging = true; pX = x; pY = y; };
    const move = (x, y) => {
        if (!isDragging) return;

        // 🔥 putar SEMUA model
        document.querySelectorAll('[gltf-model]').forEach(model => {
            model.object3D.rotation.y += (x - pX) * 0.01;
            model.object3D.rotation.x += (y - pY) * 0.01;
        });

        pX = x; pY = y;
    };

    window.addEventListener('touchstart', e => start(e.touches[0].clientX, e.touches[0].clientY));
    window.addEventListener('touchmove', e => move(e.touches[0].clientX, e.touches[0].clientY));
    window.addEventListener('touchend', () => isDragging = false);
    window.addEventListener('mousedown', e => start(e.clientX, e.clientY));
    window.addEventListener('mousemove', e => move(e.clientX, e.clientY));
    window.addEventListener('mouseup', () => isDragging = false);
</script>

</body>
</html>