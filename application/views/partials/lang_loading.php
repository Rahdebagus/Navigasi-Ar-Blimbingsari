<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Language-switch loading overlay (reusable partial) -->
<div id="languageLoadingOverlay"
     class="hidden fixed inset-0 z-[9999] items-center justify-center bg-black/40 backdrop-blur-[2px] opacity-0 transition-opacity duration-300"
     aria-hidden="true">
    <div class="bg-white rounded-2xl shadow-2xl px-8 py-6 flex flex-col items-center gap-3 mx-4 max-w-xs w-full">
        <div class="w-10 h-10 border-4 border-orange-200 border-t-orange-700 rounded-full animate-spin"></div>
        <p class="text-sm font-bold text-gray-700 tracking-wide text-center">
            <?= get_text('Mengubah bahasa...', 'Changing language...') ?>
        </p>
    </div>
</div>

<script>
(function () {
    var buttons = document.querySelectorAll('.language-switch');
    if (!buttons.length) return;

    var overlay = document.getElementById('languageLoadingOverlay');

    function showLoading() {
        // Blur every direct child of <body> except the overlay itself
        [].forEach.call(document.body.children, function (el) {
            if (el === overlay || el.tagName === 'SCRIPT') return;
            el.classList.add('transition-all', 'duration-300', 'blur-sm', 'opacity-70');
            el.style.pointerEvents = 'none';
        });

        if (overlay) {
            overlay.classList.remove('hidden');
            overlay.classList.add('flex');
            requestAnimationFrame(function () {
                overlay.classList.remove('opacity-0');
                overlay.classList.add('opacity-100');
            });
        }
    }

    [].forEach.call(buttons, function (btn) {
        btn.addEventListener('click', function (e) {
            var url = this.getAttribute('data-url') || this.getAttribute('href');
            if (!url) return;
            e.preventDefault();
            showLoading();
            setTimeout(function () { window.location.href = url; }, 500);
        });
    });
})();
</script>
