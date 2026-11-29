<!DOCTYPE html>
<html lang="<?= get_current_lang() === 'english' ? 'en' : 'id' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= get_text('Aturan Wisata', 'Visitor Rules') ?> - Pniel Blimbingsari</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-900">

    <header class="bg-orange-900 text-white pt-12 pb-20 px-6 rounded-b-[3rem] shadow-xl">
        <div class="max-w-4xl mx-auto text-center">
            <div class="flex justify-between items-center mb-6">
                <a href="<?= base_url() ?>" class="inline-flex items-center text-orange-200 hover:text-white transition text-sm font-bold uppercase tracking-widest">
                    <i class="fa-solid fa-arrow-left mr-2"></i> <?= get_text('Kembali', 'Back') ?>
                </a>
                <div class="flex gap-2">
                    <a href="<?= base_url('language/switch/indonesian') ?>" data-url="<?= base_url('language/switch/indonesian') ?>" class="language-switch text-xs px-3 py-1 rounded-full font-bold <?= get_current_lang() === 'indonesian' ? 'bg-white text-orange-900' : 'border border-white/50 text-white hover:bg-white/20' ?>">🇮🇩 ID</a>
                    <a href="<?= base_url('language/switch/english') ?>" data-url="<?= base_url('language/switch/english') ?>" class="language-switch text-xs px-3 py-1 rounded-full font-bold <?= get_current_lang() === 'english' ? 'bg-white text-orange-900' : 'border border-white/50 text-white hover:bg-white/20' ?>">🇬🇧 EN</a>
                </div>
            </div>
            <h1 class="text-3xl md:text-5xl font-black uppercase tracking-tighter"><?= get_text('Aturan Wisata', 'Visitor Rules') ?></h1>
            <p class="mt-4 text-orange-100 opacity-80 text-sm md:text-base max-w-xl mx-auto">
                <?= get_text('Mari menjaga kesucian dan kenyamanan bersama dengan mengikuti panduan kunjungan di GKPB Jemaat Pniel Blimbingsari.', 'Please help maintain the sanctity and comfort together by following the visiting guidelines at GKPB Jemaat Pniel Blimbingsari.') ?>
            </p>
        </div>
    </header>

    <main class="container mx-auto px-6 mt-10 pb-20">
    <div class="max-w-5xl mx-auto grid md:grid-cols-2 gap-8">
        
        <div class="space-y-6">
            <div class="flex items-center space-x-3 p-2 ml-4">
                <div class="bg-green-500 text-white w-10 h-10 rounded-full flex items-center justify-center shadow-lg">
                    <i class="fa-solid fa-check text-xl"></i>
                </div>
                <h2 class="text-2xl font-black uppercase tracking-tight text-green-700"><?= get_text('Yang Boleh Dilakukan', 'Things To Do') ?></h2>
            </div>

            <?php foreach($rules as $r): if($r->tipe == 'do'): ?>
            <div class="bg-white p-6 rounded-[2rem] shadow-md border-l-8 border-green-500 hover:shadow-2xl transform transition duration-300 hover:scale-[1.02]">
                <h3 class="font-black text-lg text-gray-800 uppercase tracking-tight"><?= get_lang_field($r, 'judul') ?></h3>
                <p class="text-gray-600 text-sm leading-relaxed mt-2"><?= get_lang_field($r, 'deskripsi') ?></p>
            </div>
            <?php endif; endforeach; ?>
        </div>

        <div class="space-y-6">
            <div class="flex items-center space-x-3 p-2 ml-4">
                <div class="bg-red-500 text-white w-10 h-10 rounded-full flex items-center justify-center shadow-lg">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </div>
                <h2 class="text-2xl font-black uppercase tracking-tight text-red-700"><?= get_text('Yang Tidak Boleh Dilakukan', 'Things Not To Do') ?></h2>
            </div>

            <?php foreach($rules as $r): if($r->tipe == 'dont'): ?>
            <div class="bg-white p-6 rounded-[2rem] shadow-md border-l-8 border-red-500 hover:shadow-2xl transform transition duration-300 hover:scale-[1.02]">
                <h3 class="font-black text-lg text-gray-800 uppercase tracking-tight"><?= get_lang_field($r, 'judul') ?></h3>
                <p class="text-gray-600 text-sm leading-relaxed mt-2"><?= get_lang_field($r, 'deskripsi') ?></p>
            </div>
            <?php endif; endforeach; ?>
        </div>

    </div>
</main>

    <footer class="text-center py-10 text-gray-400 text-[10px] uppercase tracking-widest font-bold">
        &copy; 2026 GKPB Jemaat "Pniel" Blimbingsari
    </footer>

    <?php $this->load->view('partials/lang_loading'); ?>

</body>
</html>