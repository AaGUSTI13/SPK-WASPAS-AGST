<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Penilaian UMKM</title>
    <style type="text/css">
        /* Style yang Anda berikan */
        #id_umkm, #nama_display_input {
            height: 30px;
            padding: 10px;
            border: 2px solid rgba(3, 14, 18, 0.21);
            border-radius: 7px;
            background: #fff;
            color: #000;
            width: 100%;
            box-sizing: border-box;
        }
        /* Style tambahan untuk Select2 agar terlihat konsisten */
        .select2-container .select2-selection--single {
            height: 50px !important; /* Menyesuaikan tinggi Select2 */
            border: 2px solid rgba(3, 14, 18, 0.21) !important;
            border-radius: 7px !important;
            padding-top: 8px; /* Sesuaikan padding agar teks di tengah */
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 48px !important; /* Menyesuaikan tinggi panah Select2 */
        }
    </style>

    <!-- Pastikan Anda memuat CSS Select2 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

</head>
<body>

<div class="pcoded-main-container">
    <div class="pcoded-wrapper">
        <div class="pcoded-content">
            <div class="pcoded-inner-content">
                <div class="main-body">
                    <div class="page-wrapper">
                        <!-- [ breadcrumb ] start -->
                        <div class="page-header">
                            <div class="page-block">
                                <div class="row align-items-center">
                                    <div class="col-md-12">
                                        <div class="page-header-title">
                                            <h5 class="m-b-10">Ubah Penilaian UMKM</h5>
                                        </div>
                                        <ul class="breadcrumb">
                                            <!-- Link Beranda diperbarui ke Chome -->
                                            <li class="breadcrumb-item"><a href="<?php echo base_url('Chome'); ?>"><i class="feather icon-home"></i></a></li>
                                            <li class="breadcrumb-item"><a href="<?php echo base_url('data-umkm'); ?>">Data UMKM</a></li>
                                            <li class="breadcrumb-item"><a href="#!">Ubah Penilaian</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- [ breadcrumb ] end -->
                        <!-- [ Main Content ] start -->
                        <div class="row">
                            <!-- [ form-element ] start -->
                            <div class="col-sm-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Ubah Penilaian</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <?php
                                                // PENTING: Pastikan $data_umkm_nilai ada dan tidak kosong
                                                if (isset($data_umkm_nilai) && !empty($data_umkm_nilai)) {
                                                    // Form action harus mengarah ke controller yang memproses update
                                                    echo form_open('data-umkm/editnilai/' . htmlspecialchars($data_umkm_nilai['id_umkm_nilai']));
                                                ?>
                                                    <div class="form-group">
                                                        <label for="id_umkm">Nama UMKM</label>
                                                        <select id="id_umkm" name="id_umkm_display" class="form-control select2" required="" disabled>
                                                            <!-- Disabled agar tidak bisa diubah, karena ini edit nilai untuk UMKM yang sudah ada -->
                                                            <option value="">Pilih UMKM</option>
                                                            <?php
                                                            // PENTING: Pastikan $data_umkm ada dan merupakan array
                                                            if (isset($data_umkm) && is_array($data_umkm)) {
                                                                foreach ($data_umkm as $pdk) {
                                                                    $selected = ($pdk['id_umkm'] == $data_umkm_nilai['id_umkm']) ? ' selected="selected"' : "";
                                                                    echo '<option value="' . htmlspecialchars($pdk['id_umkm']) . '" ' . $selected . '>' . htmlspecialchars($pdk['nama']) . ' (NIK: ' . htmlspecialchars($pdk['nik']) . ')</option>';
                                                                }
                                                            } else {
                                                                echo '<option value="">Data UMKM tidak tersedia</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                        <!-- Hidden input untuk mengirim ID UMKM yang sebenarnya -->
                                                        <input type="hidden" name="id_umkm_hidden" value="<?php echo htmlspecialchars($data_umkm_nilai['id_umkm']); ?>">
                                                    </div>

                                                    <?php
                                                    // PENTING: Pastikan $data_kriteria ada dan merupakan array
                                                    if (isset($data_kriteria) && is_array($data_kriteria)) {
                                                        foreach ($data_kriteria as $key) {
                                                    ?>
                                                            <div class="form-group">
                                                                <label for="kriteria_<?php echo htmlspecialchars($key['kd_kriteria']); ?>">Kriteria <?php echo htmlspecialchars($key['nama_kriteria']) ?> (<?php echo htmlspecialchars($key['kd_kriteria']) ?>)</label>
                                                                <!-- Nama input harus sesuai dengan kolom di database (C1, C2, dst.) -->
                                                                <select name="<?php echo htmlspecialchars($key['kd_kriteria']); ?>" class="form-control select2" required="">
                                                                    <option value="">Pilih Nilai</option>
                                                                    <?php
                                                                    // Ambil data nilai opsi untuk kriteria ini dari model Mdatakriteria
                                                                    $nilai_opsi_kriteria = $this->Mdatakriteria->get_data_nilai_kriteria(htmlspecialchars($key['id_kriteria']));
                                                                    
                                                                    // Pastikan $data_umkm_nilai[$key['kd_kriteria']] ada sebelum digunakan
                                                                    $current_criteria_value_id = isset($data_umkm_nilai[$key['kd_kriteria']]) ? $data_umkm_nilai[$key['kd_kriteria']] : '';

                                                                    if (is_array($nilai_opsi_kriteria)) {
                                                                        foreach ($nilai_opsi_kriteria as $kriteria_opsi) {
                                                                            $selected = ($kriteria_opsi['id_nilai_kriteria'] == $current_criteria_value_id) ? ' selected="selected"' : "";
                                                                            echo '<option value="' . htmlspecialchars($kriteria_opsi['id_nilai_kriteria']) . '" ' . $selected . '>' . htmlspecialchars($kriteria_opsi['pilihan']) . ' (Nilai: ' . htmlspecialchars($kriteria_opsi['nilai']) . ')</option>';
                                                                        }
                                                                    } else {
                                                                        echo '<option value="" disabled>Tidak ada nilai opsi untuk kriteria ini</option>';
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </div>
                                                    <?php
                                                        }
                                                    } else {
                                                        echo '<p class="text-danger">Data kriteria tidak tersedia. Pastikan tabel `tb_kriteria` memiliki data dan controller memuat `Mdatakriteria`.</p>';
                                                    }
                                                    ?>

                                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                                    <a href="<?php echo base_url('data-umkm'); ?>" class="btn btn-secondary">Batal</a>
                                                </form>
                                                <?php
                                                } else {
                                                    // Pesan jika $data_umkm_nilai kosong (UMKM tidak ditemukan)
                                                    echo '<div class="alert alert-danger" role="alert">Data penilaian UMKM tidak ditemukan atau ID tidak valid.</div>';
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- [ Main Content ] end -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Required Js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<script type="text/javascript">
$(document).ready(function() {
    // Inisialisasi Select2 untuk semua elemen dengan class 'select2'
    if ($.fn.select2) {
        $('.select2').select2();
        console.log("Select2 berhasil diinisialisasi.");
    } else {
        console.error("ERROR: Select2 plugin TIDAK dimuat. Dropdown mungkin tidak berfungsi.");
    }

    // Jika UMKM dropdown di-disabled, pastikan Select2 juga di-refresh agar tampilannya benar
    // Ini biasanya tidak perlu event listener karena nilai sudah dipilih dari server-side
    // Tapi jika ada kebutuhan untuk memuat ulang, bisa ditambahkan di sini.
});
</script>
</body>
</html>
