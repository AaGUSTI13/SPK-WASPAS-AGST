<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cdata_kriteria extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        // Pastikan fungsi login_timeout() ada dan berfungsi dengan benar
        login_timeout(); 
        $this->load->model('Mdatakriteria'); // Muat model Mdatakriteria
        $this->load->library('session'); // Pastikan library session dimuat
        $this->load->helper('url'); // Pastikan helper URL dimuat untuk fungsi redirect()
        // Muat model Madmin hanya jika diperlukan oleh metode profil(), atau muat di sini jika sering digunakan
        // $this->load->model('Madmin'); 
    }

    /**
     * Memuat halaman daftar kriteria utama dan pilihan nilainya.
     * URL: base_url()/data-kriteria
     */
    public function index()
    {
        // Mengambil semua data kriteria utama dari database melalui model
        $data['data'] = $this->Mdatakriteria->get_data_kriteria(); 

        // Memuat tampilan utama (admin/vutama) dan menyisipkan konten kriteria
        // Pastikan 'admin/content/data_kriteria/index' adalah path yang benar ke view Anda
        $isi = $this->template->display('admin/content/data_kriteria/index', $data); 
        $this->load->view('admin/vutama', $isi);
    }

    /**
     * Metode untuk menampilkan profil admin.
     * URL: base_url()/data-kriteria/profil
     */
    public function profil()
    {
        // Pastikan model Madmin dimuat jika belum di __construct()
        $this->load->model('Madmin'); 
        $data['dataadmin'] = $this->Madmin->get_data_id($this->session->userdata('id'));
        $isi = $this->template->display('admin/content/admin/profil', $data);
        $this->load->view('admin/vutama', $isi);
    }

    /**
     * Metode untuk mengedit pilihan nilai kriteria.
     * Menangani GET (menampilkan form) dan POST (memproses update).
     * URL: base_url()/data-kriteria/edit/{id_nilai_kriteria}
     * @param int $id_nilai_kriteria ID dari pilihan nilai kriteria yang akan diedit.
     */
    public function edit($id_nilai_kriteria)
    {
        if ($this->input->post()) {
            // Jika form disubmit (POST request)
            $params = array(
                'pilihan' => $this->input->post('pilihan'),
                'nilai' => $this->input->post('nilai')
            );
            // Memanggil metode update_nilai_kriteria dari model Mdatakriteria
            $this->Mdatakriteria->update_nilai_kriteria($id_nilai_kriteria, $params);
            $this->session->set_flashdata('success', 'Pilihan kriteria berhasil diubah!');
            redirect('data-kriteria');
        } else {
            // Jika halaman diakses langsung (GET request)
            $data['datanilai'] = $this->Mdatakriteria->get_data_nilai_kriteria_id($id_nilai_kriteria);
            if (empty($data['datanilai'])) {
                show_404(); // Tampilkan 404 jika data tidak ditemukan
                return;
            }
            // Ambil juga data kriteria utama terkait untuk ditampilkan di form
            $data['kriteria_utama'] = $this->Mdatakriteria->get_data_kriteria_by_id($data['datanilai']['id_kriteria']);
            // Pastikan 'admin/content/data_kriteria/edit' adalah path yang benar ke view form edit pilihan
            $isi = $this->template->display('admin/content/data_kriteria/edit', $data);
            $this->load->view('admin/vutama', $isi);
        }
    }

    // Metode edit_master_kriteria DIHAPUS karena Anda tidak menginginkan fungsionalitas ini.
    // public function edit_master_kriteria($id_kriteria) { ... }

    /**
     * Metode untuk menambah pilihan nilai kriteria baru.
     * Menangani GET (menampilkan form) dan POST (memproses insert).
     * URL: base_url()/data-kriteria/add_pilihan_kriteria/{id_kriteria}
     * @param int $id_kriteria ID dari kriteria utama tempat pilihan akan ditambahkan.
     */
    public function add_pilihan_kriteria($id_kriteria)
    {
        if ($this->input->post()) {
            // Jika form disubmit (POST request)
            $params = array(
                'id_kriteria' => $id_kriteria, // ID kriteria diambil dari URL
                'pilihan' => $this->input->post('pilihan'),
                'nilai' => $this->input->post('nilai')
            );
            $this->Mdatakriteria->add_nilai_kriteria($params);
            $this->session->set_flashdata('success', 'Pilihan kriteria berhasil ditambahkan!');
            redirect('data-kriteria');
        } else {
            // Jika halaman diakses langsung (GET request)
            $data['kriteria_utama'] = $this->Mdatakriteria->get_data_kriteria_by_id($id_kriteria);
            if (empty($data['kriteria_utama'])) {
                show_404(); // Kriteria tidak ditemukan
                return;
            }
            // Anda perlu membuat view ini: admin/content/kriteria/add_pilihan_kriteria_form.php
            $isi = $this->template->display('admin/content/kriteria/add_pilihan_kriteria_form', $data); 
            $this->load->view('admin/vutama', $isi);
        }
    }

    /**
     * Metode untuk menghapus pilihan nilai kriteria.
     * URL: base_url()/data-kriteria/delete_pilihan_kriteria/{id_nilai_kriteria}
     * @param int $id_nilai_kriteria ID dari pilihan nilai kriteria yang akan dihapus.
     */
    public function delete_pilihan_kriteria($id_nilai_kriteria)
    {
        $this->Mdatakriteria->delete_nilai_kriteria($id_nilai_kriteria);
        $this->session->set_flashdata('success', 'Pilihan kriteria berhasil dihapus!');
        redirect('data-kriteria');
    }
}
