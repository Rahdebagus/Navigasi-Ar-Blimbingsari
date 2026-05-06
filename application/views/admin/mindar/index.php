<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-black text-gray-900 uppercase tracking-tighter">MindAR Objects</h1>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-widest mt-1">Kelola Model 3D dan Target Scan</p>
        </div>
        <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="bg-orange-900 text-white px-6 py-3 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-orange-800 shadow-xl">
            Tambah Objek AR
        </button>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-xl overflow-hidden border border-gray-100">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-gray-50 border-b">
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-gray-400">Target Index</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-gray-400">Info Objek</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-gray-400">File 3D</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-gray-400 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php foreach($objek as $o): ?>
                <tr class="hover:bg-orange-50/30">
                    <td class="px-6 py-4 text-center font-black text-orange-900">#<?= $o->target_index ?></td>
                    <td class="px-6 py-4">
                        <p class="font-black text-gray-800"><?= $o->nama ?></p>
                        <p class="text-[10px] font-bold text-orange-700 italic"><?= $o->subjudul ?></p>
                    </td>
                    <td class="px-6 py-4 text-xs font-mono text-gray-500"><?= $o->file_3d ?></td>
                    <td class="px-6 py-4 flex justify-center space-x-2">
                        <button onclick="editObjek(<?= htmlspecialchars(json_encode($o)) ?>)" class="bg-blue-50 text-blue-600 p-2 rounded-xl hover:bg-blue-600 hover:text-white transition-all">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        <a href="<?= base_url('admin/mindar/hapus/'.$o->id) ?>" onclick="return confirm('Hapus objek?')" class="bg-red-50 text-red-600 p-2 rounded-xl hover:bg-red-600 hover:text-white transition-all">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="modalTambah" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
    <div class="bg-white w-full max-w-lg rounded-[2.5rem] p-8 shadow-2xl">
        <h2 class="text-xl font-black uppercase mb-6">Tambah Objek Baru</h2>
        <form action="<?= base_url('admin/mindar/simpan') ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="text" name="nama" placeholder="Nama Objek" required class="w-full bg-gray-50 p-3 rounded-xl border-2 border-gray-100 outline-none focus:border-orange-900 font-bold">
            <input type="text" name="subjudul" placeholder="Subjudul (Series #01)" class="w-full bg-gray-50 p-3 rounded-xl border-2 border-gray-100 outline-none focus:border-orange-900 font-bold">
            <textarea name="deskripsi" placeholder="Deskripsi Singkat" class="w-full bg-gray-50 p-3 rounded-xl border-2 border-gray-100 outline-none focus:border-orange-900"></textarea>
            <div class="grid grid-cols-2 gap-4">
                <input type="number" name="target_index" placeholder="Target Index (0, 1, ...)" required class="w-full bg-gray-50 p-3 rounded-xl border-2 border-gray-100 outline-none focus:border-orange-900 font-bold">
                <input type="file" name="file_3d" required class="text-xs mt-2">
            </div>
            <div class="flex space-x-2 pt-4">
                <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="flex-1 bg-gray-100 p-4 rounded-2xl font-black uppercase text-xs">Batal</button>
                <button type="submit" class="flex-1 bg-orange-900 text-white p-4 rounded-2xl font-black uppercase text-xs">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function editObjek(data) {
    // Implementasikan fungsi edit yang serupa dengan modalTambah namun isi value-nya
    // Untuk mempersingkat, pastikan ID elemen di modal edit dibedakan.
    alert("Fungsi Edit untuk " + data.nama);
}
</script>