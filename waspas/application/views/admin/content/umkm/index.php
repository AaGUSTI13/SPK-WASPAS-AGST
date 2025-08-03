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
                                            <h5 class="m-b-10">Data UMKM</h5>
                                        </div>
                                        <ul class="breadcrumb">
                                            <!-- Link Beranda diperbarui ke Chome -->
                                            <li class="breadcrumb-item"><a href="<?php echo base_url('Chome'); ?>"><i class="feather icon-home"></i></a></li>
                                            <li class="breadcrumb-item"><a href="#!">Data UMKM</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- [ breadcrumb ] end -->
                        <!-- [ Main Content ] start -->
                        <!-- [ button ] start -->
                        <div class="row">
                            <!-- [ size-small-button ] start -->
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Data FORM UMKM</h5>
                                        <div class="card-header-right">
                                            <div class="btn-group card-option">
                                                <!-- Tombol "Data UMKM" untuk membuka modal tambah UMKM -->
                                                <button type="button" class="btn-primary btn-sm" data-toggle="modal" data-target="#defaultModal" id="click">Tambah Data UMKM</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table id="example" class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 5%;">#</th>
                                                        <th>Nama</th>
                                                        <th>Jenis Usaha</th>
                                                        <th>No Telp</th>
                                                        <th>Alamat</th>
                                                        <?php if (isset($_SESSION['level']) && $_SESSION['level'] == 1) { // Hanya tampilkan aksi untuk Admin ?>
                                                            <th>Aksi</th>
                                                        <?php } ?>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $num = 1;
                                                    // Pastikan $data_umkm ada dan merupakan array
                                                    if (isset($data_umkm) && is_array($data_umkm) && !empty($data_umkm)) {
                                                        foreach ($data_umkm as $key) { ?>
                                                            <tr>
                                                                <td><?php echo $num++; ?></td>
                                                                <td>
                                                                    <?php echo htmlspecialchars($key['nama']); ?><br>
                                                                    <span class="badge badge-info"><?php echo htmlspecialchars($key['nik']); ?></span>
                                                                </td>
                                                                <!-- Logika display Jenis Usaha diperbaiki -->
                                                                <td><?php echo ($key['ju'] == '1') ? 'UMKM Produk' : (($key['ju'] == '2') ? 'UMKM Jasa' : 'Tidak Diketahui'); ?></td>
                                                                <td><?php echo htmlspecialchars($key['notelp']); ?></td>
                                                                <td><?php echo htmlspecialchars($key['alamat']); ?></td>
                                                                <?php if (isset($_SESSION['level']) && $_SESSION['level'] == 1) { // Hanya tampilkan aksi untuk Admin ?>
                                                                    <td>
                                                                        <a href="<?php echo base_url('data-umkm/edit/' . $key['id_umkm']); ?>" class="btn btn-warning btn-sm">Ubah</a>
                                                                        <!-- Tombol hapus menggunakan SweetAlert -->
                                                                        <a onclick="myFunction('<?php echo htmlspecialchars($key['id_umkm']); ?>');" class="btn btn-danger btn-sm">
                                                                            <font color="#fff">Hapus</font>
                                                                        </a>
                                                                    </td>
                                                                <?php } ?>
                                                            </tr>
                                                    <?php }
                                                    } else { ?>
                                                        <tr>
                                                            <td colspan="6" class="text-center">Tidak ada data UMKM yang terdaftar.</td>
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
                                        <h5>Data UMKM + Penilaian</h5>
                                        <div class="card-header-right">
                                            <div class="btn-group card-option">
                                                <a href="<?php echo base_url('data-umkm/addnilai'); ?>" class="btn btn-primary btn-sm" role="button">Tambah Penilaian</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table id="example2" class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th style="background-color: #2ed88a; color:#ffffff;">#</th>
                                                        <th style="background-color: #2ed88a; color:#ffffff;">Nama</th>
                                                        <th style="background-color: #2ed88a; color:#ffffff;">C1</th>
                                                        <th style="background-color: #2ed88a; color:#ffffff;">C2</th>
                                                        <th style="background-color: #2ed88a; color:#ffffff;">C3</th>
                                                        <th style="background-color: #2ed88a; color:#ffffff;">C4</th>
                                                        <th style="background-color: #2ed88a; color:#ffffff;">C5</th>
                                                        <th style="background-color: #2ed88a; color:#ffffff;">C6</th>
                                                        <th style="background-color: #2ed88a; color:#ffffff;">C7</th>
                                                        <?php if (isset($_SESSION['level']) && $_SESSION['level'] == 1) { // Hanya tampilkan aksi untuk Admin ?>
                                                            <th style="background-color: #2ed88a; color:#ffffff;">Aksi</th>
                                                        <?php } ?>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $numm = 1;
                                                    // Pastikan $data_umkm_nilai ada dan merupakan array
                                                    if (isset($data_umkm_nilai) && is_array($data_umkm_nilai) && !empty($data_umkm_nilai)) {
                                                        foreach ($data_umkm_nilai as $nilai) { ?>
                                                            <tr>
                                                                <td><?php echo $numm++; ?></td>
                                                                <td><?php echo htmlspecialchars($nilai['nm_pdk']); ?></td>
                                                                <td><?php echo htmlspecialchars($this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C1'])['pilihan'] ?? 'N/A'); ?></td>
                                                                <td><?php echo htmlspecialchars($this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C2'])['pilihan'] ?? 'N/A'); ?></td>
                                                                <td><?php echo htmlspecialchars($this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C3'])['pilihan'] ?? 'N/A'); ?></td>
                                                                <td><?php echo htmlspecialchars($this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C4'])['pilihan'] ?? 'N/A'); ?></td>
                                                                <td><?php echo htmlspecialchars($this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C5'])['pilihan'] ?? 'N/A'); ?></td>
                                                                <td><?php echo htmlspecialchars($this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C6'])['pilihan'] ?? 'N/A'); ?></td>
                                                                <td><?php echo htmlspecialchars($this->Mdatakriteria->get_data_nilai_kriteria_id($nilai['C7'])['pilihan'] ?? 'N/A'); ?></td>
                                                                <?php if (isset($_SESSION['level']) && $_SESSION['level'] == 1) { // Hanya tampilkan aksi untuk Admin ?>
                                                                    <td>
                                                                        <a href="<?php echo base_url('data-umkm/editnilai/' . $nilai['id_umkm_nilai']); ?>" class="btn btn-warning btn-sm">Ubah</a>
                                                                        <a href="<?php echo base_url('data-umkm/removenilai/' . $nilai['id_umkm_nilai']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data penilaian ini?');">Hapus</a>
                                                                    </td>
                                                                <?php } ?>
                                                            </tr>
                                                    <?php }
                                                    } else { ?>
                                                        <tr>
                                                            <td colspan="10" class="text-center">Tidak ada data penilaian UMKM.</td>
                                                        </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- [ size-small-button ] end -->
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
                        <div class="form-group">
                            
                            <div class="form-line">
                                
                            </div>
                        </div>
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
<script>
    // Fungsi untuk konfirmasi hapus (menggunakan SweetAlert)
    function myFunction(recertid) {
        swal({
                title: "Konfirmasi Hapus",
                text: "Apakah Anda yakin ingin menghapus data UMKM ini? Ini akan menghapus data dasar UMKM, akun login, dan semua data penilaian terkait.",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Ya, Hapus!",
                cancelButtonText: "Batal",
                closeOnConfirm: false,
                closeOnCancel: true, // Biarkan modal tertutup saat batal
            },
            function(isConfirm) {
                if (isConfirm) {
                    window.location = "<?php echo site_url('data-umkm/remove/'); ?>" + recertid;
                } else {
                    swal({
                        title: "Dibatalkan",
                        text: "Penghapusan data UMKM dibatalkan.",
                        type: "error",
                        timer: 1500 // Tutup otomatis setelah 1.5 detik
                    });
                }
            });
    }

    // Tampilkan SweetAlert untuk flashdata sukses
    <?php if ($this->session->flashdata('success')) : ?>
        swal({
            title: "Berhasil",
            text: "<?php echo $this->session->flashdata('success'); ?>",
            type: "success",
            timer: 2000, // Tutup otomatis setelah 2 detik
            showConfirmButton: false
        });
    <?php endif; ?>

    // Tampilkan SweetAlert untuk flashdata error (misal NIK sudah terdaftar)
    <?php if ($this->session->flashdata('error')) : ?>
        swal({
            title: "Gagal",
            text: "<?php echo $this->session->flashdata('error'); ?>",
            type: "error",
            timer: 3000, // Tutup otomatis setelah 3 detik
            showConfirmButton: false
        });
    <?php endif; ?>
</script>
