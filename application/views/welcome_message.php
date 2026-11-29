<!DOCTYPE html>
<html lang="<?= get_current_lang() === 'english' ? 'en' : 'id' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GKPB Jemaat Pniel - <?= get_text('Navigasi', 'Navigation') ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Background Utama */
        .hero-bg {
			background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.3)), 
                          url('<?php echo base_url("assets/herogambar.webp"); ?>');
            background-size: cover;
            background-position: center;
        }
        /* Efek Gelombang Bawah */
        .wave-bottom {
            clip-path: ellipse(100% 100% at 50% 0%);
        }
    </style>
</head>
<body class="bg-white font-sans antialiased">

    <header class="hero-bg min-h-[70vh] md:min-h-[85vh] relative text-white wave-bottom">
        
        <div class="container mx-auto px-4 py-6 md:py-10">
            <nav class="flex justify-between items-center bg-white/95 backdrop-blur-md rounded-full px-6 py-2 shadow-2xl transition-all">
                <div class="flex items-center space-x-3">
                    <img class="w-10 h-10" src="<?php echo base_url("assets/logo.png"); ?>">
                    <span class="text-black font-black text-sm md:text-lg tracking-tighter">GKPB</span>
                </div>

                <div class="hidden md:flex items-center space-x-8 text-gray-700 font-bold text-sm">
                    <a href="<?php echo base_url(); ?>" class="hover:text-orange-800 transition duration-300"><?php echo get_text('Beranda', 'Home'); ?></a>
                    <a href="<?php echo base_url('rules'); ?>" class="hover:text-orange-800 transition duration-300"><?php echo get_text('Aturan', 'Rules'); ?></a>
                    <a href="<?php echo base_url('navigasi'); ?>" class="hover:text-orange-800 transition duration-300"><?php echo get_text('Peta', 'Map'); ?></a>
                    <a href="<?php echo base_url('objekwisata'); ?>" class="hover:text-orange-800 transition duration-300"><?php echo get_text('Objek Wisata', 'Tourism'); ?></a>
                </div>

                <div class="flex items-center space-x-4 text-gray-800">
                    <!-- Language Switcher Dropdown -->
                    <div class="relative group">
                        <button class="flex items-center space-x-1 border border-gray-300 rounded-full px-3 py-1 cursor-pointer hover:bg-gray-100 transition">
                            <span class="text-xs">
                                <?php 
                                $lang = get_current_lang();
                                echo ($lang === 'english') ? '🇬🇧 EN' : '🇮🇩 ID'; 
                                ?>
                            </span>
                            <i class="fa-solid fa-chevron-down text-[10px]"></i>
                        </button>
                        
                        <!-- Dropdown Menu -->
                        <div class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                            <a href="<?php echo base_url('language/switch/indonesian'); ?>" data-url="<?php echo base_url('language/switch/indonesian'); ?>" class="language-switch block px-4 py-3 hover:bg-orange-50 text-gray-700 font-semibold text-sm flex items-center space-x-2 border-b border-gray-100">
                                <span class="text-lg">🇮🇩</span>
                                <span>Bahasa Indonesia</span>
                                <?php if (get_current_lang() === 'indonesian'): ?>
                                    <i class="fa-solid fa-check text-green-600 ml-auto"></i>
                                <?php endif; ?>
                            </a>
                            <a href="<?php echo base_url('language/switch/english'); ?>" data-url="<?php echo base_url('language/switch/english'); ?>" class="language-switch block px-4 py-3 hover:bg-orange-50 text-gray-700 font-semibold text-sm flex items-center space-x-2">
                                <span class="text-lg">🇬🇧</span>
                                <span>English</span>
                                <?php if (get_current_lang() === 'english'): ?>
                                    <i class="fa-solid fa-check text-green-600 ml-auto"></i>
                                <?php endif; ?>
                            </a>
                        </div>
                    </div>
                    
                    <!-- <button class="md:hidden text-2xl">
                        <i class="fa-solid fa-bars-staggered"></i>
                    </button> -->
                </div>
            </nav>

            <div class="mt-32 md:mt-32 text-center max-w-4xl mx-auto px-4">
                <h1 class="text-3xl md:text-6xl lg:text-7xl font-black leading-tight md:leading-none tracking-tight uppercase drop-shadow-lg">
					<?php echo get_text('Selamat Datang di', 'Welcome to'); ?> <br> 
					<span class="text-orange-400">GKPB Jemaat "Pniel"</span> <br> 
					<span class="text-2xl md:text-5xl lg:text-6xl block mt-2">Blimbingsari</span>
				</h1>
				<p class="mt-6 text-sm md:text-xl font-medium opacity-90 max-w-2xl mx-auto leading-relaxed">
					<?php echo get_text(
						'Nikmati keindahan arsitektur gereja khas Bali yang unik dan suasana spiritual yang damai di Desa Wisata Blimbingsari.',
						'Enjoy the unique Balinese church architecture and peaceful spiritual atmosphere in the Blimbingsari Tourist Village.'
					); ?>
				</p>
            </div>
        </div>
    </header>

    <main class="container mx-auto px-4 -mt-10 md:-mt-16 relative z-20 pb-20">
        
        <div class="max-w-2xl mx-auto mb-10">
            <div class="bg-green-700/90 backdrop-blur-xl text-white p-6 rounded-[2.5rem] flex items-center justify-between shadow-2xl border border-white/20">
                <div class="flex items-center space-x-5">
                    <div class="bg-white/20 w-14 h-14 flex items-center justify-center rounded-2xl text-3xl">
                        <i class="fa-regular fa-clock"></i>
                    </div>
                    <div>
                        <p class="text-xs uppercase font-bold tracking-[0.3em] opacity-70">
                            <?php echo get_text('JAM BUKA', 'OPENING HOURS'); ?>
                        </p>
                        <p class="text-xl md:text-2xl font-black">07.00 AM - 07.00 PM</p>
                    </div>
                </div>
                <div class="hidden sm:block bg-white text-green-800 px-4 py-1 rounded-full text-xs font-bold uppercase">
                    <?php echo get_text('Buka Sekarang', 'Open Now'); ?>
                </div>
            </div>
        </div>

		<div class="grid grid-cols-2 md:grid-cols-3 gap-8 md:gap-10 max-w-5xl mx-auto px-4">
    
			<a href="<?php echo base_url('rules'); ?>" class="group bg-orange-900 hover:bg-orange-800 p-8 rounded-[2.5rem] flex flex-col items-center justify-center space-y-4 shadow-xl transform transition duration-300 hover:scale-[1.04] hover:shadow-2xl border-2 border-orange-200/10">
				<i class="fa-solid fa-clipboard-list text-4xl text-white"></i>
				<span class="text-sm md:text-lg font-black text-white uppercase tracking-tighter">
					<?php echo get_text('Aturan', 'Rules'); ?>
				</span>
			</a>

			<a href="<?php echo base_url('navigasi'); ?>" class="group bg-orange-900 hover:bg-orange-800 p-8 rounded-[2.5rem] flex flex-col items-center justify-center space-y-4 shadow-xl transform transition duration-300 hover:scale-[1.04] hover:shadow-2xl border-2 border-orange-200/10">
				<i class="fa-solid fa-map-location-dot text-4xl text-white"></i>
				<span class="text-sm md:text-lg font-black text-white uppercase tracking-tighter text-center">
					<?php echo get_text('Peta', 'Map'); ?>
				</span>
			</a>

			<a href="<?php echo base_url('objekwisata'); ?>" class="group col-span-2 md:col-span-1 bg-orange-900 hover:bg-orange-800 p-8 rounded-[2.5rem] flex flex-col items-center justify-center space-y-4 shadow-xl transition-colors border-2 border-orange-200/10">
				<i class="fa-regular fa-calendar-days text-4xl text-white"></i>
				<span class="text-sm md:text-lg font-black text-white uppercase tracking-tighter text-center">
					<?php echo get_text('Objek Wisata', 'Tourism'); ?>
				</span>
			</a>

		</div>
    </main>

	<footer class="text-center py-10 text-gray-400 text-[10px] md:text-xs uppercase tracking-[0.3em] font-medium">
		&copy; 2026 GKPB Jemaat "Pniel" Blimbingsari
	</footer>

    <?php $this->load->view('partials/lang_loading'); ?>

</body>
</html>