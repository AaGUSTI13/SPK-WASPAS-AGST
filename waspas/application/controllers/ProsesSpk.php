<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Prosesspk extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        login_timeout();
        $this->load->model('Mumkm');
        $this->load->model('Mdatakriteria');
    }

    // --- COPAST KODE BARU DI BAWAH INI ---
    function index()
    {
        // 1. Ambil data mentah dari database
        $data['data_umkm'] = $this->Mumkm->get_data_umkm();
        $data['data_umkm_nilai'] = $this->Mumkm->get_data_umkm_nilai();

        // Cek apakah data umkm nilai ada. Jika tidak ada, tidak perlu proses SPK
        if (empty($data['data_umkm_nilai'])) {
            $data['data_umkm_hasil'] = [];
            $isi = $this->template->display('admin/content/prosesspk/index', $data);
            $this->load->view('admin/vutama', $isi);
            return; // Hentikan eksekusi
        }
        
        // 2. Definisikan bobot kriteria (Wj) dan parameter lambda
        // Pastikan total bobotnya adalah 1
        $bobot = [
            'C1' => 0.37, // Benefit
            'C2' => 0.23, // Cost
            'C3' => 0.16, // Benefit
            'C4' => 0.11, // Benefit
            'C5' => 0.07, // Cost
            'C6' => 0.04, // Benefit
            'C7' => 0.02  // Benefit
        ];
        $lambda = 0.5; // Parameter kombinasi WSM dan WPM

        // Tentukan jenis kriteria (Cost/Benefit)
        $tipe_kriteria = [
            'C1' => 'benefit',
            'C2' => 'cost',
            'C3' => 'benefit',
            'C4' => 'benefit',
            'C5' => 'cost',
            'C6' => 'benefit',
            'C7' => 'benefit',
        ];

        // 3. Cari nilai min/max untuk setiap kriteria dari semua alternatif
        $min_max_values = [];
        foreach ($data['data_umkm_nilai'] as $nilai) {
            foreach ($bobot as $key => $weight) {
                // Tambahkan pengecekan null sebelum mengakses array
                $kriteria_data = $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai[$key]);
                
                if (empty($kriteria_data) || !isset($kriteria_data['nilai'])) {
                    // Jika data kriteria tidak ditemukan, lewati alternatif ini
                    continue; 
                }
                
                $raw_value = $kriteria_data['nilai'] / 100;
                
                if ($tipe_kriteria[$key] == 'cost') {
                    // Cari nilai minimum untuk kriteria cost
                    if (!isset($min_max_values[$key]) || $raw_value < $min_max_values[$key]) {
                        $min_max_values[$key] = $raw_value;
                    }
                } else { // 'benefit'
                    // Cari nilai maksimum untuk kriteria benefit
                    if (!isset($min_max_values[$key]) || $raw_value > $min_max_values[$key]) {
                        $min_max_values[$key] = $raw_value;
                    }
                }
            }
        }
        
        // 4. Lakukan Normalisasi dan Hitung Nilai Preferensi (Qi)
        $arHasil = array();
        foreach ($data['data_umkm_nilai'] as $nilai) {
            $wsm_sum = 0;
            $wpm_product = 1;
            $is_valid_alternative = true;
            
            foreach ($bobot as $key => $weight) {
                // Tambahkan pengecekan null sebelum mengakses array
                $kriteria_data = $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai[$key]);
                
                if (empty($kriteria_data) || !isset($kriteria_data['nilai'])) {
                    $is_valid_alternative = false;
                    break; // Keluar dari loop kriteria untuk alternatif ini
                }

                $raw_value = $kriteria_data['nilai'] / 100;
                
                // Pastikan nilai min/max sudah terdefinisi
                if (!isset($min_max_values[$key])) {
                    $is_valid_alternative = false;
                    break;
                }
                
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
                array_push($arHasil, array(
                    "nilai" => round($qi, 4), // Menggunakan 4 digit desimal untuk presisi
                    "id_umkm" => $nilai['id_umkm']
                ));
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
    // --- AKHIR KODE BARU ---

    function add()
    {
        // ... kode lainnya ...
    }
    // ... dan seterusnya ...
}