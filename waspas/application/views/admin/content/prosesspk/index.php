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
                                            <h5 class="m-b-10">Proses SPK</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>PENILAIAN</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table id="example1" class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th style="background-color: #e52d27; color:#ffffff;">#</th>
                                                        <th style="background-color: #e52d27; color:#ffffff;">Nama</th>
                                                        <th style="background-color: #e52d27; color:#ffffff;">C1</th>
                                                        <th style="background-color: #e52d27; color:#ffffff;">C2</th>
                                                        <th style="background-color: #e52d27; color:#ffffff;">C3</th>
                                                        <th style="background-color: #e52d27; color:#ffffff;">C4</th>
                                                        <th style="background-color: #e52d27; color:#ffffff;">C5</th>
                                                        <th style="background-color: #e52d27; color:#ffffff;">C6</th>
                                                        <th style="background-color: #e52d27; color:#ffffff;">C7</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $numm = 1;
                                                    foreach ($data_umkm_nilai as $nilai) {
                                                    ?>
                                                        <tr>
                                                            <td><?php echo $numm++; ?></td>
                                                            <td><?php echo $nilai['nm_pdk'] ?></td>
                                                            <td><?php echo $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C1'])['pilihan'] ?></td>
                                                            <td><?php echo $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C2'])['pilihan'] ?></td>
                                                            <td><?php echo $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C3'])['pilihan'] ?></td>
                                                            <td><?php echo $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C4'])['pilihan'] ?></td>
                                                            <td><?php echo $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C5'])['pilihan'] ?></td>
                                                            <td><?php echo $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C6'])['pilihan'] ?></td>
                                                            <td><?php echo $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C7'])['pilihan'] ?></td>
                                                        </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>MATRIKS KEPUTUSAN</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table id="example2" class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th style="background-color: #f57c00; color:#ffffff;">#</th>
                                                        <th style="background-color: #f57c00; color:#ffffff;">Nama</th>
                                                        <th style="background-color: #f57c00; color:#ffffff;">C1</th>
                                                        <th style="background-color: #f57c00; color:#ffffff;">C2</th>
                                                        <th style="background-color: #f57c00; color:#ffffff;">C3</th>
                                                        <th style="background-color: #f57c00; color:#ffffff;">C4</th>
                                                        <th style="background-color: #f57c00; color:#ffffff;">C5</th>
                                                        <th style="background-color: #f57c00; color:#ffffff;">C6</th>
                                                        <th style="background-color: #f57c00; color:#ffffff;">C7</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $numm = 1;
                                                    foreach ($data_umkm_nilai as $nilai) {
                                                    ?>
                                                        <tr>
                                                            <td><?php echo $numm++; ?></td>
                                                            <td><?php echo $nilai['nm_pdk'] ?></td>
                                                            <td><?php echo $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C1'])['nilai'] ?></td>
                                                            <td><?php echo $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C2'])['nilai'] ?></td>
                                                            <td><?php echo $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C3'])['nilai'] ?></td>
                                                            <td><?php echo $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C4'])['nilai'] ?></td>
                                                            <td><?php echo $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C5'])['nilai'] ?></td>
                                                            <td><?php echo $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C6'])['nilai'] ?></td>
                                                            <td><?php echo $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C7'])['nilai'] ?></td>
                                                        </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Normalisasi Matriks</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table id="example3" class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th style="background-color:rgb(255, 109, 41); color:#ffffff;">#</th>
                                                        <th style="background-color:rgb(255, 109, 41); color:#ffffff;">Nama</th>
                                                        <th style="background-color:rgb(255, 109, 41); color:#ffffff;">C1</th>
                                                        <th style="background-color:rgb(255, 109, 41); color:#ffffff;">C2</th>
                                                        <th style="background-color:rgb(255, 109, 41); color:#ffffff;">C3</th>
                                                        <th style="background-color:rgb(255, 109, 41); color:#ffffff;">C4</th>
                                                        <th style="background-color:rgb(255, 109, 41); color:#ffffff;">C5</th>
                                                        <th style="background-color:rgb(255, 109, 41); color:#ffffff;">C6</th>
                                                        <th style="background-color:rgb(255, 109, 41); color:#ffffff;">C7</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
// Asumsikan $data_umkm_nilai sudah berisi data mentah dari database Anda.

// --- Bagian 1: Mencari Nilai Min/Max untuk Setiap Kriteria ---
// Inisialisasi variabel untuk menyimpan nilai minimum dan maksimum.
// Penting: Inisialisasi dengan nilai ekstrem untuk memastikan perbandingan pertama berjalan dengan benar.
$min_C1 = PHP_FLOAT_MAX;
$min_C2 = PHP_FLOAT_MAX;
$min_C3 = PHP_FLOAT_MAX;
$min_C4 = PHP_FLOAT_MAX;
$min_C5 = PHP_FLOAT_MAX;
$min_C6 = PHP_FLOAT_MAX;
$min_C7 = PHP_FLOAT_MAX;

$max_C1 = PHP_INT_MIN;
$max_C2 = PHP_INT_MIN;
$max_C3 = PHP_INT_MIN;
$max_C4 = PHP_INT_MIN;
$max_C5 = PHP_INT_MIN;
$max_C6 = PHP_INT_MIN;
$max_C7 = PHP_INT_MIN;

// Loop pertama untuk menemukan nilai minimum dan maksimum dari setiap kriteria.
foreach ($data_umkm_nilai as $nilai) {
    // Ambil nilai mentah dari database. Asumsi nilai ini sudah dalam format yang benar.
    // Jika nilai dari database adalah integer (misal: 10, 20, 30),
    // pembagian dengan 100 mungkin tidak diperlukan. Sesuaikan dengan data Anda.
    $val_C1 = $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C1'])['nilai'];
    $val_C2 = $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C2'])['nilai'];
    $val_C3 = $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C3'])['nilai'];
    $val_C4 = $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C4'])['nilai'];
    $val_C5 = $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C5'])['nilai'];
    $val_C6 = $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C6'])['nilai'];
    $val_C7 = $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C7'])['nilai'];

    // Update nilai maksimum untuk kriteria Benefit (C1, C3, C4, C6, C7)
    if ($val_C1 > $max_C1) $max_C1 = $val_C1;
    if ($val_C3 > $max_C3) $max_C3 = $val_C3;
    if ($val_C4 > $max_C4) $max_C4 = $val_C4;
    if ($val_C6 > $max_C6) $max_C6 = $val_C6;
    if ($val_C7 > $max_C7) $max_C7 = $val_C7;

    // Update nilai minimum untuk kriteria Cost (C2, C5)
    if ($val_C2 < $min_C2) $min_C2 = $val_C2;
    if ($val_C5 < $min_C5) $min_C5 = $val_C5;
}

// --- Bagian 2: Melakukan Normalisasi dan Menampilkan dalam Tabel ---
// Loop kedua untuk menghitung dan menampilkan nilai normalisasi.
$numm = 1; // Untuk nomor urut di tabel
foreach ($data_umkm_nilai as $nilai) {
    // Ambil nilai mentah lagi untuk perhitungan.
    $raw_val_C1 = $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C1'])['nilai'];
    $raw_val_C2 = $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C2'])['nilai'];
    $raw_val_C3 = $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C3'])['nilai'];
    $raw_val_C4 = $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C4'])['nilai'];
    $raw_val_C5 = $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C5'])['nilai'];
    $raw_val_C6 = $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C6'])['nilai'];
    $raw_val_C7 = $this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C7'])['nilai'];
?>
    <tr>
        <td><?php echo $numm++; ?></td>
        <td><?php echo $nilai['nm_pdk'] ?></td>
        <td><?php echo number_format($raw_val_C1 / $max_C1, 3) ?></td>
        <td><?php echo number_format($min_C2 / $raw_val_C2, 3) ?></td>
        <td><?php echo number_format($raw_val_C3 / $max_C3, 3) ?></td>
        <td><?php echo number_format($raw_val_C4 / $max_C4, 3) ?></td>
        <td><?php echo number_format($min_C5 / $raw_val_C5, 3) ?></td>
        <td><?php echo number_format($raw_val_C6 / $max_C6, 3) ?></td>
        <td><?php echo number_format($raw_val_C7 / $max_C7, 3) ?></td>
    </tr>
<?php } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Hasil Penilaian Preferensi Qi</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table id="example4" class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th style="background-color: #2ed88a; color:#ffffff;">Peringkat</th>
                                                        <th style="background-color: #2ed88a; color:#ffffff;">Nama</th>
                                                        <th style="background-color: #2ed88a; color:#ffffff;">Nilai</th>
                                                        <th style="background-color: #2ed88a; color:#ffffff;">Keterangan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $numm = 1;
                                                    $threshold = 0.81; // <-- Atur ambang batas di sini (misalnya, 0.7 untuk 70%)

                                                    foreach ($data_umkm_hasil as $hasil) {
                                                        $keterangan = ($hasil['nilai'] >= $threshold) ? "Menerima" : "Tidak Menerima";
                                                    ?>
                                                        <tr>
                                                            <td><?php echo $numm++; ?></td>
                                                            <td><?php echo $this->Mumkm->get_data_umkm_id($hasil['id_umkm'])['nama'] ?></td>
                                                            <td><?php echo number_format($hasil['nilai'], 2) ?></td>
                                                            <td><?php echo $keterangan ?></td>
                                                        </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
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

<div class="modal fade" id="defaultModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="defaultModalLabel">Tambah UMKM</h4>
            </div>
            <div class="modal-body">
                <?php echo form_open('data-umkm/add'); ?>
                <div class="row clearfix">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="form-group">
                            <label>Nik</label>
                            <div class="form-line">
                                <input type="text" name="nik" class="form-control" placeholder="Nik" required="">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Nama</label>
                            <div class="form-line">
                                <input type="text" name="nama" class="form-control" placeholder="Nama" required="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link waves-effect" data-dismiss="modal">BATAL</button>
                <button type="submit" class="btn btn-link waves-effect">SIMPAN</button>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>

<?php if ($this->session->flashdata('success')) : ?>
    <script>
        swal({
            title: "Berhasil",
            text: "<?= $this->session->flashdata('success') ?>",
            type: "success",
        });
    </script>
<?php endif; ?>

<?php if ($this->session->flashdata('username')) : ?>
    <script>
        swal({
            title: "Gagal",
            text: "Nik Sudah Terdaftar",
            type: "error",
        });
    </script>
<?php endif; ?>