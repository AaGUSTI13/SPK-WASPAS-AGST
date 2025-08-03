<!-- Pastikan Anda memiliki struktur HTML lengkap di sini, ini hanya bagian form-nya -->
<!-- Misalnya, disisipkan ke dalam template vutama.php -->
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
                                            <h5 class="m-b-10">Ubah Pilihan Kriteria</h5>
                                        </div>
                                        <ul class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="<?php echo base_url('Chome'); ?>"><i class="feather icon-home"></i></a></li>
                                            <li class="breadcrumb-item"><a href="<?php echo base_url('data-kriteria'); ?>">Data Kriteria</a></li>
                                            <li class="breadcrumb-item"><a href="#!">Ubah Pilihan</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Ubah Pilihan untuk Kriteria: <?php echo isset($kriteria_utama['nama_kriteria']) ? $kriteria_utama['nama_kriteria'] : 'N/A'; ?></h5>
                                    </div>
                                    <div class="card-body">
                                        <?php echo form_open('data-kriteria/edit/' . $datanilai['id_nilai_kriteria']); ?>
                                            <div class="form-group">
                                                <label for="pilihan">Pilihan</label>
                                                <input type="text" name="pilihan" class="form-control" value="<?php echo $datanilai['pilihan']; ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="nilai">Bobot (Nilai)</label>
                                                <input type="number" name="nilai" class="form-control" value="<?php echo $datanilai['nilai']; ?>" required>
                                            </div>
                                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                            <a href="<?php echo base_url('data-kriteria'); ?>" class="btn btn-secondary">Batal</a>
                                        </form>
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
