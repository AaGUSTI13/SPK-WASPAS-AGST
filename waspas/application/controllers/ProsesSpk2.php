<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Prosesspk extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Memastikan fungsi login_timeout() tersedia dan berfungsi
        // Jika tidak ada, baris ini bisa di-remark
        if (function_exists('login_timeout')) {
            login_timeout();
        }
        $this->load->model('Mumkm');
        $this->load->model('Mdatakriteria');
    }

    function index()
    {
        // 1. Ambil data mentah dari database
        $data['data_umkm'] = $this->Mumkm->get_data_umkm();
        $data['data_umkm_nilai'] = $this->Mumkm->get_data_umkm_nilai();

        // Cek apakah ada data yang perlu diproses. Jika tidak ada, tampilkan halaman kosong.
        if (empty($data['data_umkm_nilai'])) {
            $data['data_umkm_hasil'] = [];
            $isi = $this->template->display('admin/content/prosesspk/index', $data);
            $this->load->view('admin/vutama', $isi);
            return; // Hentikan eksekusi
        }
        
        // 2. Definisikan bobot kriteria (Wj) dan parameter lambda (lambda = 0.5)
        $bobot = [
            'C1' => 0.37, // Cost (pengeluaran, dll.)
            'C2' => 0.23, // Cost
            'C3' => 0.16, // Benefit (penghasilan, dll.)
            'C4' => 0.11, // Benefit
            'C5' => 0.07, // Benefit
            'C6' => 0.04, // Benefit
            'C7' => 0.02  // Benefit
        ];

        $lambda = 0.5;

        // Tentukan jenis kriteria (Cost/Benefit) untuk normalisasi
        $tipe_kriteria = [
            'C1' => 'cost',
            'C2' => 'cost',
            'C3' => 'benefit',
            'C4' => 'benefit',
            'C5' => 'benefit',
            'C6' => 'benefit',
            'C7' => 'benefit',
        ];

        // 3. Cari nilai minimum dan maksimum dari setiap kriteria di seluruh data
        $min_max_values = [];
        foreach ($data['data_umkm_nilai'] as $nilai) {
            foreach ($bobot as $key => $weight) {
                // Periksa apakah ID kriteria ada dan valid
                if (!isset($nilai[$key]) || empty($nilai[$key])) {
                    continue; 
                }
                
                // Ambil data nilai dari model
                $kriteria_data = $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai[$key]);
                
                // Cek jika data kriteria tidak ditemukan, lewati
                if (empty($kriteria_data) || !isset($kriteria_data['nilai'])) {
                    continue; 
                }
                
                // Nilai mentah yang digunakan untuk normalisasi
                $raw_value = $kriteria_data['nilai'] / 100;
                
                // Tentukan nilai min/max
                if ($tipe_kriteria[$key] == 'cost') {
                    // Cari nilai minimum untuk kriteria Cost
                    if (!isset($min_max_values[$key]) || $raw_value < $min_max_values[$key]) {
                        $min_max_values[$key] = $raw_value;
                    }
                } else { // 'benefit'
                    // Cari nilai maksimum untuk kriteria Benefit
                    if (!isset($min_max_values[$key]) || $raw_value > $min_max_values[$key]) {
                        $min_max_values[$key] = $raw_value;
                    }
                }
            }
        }
        
        // 4. Lakukan Normalisasi dan Hitung Nilai Preferensi (Qi)
        $arHasil = [];
        foreach ($data['data_umkm_nilai'] as $nilai) {
            $wsm_sum = 0;
            $wpm_product = 1;
            $is_valid_alternative = true;
            
            foreach ($bobot as $key => $weight) {
                // Ambil data nilai dari model, cek validitas
                if (!isset($nilai[$key]) || empty($nilai[$key])) {
                    $is_valid_alternative = false;
                    break;
                }
                $kriteria_data = $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai[$key]);

                if (empty($kriteria_data) || !isset($kriteria_data['nilai']) || !isset($min_max_values[$key])) {
                    $is_valid_alternative = false;
                    break; // Keluar dari loop kriteria untuk alternatif ini
                }
                
                $raw_value = $kriteria_data['nilai'] / 100;
                
                // Hitung nilai ternormalisasi (x_bar_ij)
                if ($tipe_kriteria[$key] == 'cost') {
                    // Rumus Normalisasi Cost: min(x) / x
                    $normalized_value = $min_max_values[$key] / $raw_value;
                } else { // 'benefit'
                    // Rumus Normalisasi Benefit: x / max(x)
                    $normalized_value = $raw_value / $min_max_values[$key];
                }
                
                // Hitung bagian WSM: sum(x_bar_ij * wj)
                $wsm_sum += ($normalized_value * $weight);
                
                // Hitung bagian WPM: product((x_bar_ij)^wj)
                $wpm_product *= pow($normalized_value, $weight);
            }
            
            // Hanya tambahkan ke hasil jika alternatif valid
            if ($is_valid_alternative) {
                // Hitung nilai preferensi akhir (Qi)
                $qi = ($lambda * $wsm_sum) + ((1 - $lambda) * $wpm_product);

                // Simpan hasil untuk ditampilkan di view
                $arHasil[] = [
                    "nilai" => round($qi, 4), // Menggunakan 4 digit desimal untuk presisi
                    "id_umkm" => $nilai['id_umkm']
                ];
            }
        }

        // 5. Urutkan hasil dari tertinggi ke terendah
        usort($arHasil, function($a, $b) {
            return $b['nilai'] <=> $a['nilai'];
        });

        // 6. Siapkan data untuk view
        $data['data_umkm_hasil'] = $arHasil;
        $isi = $this->template->display('admin/content/prosesspk/index', $data);
        $this->load->view('admin/vutama', $isi);
    }

    function add()
    {
        if (isset($_POST) && count($_POST) > 0) {
            if ($this->check_nik($this->input->post('nik'))) {
                $this->session->set_flashdata('username', 'Username sudah digunakan');
                redirect('data-umkm');
                die();
            } else {
                if ($this->input->post('level') == "3") {
                    $no_agen = $this->input->post('no_agen');
                } else {
                    $no_agen = 0;
                }
                $params = array(
                    'nama' => $this->input->post('nama'),
                    'nik' => $this->input->post('nik')
                );
                $this->Mumkm->add_umkm($params);
                $this->session->set_flashdata('success', "Data UMKM Berhasil ditambahkan");
                redirect('data-umkm');
            }
        }
    }

    function add_nilai()
    {
        if (isset($_POST) && count($_POST) > 0) {
            $num = 1;
            $data['id_umkm'] = $this->input->post('id_umkm');
            foreach ($_POST["kriteria"] as $email) {
                $data['C' . '' . $num++] = $email;
            }
            $this->db->insert('tb_umkm', $data);
            $this->db->insert_id();
            redirect('data-umkm');
        } else {
            $data['data_umkm'] = $this->Mumkm->get_data_umkm();
            $data['data_kriteria'] = $this->Mdatakriteria->get_data_kriteria();
            $isi = $this->template->display('admin/content/umkm/addnilai', $data);
            $this->load->view('admin/vutama', $isi);
        }
    }

    function edit($id)
    {
        if (isset($_POST) && count($_POST) > 0) {
            $params = array(
                'nama' => $this->input->post('nama')
            );
            $this->db->where('id_umkm', $id);
            $this->db->update('tb_alternatif', $params);
            redirect('data-umkm');
        } else {
            $data['data_umkm'] = $this->Mumkm->get_data_umkm_id($id);
            $isi = $this->template->display('admin/content/umkm/edit', $data);
            $this->load->view('admin/vutama', $isi);
        }
    }

    function edit_umkm_nilai($id)
    {
        if (isset($_POST) && count($_POST) > 0) {
            $num = 1;

            foreach ($_POST["kriteria"] as $email) {
                $data['C' . '' . $num++] = $email;
            }
            
            // var_dump($data); // baris ini bisa dihapus setelah testing

            $this->db->where('id_umkm_nilai', $id);
            $this->db->update('tb_umkm', $data);
            redirect('data-umkm');
        } else {
            $data['data_umkm'] = $this->Mumkm->get_data_umkm();
            $data['data_kriteria'] = $this->Mdatakriteria->get_data_kriteria();
            $data['data_umkm_nilai'] = $this->Mumkm->get_data_umkm_nilai_id($id);
            $isi = $this->template->display('admin/content/umkm/editnilai', $data);
            $this->load->view('admin/vutama', $isi);
        }
    }

    function remove($id)
    {
        $this->Mumkm->delete_umkm($id);
        echo "<script>history.go(-1)</script>";
    }

    function removenilai($id)
    {
        $this->Mumkm->delete_umkm_nilai($id);
        echo "<script>history.go(-1)</script>";
    }

    function check_nik($nik)
    {
        $this->db->where('nik', $nik);
        $query = $this->db->get('tb_alternatif');
        if ($query->num_rows() > 0) {
            return true;
        } else {
            return false;
        }
    }
}