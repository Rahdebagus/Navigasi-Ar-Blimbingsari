<div class="max-w-7xl mx-auto">

    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-black text-gray-900 uppercase tracking-tighter">MindAR Objects</h1>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-widest mt-1">Marker (.mind) + 3D (.glb) + Objek Wisata = 1 entri AR</p>
        </div>
        <div class="flex gap-3">
            <form action="<?= base_url('admin/mindar/cleanup_unused') ?>" method="POST" class="inline"
                  onsubmit="return confirm('Hapus semua file .glb &amp; marker di folder yang TIDAK terdaftar di database? Tindakan ini permanen.')">
                <button type="submit"
                        class="bg-gray-100 text-gray-700 px-5 py-3 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-red-100 hover:text-red-700 shadow transition"
                        title="Hapus file di assets/pemandu & assets/marker_sources yang tidak dipakai objek mana pun">
                    <i class="fa-solid fa-broom mr-2"></i> Bersihkan File
                </button>
            </form>
            <a href="<?= base_url('admin/mindar/rebuild') ?>"
               onclick="return confirm('Bangun ulang assets/marker/targets.mind dari semua marker terdaftar?')"
               class="bg-gray-100 text-gray-700 px-5 py-3 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-gray-200 shadow transition"
               title="Gabungkan semua .mind file jadi satu targets.mind">
                <i class="fa-solid fa-arrows-to-circle mr-2"></i> Rebuild targets.mind
            </a>
            <button onclick="openModal('modalTambah')"
                    class="bg-orange-900 text-white px-6 py-3 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-orange-800 shadow-xl transition">
                <i class="fa-solid fa-plus mr-2"></i> Tambah Objek AR
            </button>
        </div>
    </div>

    <?php if ($flash = $this->session->flashdata('success')): ?>
        <div class="mb-6 bg-green-100 border-l-8 border-green-600 text-green-800 px-5 py-4 rounded-2xl font-bold text-sm">
            <i class="fa-solid fa-check-circle mr-2"></i> <?= htmlspecialchars($flash) ?>
        </div>
    <?php endif; ?>
    <?php if ($flash = $this->session->flashdata('error')): ?>
        <div class="mb-6 bg-red-100 border-l-8 border-red-600 text-red-800 px-5 py-4 rounded-2xl font-bold text-sm">
            <i class="fa-solid fa-triangle-exclamation mr-2"></i> <?= htmlspecialchars($flash) ?>
        </div>
    <?php endif; ?>

    <!-- targets.mind File Status Card -->
    <div class="bg-white rounded-[2.5rem] shadow-xl border border-gray-100 p-6 mb-6">
        <div class="flex items-start justify-between">
            <div>
                <h3 class="text-xs font-black uppercase tracking-[0.2em] text-gray-400 mb-3">
                    <i class="fa-solid fa-file-code mr-2"></i> Status targets.mind
                </h3>
                <div class="space-y-2 text-sm">
                    <?php if ($mind_file_exists): ?>
                        <p class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-green-600"></span>
                            <span class="font-black text-green-700">File Ditemukan ✓</span>
                        </p>
                        <p class="text-gray-600 font-mono text-xs">
                            <i class="fa-solid fa-folder mr-1"></i> <?= htmlspecialchars($mind_file_path) ?>
                        </p>
                        <p class="text-gray-600 text-xs">
                            <i class="fa-solid fa-database mr-1"></i>
                            Ukuran: <span class="font-bold"><?= number_format($mind_file_size / 1024, 1) ?> KB</span>
                        </p>
                        <?php if ($mind_file_date): ?>
                            <p class="text-gray-600 text-xs">
                                <i class="fa-solid fa-clock mr-1"></i>
                                Upload: <span class="font-bold"><?= date('d M Y H:i', $mind_file_date) ?></span>
                            </p>
                        <?php endif; ?>
                    <?php else: ?>
                        <p class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-red-600 animate-pulse"></span>
                            <span class="font-black text-red-700">File Belum Dibangun</span>
                        </p>
                        <p class="text-gray-600 text-xs">
                            <i class="fa-solid fa-triangle-exclamation mr-1"></i>
                            Gunakan langkah 1-3 di bawah untuk membangun targets.mind
                        </p>
                    <?php endif; ?>
                </div>
            </div>
            <div>
                <?php if ($mind_file_exists): ?>
                    <a href="<?= base_url('assets/marker/targets.mind') ?>" download
                       class="bg-blue-50 text-blue-600 px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-blue-600 hover:text-white transition inline-flex items-center gap-2">
                        <i class="fa-solid fa-download"></i> Download
                    </a>
                <?php else: ?>
                    <span class="text-gray-400 text-xs font-bold">—</span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- =====================================================
         3-Step workflow to build targets.mind via online compiler
    ===================================================== -->
    <div class="bg-white rounded-[2.5rem] shadow-xl border border-gray-100 p-6 mb-6">
        <h3 class="text-xs font-black uppercase tracking-[0.2em] text-gray-400 mb-4">
            <i class="fa-solid fa-bolt mr-2"></i> Bangun targets.mind (cara cepat)
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <!-- Step 1 -->
            <a href="<?= base_url('admin/mindar/download_sources_zip') ?>"
               class="flex items-start gap-3 p-4 rounded-2xl border-2 border-gray-100 hover:border-orange-900 hover:bg-orange-50/30 transition group">
                <div class="bg-orange-100 text-orange-900 w-9 h-9 rounded-xl flex items-center justify-center font-black flex-shrink-0">1</div>
                <div class="min-w-0">
                    <p class="font-black text-sm text-gray-800">Download ZIP</p>
                    <p class="text-[11px] text-gray-500 mt-1">Semua gambar marker, sudah diurutkan sesuai target_index.</p>
                    <span class="inline-flex items-center text-[10px] text-orange-900 font-black uppercase tracking-widest mt-2 group-hover:gap-2 transition-all">
                        <i class="fa-solid fa-download mr-2"></i> .zip
                    </span>
                </div>
            </a>

            <!-- Step 2 -->
            <a href="https://hiukim.github.io/mind-ar-js-doc/tools/compile" target="_blank" rel="noopener"
               class="flex items-start gap-3 p-4 rounded-2xl border-2 border-gray-100 hover:border-orange-900 hover:bg-orange-50/30 transition group">
                <div class="bg-orange-100 text-orange-900 w-9 h-9 rounded-xl flex items-center justify-center font-black flex-shrink-0">2</div>
                <div class="min-w-0">
                    <p class="font-black text-sm text-gray-800">Compile online</p>
                    <p class="text-[11px] text-gray-500 mt-1">Upload semua gambar (sesuai urutan README), klik Start → Download targets.mind.</p>
                    <span class="inline-flex items-center text-[10px] text-orange-900 font-black uppercase tracking-widest mt-2 group-hover:gap-2 transition-all">
                        <i class="fa-solid fa-up-right-from-square mr-2"></i> MindAR Compiler
                    </span>
                </div>
            </a>

            <!-- Step 3 -->
            <form action="<?= base_url('admin/mindar/upload_targets_mind') ?>" method="POST" enctype="multipart/form-data"
                  class="flex items-start gap-3 p-4 rounded-2xl border-2 border-gray-100 hover:border-orange-900 hover:bg-orange-50/30 transition">
                <div class="bg-orange-100 text-orange-900 w-9 h-9 rounded-xl flex items-center justify-center font-black flex-shrink-0">3</div>
                <div class="min-w-0 flex-1">
                    <p class="font-black text-sm text-gray-800">Upload targets.mind</p>
                    <p class="text-[11px] text-gray-500 mt-1">File lama otomatis di-backup ke <code>.bak</code>.</p>
                    <div class="flex gap-2 mt-2">
                        <input type="file" name="targets_mind" accept=".mind" required
                               class="text-[10px] flex-1 min-w-0 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:bg-orange-100 file:text-orange-900 file:font-bold file:text-[10px]">
                        <button type="submit" class="bg-orange-900 text-white text-[10px] font-black uppercase tracking-widest px-3 py-1.5 rounded-lg hover:bg-orange-800">
                            Simpan
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-xl overflow-hidden border border-gray-100">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-gray-50 border-b">
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-gray-400">Idx</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-gray-400">Objek Wisata (FK)</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-gray-400">Marker (.jpg/.png)</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-gray-400">3D (.glb)</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-gray-400 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php if (empty($objek)): ?>
                    <tr><td colspan="5" class="px-6 py-10 text-center text-gray-400 font-bold text-sm">
                        Belum ada AR Objek. Klik <em>Tambah Objek AR</em> untuk mulai.
                    </td></tr>
                <?php else: foreach($objek as $o): ?>
                    <tr class="hover:bg-orange-50/30">
                        <td class="px-6 py-4 font-black text-orange-900 text-lg">#<?= (int)$o->target_index ?></td>
                        <td class="px-6 py-4">
                            <?php if (!empty($o->nama_id)): ?>
                                <p class="font-black text-gray-800"><?= htmlspecialchars($o->nama_id) ?></p>
                                <p class="text-[10px] font-bold text-orange-700 uppercase tracking-widest"><?= htmlspecialchars($o->kategori ?: '—') ?></p>
                            <?php else: ?>
                                <span class="text-red-600 text-xs font-bold italic">⚠ Belum ditautkan (objek_wisata_id NULL)</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 text-xs font-mono">
                            <?php if (!empty($o->marker_image)): ?>
                                <span class="bg-blue-50 text-blue-700 px-3 py-1 rounded-full"><i class="fa-solid fa-image mr-1"></i> <?= htmlspecialchars($o->marker_image) ?></span>
                            <?php else: ?>
                                <span class="text-gray-300 italic">tidak ada</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 text-xs font-mono">
                            <?php if (!empty($o->file_3d)): ?>
                                <span class="bg-emerald-50 text-emerald-700 px-3 py-1 rounded-full"><i class="fa-solid fa-cube mr-1"></i> <?= htmlspecialchars($o->file_3d) ?></span>
                            <?php else: ?>
                                <span class="text-gray-300 italic">tidak ada</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center space-x-2">
                                <button onclick='editObjek(<?= json_encode($o, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'
                                        class="bg-blue-50 text-blue-600 p-2 rounded-xl hover:bg-blue-600 hover:text-white transition">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <a href="<?= base_url('admin/mindar/hapus/'.$o->id) ?>"
                                   onclick="return confirm('Hapus AR Objek #<?= (int)$o->target_index ?>? File .mind + .glb akan dihapus juga.')"
                                   class="bg-red-50 text-red-600 p-2 rounded-xl hover:bg-red-600 hover:text-white transition">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>

    <p class="mt-4 text-[11px] text-gray-400 italic">
        <i class="fa-solid fa-circle-info mr-1"></i>
        Target Index harus cocok dengan urutan gambar saat kamu compile <code class="font-mono">targets.mind</code> di
        <a class="text-orange-700 underline" href="https://hiukim.github.io/mind-ar-js-doc/tools/compile" target="_blank">MindAR Compiler</a>.
        Setelah upload, replace <code class="font-mono">assets/targets.mind</code> dengan file gabungan.
    </p>
</div>


<!-- =========================================================
     MODAL: Tambah AR Objek
========================================================= -->
<div id="modalTambah" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="bg-white w-full max-w-2xl rounded-[2.5rem] p-8 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-black uppercase tracking-tighter">Tambah AR Objek</h2>
            <button onclick="closeModal('modalTambah')" class="text-gray-400 hover:text-gray-700"><i class="fa-solid fa-xmark text-xl"></i></button>
        </div>

        <form action="<?= base_url('admin/mindar/simpan') ?>" method="POST" enctype="multipart/form-data" class="space-y-4">

            <div>
                <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Tautkan ke Objek Wisata (FK)</label>
                <select name="objek_wisata_id" required
                        class="w-full bg-gray-50 p-3 rounded-xl border-2 border-gray-100 outline-none focus:border-orange-900 font-bold mt-1">
                    <option value="">— Pilih Objek Wisata —</option>
                    <?php foreach ($wisata_opts as $w): ?>
                        <option value="<?= $w->id ?>"><?= htmlspecialchars($w->nama_id) ?> &mdash; <?= htmlspecialchars($w->kategori) ?></option>
                    <?php endforeach; ?>
                </select>
                <p class="text-[10px] text-gray-400 mt-1 italic">Hanya menampilkan wisata yang belum punya entri AR.</p>
            </div>

            <div>
                <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Target Index (urutan di .mind)</label>
                <input type="number" name="target_index" min="0" required value="<?= (int) $next_index ?>"
                       class="w-full bg-gray-50 p-3 rounded-xl border-2 border-gray-100 outline-none focus:border-orange-900 font-bold mt-1">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Marker (.jpg / .png)</label>
                    <input type="file" name="marker_image" accept=".jpg,.jpeg,.png" required
                           class="w-full mt-1 text-xs file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 file:font-bold">
                </div>
                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Model 3D (.glb)</label>
                    <input type="file" name="file_3d" accept=".glb" required
                           class="w-full mt-1 text-xs file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:text-emerald-700 file:font-bold">
                </div>
            </div>

            <div class="flex space-x-2 pt-4">
                <button type="button" onclick="closeModal('modalTambah')" class="flex-1 bg-gray-100 p-4 rounded-2xl font-black uppercase text-xs">Batal</button>
                <button type="submit" class="flex-1 bg-orange-900 text-white p-4 rounded-2xl font-black uppercase text-xs hover:bg-orange-800">Simpan</button>
            </div>
        </form>
    </div>
</div>


<!-- =========================================================
     MODAL: Edit AR Objek
========================================================= -->
<div id="modalEdit" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="bg-white w-full max-w-2xl rounded-[2.5rem] p-8 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-black uppercase tracking-tighter">Edit AR Objek <span id="editTargetBadge" class="text-orange-700"></span></h2>
            <button onclick="closeModal('modalEdit')" class="text-gray-400 hover:text-gray-700"><i class="fa-solid fa-xmark text-xl"></i></button>
        </div>

        <form action="<?= base_url('admin/mindar/update') ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="id" id="edit_id">

            <div>
                <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Objek Wisata (FK)</label>
                <select name="objek_wisata_id" id="edit_objek_wisata_id" required
                        class="w-full bg-gray-50 p-3 rounded-xl border-2 border-gray-100 outline-none focus:border-orange-900 font-bold mt-1">
                    <?php foreach ($all_wisata as $w): ?>
                        <option value="<?= $w->id ?>"><?= htmlspecialchars($w->nama_id) ?> &mdash; <?= htmlspecialchars($w->kategori) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Target Index</label>
                <input type="number" name="target_index" id="edit_target_index" min="0" required
                       class="w-full bg-gray-50 p-3 rounded-xl border-2 border-gray-100 outline-none focus:border-orange-900 font-bold mt-1">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Marker (.jpg / .png)</label>
                    <p id="edit_marker_current" class="text-[10px] font-mono text-blue-700 mt-1"></p>
                    <input type="file" name="marker_image" accept=".jpg,.jpeg,.png"
                           class="w-full mt-1 text-xs file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 file:font-bold">
                    <p class="text-[10px] text-gray-400 mt-1 italic">Kosongkan untuk pertahankan gambar lama.</p>
                </div>
                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Model 3D (.glb)</label>
                    <p id="edit_glb_current" class="text-[10px] font-mono text-emerald-700 mt-1"></p>
                    <input type="file" name="file_3d" accept=".glb"
                           class="w-full mt-1 text-xs file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:text-emerald-700 file:font-bold">
                    <p class="text-[10px] text-gray-400 mt-1 italic">Kosongkan untuk pertahankan file lama.</p>
                </div>
            </div>

            <div class="flex space-x-2 pt-4">
                <button type="button" onclick="closeModal('modalEdit')" class="flex-1 bg-gray-100 p-4 rounded-2xl font-black uppercase text-xs">Batal</button>
                <button type="submit" class="flex-1 bg-orange-900 text-white p-4 rounded-2xl font-black uppercase text-xs hover:bg-orange-800">Update</button>
            </div>
        </form>
    </div>
</div>


<script>
function openModal(id)  { document.getElementById(id).classList.remove('hidden'); }
function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

function editObjek(o) {
    document.getElementById('edit_id').value           = o.id;
    document.getElementById('edit_target_index').value = o.target_index ?? 0;

    var sel = document.getElementById('edit_objek_wisata_id');
    if (o.objek_wisata_id) sel.value = String(o.objek_wisata_id);

    document.getElementById('editTargetBadge').textContent = '#' + (o.target_index ?? '?');
    document.getElementById('edit_marker_current').textContent = o.marker_image ? 'Saat ini: ' + o.marker_image : 'Belum ada gambar marker.';
    document.getElementById('edit_glb_current').textContent    = o.file_3d      ? 'Saat ini: ' + o.file_3d      : 'Belum ada file 3D.';

    openModal('modalEdit');
}
</script>
