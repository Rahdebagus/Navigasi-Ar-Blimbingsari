<!DOCTYPE html>
<html lang="<?= get_current_lang() === 'english' ? 'en' : 'id' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= get_lang_field($item, 'nama') ?> - <?= get_text('Detail', 'Detail') ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-white">

    <div class="relative h-[50vh] md:h-[60vh] w-full overflow-hidden">
        <img src="<?= base_url('assets/uploads/'.$item->gambar) ?>" class="w-full h-full object-cover transform transition duration-700 hover:scale-105">
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
        <a href="<?= site_url('objekwisata') ?>" class="absolute top-8 left-6 bg-white/20 backdrop-blur-md text-white p-3 rounded-full hover:bg-white hover:text-orange-900 transition duration-300">
            <i class="fa-solid fa-arrow-left text-xl"></i>
        </a>
        <div class="absolute top-8 right-6 flex gap-2">
            <a href="<?= base_url('language/switch/indonesian') ?>" data-url="<?= base_url('language/switch/indonesian') ?>" class="language-switch text-xs px-3 py-2 rounded-full font-bold transition duration-300 hover:scale-105 <?= get_current_lang() === 'indonesian' ? 'bg-white text-orange-900 shadow-lg' : 'bg-white/20 backdrop-blur-md text-white hover:bg-white/40' ?>">🇮🇩 ID</a>
            <a href="<?= base_url('language/switch/english') ?>" data-url="<?= base_url('language/switch/english') ?>" class="language-switch text-xs px-3 py-2 rounded-full font-bold transition duration-300 hover:scale-105 <?= get_current_lang() === 'english' ? 'bg-white text-orange-900 shadow-lg' : 'bg-white/20 backdrop-blur-md text-white hover:bg-white/40' ?>">🇬🇧 EN</a>
        </div>
    </div>

    <main class="max-w-4xl mx-auto px-6 -mt-20 relative z-10">
        <div class="bg-white rounded-[3rem] p-8 md:p-12 shadow-2xl">
            <div class="text-center mb-10">
                <span class="bg-orange-100 text-orange-900 px-4 py-1 rounded-full text-[10px] font-black uppercase tracking-[0.2em]">
                    <?= htmlspecialchars(format_kategori($item->kategori)) ?>
                </span>
                <h1 class="text-3xl md:text-5xl font-black text-gray-800 uppercase mt-4 tracking-tighter"><?= get_lang_field($item, 'nama') ?></h1>
            </div>

            <div class="bg-orange-50 p-6 rounded-[2rem] border-l-8 border-orange-900 mb-10">
                <h3 class="text-orange-900 font-black text-xs uppercase tracking-widest mb-2 flex items-center">
                    <i class="fa-solid fa-lightbulb mr-2"></i> <?= get_text('Makna Filosofis', 'Philosophical Meaning') ?>
                </h3>
                <p class="text-gray-800 text-sm md:text-base leading-relaxed"><?= get_lang_field($item, 'filosofi') ?></p>
            </div>

           <div>
    <h3 class="font-black text-gray-800 uppercase tracking-widest text-sm mb-4 border-b pb-2"><?= get_text('Deskripsi Lengkap', 'Full Description') ?></h3>
    <p class="text-gray-600 leading-loose text-justify"><?= get_lang_field($item, 'deskripsi') ?></p>
</div>
        </div>
    </main>

    <footer class="py-12 text-center text-gray-400 text-[10px] uppercase tracking-widest font-bold">
        &copy; 2026 GKPB Jemaat Pniel Blimbingsari
    </footer>

    <?php $this->load->view('partials/lang_loading'); ?>

</body>
</html>