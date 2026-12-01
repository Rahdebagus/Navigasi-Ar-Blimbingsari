<!DOCTYPE html>
<html lang="<?= get_current_lang() === 'english' ? 'en' : 'id' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= get_text('Navigasi Wisata', 'Tourism Navigation') ?> - Pniel Blimbingsari</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
    <style>
        /* Titik biru "posisi saya" dengan denyut */
        .gps-dot {
            width: 18px; height: 18px; border-radius: 9999px;
            background: #2563eb; border: 3px solid #fff;
            box-shadow: 0 0 0 0 rgba(37, 99, 235, .6);
            animation: gps-pulse 1.8s infinite;
        }
        @keyframes gps-pulse {
            0%   { box-shadow: 0 0 0 0 rgba(37, 99, 235, .55); }
            70%  { box-shadow: 0 0 0 16px rgba(37, 99, 235, 0); }
            100% { box-shadow: 0 0 0 0 rgba(37, 99, 235, 0); }
        }
    </style>
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-900">

    <header class="bg-orange-900 text-white pt-12 pb-24 px-6 rounded-b-[3rem] shadow-xl text-center">
        <div class="max-w-4xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <a href="<?= base_url() ?>" class="inline-flex items-center text-orange-200 hover:text-white transition text-sm font-bold uppercase tracking-widest">
                    <i class="fa-solid fa-arrow-left mr-2"></i> <?= get_text('Kembali', 'Back') ?>
                </a>
                <div class="flex gap-2">
                    <a href="<?= base_url('language/switch/indonesian') ?>" data-url="<?= base_url('language/switch/indonesian') ?>" class="language-switch text-xs px-3 py-1 rounded-full font-bold <?= get_current_lang() === 'indonesian' ? 'bg-white text-orange-900' : 'border border-white/50 text-white hover:bg-white/20' ?>">🇮🇩 ID</a>
                    <a href="<?= base_url('language/switch/english') ?>" data-url="<?= base_url('language/switch/english') ?>" class="language-switch text-xs px-3 py-1 rounded-full font-bold <?= get_current_lang() === 'english' ? 'bg-white text-orange-900' : 'border border-white/50 text-white hover:bg-white/20' ?>">🇬🇧 EN</a>
                </div>
            </div>
            <h1 class="text-3xl md:text-5xl font-black uppercase tracking-tighter"><?= get_text('Navigasi Wisata', 'Tourism Navigation') ?></h1>
            <p class="mt-4 text-orange-100 opacity-80 text-sm md:text-base max-w-xl mx-auto uppercase tracking-widest">
                GKPB Jemaat "Pniel" Blimbingsari
            </p>
        </div>
    </header>

    <main class="container mx-auto px-6 -mt-12 pb-20">
        <div class="max-w-md mx-auto">

            <?php if ($this->session->flashdata('error')): ?>
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 text-sm font-bold rounded-2xl px-5 py-4 flex items-start gap-3 shadow">
                    <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
                    <span><?= htmlspecialchars($this->session->flashdata('error')) ?></span>
                </div>
            <?php endif; ?>

            <!-- ============ LOKASI SAAT INI (GPS) ============ -->
            <div class="bg-white rounded-[2.5rem] shadow-2xl overflow-hidden mb-8">
                <div class="px-6 pt-6 pb-4 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2 text-xs font-black text-gray-400 uppercase tracking-[0.2em]">
                        <i class="fa-solid fa-location-crosshairs text-blue-600"></i>
                        <?= get_text('Lokasi Saat Ini', 'Current Location') ?>
                    </div>
                    <button type="button" id="btnPusatkan"
                            class="text-[10px] font-black uppercase tracking-widest text-blue-700 bg-blue-50 hover:bg-blue-100 px-3 py-2 rounded-full transition disabled:opacity-40"
                            disabled>
                        <i class="fa-solid fa-crosshairs mr-1"></i><?= get_text('Pusatkan', 'Center') ?>
                    </button>
                </div>

                <!-- relative z-0: menahan z-index Leaflet agar tidak menutupi modal -->
                <div id="petaLokasi" class="relative z-0 h-64 w-full bg-gray-100"></div>

                <div class="px-6 py-4 space-y-2 text-sm">
                    <div class="flex items-center gap-2">
                        <span id="gpsDot" class="inline-block w-2.5 h-2.5 rounded-full bg-gray-300"></span>
                        <span id="gpsStatus" class="font-bold text-gray-600"><?= get_text('Mencari sinyal GPS...', 'Searching for GPS signal...') ?></span>
                    </div>
                    <p id="gpsTerdekat" class="text-gray-500 text-xs hidden"></p>
                    <p id="gpsKoordinat" class="text-gray-400 text-[10px] font-mono hidden"></p>
                </div>
            </div>

            <div class="bg-white p-8 md:p-10 rounded-[2.5rem] shadow-2xl border-t-8 border-orange-900">
                <form id="formNavigasi" action="<?= base_url('navigasi/mulai') ?>" method="post" class="space-y-8">
                    <input type="hidden" name="lat" id="inputLat">
                    <input type="hidden" name="lng" id="inputLng">

                    <div class="space-y-3">
                        <label class="flex items-center text-xs font-black text-gray-400 uppercase tracking-[0.2em] ml-1">
                            <i class="fa-solid fa-circle-dot mr-2 text-orange-700"></i>
                            <?= get_text('Titik Keberangkatan', 'Departure Point') ?>
                        </label>
                        <div class="relative group">
                            <select id="titik_awal" name="asal" class="w-full appearance-none bg-gray-50 border-2 border-gray-100 text-gray-700 py-4 px-5 rounded-2xl focus:outline-none focus:border-orange-900 focus:bg-white transition-all font-bold">
                                <option value="gps" id="opsiGps">📍 <?= get_text('Lokasi Saat Ini (GPS)', 'Current Location (GPS)') ?></option>
                                <?php foreach($lokasi_asal as $a): ?>
                                    <option value="<?= $a->titik_awal ?>"><?= get_lang_field($a, 'nama') ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-5 text-gray-400">
                                <i class="fa-solid fa-chevron-down"></i>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-center -my-4 relative z-10">
                        <div class="bg-orange-50 w-10 h-10 rounded-full flex items-center justify-center border-4 border-white shadow-sm">
                            <i class="fa-solid fa-ellipsis-vertical text-orange-900"></i>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <label class="flex items-center text-xs font-black text-gray-400 uppercase tracking-[0.2em] ml-1">
                            <i class="fa-solid fa-location-dot mr-2 text-green-700"></i>
                            <?= get_text('Tujuan Destinasi', 'Destination') ?>
                        </label>
                        <div class="relative group">
                            <select id="tujuan" name="tujuan" class="w-full appearance-none bg-gray-50 border-2 border-gray-100 text-gray-700 py-4 px-5 rounded-2xl focus:outline-none focus:border-orange-900 focus:bg-white transition-all font-bold">
                                <?php foreach($lokasi_tujuan as $t): ?>
                                    <option value="<?= $t->tujuan ?>"><?= get_lang_field($t, 'nama') ?></option>
                                 <?php endforeach; ?>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-5 text-gray-400">
                                <i class="fa-solid fa-chevron-down"></i>
                            </div>
                        </div>
                    </div>

                    <div class="pt-6">
                        <button type="submit" id="btnMulaiNavigasi" class="w-full bg-orange-900 hover:bg-orange-800 text-white font-black py-5 rounded-2xl shadow-xl shadow-orange-900/20 transition-all active:scale-95 flex items-center justify-center space-x-3 uppercase tracking-widest text-sm">
                            <span><?= get_text('Mulai Navigasi AR', 'Start AR Navigation') ?></span>
                            <i class="fa-solid fa-camera-rotate text-lg"></i>
                        </button>
                    </div>
                </form>
            </div>

            <p class="mt-8 text-center text-gray-400 text-[10px] uppercase tracking-widest leading-relaxed px-10">
                <?= get_text('Gunakan kamera smartphone Anda untuk melihat panduan arah secara langsung (Augmented Reality).', 'Use your smartphone camera to see directions in real time (Augmented Reality).') ?>
            </p>

        </div>
    </main>

    <footer class="text-center py-10 text-gray-400 text-[10px] uppercase tracking-widest font-bold">
        &copy; 2026 GKPB Jemaat "Pniel" Blimbingsari
    </footer>

    <?php $this->load->view('partials/lang_loading'); ?>

    <!-- Same-object warning modal -->
    <div id="sameObjectModal"
         class="fixed inset-0 z-50 hidden items-center justify-center px-4"
         aria-hidden="true" role="dialog" aria-modal="true">
        <div id="sameObjectOverlay" class="absolute inset-0 bg-black/60 backdrop-blur-sm opacity-0 transition-opacity duration-300"></div>

        <div id="sameObjectBox"
             class="relative bg-white w-full max-w-sm rounded-[2rem] shadow-2xl p-8 text-center transform scale-95 opacity-0 transition-all duration-300">
            <div class="mx-auto w-16 h-16 rounded-full bg-red-100 flex items-center justify-center mb-5">
                <i class="fa-solid fa-triangle-exclamation text-red-600 text-2xl"></i>
            </div>
            <h2 class="text-lg font-black text-gray-800 uppercase tracking-wide">
                <?= get_text('Peringatan', 'Warning') ?>
            </h2>
            <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                <?= get_text('Tidak dapat memilih objek yang sama', 'You cannot select the same object') ?>
            </p>
            <button type="button" id="sameObjectClose"
                    class="mt-6 w-full bg-orange-900 hover:bg-orange-800 text-white font-black py-3 rounded-2xl uppercase tracking-widest text-xs transition duration-300 active:scale-95">
                <?= get_text('Mengerti', 'OK') ?>
            </button>
        </div>
    </div>

    <?php
        // Koordinat objek untuk peta (nama sesuai bahasa aktif)
        $objek_peta = [];
        foreach (($lokasi_objek ?? []) as $o) {
            $objek_peta[] = [
                'id'   => $o->id,
                'nama' => get_lang_field($o, 'nama'),
                'lat'  => $o->lat,
                'lng'  => $o->lng,
            ];
        }
    ?>
    <script>
    var GPS_TEXT = <?= json_encode([
        'mencari'      => get_text('Mencari sinyal GPS...', 'Searching for GPS signal...'),
        'akurat'       => get_text('Posisi akurat', 'Accurate position'),
        'cukup'        => get_text('Posisi cukup akurat', 'Fairly accurate position'),
        'lemah'        => get_text('Sinyal GPS lemah, pindah ke area terbuka', 'Weak GPS signal, move to an open area'),
        'terdekat'     => get_text('Objek terdekat', 'Nearest object'),
        'jauh'         => get_text('Anda berada %s dari area wisata', 'You are %s away from the tourist area'),
        'anda'         => get_text('Posisi Anda', 'Your position'),
        'ditolak'      => get_text('Izin lokasi ditolak. Aktifkan izin lokasi untuk situs ini di pengaturan browser, lalu muat ulang halaman.', 'Location permission denied. Allow location for this site in your browser settings, then reload the page.'),
        'tidak_ada'    => get_text('Lokasi tidak tersedia. Pastikan GPS/Lokasi di HP menyala.', 'Location unavailable. Make sure GPS/Location is turned on.'),
        'tidak_aman'   => get_text('Lokasi GPS hanya bisa dipakai lewat koneksi HTTPS.', 'GPS location only works over an HTTPS connection.'),
        'tidak_didukung' => get_text('Browser ini tidak mendukung GPS.', 'This browser does not support GPS.'),
        'tunggu_gps'   => get_text('Lokasi GPS Anda belum terdeteksi. Tunggu sebentar atau pilih titik keberangkatan secara manual.', 'Your GPS location has not been detected yet. Wait a moment or choose a start point manually.'),
    ], JSON_UNESCAPED_UNICODE) ?>;
    var OBJEK_PETA = <?= json_encode($objek_peta, JSON_UNESCAPED_UNICODE) ?>;

    /* =====================================================
     *  LOKASI SAAT INI: titik biru = posisi GPS sebenarnya,
     *  lingkaran biru = radius akurasi GPS (± meter).
     * ===================================================== */
    var gpsFix = null; // { lat, lng, acc }
    (function () {
        var elPeta   = document.getElementById('petaLokasi');
        var elStatus = document.getElementById('gpsStatus');
        var elDot    = document.getElementById('gpsDot');
        var elNear   = document.getElementById('gpsTerdekat');
        var elKoord  = document.getElementById('gpsKoordinat');
        var btnPusat = document.getElementById('btnPusatkan');
        var asal     = document.getElementById('titik_awal');
        var opsiGps  = document.getElementById('opsiGps');
        var inLat    = document.getElementById('inputLat');
        var inLng    = document.getElementById('inputLng');

        function jarak(lat1, lng1, lat2, lng2) {
            var R = 6371000, rad = Math.PI / 180;
            var dLat = (lat2 - lat1) * rad, dLng = (lng2 - lng1) * rad;
            var a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                    Math.cos(lat1 * rad) * Math.cos(lat2 * rad) *
                    Math.sin(dLng / 2) * Math.sin(dLng / 2);
            return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        }
        function formatJarak(m) {
            return m >= 1000 ? (m / 1000).toFixed(1) + ' km' : Math.round(m) + ' m';
        }
        function setStatus(teks, warna) {
            elStatus.textContent = teks;
            elDot.className = 'inline-block w-2.5 h-2.5 rounded-full ' + warna;
        }
        function matikanGps(pesan) {
            setStatus(pesan, 'bg-red-500');
            if (opsiGps) {
                opsiGps.disabled = true;
                if (asal.value === 'gps' && asal.options.length > 1) asal.selectedIndex = 1;
            }
        }

        // ---------- Peta ----------
        var peta = null, penandaSaya = null, lingkaranAkurasi = null, sudahDipusatkan = false;
        // Area wisata = objek yang berada dalam 2 km dari titik tengahnya
        // (data uji yang letaknya jauh tidak ikut menentukan zoom awal).
        var areaWisata = [];
        if (OBJEK_PETA.length) {
            var angka = function (a, b) { return a - b; };
            var lats = OBJEK_PETA.map(function (o) { return o.lat; }).sort(angka);
            var lngs = OBJEK_PETA.map(function (o) { return o.lng; }).sort(angka);
            var mLat = lats[Math.floor(lats.length / 2)], mLng = lngs[Math.floor(lngs.length / 2)];
            areaWisata = OBJEK_PETA.filter(function (o) { return jarak(mLat, mLng, o.lat, o.lng) <= 2000; });
        }

        if (window.L && elPeta) {
            peta = L.map(elPeta, { zoomControl: true, attributionControl: true });
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 21, maxNativeZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(peta);

            OBJEK_PETA.forEach(function (o) {
                L.circleMarker([o.lat, o.lng], {
                    radius: 7, color: '#fff', weight: 2, fillColor: '#7c2d12', fillOpacity: 1
                }).bindTooltip(o.nama, { direction: 'top', offset: [0, -6] }).addTo(peta);
            });

            if (areaWisata.length) {
                peta.fitBounds(L.latLngBounds(areaWisata.map(function (o) { return [o.lat, o.lng]; })),
                               { padding: [30, 30], maxZoom: 19 });
            } else {
                peta.setView([-8.2374, 114.5188], 18);
            }
        } else if (elPeta) {
            elPeta.classList.add('hidden'); // peta gagal dimuat (offline), GPS tetap jalan
        }

        btnPusat.addEventListener('click', function () {
            if (peta && gpsFix) peta.setView([gpsFix.lat, gpsFix.lng], 19);
        });

        // ---------- GPS ----------
        if (!('geolocation' in navigator)) { matikanGps(GPS_TEXT.tidak_didukung); return; }
        if (window.isSecureContext === false) { matikanGps(GPS_TEXT.tidak_aman); return; }

        navigator.geolocation.watchPosition(function (pos) {
            var lat = pos.coords.latitude, lng = pos.coords.longitude;
            var acc = Math.round(pos.coords.accuracy || 0);
            gpsFix = { lat: lat, lng: lng, acc: acc };
            inLat.value = lat;
            inLng.value = lng;
            if (opsiGps) opsiGps.disabled = false;
            btnPusat.disabled = false;

            // Status akurasi (GPS HP umumnya ± 3-10 m di luar ruangan)
            if (acc <= 10)      setStatus(GPS_TEXT.akurat + ' (± ' + acc + ' m)', 'bg-green-500');
            else if (acc <= 25) setStatus(GPS_TEXT.cukup + ' (± ' + acc + ' m)', 'bg-amber-500');
            else                setStatus(GPS_TEXT.lemah + ' (± ' + acc + ' m)', 'bg-red-500');

            elKoord.textContent = lat.toFixed(6) + ', ' + lng.toFixed(6);
            elKoord.classList.remove('hidden');

            // Objek terdekat
            var dekat = null, dMin = Infinity;
            OBJEK_PETA.forEach(function (o) {
                var d = jarak(lat, lng, o.lat, o.lng);
                if (d < dMin) { dMin = d; dekat = o; }
            });
            if (dekat) {
                elNear.textContent = dMin > 2000
                    ? GPS_TEXT.jauh.replace('%s', formatJarak(dMin))
                    : GPS_TEXT.terdekat + ': ' + dekat.nama + ' (± ' + formatJarak(dMin) + ')';
                elNear.classList.remove('hidden');
            }

            if (!peta) return;
            var titik = [lat, lng];
            if (!penandaSaya) {
                lingkaranAkurasi = L.circle(titik, {
                    radius: acc, color: '#2563eb', weight: 1, fillColor: '#3b82f6', fillOpacity: 0.15
                }).addTo(peta);
                penandaSaya = L.marker(titik, {
                    icon: L.divIcon({ className: '', html: '<div class="gps-dot"></div>', iconSize: [18, 18], iconAnchor: [9, 9] }),
                    zIndexOffset: 1000
                }).bindTooltip(GPS_TEXT.anda, { direction: 'top', offset: [0, -10] }).addTo(peta);
            } else {
                penandaSaya.setLatLng(titik);
                lingkaranAkurasi.setLatLng(titik).setRadius(acc);
            }

            // Pusatkan sekali saat posisi pertama didapat
            if (!sudahDipusatkan) {
                sudahDipusatkan = true;
                if (dMin <= 2000) {
                    peta.setView(titik, 19);
                } else if (areaWisata.length) {
                    var b = L.latLngBounds(areaWisata.map(function (o) { return [o.lat, o.lng]; }));
                    peta.fitBounds(b.extend(titik), { padding: [30, 30] });
                } else {
                    peta.setView(titik, 17);
                }
            }
        }, function (err) {
            if (err.code === 1)      matikanGps(GPS_TEXT.ditolak);
            else if (err.code === 2) setStatus(GPS_TEXT.tidak_ada, 'bg-red-500');
            // code 3 (timeout): watchPosition terus mencoba, status tetap "mencari"
        }, { enableHighAccuracy: true, maximumAge: 0, timeout: 20000 });
    })();

    (function () {
        var form    = document.getElementById('formNavigasi');
        var asal    = document.getElementById('titik_awal');
        var tujuan  = document.getElementById('tujuan');
        var modal   = document.getElementById('sameObjectModal');
        var overlay = document.getElementById('sameObjectOverlay');
        var box     = document.getElementById('sameObjectBox');
        var closeBtn= document.getElementById('sameObjectClose');

        if (!form || !asal || !tujuan || !modal) return;

        function openModal() {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            // next frame -> animate in
            requestAnimationFrame(function () {
                overlay.classList.remove('opacity-0');
                overlay.classList.add('opacity-100');
                box.classList.remove('opacity-0', 'scale-95');
                box.classList.add('opacity-100', 'scale-100');
            });
        }

        function closeModal() {
            overlay.classList.remove('opacity-100');
            overlay.classList.add('opacity-0');
            box.classList.remove('opacity-100', 'scale-100');
            box.classList.add('opacity-0', 'scale-95');
            setTimeout(function () {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 300);
        }

        form.addEventListener('submit', function (e) {
            var a = (asal.value   || '').trim();
            var t = (tujuan.value || '').trim();
            if (a === 'gps') {
                // Kirim koordinat GPS terbaru; tolak kalau belum ada posisi
                if (!gpsFix) {
                    e.preventDefault();
                    alert(GPS_TEXT.tunggu_gps);
                    return;
                }
                document.getElementById('inputLat').value = gpsFix.lat;
                document.getElementById('inputLng').value = gpsFix.lng;
                return;
            }
            if (a !== '' && t !== '' && a === t) {
                e.preventDefault();
                openModal();
            }
        });

        closeBtn.addEventListener('click', closeModal);
        overlay.addEventListener('click', closeModal);
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
        });
    })();
    </script>

</body>
</html>