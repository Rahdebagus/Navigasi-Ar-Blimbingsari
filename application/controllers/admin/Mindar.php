<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property M_Mindar $M_Mindar
 * @property CI_Upload $upload
 * @property CI_Input $input
 */
class Mindar extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_Mindar');
        // Pastikan cek login di sini jika perlu
    }

    public function index() {
        $data['objek'] = $this->M_Mindar->get_all();
        $this->load->view('templates/header');
        $this->load->view('admin/mindar/index', $data);
        $this->load->view('templates/footer');
    }

    public function simpan() {
        $config['upload_path']   = './assets/models/';
        $config['allowed_types'] = 'glb|gltf';
        $config['max_size']      = 20480; // 20MB

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('file_3d')) {
            $fileData = $this->upload->data();
            $data = [
                'nama'         => $this->input->post('nama'),
                'subjudul'     => $this->input->post('subjudul'),
                'deskripsi'    => $this->input->post('deskripsi'),
                'target_index' => $this->input->post('target_index'),
                'file_3d'      => $fileData['file_name']
            ];
            $this->M_Mindar->insert($data);
        }
        redirect('admin/mindar');
    }

    public function update() {
        $id = $this->input->post('id');
        $old_data = $this->M_Mindar->get_by_id($id);
        
        $data = [
            'nama'         => $this->input->post('nama'),
            'subjudul'     => $this->input->post('subjudul'),
            'deskripsi'    => $this->input->post('deskripsi'),
            'target_index' => $this->input->post('target_index')
        ];

        // Jika ada file baru diupload
        if (!empty($_FILES['file_3d']['name'])) {
            $config['upload_path']   = './assets/models/';
            $config['allowed_types'] = 'glb|gltf';
            $this->load->library('upload', $config);
            
            if ($this->upload->do_upload('file_3d')) {
                $fileData = $this->upload->data();
                $data['file_3d'] = $fileData['file_name'];
                // Hapus file lama jika perlu: unlink('./assets/models/'.$old_data->file_3d);
            }
        }

        $this->M_Mindar->update($id, $data);
        redirect('admin/mindar');
    }

    public function hapus($id) {
        $this->M_Mindar->delete($id);
        redirect('admin/mindar');
    }
}