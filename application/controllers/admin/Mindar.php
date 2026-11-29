<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property M_Mindar $M_Mindar
 * @property CI_Upload $upload
 * @property CI_Input $input
 * @property CI_Session $session
 */
class Mindar extends CI_Controller {

    private $img_path = './assets/marker_sources/';   // jpg/jpeg/png originals
    private $glb_path = './assets/pemandu/';          // .glb 3D models

    public function __construct() {
        parent::__construct();
        $this->load->model('M_Mindar');
        $this->load->library('session');
        // Wajib login (konsisten dengan controller admin lain).
        if ($this->session->userdata('status') != 'logged_in') {
            redirect(base_url('auth'));
        }
    }

    public function index() {
        $data['objek']         = $this->M_Mindar->get_all();
        $data['wisata_opts']   = $this->M_Mindar->get_unlinked_wisata();
        $data['all_wisata']    = $this->M_Mindar->get_all_wisata();
        $data['next_index']    = $this->M_Mindar->get_next_target_index();
        
        // Get targets.mind file status
        $mind_path = FCPATH . 'assets' . DIRECTORY_SEPARATOR . 'marker' . DIRECTORY_SEPARATOR . 'targets.mind';
        $data['mind_file_exists'] = is_file($mind_path);
        $data['mind_file_size']   = $data['mind_file_exists'] ? filesize($mind_path) : 0;
        $data['mind_file_date']   = $data['mind_file_exists'] ? filemtime($mind_path) : null;
        $data['mind_file_path']   = 'assets/marker/targets.mind';
        
        $this->load->view('templates/header');
        $this->load->view('admin/mindar/index', $data);
        $this->load->view('templates/footer');
    }

    public function simpan() {
        $objek_wisata_id = (int) $this->input->post('objek_wisata_id');
        $target_index    = $this->input->post('target_index', TRUE);

        if (!$objek_wisata_id || $target_index === null || $target_index === '') {
            $this->session->set_flashdata('error', 'Pilih Objek Wisata dan isi Target Index.');
            redirect('admin/mindar');
            return;
        }

        $img_name = $this->upload_file('marker_image', $this->img_path, 'jpg|jpeg|png');
        $glb_name = $this->upload_file('file_3d',      $this->glb_path, 'glb');

        if (!$glb_name) {
            $this->session->set_flashdata('error', 'Upload .glb gagal: ' . $this->upload->display_errors('', ''));
            redirect('admin/mindar');
            return;
        }

        $this->M_Mindar->insert([
            'objek_wisata_id' => $objek_wisata_id,
            'target_index'    => (int) $target_index,
            'file_3d'         => $glb_name,
            'marker_image'    => $img_name ?: null,
        ]);

        $this->session->set_flashdata('success', 'AR Objek ditambahkan. Klik "Rebuild targets.mind" untuk meng-compile marker.');
        redirect('admin/mindar');
    }

    public function update() {
        $id = (int) $this->input->post('id');
        if (!$id) { redirect('admin/mindar'); return; }

        $old  = $this->M_Mindar->get_by_id($id);
        $data = [
            'objek_wisata_id' => (int) $this->input->post('objek_wisata_id') ?: ($old ? $old->objek_wisata_id : null),
            'target_index'    => (int) $this->input->post('target_index'),
        ];

        if (!empty($_FILES['file_3d']['name'])) {
            $new = $this->upload_file('file_3d', $this->glb_path, 'glb');
            if ($new) {
                $data['file_3d'] = $new;
                if ($old && !empty($old->file_3d) && $old->file_3d !== $new) {
                    $this->maybe_delete_file($this->glb_path, $old->file_3d, 'file_3d', $id);
                }
            }
        }

        if (!empty($_FILES['marker_image']['name'])) {
            $new = $this->upload_file('marker_image', $this->img_path, 'jpg|jpeg|png');
            if ($new) {
                $data['marker_image'] = $new;
                if ($old && !empty($old->marker_image) && $old->marker_image !== $new) {
                    $this->maybe_delete_file($this->img_path, $old->marker_image, 'marker_image', $id);
                }
            }
        }

        $this->M_Mindar->update($id, $data);
        $this->session->set_flashdata('success', 'AR Objek diperbarui. Klik "Rebuild targets.mind" untuk meng-compile ulang.');
        redirect('admin/mindar');
    }

    public function hapus($id) {
        $row = $this->M_Mindar->get_by_id($id);
        if ($row) {
            // Hapus baris dulu, lalu buang file fisiknya jika sudah tak dipakai baris lain.
            $this->M_Mindar->delete($id);
            $this->maybe_delete_file($this->glb_path, $row->file_3d,      'file_3d');
            $this->maybe_delete_file($this->img_path, $row->marker_image, 'marker_image');
            $this->session->set_flashdata('success', 'AR Objek dihapus. Klik "Rebuild targets.mind" untuk meng-compile ulang.');
        }
        redirect('admin/mindar');
    }

    /**
     * Rebuild assets/marker/targets.mind by running the Node compiler
     * over every row's marker_image, ordered by target_index ASC.
     */
    public function rebuild() {
        $result = $this->M_Mindar->rebuild_targets_mind();

        if (!empty($result['ok'])) {
            $this->session->set_flashdata('success',
                "targets.mind berhasil di-compile ({$result['count']} marker, " .
                number_format($result['size'] / 1024, 1) . " KB)."
            );
        } else {
            $this->session->set_flashdata('error',
                'Rebuild gagal: ' . htmlspecialchars($result['error'] ?? 'unknown')
            );
        }
        redirect('admin/mindar');
    }

    /**
     * Stream a ZIP of every marker_image referenced by the DB (in
     * target_index order). Lets the admin grab everything for the
     * online MindAR compiler in one click.
     */
    public function download_sources_zip() {
        $rows = $this->M_Mindar->get_all();

        $files = [];   // [target_index_padded_filename => fullpath]
        foreach ($rows as $r) {
            if (empty($r->marker_image)) continue;
            $src = rtrim($this->img_path, '/\\') . DIRECTORY_SEPARATOR . $r->marker_image;
            if (!file_exists($src)) continue;
            // Prefix with target_index so the online compiler sorts them right.
            $ext  = pathinfo($r->marker_image, PATHINFO_EXTENSION);
            $name = sprintf('%02d_%s.%s', (int)$r->target_index,
                            preg_replace('/[^A-Za-z0-9_\-]/', '_', pathinfo($r->marker_image, PATHINFO_FILENAME)),
                            $ext);
            $files[$name] = $src;
        }

        if (empty($files)) {
            $this->session->set_flashdata('error', 'Tidak ada marker_image untuk di-zip. Upload gambar marker dulu.');
            redirect('admin/mindar');
            return;
        }

        if (!class_exists('ZipArchive')) {
            $this->session->set_flashdata('error', 'Ekstensi PHP "ZipArchive" tidak aktif. Aktifkan di php.ini lalu restart Apache.');
            redirect('admin/mindar');
            return;
        }

        $tmp = tempnam(sys_get_temp_dir(), 'msrc_') . '.zip';
        $zip = new ZipArchive();
        if ($zip->open($tmp, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            $this->session->set_flashdata('error', 'Gagal membuat file ZIP.');
            redirect('admin/mindar');
            return;
        }

        // Embed a README so the user remembers the upload order.
        $readme  = "Upload these images to https://hiukim.github.io/mind-ar-js-doc/tools/compile\n";
        $readme .= "IN THIS EXACT ORDER (the filename prefix is the target_index):\n\n";
        foreach (array_keys($files) as $name) { $readme .= "  - " . $name . "\n"; }
        $zip->addFromString('README.txt', $readme);

        foreach ($files as $name => $path) {
            $zip->addFile($path, $name);
        }
        $zip->close();

        $download = 'marker_sources_' . date('Ymd_His') . '.zip';
        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="' . $download . '"');
        header('Content-Length: ' . filesize($tmp));
        header('Cache-Control: no-cache, must-revalidate');
        readfile($tmp);
        @unlink($tmp);
        exit;
    }

    /**
     * Accept the compiled targets.mind back from the admin (after
     * compiling externally). Backs up the existing file first.
     */
    public function upload_targets_mind() {
        if (empty($_FILES['targets_mind']['name']) || empty($_FILES['targets_mind']['tmp_name'])) {
            $this->session->set_flashdata('error', 'Pilih file targets.mind dulu.');
            redirect('admin/mindar');
            return;
        }

        $ext = strtolower(pathinfo($_FILES['targets_mind']['name'], PATHINFO_EXTENSION));
        if ($ext !== 'mind') {
            $this->session->set_flashdata('error', 'File harus berekstensi .mind');
            redirect('admin/mindar');
            return;
        }
        if ($_FILES['targets_mind']['size'] < 20) {
            $this->session->set_flashdata('error', 'File terlalu kecil — bukan .mind valid.');
            redirect('admin/mindar');
            return;
        }
        if ($_FILES['targets_mind']['size'] > 50 * 1024 * 1024) {
            $this->session->set_flashdata('error', 'File > 50MB, kemungkinan salah pilih.');
            redirect('admin/mindar');
            return;
        }

        $marker_dir = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'marker' . DIRECTORY_SEPARATOR;
        if (!is_dir($marker_dir)) @mkdir($marker_dir, 0777, true);

        $target  = $marker_dir . 'targets.mind';

        // Backup the old one
        if (file_exists($target)) {
            @copy($target, $target . '.bak');
        }

        if (!move_uploaded_file($_FILES['targets_mind']['tmp_name'], $target)) {
            $this->session->set_flashdata('error', 'Gagal menyimpan targets.mind.');
            redirect('admin/mindar');
            return;
        }

        $size = filesize($target);
        $this->session->set_flashdata('success',
            'targets.mind diunggah (' . number_format($size / 1024, 1) . ' KB). File lama di-backup ke targets.mind.bak.'
        );
        redirect('admin/mindar');
    }

    /**
     * Bersih-bersih: hapus file di assets/pemandu (*.glb) dan
     * assets/marker_sources (gambar) yang TIDAK terdaftar di mindar_objek.
     * Hanya via POST (tombol berkonfirmasi di dashboard).
     */
    public function cleanup_unused() {
        if ($this->input->method(true) !== 'POST') { redirect('admin/mindar'); return; }

        // Kumpulkan nama file yang masih dipakai DB (case-insensitive).
        $used_glb = []; $used_marker = [];
        foreach ($this->M_Mindar->get_all() as $r) {
            if (!empty($r->file_3d))      $used_glb[strtolower($r->file_3d)]         = true;
            if (!empty($r->marker_image)) $used_marker[strtolower($r->marker_image)] = true;
        }

        $deleted = array_merge(
            $this->sweep_dir($this->glb_path, ['glb'],              $used_glb),
            $this->sweep_dir($this->img_path, ['jpg', 'jpeg', 'png'], $used_marker)
        );

        $this->session->set_flashdata('success', empty($deleted)
            ? 'Tidak ada file tak terpakai. Semua sudah bersih.'
            : 'Dibersihkan ' . count($deleted) . ' file tak terpakai: ' . implode(', ', $deleted) . '.');
        redirect('admin/mindar');
    }

    /* ------------------------------------------------------------ */

    /**
     * Hapus file fisik HANYA bila tidak ada baris mindar_objek lain yang
     * masih memakai nama file tersebut. Mencegah file yang di-share oleh
     * beberapa objek ikut terhapus saat salah satu objek dihapus/diganti.
     *
     * @param string   $dir        folder file (glb_path / img_path)
     * @param string   $filename   nama file di DB (file_3d / marker_image)
     * @param string   $column     kolom DB yang dicek ('file_3d' / 'marker_image')
     * @param int|null $exclude_id id baris yang sedang diproses (dikecualikan)
     */
    private function maybe_delete_file($dir, $filename, $column, $exclude_id = null) {
        if (empty($filename)) return;
        if ($this->M_Mindar->count_refs($column, $filename, $exclude_id) > 0) return; // masih dipakai
        $full = rtrim($dir, '/\\') . DIRECTORY_SEPARATOR . $filename;
        if (is_file($full)) @unlink($full);
    }

    /**
     * Hapus file di $dir yang berekstensi $exts tetapi tidak terdaftar di
     * $used (kunci = nama file lowercase). Hanya file langsung (bukan
     * subfolder). Mengembalikan daftar nama file yang terhapus.
     */
    private function sweep_dir($dir, array $exts, array $used) {
        $removed = [];
        $dir = rtrim($dir, '/\\') . DIRECTORY_SEPARATOR;
        if (!is_dir($dir)) return $removed;
        foreach (scandir($dir) as $f) {
            if ($f === '.' || $f === '..') continue;
            $full = $dir . $f;
            if (!is_file($full)) continue;                        // lewati subfolder
            $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
            if (!in_array($ext, $exts, true)) continue;           // hanya tipe target
            if (isset($used[strtolower($f)])) continue;           // masih dipakai
            if (@unlink($full)) $removed[] = $f;
        }
        return $removed;
    }

    private function upload_file($field, $path, $allowed) {
        if (empty($_FILES[$field]['name']) || empty($_FILES[$field]['tmp_name'])) return false;
        if (!is_dir($path)) @mkdir($path, 0777, true);

        $this->load->library('upload');
        $this->upload->initialize([
            'upload_path'   => $path,
            'allowed_types' => $allowed,
            'max_size'      => 30720,
            'encrypt_name'  => false,
            'overwrite'     => false,
        ]);

        if ($this->upload->do_upload($field)) {
            return $this->upload->data('file_name');
        }

        // Extension-only fallback (handles browsers that send weird MIMEs).
        $ext        = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
        $allowed_ex = array_map('strtolower', explode('|', $allowed));
        if (!in_array($ext, $allowed_ex, true)) return false;
        if ($_FILES[$field]['size'] > 30 * 1024 * 1024) return false;

        $base  = preg_replace('/[^A-Za-z0-9_\-]/', '_', pathinfo($_FILES[$field]['name'], PATHINFO_FILENAME));
        $final = $base . '.' . $ext;
        $i     = 1;
        while (file_exists($path . $final)) { $final = $base . '_' . $i++ . '.' . $ext; }

        return move_uploaded_file($_FILES[$field]['tmp_name'], $path . $final) ? $final : false;
    }
}
