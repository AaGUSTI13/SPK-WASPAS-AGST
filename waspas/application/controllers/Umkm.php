<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Umkm extends CI_Controller // Nama kelas disesuaikan menjadi 'Umkm'
{

    public function __construct()
    {
        parent::__construct();
        login_timeout(); // Pastikan pengguna sudah login
        $this->load->model('Mumkm'); // Muat model Mumkm
        $this->load->model('Mdatakriteria'); // Muat model Mdatakriteria
        $this->load->library('session'); // Pastikan library session dimuat
        $this->load->helper('url'); // Pastikan helper URL dimuat untuk fungsi redirect()
        // Baris berikut dihapus karena log_message() adalah fungsi bawaan CI dan tidak memerlukan helper 'log'.
        // $this->load->helper('log'); // Muat helper log untuk debugging
    }

    /**
     * Menampilkan daftar semua UMKM dan nilai kriterianya.
     * URL: base_url()/data-umkm
     */
    function index()
    {
        $data['data_umkm'] = $this->Mumkm->get_data_umkm(); // Data dasar UMKM
        $data['data_umkm_nilai'] = $this->Mumkm->get_data_umkm_nilai(); // Data nilai kriteria UMKM
        // Pastikan path view ini benar: admin/content/umkm/index.php
        $isi = $this->template->display('admin/content/umkm/index', $data);
        $this->load->view('admin/vutama', $isi);
    }

    /**
     * Menambah data UMKM baru dan akun loginnya.
     * Menangani POST request dari form tambah UMKM.
     * URL: base_url()/data-umkm/add
     */
    function add()
    {
        if ($this->input->post()) {
            $nik = $this->input->post('nik');
            $nama = $this->input->post('nama');
            $password_login = $this->input->post('password'); // Asumsi nama input password di form adalah 'password'

            // 1. Cek apakah NIK sudah digunakan (sebagai username)
            if ($this->check_nik($nik)) {
                $this->session->set_flashdata('error', 'NIK (Username) sudah digunakan. Mohon gunakan NIK lain.');
                redirect('data-umkm'); // Redirect kembali ke daftar UMKM atau form tambah
                return; // Hentikan eksekusi
            }

            // 2. Siapkan data untuk tabel tb_alternatif (data dasar UMKM)
            $umkm_params = array(
                'nama' => $nama,
                'nik' => $nik,
                'ju' => $this->input->post('ju'), // Jenis Usaha
                'alamat' => $this->input->post('alamat'),
                'notelp' => $this->input->post('notelp')
            );

            // 3. Tambahkan data UMKM ke tabel tb_alternatif
            $id_umkm_baru = $this->Mumkm->add_umkm($umkm_params);

            if ($id_umkm_baru) {
                // 4. Siapkan data untuk akun login baru di tb_user
                $user_login_params = array(
                    'username' => $nik, // NIK sebagai username login
                    'password' => password_hash($password_login, PASSWORD_DEFAULT), // PENTING: HASH PASSWORD!
                    'nama' => $nama,
                    'status' => 1, // Asumsi status default aktif
                    'level' => 2 // <--- PENTING: PASTIKAN INI ADALAH LEVEL 2 UNTUK UMKM
                );

                // 5. Tambahkan akun login ke tabel tb_user
                $id_user_baru = $this->Mumkm->add_umkm_login($user_login_params);

                if ($id_user_baru) {
                    $this->session->set_flashdata('success', 'Data UMKM dan akun login berhasil ditambahkan!');
                    redirect('data-umkm');
                } else {
                    // Jika gagal membuat login, hapus data UMKM yang sudah terlanjur dibuat
                    $this->Mumkm->delete_umkm($id_umkm_baru); // Hapus UMKM dari tb_alternatif
                    $this->session->set_flashdata('error', 'Gagal membuat akun login UMKM. Data UMKM dibatalkan.');
                    redirect('data-umkm/add'); // Kembali ke form tambah
                }
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan data UMKM.');
                redirect('data-umkm/add'); // Kembali ke form tambah
            }
        } else {
            // Tampilkan form tambah UMKM (GET request)
            // Pastikan path view ini benar: admin/content/umkm/add.php atau add_umkm_form.php
            $isi = $this->template->display('admin/content/umkm/add', array()); // Sesuaikan dengan nama view Anda
            $this->load->view('admin/vutama', $isi);
        }
    }

    /**
     * Menambah nilai kriteria untuk UMKM.
     * Menangani POST request dari form tambah nilai kriteria UMKM.
     * URL: base_url()/data-umkm/addnilai
     */
    function addnilai()
    {
        if ($this->input->post()) {
            $id_umkm = $this->input->post('id_umkm');
            $params_nilai = array('id_umkm' => $id_umkm);

            // --- DEBUGGING: Log data yang diterima dari POST ---
            log_message('debug', 'POST data received in addnilai(): ' . print_r($this->input->post(), true));
            log_message('debug', 'id_umkm from POST: ' . $id_umkm);

            // Loop untuk mengambil nilai C1 sampai C7 dari input 'kriteria[]'
            // Pastikan nama input di view addnilai.php adalah 'kriteria[]'
            $kriteria_post = $this->input->post('kriteria');
            if (is_array($kriteria_post)) {
                $num = 1;
                foreach ($kriteria_post as $nilai_kriteria_id) {
                    $params_nilai['C' . $num++] = $nilai_kriteria_id;
                }
            } else {
                log_message('error', 'Input "kriteria" is not an array in addnilai(). Check form names.');
                $this->session->set_flashdata('error', 'Gagal menambahkan penilaian: Data kriteria tidak valid.');
                redirect('data-umkm/addnilai'); // Redirect kembali ke form addnilai
                return;
            }
            
            // --- DEBUGGING: Log parameter yang akan dikirim ke model ---
            log_message('debug', 'Parameters for add_umkm_nilai_kriteria: ' . print_r($params_nilai, true));

            // Panggil model untuk menyimpan data nilai kriteria
            $insert_id = $this->Mumkm->add_umkm_nilai_kriteria($params_nilai); // Metode baru di Mumkm

            if ($insert_id) {
                $this->session->set_flashdata('success', 'Data penilaian UMKM berhasil ditambahkan!');
                log_message('info', 'Data penilaian UMKM berhasil ditambahkan dengan ID: ' . $insert_id);
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan data penilaian UMKM ke database.');
                log_message('error', 'Gagal menambahkan data penilaian UMKM. Query error: ' . $this->db->error()['message']);
            }
            redirect('data-umkm');
        } else {
            // Tampilkan form tambah nilai kriteria (GET request)
            $arNilai = array();
            foreach ($this->Mumkm->get_data_umkm_nilai() as $key) {
                array_push($arNilai, $key['id_umkm']);
            }
            $data['arNilaii'] = $arNilai; // UMKM yang sudah memiliki nilai
            $data['data_umkm'] = $this->Mumkm->get_data_umkm(); // Semua UMKM
            $data['data_kriteria'] = $this->Mdatakriteria->get_data_kriteria(); // Semua kriteria
            // Pastikan path view ini benar: admin/content/umkm/addnilai.php
            $isi = $this->template->display('admin/content/umkm/addnilai', $data);
            $this->load->view('admin/vutama', $isi);
        }
    }

    /**
     * Mengedit data dasar UMKM (nama, alamat, dll).
     * Menangani GET (menampilkan form) dan POST (memproses update).
     * URL: base_url()/data-umkm/edit/{id_umkm}
     * @param int $id ID UMKM yang akan diedit.
     */
    function edit($id)
    {
        if ($this->input->post()) {
            $params = array(
                'nama' => $this->input->post('nama'),
                'ju' => $this->input->post('ju'),
                'alamat' => $this->input->post('alamat'),
                'notelp' => $this->input->post('notelp')
            );
            // Panggil model untuk update data UMKM
            $this->Mumkm->update_umkm($id, $params); // Metode baru di Mumkm

            $this->session->set_flashdata('success', 'Data UMKM berhasil diubah!');
            redirect('data-umkm');
        } else {
            $data['data_umkm'] = $this->Mumkm->get_data_umkm_id($id);
            if (empty($data['data_umkm'])) {
                show_404();
                return;
            }
            // Pastikan path view ini benar: admin/content/umkm/edit.php (untuk edit data dasar UMKM)
            $isi = $this->template->display('admin/content/umkm/edit', $data);
            $this->load->view('admin/vutama', $isi);
        }
    }

    /**
     * Mengedit nilai kriteria untuk UMKM tertentu.
     * Menangani GET (menampilkan form) dan POST (memproses update).
     * URL: base_url()/data-umkm/editnilai/{id_umkm_nilai}
     * @param int $id ID dari baris tb_umkm (id_umkm_nilai) yang akan diedit.
     */
    function edit_umkm_nilai($id_umkm_nilai)
    {
        if ($this->input->post()) {
            $params_nilai = array();
            // Loop untuk mengambil nilai C1 sampai C7 dari input form
            // Asumsi input form editnilai.php mengirim input dengan nama C1, C2, dst.
            for ($i = 1; $i <= 7; $i++) {
                $params_nilai['C' . $i] = $this->input->post('C' . $i);
            }
            // Tambahkan id_umkm jika diperlukan di update (tergantung skema DB)
            // Note: id_umkm_hidden digunakan di view editnilai.php
            $params_nilai['id_umkm'] = $this->input->post('id_umkm_hidden'); 

            // Panggil model untuk update data nilai kriteria
            $this->Mumkm->update_umkm_nilai_kriteria($id_umkm_nilai, $params_nilai); // Metode baru di Mumkm

            $this->session->set_flashdata('success', 'Data penilaian UMKM berhasil diubah!');
            redirect('data-umkm');
        } else {
            // Tampilkan form edit nilai kriteria (GET request)
            $data['data_umkm'] = $this->Mumkm->get_data_umkm(); // Semua UMKM
            $data['data_kriteria'] = $this->Mdatakriteria->get_data_kriteria(); // Semua kriteria
            $data['data_umkm_nilai'] = $this->Mumkm->get_data_umkm_nilai_id($id_umkm_nilai); // Nilai UMKM yang akan diedit

            if (empty($data['data_umkm_nilai'])) {
                show_404(); // Tampilkan 404 jika data tidak ditemukan
                return;
            }
            // Pastikan path view ini benar: admin/content/umkm/editnilai.php
            $isi = $this->template->display('admin/content/umkm/editnilai', $data);
            $this->load->view('admin/vutama', $isi);
        }
    }

    /**
     * Menghapus data dasar UMKM dan data terkait (login, nilai kriteria).
     * URL: base_url()/data-umkm/remove/{id_umkm}
     * @param int $id ID UMKM yang akan dihapus.
     */
    function remove($id)
    {
        $pdk = $this->Mumkm->get_data_umkm_id($id); // Ambil data UMKM berdasarkan ID
        if ($pdk) {
            $this->Mumkm->delete_umkm($id); // Hapus dari tb_alternatif
            $this->Mumkm->delete_umkm_login($pdk['nik']); // Hapus dari tb_user berdasarkan NIK
            $this->Mumkm->delete_umkm_nilai2($id); // Hapus nilai kriteria berdasarkan id_umkm
            $this->session->set_flashdata('success', 'Data UMKM berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Data UMKM tidak ditemukan.');
        }
        redirect('data-umkm'); // Redirect menggunakan helper CodeIgniter
    }

    /**
     * Menghapus data nilai kriteria UMKM berdasarkan id_umkm_nilai.
     * URL: base_url()/data-umkm/removenilai/{id_umkm_nilai}
     * @param int $id ID dari baris tb_umkm (id_umkm_nilai) yang akan dihapus.
     */
    function removenilai($id)
    {
        $this->Mumkm->delete_umkm_nilai($id); // Hapus dari tb_umkm berdasarkan id_umkm_nilai
        $this->session->set_flashdata('success', 'Data penilaian UMKM berhasil dihapus!');
        redirect('data-umkm'); // Redirect menggunakan helper CodeIgniter
    }

    /**
     * Mengambil data UMKM (NIK dan Nama) via AJAX.
     * URL: base_url()/data-umkm/ambil_data
     */
    function ambil_data()
    {
        if ($this->input->is_ajax_request() && $this->input->method() === 'post') {
            $id_umkm = $this->input->post('id_umkm', TRUE);

            if (!empty($id_umkm)) {
                $umkm_data = $this->Mumkm->get_data_umkm_id($id_umkm);

                if ($umkm_data) {
                    echo json_encode([
                        'status' => 'success',
                        'nik' => $umkm_data['nik'],
                        'nama' => $umkm_data['nama']
                    ]);
                } else {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Data UMKM tidak ditemukan untuk ID ini.'
                    ]);
                }
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'ID UMKM tidak valid.'
                ]);
            }
        } else {
            show_404(); // Tolak akses jika bukan permintaan AJAX POST
        }
    }

    /**
     * Memeriksa apakah NIK sudah ada di tabel tb_alternatif.
     * Digunakan untuk validasi unik NIK saat menambah UMKM.
     * @param string $nik NIK yang akan diperiksa.
     * @return bool True jika NIK sudah ada, false jika belum.
     */
    function check_nik($nik)
    {
        $this->db->where('nik', $nik);
        $query = $this->db->get('tb_alternatif');
        return $query->num_rows() > 0;
    }
}
