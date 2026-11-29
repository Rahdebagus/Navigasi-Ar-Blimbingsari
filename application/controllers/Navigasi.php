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
            'title'         => 'Menu Utama Navigasi'
        ];
        
        $this->load->view('v_menu_utama', $data);
    }

    public function mulai() {
        $asal   = $this->input->post('asal', TRUE);
        $tujuan = $this->input->post('tujuan', TRUE);

        if (!$asal || !$tujuan) {
            $this->session->set_flashdata('error', 'Silakan pilih asal dan tujuan.');
            redirect('navigasi');
        }

        $waypoints = $this->M_Navigasi->get_rute($asal, $tujuan);

        if (empty($waypoints)) {
            // ... (pesan error tetap sama) ...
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