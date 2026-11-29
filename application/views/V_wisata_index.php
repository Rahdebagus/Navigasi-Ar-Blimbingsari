<!DOCTYPE html>
<html lang="<?= get_current_lang() === 'english' ? 'en' : 'id' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= get_text('Daftar Objek Wisata - Pniel', 'Tourism Object List - Pniel') ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-gray-50">

    <header class="bg-orange-900 text-white pt-12 pb-20 px-6 rounded-b-[3rem] shadow-xl">
        <div class="max-w-4xl mx-auto text-center">

            <a href="<?= base_url() ?>" class="inline-flex items-center text-orange-200 hover:text-white transition mb-6 text-sm font-bold uppercase tracking-widest">
                <i class="fa-solid fa-arrow-left mr-2"></i>
                <?= get_text('Kembali', 'Back') ?>
            </a>

            <h1 class="text-3xl md:text-5xl font-black uppercase tracking-tighter">
                <?= get_text('Objek Wisata', 'Tourism Objects') ?>
            </h1>

            <p class="mt-4 text-orange-100 opacity-80 text-sm md:text-base max-w-xl mx-auto">
                GKPB Jemaat Pniel Blimbingsari
            </p>

            <div class="mt-6 flex justify-center gap-3">
                <a href="<?= base_url('language/switch/indonesian') ?>"
                   data-url="<?= base_url('language/switch/indonesian') ?>"
                   class="language-switch px-4 py-2 rounded-full text-xs font-black uppercase tracking-widest transition duration-300 hover:scale-105 <?= get_current_lang() === 'indonesian' ? 'bg-white text-orange-900 shadow-lg' : 'bg-orange-800 text-orange-100 hover:bg-orange-700' ?>">
                    Indonesia
                </a>

                <a href="<?= base_url('language/switch/english') ?>"
                   data-url="<?= base_url('language/switch/english') ?>"
                   class="language-switch px-4 py-2 rounded-full text-xs font-black uppercase tracking-widest transition duration-300 hover:scale-105 <?= get_current_lang() === 'english' ? 'bg-white text-orange-900 shadow-lg' : 'bg-orange-800 text-orange-100 hover:bg-orange-700' ?>">
                    English
                </a>
            </div>

        </div>
    </header>

    <main class="container mx-auto px-6 -mt-16 pb-20">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            <?php $wisata = $wisata ?? []; ?>

            <?php if (!empty($wisata)): ?>
                <?php foreach ($wisata as $w): ?>
                    <div class="group bg-white rounded-[2.5rem] shadow-xl overflow-hidden border border-gray-100 flex flex-col transform transition duration-300 hover:scale-[1.02] hover:shadow-2xl">

                        <div class="h-56 overflow-hidden">
                            <img src="<?= base_url('assets/uploads/' . $w->gambar) ?>"
                                 class="w-full h-full object-cover transform transition duration-500 group-hover:scale-110"
                                 alt="<?= htmlspecialchars(get_lang_field($w, 'nama')) ?>">
                        </div>

                        <div class="p-8">
                            <span class="text-[10px] font-black text-orange-700 uppercase tracking-[0.2em]">
                                <?= htmlspecialchars(format_kategori($w->kategori)) ?>
                            </span>

                            <h2 class="text-xl font-black text-gray-800 uppercase mt-1 leading-tight">
                                <?= get_lang_field($w, 'nama') ?>
                            </h2>

                            <p class="text-gray-500 mt-3 text-sm line-clamp-2">
                                <?= get_lang_field($w, 'deskripsi') ?>
                            </p>

                            <a href="<?= site_url('objekwisata/detail/' . $w->id) ?>"
                               class="mt-6 inline-flex items-center text-orange-900 font-black text-xs uppercase tracking-widest hover:gap-3 transition-all duration-300">
                                <?= get_text('Lihat Detail', 'View Detail') ?>
                                <i class="fa-solid fa-arrow-right ml-2"></i>
                            </a>
                        </div>

                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-1 md:col-span-2 lg:col-span-3 text-center bg-white rounded-[2rem] p-10 shadow">
                    <p class="text-gray-500 font-bold">
                        <?= get_text('Data objek wisata belum tersedia.', 'Tourism object data is not available yet.') ?>
                    </p>
                </div>
            <?php endif; ?>

        </div>
    </main>

    <footer class="text-center py-10 text-gray-400 text-[10px] uppercase tracking-widest font-bold">
        &copy; 2026 GKPB Jemaat "Pniel" Blimbingsari
    </footer>

    <?php $this->load->view('partials/lang_loading'); ?>

</body>
</html>