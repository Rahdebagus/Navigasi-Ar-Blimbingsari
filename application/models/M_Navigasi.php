<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_Navigasi extends CI_Model {

    // Ambil daftar unik ID awal dan join ke tabel objek_wisata untuk ambil namanya
    public function get_list_asal() {
        return $this->db->select('rute_navigasi.titik_awal, objek_wisata.nama_id, objek_wisata.nama_eng')
                        ->from('rute_navigasi')
                        ->join('objek_wisata', 'objek_wisata.id = rute_navigasi.titik_awal')
                        ->distinct()
                        ->get()
                        ->result();
    }

    // Ambil daftar unik ID tujuan dan join ke tabel objek_wisata
    public function get_list_tujuan() {
        return $this->db->select('rute_navigasi.tujuan, objek_wisata.nama_id, objek_wisata.nama_eng')
                        ->from('rute_navigasi')
                        ->join('objek_wisata', 'objek_wisata.id = rute_navigasi.tujuan')
                        ->distinct()
                        ->get()
                        ->result();
    }

    public function get_rute($asal, $tujuan) {
        $this->db->where('titik_awal', $asal);
        $this->db->where('tujuan', $tujuan);
        $this->db->order_by('urutan', 'ASC');
        return $this->db->get('rute_navigasi')->result();
    }

    /**
     * Koordinat setiap objek wisata, diambil dari titik TERAKHIR rute yang
     * menuju objek tersebut (objek_wisata sendiri tidak menyimpan lat/lng).
     * Dipakai untuk peta "Lokasi Saat Ini" dan mencari objek terdekat dari GPS.
     */
    public function get_lokasi_objek() {
        $rows = $this->db->select('r.titik_awal, r.tujuan, r.urutan, r.lat, r.lng, ow.nama_id, ow.nama_eng')
                         ->from('rute_navigasi r')
                         ->join('objek_wisata ow', 'ow.id = r.tujuan')
                         ->where('r.lat IS NOT NULL', null, false)
                         ->where('r.lng IS NOT NULL', null, false)
                         ->order_by('r.tujuan', 'ASC')
                         ->order_by('r.titik_awal', 'ASC')
                         ->order_by('r.urutan', 'DESC')
                         ->get()
                         ->result();

        $lokasi = [];
        foreach ($rows as $r) {
            // Baris pertama per tujuan = titik terakhir dari rute pertama
            if (isset($lokasi[$r->tujuan])) continue;
            $lokasi[$r->tujuan] = (object) [
                'id'       => (int) $r->tujuan,
                'nama_id'  => $r->nama_id,
                'nama_eng' => $r->nama_eng,
                'lat'      => (float) $r->lat,
                'lng'      => (float) $r->lng,
            ];
        }
        return array_values($lokasi);
    }

    // Rute apa saja yang berakhir di $tujuan (dipakai saat berangkat dari GPS)
    public function get_rute_ke_tujuan($tujuan) {
        $row = $this->db->select_min('titik_awal')
                        ->where('tujuan', $tujuan)
                        ->get('rute_navigasi')
                        ->row();
        if (!$row || $row->titik_awal === null) return [];
        return $this->get_rute($row->titik_awal, $tujuan);
    }

    // Fungsi tambahan untuk mengambil nama satu objek saja (untuk tampilan di AR)
    public function get_nama_objek($id) {
        $query = $this->db->select('nama_id, nama_eng')->where('id', $id)->get('objek_wisata')->row();
        if (!$query) return "Lokasi";
        $CI = &get_instance();
        $lang = $CI->session->userdata('language') ?? 'indonesian';
        return ($lang === 'english') ? $query->nama_eng : $query->nama_id;
    }

    public function get_all_admin() {
        $this->db->select('rute_navigasi.*, w1.nama_id as nama_asal, w2.nama_id as nama_tujuan');
        $this->db->from('rute_navigasi');
        $this->db->join('objek_wisata w1', 'rute_navigasi.titik_awal = w1.id', 'left');
        $this->db->join('objek_wisata w2', 'rute_navigasi.tujuan = w2.id', 'left');
        $this->db->order_by('rute_navigasi.titik_awal', 'ASC');
        $this->db->order_by('rute_navigasi.urutan', 'ASC');
        return $this->db->get()->result();
    }

    public function insert($data) {
        return $this->db->insert('rute_navigasi', $data);
    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update('rute_navigasi', $data);
    }

    public function delete($id) {
        return $this->db->where('id', $id)->delete('rute_navigasi');
    }
}