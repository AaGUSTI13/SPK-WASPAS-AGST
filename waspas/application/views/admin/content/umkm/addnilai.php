<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Penilaian UMKM</title>
    <style type="text/css">
        /* Pastikan gaya CSS ini terintegrasi dengan framework CSS utama Anda (misal Bootstrap/AdminLTE) */
        /* Jika sudah ada gaya global, beberapa ini mungkin tidak perlu */
        #jenis {
            height: 30px;
            margin: auto;
            padding: 10px;
            background: #fff;
            border-radius: 7px;
            border: 2px solid rgba(3, 14, 18, 0.21);
            cursor: pointer;
            outline: none;
            color: #000;
        }
        #nama_display_input {
            height: 30px;
            padding: 10px;
            border: 2px solid rgba(3, 14, 18, 0.21);
            border-radius: 7px;
            background: #fff;
            color: #000;
            width: 100%;
            box-sizing: border-box;
        }
    </style>

    <!-- Pastikan Anda memuat CSS dan JS utama dari template Anda (misal Bootstrap, FontAwesome, dll.) -->
    <!-- Contoh: -->
    <!-- <link rel="stylesheet" href="<?php echo base_url(); ?>public/assets/css/style.css"> -->
    <!-- <link rel="stylesheet" href="<?php echo base_url(); ?>public/assets/fonts/fontawesome/css/fontawesome-all.min.css"> -->

    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

</head>
<body>

<div class="pcoded-main-container">
    <div class="pcoded-wrapper">
        <div class="pcoded-content">
            <div class="pcoded-inner-content">
                <div class="main-body">
                    <div class="page-wrapper">
                        <div class="page-header">
                            <div class="page-block">
                                <div class="row align-items-center">
                                    <div class="col-md-12">
                                        <div class="page-header-title">
                                            <h5 class="m-b-10">Tambah Penilaian UMKM</h5>
                                        </div>
                                        <ul class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="<?php echo base_url('Chome'); ?>"><i class="feather icon-home"></i></a></li>
                                            <li class="breadcrumb-item"><a href="<?php echo base_url('data-umkm'); ?>">Data UMKM</a></li>
                                            <li class="breadcrumb-item"><a href="#!">Tambah Penilaian</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Form Penilaian UMKM</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <?php 
                                                // PERBAIKAN UTAMA DI SINI: Gunakan form_open() dengan benar
                                                echo form_open('umkm/addnilai'); 
                                                ?>

                                                <div class="form-group">
                                                    <label for="select_umkm_id">Pilih NIK Pelaku UMKM</label>
                                                    <select id="select_umkm_id" name="id_umkm" class="form-control select2" required="">
                                                        <option value="">Pilih NIK</option>
                                                        <?php
                                                        // Pastikan $data_umkm ada dari controller
                                                        if (!empty($data_umkm)) {
                                                            foreach ($data_umkm as $pdk) {
                                                                if (isset($arNilaii) && in_array($pdk['id_umkm'], $arNilaii)) {
                                                                    echo '<option value="' . htmlspecialchars($pdk['id_umkm']) . '" disabled>' . htmlspecialchars($pdk['nik']) . ' (Sudah Dinilai)</option>';
                                                                } else {
                                                                    echo '<option value="' . htmlspecialchars($pdk['id_umkm']) . '">' . htmlspecialchars($pdk['nik']) . '</option>';
                                                                }
                                                            }
                                                        } else {
                                                            echo '<option value="" disabled>Tidak ada data UMKM</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>

                                                <div class="form-group">
                                                    <label for="nama_display_input">Nama UMKM</label>
                                                    <input type="text" id="nama_display_input" class="form-control" placeholder="Nama UMKM akan terisi otomatis" disabled>
                                                </div>

                                                <hr>
                                                <h5>Input Nilai Kriteria</h5>
                                                <?php
                                                if (!empty($data_kriteria)) {
                                                    foreach ($data_kriteria as $key) {
                                                ?>
                                                        <div class="form-group">
                                                            <label for="kriteria_<?php echo htmlspecialchars($key['id_kriteria']); ?>">Kriteria <?php echo htmlspecialchars($key['nama_kriteria']) ?></label>
                                                            <select name="kriteria[]" class="form-control select2" required="">
                                                                <option value="">Pilih Nilai</option>
                                                                <?php
                                                                // Pastikan Mdatakriteria dimuat di controller
                                                                $nilai_opsi = $this->Mdatakriteria->get_data_nilai_kriteria($key['id_kriteria']);

                                                                if (!empty($nilai_opsi)) {
                                                                    foreach ($nilai_opsi as $kriteria_nilai) {
                                                                        echo '<option value="' . htmlspecialchars($kriteria_nilai['id_nilai_kriteria']) . '">' . htmlspecialchars($kriteria_nilai['pilihan']) . '</option>';
                                                                    }
                                                                } else {
                                                                    echo '<option value="" disabled>Tidak ada nilai opsi untuk kriteria ini</option>';
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                <?php
                                                    } // End foreach $data_kriteria
                                                } else {
                                                    echo '<p>Tidak ada data kriteria yang ditemukan untuk ditampilkan. Pastikan tabel `tb_kriteria` memiliki data dan controller memuat `Mdatakriteria`.</p>';
                                                }
                                                ?>

                                                <button type="submit" class="btn btn-primary">Simpan</button>
                                                <a href="<?php echo base_url('data-umkm'); ?>" class="btn btn-danger">Batal</a>
                                                <?php 
                                                // PERBAIKAN UTAMA DI SINI: Tutup form dengan form_close()
                                                echo form_close(); 
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk Tambah UMKM -->
<div class="modal fade" id="defaultModal" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="defaultModalLabel">Tambah Data UMKM Baru</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <?php echo form_open('data-umkm/add'); ?>
                <div class="row clearfix">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="form-group">
                            <label>NIK</label>
                            <div class="form-line">
                                <input type="text" name="nik" class="form-control" placeholder="Nomor Induk Kependudukan" required="">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Nama UMKM</label>
                            <div class="form-line">
                                <input type="text" name="nama" class="form-control" placeholder="Nama UMKM" required="">
                            </div>
                        </div>
                        <!-- BARIS INI DIHAPUS: Input Password Login -->
                        <!--
                        <div class="form-group">
                            <label>Password Login</label>
                            <div class="form-line">
                                <input type="password" name="password" class="form-control" placeholder="Password untuk login UMKM" required="">
                            </div>
                        </div>
                        -->
                        <div class="form-group">
                            <label>Jenis Usaha</label>
                            <div class="form-line">
                                <select name="ju" class="form-control" required="">
                                    <option value="">Pilih Jenis Usaha</option>
                                    <option value="1">UMKM Produk</option>
                                    <option value="2">UMKM Jasa</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Alamat</label>
                            <div class="form-line">
                                <textarea name="alamat" class="form-control" placeholder="Alamat lengkap UMKM"></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>No. Telepon</label>
                            <div class="form-line">
                                <input name="notelp" type="text" class="form-control" placeholder="Nomor Telepon" required="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary waves-effect" data-dismiss="modal">BATAL</button>
                <button type="submit" class="btn btn-primary waves-effect">SIMPAN</button>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>

<!-- SweetAlert dan Flashdata Script -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<!-- SweetAlert library. Pastikan Anda sudah memuatnya di template utama atau di sini. -->
<!-- Contoh: <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script> -->
<!-- Jika SweetAlert tidak berfungsi, pastikan Anda memuat script SweetAlert.js yang sesuai -->

<script type="text/javascript">
$(document).ready(function() {
    // Inisialisasi Select2 untuk semua elemen dengan class 'select2'
    if ($.fn.select2) {
        $('.select2').select2();
        console.log("Select2 berhasil diinisialisasi.");
    } else {
        console.error("ERROR: Select2 plugin TIDAK dimuat. Dropdown mungkin tidak berfungsi.");
    }

    // Kode untuk NIK dan Nama UMKM otomatis
    $("#select_umkm_id").on('change', function() {
        var umkmId = $(this).val();

        if (!umkmId) {
            $('#nama_display_input').val('');
            return;
        }

        $.ajax({
            url: "<?php echo base_url('umkm/ambil_data'); ?>", // Pastikan URL controller ini benar
            type: "POST",
            data: { id_umkm: umkmId },
            dataType: "json",
            success: function(response) {
                console.log("AJAX Response (UMKM details):", response);

                if (response && response.status === 'success') {
                    $('#nama_display_input').val(response.nama);
                } else {
                    $('#nama_display_input').val('');
                    // Mengganti alert() dengan pesan di konsol atau elemen UI lain
                    console.warn('Gagal mendapatkan data UMKM: ' + (response.message || 'Respons tidak valid.'));
                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error (UMKM details):", status, error, xhr.responseText);
                $('#nama_display_input').val('');
                // Mengganti alert() dengan pesan di konsol atau elemen UI lain
                console.error('Terjadi kesalahan saat mengambil data UMKM. Silakan coba lagi.');
            }
        });
    });
});

// Fungsi untuk konfirmasi hapus (menggunakan SweetAlert)
function myFunction(recertid) {
    swal({
        title: "Konfirmasi Hapus",
        text: "Apakah Anda yakin ingin menghapus data UMKM ini? Ini akan menghapus data dasar UMKM, akun login, dan semua data penilaian terkait.",
        icon: "warning", // Menggunakan icon daripada type
        buttons: true, // Menggunakan buttons daripada showCancelButton
        dangerMode: true, // Untuk tombol konfirmasi merah
    })
    .then((willDelete) => { // Menggunakan promise .then()
        if (willDelete) {
            window.location = "<?php echo site_url('data-umkm/remove/'); ?>" + recertid;
        } else {
            swal("Dibatalkan", "Penghapusan data UMKM dibatalkan.", "error", {
                timer: 1500,
                buttons: false
            });
        }
    });
}

// Tampilkan SweetAlert untuk flashdata sukses
<?php if ($this->session->flashdata('success')) : ?>
    swal({
        title: "Berhasil",
        text: "<?php echo $this->session->flashdata('success'); ?>",
        icon: "success",
        timer: 2000,
        buttons: false
    });
<?php endif; ?>

// Tampilkan SweetAlert untuk flashdata error (misal NIK sudah terdaftar)
<?php if ($this->session->flashdata('error')) : ?>
    swal({
        title: "Gagal",
        text: "<?php echo $this->session->flashdata('error'); ?>",
        icon: "error",
        timer: 3000,
        buttons: false
    });
<?php endif; ?>
</script>
</body>
</html>
