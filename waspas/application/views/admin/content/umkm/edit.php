<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Data UMKM</title>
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
                                            <h5 class="m-b-10">Ubah Data UMKM</h5>
                                        </div>
                                        <ul class="breadcrumb">
                                            <!-- Link Beranda diperbarui ke Chome -->
                                            <li class="breadcrumb-item"><a href="<?php echo base_url('Chome'); ?>"><i class="feather icon-home"></i></a></li>
                                            <li class="breadcrumb-item"><a href="<?php echo base_url('data-umkm'); ?>">Data UMKM</a></li>
                                            <li class="breadcrumb-item"><a href="#!">Ubah Data</a></li>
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
                                        <h5>Ubah Data UMKM</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <?php
                                                // PENTING: Pastikan $data_umkm ada dan tidak kosong
                                                if (isset($data_umkm) && !empty($data_umkm)) {
                                                    echo form_open('data-umkm/edit/' . htmlspecialchars($data_umkm['id_umkm']));
                                                ?>
                                                    <div class="form-group">
                                                        <label for="nik">NIK</label>
                                                        <!-- NIK biasanya tidak diubah setelah terdaftar -->
                                                        <input type="text" value="<?php echo htmlspecialchars($data_umkm['nik'] ?? ''); ?>" name="nik" class="form-control" disabled>
                                                        <!-- Hidden input untuk mengirim NIK jika disabled -->
                                                        <input type="hidden" name="nik_hidden" value="<?php echo htmlspecialchars($data_umkm['nik'] ?? ''); ?>">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="nama">Nama UMKM</label>
                                                        <input type="text" value="<?php echo htmlspecialchars($data_umkm['nama'] ?? ''); ?>" name="nama" class="form-control" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="ju">Jenis UMKM</label>
                                                        <select name="ju" class="form-control" required="">
                                                            <option value="">Pilih Jenis UMKM</option>
                                                            <option value="1" <?php echo (isset($data_umkm['ju']) && $data_umkm['ju'] == '1') ? 'selected' : ''; ?>>UMKM Produk</option>
                                                            <option value="2" <?php echo (isset($data_umkm['ju']) && $data_umkm['ju'] == '2') ? 'selected' : ''; ?>>UMKM Jasa</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="alamat">Alamat</label>
                                                        <textarea name="alamat" class="form-control"><?php echo htmlspecialchars($data_umkm['alamat'] ?? ''); ?></textarea>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="notelp">Nomor Telepon</label>
                                                        <input type="text" value="<?php echo htmlspecialchars($data_umkm['notelp'] ?? ''); ?>" name="notelp" class="form-control" required>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                                    <a href="<?php echo base_url('data-umkm'); ?>" class="btn btn-secondary">Batal</a>
                                                </form>
                                                <?php
                                                } else {
                                                    echo '<div class="alert alert-danger" role="alert">Data UMKM tidak ditemukan atau ID tidak valid.</div>';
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
</body>
</html>
