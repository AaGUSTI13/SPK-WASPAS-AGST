<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Chome extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Pastikan fungsi ini mengarahkan ke login jika sesi tidak ada
        login_timeout(); 

        // Muat library dan model yang dibutuhkan
        $this->load->library('cfpdf');
        $this->load->model('Mumkm');
        $this->load->model('Mdatakriteria');
        $this->load->library('otherLibrary');
    }

    public function index()
    {
        $data = array(); // Inisialisasi array data yang akan dikirim ke view

        // Pastikan sesi level sudah ada dan benar sebelum melakukan pengecekan
        // Sebaiknya fungsi login_timeout() di helper Anda sudah menangani ini
        if (!isset($_SESSION['level'])) {
            redirect('clogin'); // Arahkan ke halaman login jika sesi tidak ada
            return; // Penting: Hentikan eksekusi setelah redirect
        }

        $user_level = $_SESSION['level']; // Ambil level pengguna dari sesi

        if ($user_level == 1) { // Logika untuk level 1 (Admin)
            // Data spesifik untuk Admin (contoh: statistik ringkasan)
            // Anda perlu memastikan metode-metode ini ada di model Mumkm dan Mdatakriteria
            // Contoh:
            $data['total_kriteria'] = $this->Mdatakriteria->count_all_kriteria(); // Method untuk menghitung total kriteria
            $data['total_umkm'] = $this->Mumkm->count_all_umkm(); // Method untuk menghitung total UMKM
            $data['umkm_belum_input_data'] = $this->Mumkm->count_umkm_belum_input_data(); // Method untuk menghitung UMKM yang belum input data

            // Muat view dashboard untuk Admin
            $isi = $this->template->display('admin/content/home/vhomepj', $data); // vhomepj adalah dashboard Admin
            $this->load->view('admin/vutama', $isi);

        } elseif ($user_level == 2) { // Logika untuk level 2 (UMKM)
            // Ambil data UMKM berdasarkan username
            $pdk = $this->Mumkm->get_data_umkm_username($_SESSION['username']);

            // === PENANGANAN KASUS UMKM BELUM TERDAFTAR / DATA KOSONG ===
            // Jika $pdk adalah null (tidak ada UMKM yang terkait dengan username ini),
            // maka kita tidak bisa mengakses $pdk['id_umkm'].
            // Berikan nilai default atau tangani jika tidak ada data.
            if ($pdk === null || empty($pdk)) {
                // Contoh penanganan: Tampilkan pesan error atau set data yang kosong
                $data['data_umkm'] = []; // Kosongkan data
                $data['data_kriteria'] = []; // Kosongkan data
                $data['data_umkm_nilai'] = []; // Kosongkan data
                $data['error_message'] = "Data UMKM untuk user ini belum ditemukan. Mohon lengkapi data profil.";
                $data['status_umkm'] = 'belum_terdaftar'; // Indikator untuk view

                // Atau tetap tampilkan view dengan data kosong dan pesan error
                $isi = $this->template->display('admin/content/umkm/umkm_get', $data); // Asumsi ini adalah dashboard UMKM
                $this->load->view('admin/vutama', $isi);
                return; // Hentikan eksekusi
            }
            // === AKHIR PENANGANAN KASUS UMKM BELUM TERDAFTAR ===

            // Jika $pdk ada, lanjutkan ambil data terkait
            $data['data_umkm_utama'] = $pdk; // Data UMKM utama (misal nama, alamat)
            $data['data_umkm'] = $this->Mumkm->get_data_umkm(); // Ambil semua data UMKM (mungkin untuk dropdown di form)
            $data['data_kriteria'] = $this->Mdatakriteria->get_data_kriteria(); // Ambil semua data kriteria
            
            // Sekarang $pdk pasti punya nilai, jadi $pdk['id_umkm'] aman diakses
            $data['data_umkm_nilai'] = $this->Mumkm->get_data_umkm_nilai_get($pdk['id_umkm']);
            
            // Set status apakah UMKM sudah mengisi nilai kriteria atau belum
            $data['status_umkm'] = empty($data['data_umkm_nilai']) ? 'belum_input_kriteria' : 'lengkap';

            // Muat view dashboard untuk UMKM
            $isi = $this->template->display('admin/content/umkm/umkm_get', $data);
            $this->load->view('admin/vutama', $isi);

        } else { // Logika untuk level selain 1 dan 2 (misal level 3, atau level yang tidak dikenal)
            // Muat view default atau pesan umum jika level tidak dikenali
            $isi = $this->template->display('admin/content/home/vhomepj'); // Default view jika tidak ada data spesifik
            $this->load->view('admin/vutama', $isi);
        }
    }

    function penerima_bantuan()
    {
        // Pembatasan akses: Hanya level 1 (Admin) yang bisa mengakses fungsi ini
        if ($this->session->userdata('level') != 1) {
            redirect('Chome'); // Arahkan kembali ke beranda jika tidak diizinkan
            return;
        }

        $data['data_umkm'] = $this->Mumkm->get_data_umkm();
        $data['data_umkm_nilai'] = $this->Mumkm->get_data_umkm_nilai();

        // Pastikan $data['data_umkm_nilai'] tidak kosong sebelum loop
        if (empty($data['data_umkm_nilai'])) {
            $data['data_umkm_hasil'] = []; // Set array kosong jika tidak ada data
            $isi = $this->template->display('admin/content/umkm/daftar_penerima', $data);
            $this->load->view('admin/vutama', $isi);
            return; // Hentikan eksekusi
        }

        // Bobot kriteria (SANGAT DISARANKAN untuk mengambil bobot ini dari database)
        $c1 = 0.37;
        $c2 = 0.23;
        $c3 = 0.16;
        $c4 = 0.11;
        $c5 = 0.07;
        $c6 = 0.04;
        $c7 = 0.02;

        $arHasil = array();
        foreach ($data['data_umkm_nilai'] as $nilai_umkm_item) {
            // Ambil nilai numerik dari setiap kriteria dengan penanganan null
            $h1_data = isset($nilai_umkm_item['C1']) ? $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai_umkm_item['C1']) : null;
            $h2_data = isset($nilai_umkm_item['C2']) ? $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai_umkm_item['C2']) : null;
            $h3_data = isset($nilai_umkm_item['C3']) ? $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai_umkm_item['C3']) : null;
            $h4_data = isset($nilai_umkm_item['C4']) ? $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai_umkm_item['C4']) : null;
            $h5_data = isset($nilai_umkm_item['C5']) ? $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai_umkm_item['C5']) : null;
            $h6_data = isset($nilai_umkm_item['C6']) ? $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai_umkm_item['C6']) : null;
            $h7_data = isset($nilai_umkm_item['C7']) ? $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai_umkm_item['C7']) : null;

            // Pastikan nilai numerik ada dan bagi 100 (normalisasi)
            $h1 = isset($h1_data['nilai']) ? $h1_data['nilai'] / 100 : 0;
            $h2 = isset($h2_data['nilai']) ? $h2_data['nilai'] / 100 : 0;
            $h3 = isset($h3_data['nilai']) ? $h3_data['nilai'] / 100 : 0;
            $h4 = isset($h4_data['nilai']) ? $h4_data['nilai'] / 100 : 0;
            $h5 = isset($h5_data['nilai']) ? $h5_data['nilai'] / 100 : 0;
            $h6 = isset($h6_data['nilai']) ? $h6_data['nilai'] / 100 : 0;
            $h7 = isset($h7_data['nilai']) ? $h7_data['nilai'] / 100 : 0;

            // Rumus WASPAS
            $rumus = ((0.5) * (($h1 * $c1) + ($h2 * $c2) + ($h3 * $c3) + ($h4 * $c4) + ($h5 * $c5) + ($h6 * $c6) + ($h7 * $c7)))
                   + ((0.5) * ((pow($h1, $c1)) * (pow($h2, $c2)) * (pow($h3, $c3)) * (pow($h4, $c4)) * (pow($h5, $c5)) * (pow($h6, $c6)) * (pow($h7, $c7))));

            array_push($arHasil, array(
                "nilai" => round($rumus, 4), // Pembulatan 4 angka di belakang koma untuk presisi
                "id_umkm" => $nilai_umkm_item['id_umkm']
            ));
        }

        // Urutkan hasil secara descending berdasarkan nilai WASPAS
        usort($arHasil, function($a, $b) {
            return $b['nilai'] <=> $a['nilai'];
        });

        $data['data_umkm_hasil'] = $arHasil;
        $isi = $this->template->display('admin/content/umkm/daftar_penerima', $data);
        $this->load->view('admin/vutama', $isi);
    }
}
