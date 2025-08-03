<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Penerima Bantuan</title>
    <!-- Anda mungkin perlu menyertakan CSS dan JS dasar dari template Anda di sini -->
    <!-- Contoh: -->
    <!-- <link rel="stylesheet" href="<?php echo base_url(); ?>public/assets/css/style.css"> -->
    <!-- <script src="<?php echo base_url(); ?>public/assets/js/vendor-all.min.js"></script> -->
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
                                            <h5 class="m-b-10">Daftar Penerima Bantuan</h5>
                                        </div>
                                        <ul class="breadcrumb">
                                            <!-- Link Beranda diperbarui ke Chome -->
                                            <li class="breadcrumb-item"><a href="<?php echo base_url('Chome'); ?>"><i class="feather icon-home"></i></a></li>
                                            <li class="breadcrumb-item"><a href="#!">Daftar Penerima Bantuan</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- [ breadcrumb ] end -->
                        <!-- [ Main Content ] start -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Hasil Perhitungan WASPAS</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table id="example4" class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th style="background-color: #2ed88a; color:#ffffff;">Peringkat</th>
                                                        <th style="background-color: #2ed88a; color:#ffffff;">Nama UMKM</th>
                                                        <th style="background-color: #2ed88a; color:#ffffff;">NIK</th>
                                                        <th style="background-color: #2ed88a; color:#ffffff;">Nilai WASPAS</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    // Pastikan $data_umkm_hasil ada dan tidak kosong
                                                    if (isset($data_umkm_hasil) && is_array($data_umkm_hasil) && !empty($data_umkm_hasil)) {
                                                        $numm = 1;
                                                        foreach ($data_umkm_hasil as $hasil) {
                                                            // Ambil data UMKM berdasarkan id_umkm dari hasil perhitungan
                                                            $umkm_detail = $this->Mumkm->get_data_umkm_id($hasil['id_umkm']);
                                                    ?>
                                                            <tr>
                                                                <td><?php echo $numm++; ?></td>
                                                                <td><?php echo htmlspecialchars($umkm_detail['nama'] ?? 'N/A'); ?></td>
                                                                <td><?php echo htmlspecialchars($umkm_detail['nik'] ?? 'N/A'); ?></td>
                                                                <td><?php echo htmlspecialchars($hasil['nilai'] ?? 'N/A'); ?></td>
                                                            </tr>
                                                            <?php
                                                            // --- DEBUGGING START ---
                                                            // Baris ini akan menampilkan detail UMKM dan hasil perhitungan untuk setiap baris.
                                                            // Hapus baris ini setelah debugging selesai.
                                                            echo "<tr><td colspan='4'><pre style='background-color: #f8d7da; padding: 10px; border-radius: 5px; color: #721c24;'>";
                                                            echo "DEBUG - Hasil Item: " . print_r($hasil, true);
                                                            echo "DEBUG - UMKM Detail: " . print_r($umkm_detail, true);
                                                            echo "</pre></td></tr>";
                                                            // --- DEBUGGING END ---
                                                        }
                                                    } else {
                                                    ?>
                                                        <tr>
                                                            <td colspan="4" class="text-center">Tidak ada data UMKM atau penilaian untuk menghitung hasil WASPAS.</td>
                                                        </tr>
                                                    <?php
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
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

<!-- Script SweetAlert (jika masih diperlukan, pastikan SweetAlert JS dimuat di vutama.php atau di sini) -->
<!-- Perhatikan: Flashdata 'success' dan 'username' kemungkinan besar tidak diatur oleh metode penerima_bantuan() -->
<!-- Jika Anda tidak melihat pesan ini muncul, Anda bisa menghapusnya untuk menjaga kebersihan kode. -->
<?php if ($this->session->flashdata('success')) : ?>
    <script>
        // Pastikan SweetAlert library dimuat sebelum script ini dijalankan
        if (typeof swal === 'function') {
            swal({
                title: "Berhasil",
                text: "<?= $this->session->flashdata('success') ?>",
                type: "success",
                timer: 2000,
                showConfirmButton: false
            });
        }
    </script>
<?php endif; ?>

<?php if ($this->session->flashdata('error')) : // Menggunakan 'error' sebagai ganti 'username' untuk pesan gagal umum ?>
    <script>
        if (typeof swal === 'function') {
            swal({
                title: "Gagal",
                text: "<?= $this->session->flashdata('error') ?>",
                type: "error",
                timer: 3000,
                showConfirmButton: false
            });
        }
    </script>
<?php endif; ?>

</body>
</html>
