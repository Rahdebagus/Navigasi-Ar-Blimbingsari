<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_Input $input
 */
class Auth extends CI_Controller {

    // Fungsi utama yang dipanggil saat akses: localhost/projek/auth
    public function index()
    {
        // Jika sudah login, lempar ke dashboard
        if($this->session->userdata('status') == "logged_in"){
            redirect(base_url("admin/dashboard"));
        }

        // Tampilkan halaman login dari folder views
        $this->load->view('login_view');
    }

    // Fungsi untuk proses pengecekan login
    public function login_process()
    {
        $username = trim((string) $this->input->post('username'));
        $password = (string) $this->input->post('password');

        // Akun admin disimpan di tabel `users` (password berupa hash bcrypt).
        // Buat / ganti password lewat terminal:
        //   C:\xampp\php\php.exe scripts\set_password.php admin
        $user = null;
        if ($username !== '' && $password !== '') {
            $user = $this->db->get_where('users', array('username' => $username), 1)->row();
        }

        if ($user && password_verify($password, $user->password)) {

            // Cegah session fixation: ganti session ID setelah login berhasil
            $this->session->sess_regenerate(TRUE);

            $data_session = array(
                'username' => $user->username,
                'status' => "logged_in"
            );

            $this->session->set_userdata($data_session);
            redirect(base_url("admin/dashboard"));

        } else {
            $this->session->set_flashdata('error', 'Username atau Password Salah!');
            redirect(base_url('auth'));
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect(base_url('auth'));
    }
}