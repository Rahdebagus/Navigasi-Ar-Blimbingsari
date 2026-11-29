<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder $db
 */
class M_Mindar extends CI_Model {

    /* === Admin listings === */

    public function get_all() {
        return $this->db
            ->select('mo.*, ow.nama_id, ow.nama_eng, ow.kategori, ow.gambar')
            ->from('mindar_objek mo')
            ->join('objek_wisata ow', 'ow.id = mo.objek_wisata_id', 'left')
            ->order_by('mo.target_index', 'ASC')
            ->get()->result();
    }

    public function get_by_id($id) {
        return $this->db
            ->select('mo.*, ow.nama_id, ow.nama_eng, ow.kategori, ow.gambar')
            ->from('mindar_objek mo')
            ->join('objek_wisata ow', 'ow.id = mo.objek_wisata_id', 'left')
            ->where('mo.id', $id)
            ->get()->row();
    }

    /* === Runtime data for dummy_presisi.php === */

    public function get_ar_objects() {
        return $this->db
            ->select('mo.target_index,
                      mo.file_3d AS model_3d,
                      mo.marker_image,
                      ow.id AS objek_wisata_id,
                      ow.nama_id, ow.nama_eng,
                      ow.deskripsi_id, ow.deskripsi_eng,
                      ow.filosofi_id, ow.filosofi_eng,
                      ow.kategori, ow.gambar')
            ->from('mindar_objek mo')
            ->join('objek_wisata ow', 'ow.id = mo.objek_wisata_id', 'inner')
            ->where('mo.file_3d IS NOT NULL', null, false)
            ->where("mo.file_3d <> ''", null, false)
            ->order_by('mo.target_index', 'ASC')
            ->get()->result();
    }

    /* === CRUD === */

    public function insert($data) { return $this->db->insert('mindar_objek', $data); }
    public function update($id, $data) { return $this->db->where('id', $id)->update('mindar_objek', $data); }
    public function delete($id) { return $this->db->where('id', $id)->delete('mindar_objek'); }

    /**
     * Berapa baris yang masih memakai nilai file di kolom tertentu
     * (opsional kecualikan satu id). Dipakai agar file fisik yang
     * di-share beberapa baris tidak ikut terhapus. $column adalah
     * literal tepercaya dari controller ('file_3d' / 'marker_image').
     */
    public function count_refs($column, $value, $exclude_id = null) {
        if ($value === null || $value === '') return 0;
        $this->db->where($column, $value);
        if ($exclude_id !== null) $this->db->where('id !=', (int) $exclude_id);
        return (int) $this->db->count_all_results('mindar_objek');
    }

    /* === Helpers === */

    public function get_unlinked_wisata() {
        return $this->db
            ->select('ow.id, ow.nama_id, ow.kategori, ow.gambar')
            ->from('objek_wisata ow')
            ->where('ow.id NOT IN (SELECT objek_wisata_id FROM mindar_objek WHERE objek_wisata_id IS NOT NULL)', null, false)
            ->order_by('ow.nama_id', 'ASC')
            ->get()->result();
    }

    public function get_all_wisata() {
        return $this->db->select('id, nama_id, kategori')->order_by('nama_id', 'ASC')->get('objek_wisata')->result();
    }

    public function get_next_target_index() {
        $row = $this->db->select_max('target_index')->get('mindar_objek')->row();
        return ($row && $row->target_index !== null) ? (int) $row->target_index + 1 : 0;
    }

    /**
     * Compile assets/marker_sources/<marker_image> for every DB row (in
     * target_index ASC order) into a single assets/marker/targets.mind
     * by invoking scripts/build_targets.js via Node.
     *
     * Returns ['ok' => bool, 'count' => int, 'size' => int, 'error' => string, 'log' => string].
     */
    public function rebuild_targets_mind() {
        $base       = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR;
        $sources    = $base . 'assets' . DIRECTORY_SEPARATOR . 'marker_sources' . DIRECTORY_SEPARATOR;
        $out_dir    = $base . 'assets' . DIRECTORY_SEPARATOR . 'marker' . DIRECTORY_SEPARATOR;
        $script     = $base . 'scripts' . DIRECTORY_SEPARATOR . 'build_targets.js';
        $output     = $out_dir . 'targets.mind';

        if (!is_dir($out_dir)) @mkdir($out_dir, 0777, true);
        if (!file_exists($script)) {
            return ['ok' => false, 'error' => "Node script tidak ditemukan: {$script}"];
        }

        // Gather marker_image paths in target_index order
        $rows = $this->db
            ->where('marker_image IS NOT NULL', null, false)
            ->where("marker_image <> ''", null, false)
            ->order_by('target_index', 'ASC')
            ->get('mindar_objek')->result();

        $inputs = [];
        foreach ($rows as $r) {
            $img = $sources . $r->marker_image;
            if (!file_exists($img)) {
                return ['ok' => false, 'error' => "marker_image hilang: assets/marker_sources/{$r->marker_image} (row id={$r->id}, target_index={$r->target_index})"];
            }
            $inputs[] = $img;
        }

        if (empty($inputs)) {
            return ['ok' => false, 'error' => 'Tidak ada marker_image di database. Upload gambar marker dulu di setiap row.'];
        }

        // Backup existing targets.mind
        if (file_exists($output)) {
            @copy($output, $output . '.bak');
        }

        // Build the shell-safe command:  node "<script>" -o "<out>" -i "<img1>" "<img2>" ...
        $node = $this->resolve_node_binary();
        if (!$node) {
            return ['ok' => false, 'error' => 'Node.js tidak ditemukan di PATH. Install Node lalu coba lagi.'];
        }

        $cmd = escapeshellarg($node) . ' ' . escapeshellarg($script)
             . ' -o ' . escapeshellarg($output)
             . ' -i';
        foreach ($inputs as $in) {
            $cmd .= ' ' . escapeshellarg($in);
        }
        $cmd .= ' 2>&1';

        // mind-ar without tfjs-node native backend can take minutes per image.
        // Lift PHP's execution + socket timeouts so the compile isn't cut off.
        @set_time_limit(0);
        @ini_set('max_execution_time', '0');
        @ini_set('default_socket_timeout', '900');
        ignore_user_abort(true);

        $log  = [];
        $code = 0;
        @exec($cmd, $log, $code);

        if ($code !== 0 || !file_exists($output) || filesize($output) < 20) {
            // restore backup if compile failed
            if (file_exists($output . '.bak')) {
                @copy($output . '.bak', $output);
            }
            return [
                'ok'    => false,
                'error' => 'Node compile gagal (exit ' . $code . '). Cek log Node di bawah.',
                'log'   => implode("\n", $log),
            ];
        }

        return [
            'ok'    => true,
            'count' => count($inputs),
            'size'  => filesize($output),
            'log'   => implode("\n", $log),
        ];
    }

    private function resolve_node_binary() {
        // Try plain "node" first, then common Windows install locations.
        $candidates = ['node'];
        if (DIRECTORY_SEPARATOR === '\\') {
            $candidates = array_merge($candidates, [
                'C:\\Program Files\\nodejs\\node.exe',
                'C:\\Program Files (x86)\\nodejs\\node.exe',
            ]);
        }
        foreach ($candidates as $c) {
            $probe = ($c === 'node')
                ? @shell_exec((DIRECTORY_SEPARATOR === '\\' ? 'where ' : 'which ') . 'node 2>&1')
                : (file_exists($c) ? $c : null);
            if (!empty($probe)) {
                $line = trim(strtok($probe, "\n"));
                if ($line && (file_exists($line) || $c === 'node')) return $c === 'node' ? 'node' : $c;
            }
        }
        return null;
    }
}
