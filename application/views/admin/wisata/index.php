<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="flex justify-between items-start mb-10 gap-4">
        <div>
            <h1 class="text-3xl font-black text-gray-900 uppercase tracking-tighter">Data Objek Wisata</h1>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-widest mt-2">Kelola konten multibahasa dan aset AR</p>
        </div>
        <button onclick="document.getElementById('modalTambahWisata').classList.remove('hidden')" class="bg-orange-900 text-white px-6 py-3 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-orange-800 shadow-xl transition-all flex items-center gap-2 whitespace-nowrap">
            <i class="fa-solid fa-plus"></i> Tambah Data
        </button>
    </div>

    <!-- Cards Grid -->
    <?php if (empty($wisata)): ?>
        <div class="bg-white rounded-[2.5rem] shadow-lg border border-gray-100 p-12 text-center">
            <i class="fa-solid fa-inbox text-4xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 font-bold">Belum ada data objek wisata</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 lg:grid-cols-2 2xl:grid-cols-3 gap-6">
            <?php foreach($wisata as $w): ?>
            <div class="bg-white rounded-[2.5rem] shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl hover:border-orange-200 transition-all group">
                <!-- Image -->
                <div class="relative overflow-hidden h-64 bg-gray-100">
                    <img src="<?= base_url('assets/uploads/'.$w->gambar) ?>" 
                         alt="<?= htmlspecialchars($w->nama_id) ?>"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute top-4 right-4 bg-orange-900/90 text-white px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest">
                        <?= htmlspecialchars($w->kategori) ?>
                    </div>
                </div>

                <!-- Content -->
                <div class="p-6 space-y-4">
                    <!-- Nama -->
                    <div>
                        <p class="font-black text-lg text-gray-900 leading-tight"><?= htmlspecialchars($w->nama_id) ?></p>
                        <p class="text-sm text-orange-700 font-bold italic mt-1"><?= htmlspecialchars($w->nama_eng) ?></p>
                    </div>

                    <!-- Deskripsi -->
                    <div class="space-y-2 border-t border-gray-100 pt-3">
                        <div>
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Deskripsi ID</p>
                            <p class="text-sm text-gray-600 line-clamp-2 leading-relaxed">
                                <?= htmlspecialchars($w->deskripsi_id) ?: '—' ?>
                            </p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Description EN</p>
                            <p class="text-sm text-gray-500 italic line-clamp-2 leading-relaxed">
                                <?= htmlspecialchars($w->deskripsi_eng) ?: '—' ?>
                            </p>
                        </div>
                    </div>

                    <!-- Filosofi -->
                    <div class="space-y-2 border-t border-gray-100 pt-3 bg-orange-50/40 -mx-6 -mb-6 px-6 py-3 rounded-b-[2rem]">
                        <div>
                            <p class="text-[10px] font-black text-orange-900 uppercase tracking-widest mb-1">Filosofi ID</p>
                            <p class="text-xs text-gray-700 line-clamp-2">
                                <?= htmlspecialchars($w->filosofi_id) ?: 'Tidak ada data' ?>
                            </p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-orange-900 uppercase tracking-widest mb-1">Philosophy EN</p>
                            <p class="text-xs text-gray-600 italic line-clamp-2">
                                <?= htmlspecialchars($w->filosofi_eng) ?: 'No data' ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="px-6 py-3 bg-gray-50 border-t border-gray-100 flex gap-2">
                    <button onclick="editWisata(<?= htmlspecialchars(json_encode($w)) ?>)" 
                            class="flex-1 bg-blue-50 text-blue-600 py-2 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-blue-600 hover:text-white transition-all flex items-center justify-center gap-2">
                        <i class="fa-solid fa-pen-to-square"></i> Edit
                    </button>
                    <a href="<?= base_url('admin/objek_wisata/hapus/'.$w->id) ?>" 
                       onclick="return confirm('Hapus destinasi ini?')" 
                       class="flex-1 bg-red-50 text-red-600 py-2 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-red-600 hover:text-white transition-all flex items-center justify-center gap-2">
                        <i class="fa-solid fa-trash-can"></i> Hapus
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<div id="modalTambahWisata" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4 overflow-y-auto">
    <div class="bg-white w-full max-w-4xl rounded-[2.5rem] p-8 md:p-10 shadow-2xl my-8">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-xl font-black uppercase tracking-tighter text-gray-900">Tambah Destinasi Baru</h2>
            <button onclick="document.getElementById('modalTambahWisata').classList.add('hidden')" class="text-gray-400 hover:text-red-500 transition-colors">
                <i class="fa-solid fa-xmark text-2xl"></i>
            </button>
        </div>

        <form action="<?= base_url('admin/objek_wisata/simpan') ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Nama (ID)</label>
                    <input type="text" name="nama_id" required class="w-full bg-gray-50 border-2 border-gray-100 p-3 rounded-xl focus:border-orange-900 outline-none font-bold">
                </div>
                <div>
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Nama (ENG)</label>
                    <input type="text" name="nama_eng" required class="w-full bg-gray-50 border-2 border-gray-100 p-3 rounded-xl focus:border-orange-900 outline-none font-bold italic">
                </div>
                
                <div>
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Kategori</label>
                    <select name="kategori" class="w-full bg-gray-50 border-2 border-gray-100 p-3 rounded-xl focus:border-orange-900 outline-none font-bold">
                        <option value="Sejarah">Sejarah</option>
                        <option value="Budaya">Budaya</option>
                        <option value="Religi">Religi</option>
                        <option value="Alam">Alam</option>
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Foto Objek</label>
                    <input type="file" name="gambar" class="w-full bg-gray-50 border-2 border-dashed border-gray-100 p-2 rounded-xl text-xs">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Deskripsi (ID)</label>
                    <textarea name="deskripsi_id" rows="3" class="w-full bg-gray-50 border-2 border-gray-100 p-3 rounded-xl outline-none focus:border-orange-900 text-sm"></textarea>
                </div>
                <div>
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Deskripsi (ENG)</label>
                    <textarea name="deskripsi_eng" rows="3" class="w-full bg-gray-50 border-2 border-gray-100 p-3 rounded-xl outline-none focus:border-orange-900 text-sm italic"></textarea>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Filosofi (ID)</label>
                    <textarea name="filosofi_id" rows="2" class="w-full bg-gray-50 border-2 border-gray-100 p-3 rounded-xl outline-none focus:border-orange-900 text-sm"></textarea>
                </div>
                <div>
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Filosofi (ENG)</label>
                    <textarea name="filosofi_eng" rows="2" class="w-full bg-gray-50 border-2 border-gray-100 p-3 rounded-xl outline-none focus:border-orange-900 text-sm italic"></textarea>
                </div>
            </div>

            <button type="submit" class="w-full bg-orange-900 text-white font-black py-4 rounded-2xl shadow-lg hover:bg-orange-800 transition-all uppercase tracking-widest text-xs">
                Simpan Destinasi
            </button>
        </form>
    </div>
</div>


<div id="modalEditWisata" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4 overflow-y-auto">
    <div class="bg-white w-full max-w-4xl rounded-[2.5rem] p-8 md:p-10 shadow-2xl my-8">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-xl font-black uppercase tracking-tighter text-gray-900">Edit Destinasi</h2>
            <button onclick="document.getElementById('modalEditWisata').classList.add('hidden')" class="text-gray-400 hover:text-red-500">
                <i class="fa-solid fa-xmark text-2xl"></i>
            </button>
        </div>

        <form action="<?= base_url('admin/objek_wisata/update') ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
            <input type="hidden" name="id" id="edit_id">
            <input type="hidden" name="old_gambar" id="edit_old_gambar">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Nama (ID)</label>
                    <input type="text" name="nama_id" id="edit_nama_id" required class="w-full bg-gray-50 border-2 border-gray-100 p-3 rounded-xl focus:border-orange-900 outline-none font-bold">
                </div>
                <div>
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Nama (ENG)</label>
                    <input type="text" name="nama_eng" id="edit_nama_eng" required class="w-full bg-gray-50 border-2 border-gray-100 p-3 rounded-xl focus:border-orange-900 outline-none font-bold italic">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Kategori</label>
                    <select name="kategori" id="edit_kategori" class="w-full bg-gray-50 border-2 border-gray-100 p-3 rounded-xl focus:border-orange-900 outline-none font-bold">
                        <option value="Sejarah">Sejarah</option>
                        <option value="Budaya">Budaya</option>
                        <option value="Religi">Religi</option>
                        <option value="Alam">Alam</option>
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Ganti Foto (Kosongkan jika tidak)</label>
                    <input type="file" name="gambar" class="w-full bg-gray-50 border-2 border-dashed border-gray-100 p-2 rounded-xl text-xs">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Deskripsi (ID)</label>
                    <textarea name="deskripsi_id" id="edit_deskripsi_id" rows="4" class="w-full bg-gray-50 border-2 border-gray-100 p-3 rounded-xl outline-none focus:border-orange-900 text-sm font-medium"></textarea>
                </div>
                <div>
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Description (ENG)</label>
                    <textarea name="deskripsi_eng" id="edit_deskripsi_eng" rows="4" class="w-full bg-gray-50 border-2 border-gray-100 p-3 rounded-xl outline-none focus:border-orange-900 text-sm font-medium italic"></textarea>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Filosofi (ID)</label>
                    <textarea name="filosofi_id" id="edit_filosofi_id" rows="2" class="w-full bg-gray-50 border-2 border-gray-100 p-3 rounded-xl outline-none focus:border-orange-900 text-sm"></textarea>
                </div>
                <div>
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Filosofi (ENG)</label>
                    <textarea name="filosofi_eng" id="edit_filosofi_eng" rows="2" class="w-full bg-gray-50 border-2 border-gray-100 p-3 rounded-xl outline-none focus:border-orange-900 text-sm italic"></textarea>
                </div>
            </div>

            <button type="submit" class="w-full bg-orange-900 text-white font-black py-4 rounded-2xl shadow-lg hover:bg-orange-800 transition-all uppercase tracking-widest text-xs">
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>




<script>
function editWisata(data) {
    // Input Hidden
    document.getElementById('edit_id').value = data.id;
    document.getElementById('edit_old_gambar').value = data.gambar;
    
    // Nama & Kategori
    document.getElementById('edit_nama_id').value = data.nama_id;
    document.getElementById('edit_nama_eng').value = data.nama_eng;
    document.getElementById('edit_kategori').value = data.kategori;
    
    // DESKRIPSI (Baru ditambahkan)
    document.getElementById('edit_deskripsi_id').value = data.deskripsi_id;
    document.getElementById('edit_deskripsi_eng').value = data.deskripsi_eng;
    
    // FILOSOFI
    document.getElementById('edit_filosofi_id').value = data.filosofi_id;
    document.getElementById('edit_filosofi_eng').value = data.filosofi_eng;

    // Tampilkan Modal
    document.getElementById('modalEditWisata').classList.remove('hidden');
}
</script>