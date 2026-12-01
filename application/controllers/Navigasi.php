<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property M_Navigasi $M_Navigasi
 * @property M_Mindar   $M_Mindar
 * @property CI_Input   $input
 */
class Navigasi extends CI_Controller {

    public function __construct() {
        parent::__construct();
        
        // Load resources
        $this->load->database(); 
        $this->load->library(['session', 'form_validation']);
        $this->load->helper(['url', 'form', 'language']);

        // Load Model
        $this->load->model('M_Navigasi');
    }

    public function index() {
        // Mengambil data melalui Model (lebih rapi)
        $data = [
            'lokasi_asal'   => $this->M_Navigasi->get_list_asal(),
            'lokasi_tujuan' => $this->M_Navigasi->get_list_tujuan(),
            'lokasi_objek'  => $this->M_Navigasi->get_lokasi_objek(),
            'title'         => 'Menu Utama Navigasi'
        ];

        $this->load->view('v_menu_utama', $data);
    }

    public function mulai() {
        $asal   = $this->input->post('asal', TRUE);
        $tujuan = $this->input->post('tujuan', TRUE);

        if (!$asal || !$tujuan) {
            $this->session->set_flashdata('error', get_text('Silakan pilih asal dan tujuan.', 'Please choose a start point and a destination.'));
            redirect('navigasi');
        }

        if ($asal === 'gps') {
            // Berangkat dari posisi GPS pengunjung yang sebenarnya
            $lat = filter_var($this->input->post('lat'), FILTER_VALIDATE_FLOAT);
            $lng = filter_var($this->input->post('lng'), FILTER_VALIDATE_FLOAT);

            if ($lat === false || $lng === false || abs($lat) > 90 || abs($lng) > 180) {
                $this->session->set_flashdata('error', get_text(
                    'Lokasi GPS Anda belum terdeteksi. Izinkan akses lokasi lalu coba lagi.',
                    'Your GPS location has not been detected yet. Allow location access and try again.'
                ));
                redirect('navigasi');
            }

            // Objek terdekat dari posisi sekarang dipakai sebagai titik awal rute
            $terdekat = null;
            $jarak_min = INF;
            foreach ($this->M_Navigasi->get_lokasi_objek() as $o) {
                $d = $this->jarak_meter($lat, $lng, $o->lat, $o->lng);
                if ($d < $jarak_min) { $jarak_min = $d; $terdekat = $o->id; }
            }

            $waypoints = [];
            if ($terdekat !== null && (string) $terdekat !== (string) $tujuan) {
                $waypoints = $this->M_Navigasi->get_rute($terdekat, $tujuan);
            }
            if (empty($waypoints)) {
                $waypoints = $this->M_Navigasi->get_rute_ke_tujuan($tujuan);
            }
            $asal = $terdekat !== null ? $terdekat : 'gps';
        } else {
            $waypoints = $this->M_Navigasi->get_rute($asal, $tujuan);
        }

        if (empty($waypoints)) {
            $this->session->set_flashdata('error', get_text(
                'Rute ke tujuan ini belum tersedia.',
                'A route to this destination is not available yet.'
            ));
            redirect('navigasi');
        } else {
            // AMBIL NAMA ASLI DARI ID
            $nama_tujuan = $this->M_Navigasi->get_nama_objek($tujuan);

            $data = [
                'waypoints'   => $waypoints,
                'nama_tujuan' => $nama_tujuan, // Kirim nama asli ke view
                'asal'        => $asal,
                'tujuan'      => $tujuan
            ];
            $this->load->view('v_navigasi_ar', $data);
        }
    }
    // Jarak dua koordinat dalam meter (rumus haversine)
    private function jarak_meter($lat1, $lng1, $lat2, $lng2) {
        $r = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;
        return $r * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

public function dummy_presisi() {
    $this->load->model('M_Mindar');

    $marker_file = 'targets.mind';
    $marker_path = FCPATH . 'assets/marker/' . $marker_file;

    $data['ar_objects'] = $this->M_Mindar->get_ar_objects();

    $data['mind_src'] = 'assets/marker/' . $marker_file;
    $data['mind_filename'] = $marker_file;
    $data['model_base'] = 'assets/pemandu/';

    $data['debug_ar'] = [
        'marker_path'   => $marker_path,
        'marker_exists' => file_exists($marker_path),
        'marker_size'   => file_exists($marker_path) ? filesize($marker_path) : 0,
        'total_data'    => count($data['ar_objects'])
    ];

    $this->load->view('dummy_presisi', $data);
}
}