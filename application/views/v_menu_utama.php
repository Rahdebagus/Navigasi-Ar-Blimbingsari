<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= get_text('Navigasi Wisata', 'Tourism Navigation') ?> - Pniel Blimbingsari</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
            
            <div class="bg-white p-8 md:p-10 rounded-[2.5rem] shadow-2xl border-t-8 border-orange-900">
                <form id="formNavigasi" action="<?= base_url('navigasi/mulai') ?>" method="post" class="space-y-8">
                    
                    <div class="space-y-3">
                        <label class="flex items-center text-xs font-black text-gray-400 uppercase tracking-[0.2em] ml-1">
                            <i class="fa-solid fa-circle-dot mr-2 text-orange-700"></i>
                            <?= get_text('Titik Keberangkatan', 'Departure Point') ?>
                        </label>
                        <div class="relative group">
                            <select id="titik_awal" name="asal" class="w-full appearance-none bg-gray-50 border-2 border-gray-100 text-gray-700 py-4 px-5 rounded-2xl focus:outline-none focus:border-orange-900 focus:bg-white transition-all font-bold">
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

    <script>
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