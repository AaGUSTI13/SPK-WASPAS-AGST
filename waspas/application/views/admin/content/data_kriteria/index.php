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
                                            <h5 class="m-b-10">Data Kriteria</h5>
                                        </div>
                                        <ul class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="<?php echo base_url('Chome'); ?>"><i class="feather icon-home"></i></a></li>
                                            <li class="breadcrumb-item"><a href="#!">Data Kriteria</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- [ breadcrumb ] end -->
                        <!-- [ Main Content ] start -->
                        <div class="row">
                            <?php 
                            if (isset($data) && is_array($data) && !empty($data)) {
                                foreach ($data as $key) { // $key adalah data untuk setiap kriteria utama
                            ?>
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <h5>Kriteria <?php echo $key['nama_kriteria'] . ' (' . $key['kd_kriteria'] . ')' ?></h5>
                                                <div>
                                                    <!-- Tombol "Edit Kriteria" (master) DIHAPUS dari sini -->
                                                    <!-- Hanya menyisakan tombol "Tambah Pilihan" -->
                                                    <a href="<?php echo base_url(); ?>data-kriteria/add_pilihan_kriteria/<?= $key['id_kriteria'] ?>" class="btn btn-success btn-sm">
                                                        <i class="feather icon-plus"></i> Tambah Pilihan
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Pilihan</th>
                                                            <th>Bobot</th>
                                                            <th>Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $num = 1;
                                                        // Mengambil data pilihan nilai kriteria dari model
                                                        $nilai_kriteria_list = $this->Mdatakriteria->get_data_nilai_kriteria($key['id_kriteria']);
                                                        if (!empty($nilai_kriteria_list)) {
                                                            foreach ($nilai_kriteria_list as $nilai) { ?>
                                                                <tr>
                                                                    <td><?php echo $num++; ?></td>
                                                                    <td><?php echo $nilai['pilihan'] ?></td>
                                                                    <td><?php echo $nilai['nilai'] ?></td>
                                                                    <td>
                                                                        <!-- Tombol Ubah Pilihan -->
                                                                        <a href="<?php echo base_url(); ?>data-kriteria/edit/<?= $nilai['id_nilai_kriteria'] ?>" class="btn btn-warning btn-sm mr-1">Ubah</a>
                                                                        <!-- Tombol Hapus Pilihan -->
                                                                        <a href="<?php echo base_url(); ?>data-kriteria/delete_pilihan_kriteria/<?= $nilai['id_nilai_kriteria'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus pilihan ini?');">Hapus</a>
                                                                    </td>
                                                                </tr>
                                                        <?php }
                                                        } else { ?>
                                                            <tr>
                                                                <td colspan="4" class="text-center">Tidak ada pilihan nilai untuk kriteria ini.</td>
                                                            </tr>
                                                        <?php } ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php 
                                } // End foreach ($data as $key)
                            } else { // Jika $data kosong atau tidak diset
                            ?>
                                <div class="col-sm-12">
                                    <div class="alert alert-info text-center" role="alert">
                                        Tidak ada data kriteria ditemukan.
                                    </div>
                                </div>
                            <?php
                            }
                            ?>
                        </div>
                        <!-- [ Main Content ] end -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
