<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class clogin extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Muser');
        // --- BARIS BARU INI ---
        $this->load->model('Mloginlog'); // Memuat model Mloginlog yang baru dibuat
    }

    public function index()
    {
        if (!isset($_SESSION['login']))
            $_SESSION['login'] = 0;
        $_SESSION['success'] = 0;
        $this->load->view('vlogin');
    }

    public function auth()
    {
        $this->Muser->siteman();

        if ($_SESSION['login'] == 1) {
            // --- BARIS BARU INI ---
            // Catat log login setelah otentikasi berhasil
            $log_data = [
                'user_id'    => $_SESSION['id'],
                'username'   => $_SESSION['username'],
                'login_time' => date('Y-m-d H:i:s'),
                'ip_address' => $this->input->ip_address()
            ];
            $this->Mloginlog->save_login_log($log_data);

            redirect('chome');
        } else
            redirect('clogin');
    }

    public function login()
    {
        $this->user_model->login();
        $header = $this->header_model->get_config();
        $this->load->view('siteman', $header);
    }

    public function logout()
    {
        unset(
            $_SESSION['id'],
            $_SESSION['username'],
            $_SESSION['nama'],
            $_SESSION['status'],
            $_SESSION['login'],
            $_SESSION['level'],
            $_SESSION['no']
        );
        $this->session->sess_destroy();
        redirect('clogin');
    }

    public function flash()
    {
        $this->load->view('config');
    }
}
