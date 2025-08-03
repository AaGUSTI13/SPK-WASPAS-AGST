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
                                            <h5 class="m-b-10">Selamat Datang</h5>
                                        </div>
                                        <ul class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="<?php echo base_url('Chome'); ?>"><i class="feather icon-home"></i> Beranda</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="m-b-10">SISTEM PENDUKUNG KEPUTUSAN DI DESA KALIPUCANG</h3>
                                        <p class="text-muted">Selamat datang di Sistem Pendukung Keputusan Bantuan UMKM di Desa Kalipucang.</p>
                                    </div>
                                    <div class="card-body">
                                        <?php if (isset($_SESSION['level'])) { ?>
                                            <?php if ($_SESSION['level'] == 1) { // Untuk Admin ?>
                                                <h5>Halo, Admin <?php echo $_SESSION['nama']; ?>!</h5>
                                                <p>Anda dapat mengelola data kriteria, Data UMKM, dan melihat hasil perhitungan WASPAS dari menu di samping.</p>
                                                <hr>
                                                <h6>Statistik Cepat (Contoh)</h6>
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="card bg-primary text-white">
                                                            <div class="card-body">
                                                                <h6 class="text-white mb-2">Total Kriteria</h6>
                                                                <h2 class="text-white mb-0">5</h2> </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="card bg-success text-white">
                                                            <div class="card-body">
                                                                <h6 class="text-white mb-2">Total UMKM</h6>
                                                                <h2 class="text-white mb-0">20</h2> </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="card bg-info text-white">
                                                            <div class="card-body">
                                                                <h6 class="text-white mb-2">UMKM Belum Input Data</h6>
                                                                <h2 class="text-white mb-0">2</h2> </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php } else { // Untuk pengguna selain admin (termasuk UMKM) ?>
                                                <h5>Selamat Datang, <?php echo $_SESSION['nama']; ?>!</h5>
                                                <p>Anda telah berhasil masuk ke sistem Pendukung Keputusan Bantuan UMKM di Desa Kalipucang.</p>
                                                <?php } ?>
                                        <?php } else { // Untuk pengguna yang belum login atau level tidak terdefinisi ?>
                                            <h5>Selamat Datang di Sistem SPK Desa Kalipucang!</h5>
                                            <p>Silakan login untuk mengakses fitur-fitur sistem.</p>
                                        <?php } ?>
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