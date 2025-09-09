<?php
$sql_pria = $mysqli->query("SELECT * FROM tabel_kependudukan WHERE JK='1'");
$sql_wanita = $mysqli->query("SELECT * FROM tabel_kependudukan WHERE JK='2'");
$sql_total = $mysqli->query("SELECT * FROM tabel_kependudukan");

$sql_belum_sekolah = $mysqli->query("SELECT * FROM tabel_kependudukan JOIN tabel_pendidikan ON tabel_kependudukan.NIK = tabel_pendidikan.NIK WHERE tabel_pendidikan.PENDIDIKAN_TERAKHIR='Tidak Sekolah'");
$sql_tidak_tamat_sd = $mysqli->query("SELECT * FROM tabel_kependudukan JOIN tabel_pendidikan ON tabel_kependudukan.NIK = tabel_pendidikan.NIK WHERE tabel_pendidikan.PENDIDIKAN_TERAKHIR='Tidak Tamat SD'");
$sql_sd = $mysqli->query("SELECT * FROM tabel_kependudukan JOIN tabel_pendidikan ON tabel_kependudukan.NIK = tabel_pendidikan.NIK WHERE tabel_pendidikan.PENDIDIKAN_TERAKHIR='SD dan Sederajat'");
$sql_smp = $mysqli->query("SELECT * FROM tabel_kependudukan JOIN tabel_pendidikan ON tabel_kependudukan.NIK = tabel_pendidikan.NIK WHERE tabel_pendidikan.PENDIDIKAN_TERAKHIR='SMP dan Sederajat'");
$sql_sma = $mysqli->query("SELECT * FROM tabel_kependudukan JOIN tabel_pendidikan ON tabel_kependudukan.NIK = tabel_pendidikan.NIK WHERE tabel_pendidikan.PENDIDIKAN_TERAKHIR='SMA dan Sederajat'");
$sql_diploma = $mysqli->query("SELECT * FROM tabel_kependudukan JOIN tabel_pendidikan ON tabel_kependudukan.NIK = tabel_pendidikan.NIK WHERE tabel_pendidikan.PENDIDIKAN_TERAKHIR='Diploma 1-3'");
$sql_s1 = $mysqli->query("SELECT * FROM tabel_kependudukan JOIN tabel_pendidikan ON tabel_kependudukan.NIK = tabel_pendidikan.NIK WHERE tabel_pendidikan.PENDIDIKAN_TERAKHIR='S1 dan Sederajat'");
$sql_s2 = $mysqli->query("SELECT * FROM tabel_kependudukan JOIN tabel_pendidikan ON tabel_kependudukan.NIK = tabel_pendidikan.NIK WHERE tabel_pendidikan.PENDIDIKAN_TERAKHIR='S2 dan Sederajat'");
$sql_s3 = $mysqli->query("SELECT * FROM tabel_kependudukan JOIN tabel_pendidikan ON tabel_kependudukan.NIK = tabel_pendidikan.NIK WHERE tabel_pendidikan.PENDIDIKAN_TERAKHIR='S3 dan Sederajat'");
// $total_ds1 = mysqli_num_rows($sql_diploma) + mysqli_num_rows($sql_s1);
?>
<!-- ======= Hero Section ======= -->
<section id="hero" class="d-flex align-items-center bg-light py-5">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center">
                <h1 class="fw-bold mb-3 text-success">Pemerintah Desa Watu Rambung</h1>
                <p style="text-align: justify; font-size: 1.1rem; color: #444;">
                    Sistem Pemerintah Desa Watu Rambung merupakan platform digital yang mengelola data kependudukan di
                    <strong><?= $row_profil->nama_desa; ?></strong>, menjadi klasifikasi penduduk dan bantuan sosial
                    yang transparan dan mudah diakses.
                </p>
                <div class="mt-3">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal" class="btn btn-lg px-4 text-white"
                        style="background-color: #00695C; transition: 0.3s;">
                        <i class="bi bi-search me-1"></i> Lihat Daftar Penerima Bantuan
                    </a>
                </div>
            </div>
            <div class="col-lg-6 order-1 order-lg-2 text-center">
                <img src="<?= $base_url; ?>asset_user/img/user.png" class="img-fluid animated"
                    alt="Ilustrasi Pemerintah Desa" style="max-height: 400px;">
            </div>
        </div>

        <!-- Modal Pencarian -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content shadow">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title" id="exampleModalLabel">🔍 Pencarian Data Penerima Bantuan</h5>
                        <button type="button" class="btn-close bg-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <form action="filter" method="GET">
                        <div class="modal-body">
                            <!-- Pencarian Berdasarkan -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">Pencarian Berdasarkan:</label><br>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="pencarian" value="rekomendasi"
                                        id="rekomendasi">
                                    <label class="form-check-label" for="rekomendasi">Rekomendasi Penerima
                                        Bantuan</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="pencarian" value="penerima"
                                        id="penerima">
                                    <label class="form-check-label" for="penerima">Penerima Bantuan</label>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Dusun -->
                                <div class="col-md-6 mb-3">
                                    <label for="dusun" class="form-label fw-bold">Dusun</label>
                                    <select id="dusun" name="dusun" class="form-select">
                                        <option value="" hidden>Pilih Dusun</option>
                                        <?php
                                        $result_dusun = $mysqli->query("SELECT * FROM tabel_dusun");
                                        while ($rows_dusun = $result_dusun->fetch_object()) {
                                            echo "<option value='$rows_dusun->id'>$rows_dusun->dusun</option>";
                                        }
                                        ?>
                                    </select>
                                </div>

                                <!-- Jenis Bantuan -->
                                <div class="col-md-6 mb-3">
                                    <label for="jenis_bantuan" class="form-label fw-bold">Jenis Bantuan</label>
                                    <select id="jenis_bantuan" name="jenis_bantuan" class="form-select">
                                        <option value="" hidden>--Pilih Jenis Bantuan--</option>
                                        <option value="BPNT">Bantuan Sembako (BPNT)</option>
                                        <option value="PKH">Bantuan PKH</option>
                                        <option value="BST">Bantuan Sosial Tunai (BST)</option>
                                        <option value="BLT">BLT Dana Desa</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer justify-content-between">
                            <button type="button" class="btn btn-outline-secondary"
                                data-bs-dismiss="modal">Batal</button>
                            <button type="submit" name="terapkan" value="filter_data" class="btn text-white"
                                style="background-color: #042165;">Terapkan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End Modal -->
    </div>
</section>
<!-- End Hero Section -->

<main id="main">

    <!-- ======= About Section ======= -->
    <section id="about" class="about">
        <div class="container">


            <div class="footer-newsletter py-5" style="background-color: #f8f9fa;">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-8 text-center">
                            <h2 class="mb-3" style="color: #1d3557; font-weight: bold;">Cari Informasi Penerima Bantuan
                            </h2>
                            <p class="mb-4" style="color: #457b9d;">Masukkan NIK Kepala Keluarga untuk melihat status
                                bantuan sosial</p>

                            <!-- Form Pencarian -->
                            <form class="d-flex custom-search justify-content-center" action="search" method="GET">
                                <input class="form-control me-2 shadow-sm" type="number" name="nik"
                                    placeholder="Masukan NIK Kepala Keluarga" aria-label="Search" required
                                    style="max-width: 400px; border-color: #a8dadc;">
                                <button class="btn text-white shadow-sm" type="submit"
                                    style="background-color: #1d3557;">
                                    Cari
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="row justify-content-center">
            <div class="col-lg-2 d-flex align-items-center justify-content-center about-img">
                <img src="<?= $base_url; ?>asset_user/img/search.png" class="img-fluid" alt="" data-aos="zoom-in">
            </div>
            <div class="text-center">
                <h6>Cari Informasi Penerima Bantuan</h6>
                <p>Untuk mengecek siapa saja yang menerima bantuan, Anda dapat memulai dengan Memasukkan NIK dari kepala
                    keluarga yang ingin dicari.</p>
            </div>
        </div>

        <div class="row justify-content-center mt-5">
            <div class="col-lg-2 d-flex align-items-center justify-content-center about-img pb-3">
                <img src="<?= $base_url; ?>asset_user/img/artboard1.png" style="width: 300px !important;" alt=""
                    data-aos="zoom-in">
            </div>
            <div class="row align-items-center justify-content-center">
                <div class="col-lg-7 text-center">
                    <h2 style="font-size: 1.5rem;">Klasifikasi Bantuan</h2>
                    <p>
                        Dalam pengklasifikasian bantuan, sistem ini menggunakan kriteria - kriteria yang berdasarkan
                        keputusan
                        Menteri Sosial Republik Indonesia Nomor : 146 / HUK / 2013 tentang penetapan kriteria dan
                        Pendataan Fakir
                        Miskin dan Orang Tidak Mampu terdiri atas 14 (empat belas) kriteria kemiskinan.

                    </p>
                </div>
            </div>
        </div>
    </section><!-- End About Section -->

    <!-- ======= Kependudukan ======= -->

    <!-- Infografis Kependudukan -->
    <section id="Demografi" class="py-5" style="background: #f9f9f9;">
        <div class="container" data-aos="fade-up">

            <!-- Judul -->
            <div class="section-title text-center mb-5">
                <h2 class="fw-bold text-primary">Infografis Kependudukan</h2>
                <p class="text-muted fs-5">Data demografi penduduk <strong><?= $row_profil->nama_desa; ?></strong>
                </p>
            </div>

            <!-- Kartu Statistik -->
            <div class="row g-4 justify-content-center">

                <!-- Laki-laki -->
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm border-0 text-center h-100 p-4 bg-white rounded-4" data-aos="zoom-in"
                        data-aos-delay="100">
                        <img src="<?= $base_url; ?>asset_user/img/4x/laki@4x-8.png" alt="Laki-laki"
                            class="img-fluid mb-3 mx-auto" style="max-height: 90px;">
                        <h5 class="fw-semibold text-secondary">Jumlah Laki-laki</h5>
                        <p class="fs-4 fw-bold text-dark"><?= mysqli_num_rows($sql_pria); ?> <span
                                class="fs-6">Jiwa</span></p>
                    </div>
                </div>

                <!-- Perempuan -->
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm border-0 text-center h-100 p-4 bg-white rounded-4" data-aos="zoom-in"
                        data-aos-delay="200">
                        <img src="<?= $base_url; ?>asset_user/img/4x/perempuan@4x-8.png" alt="Perempuan"
                            class="img-fluid mb-3 mx-auto" style="max-height: 90px;">
                        <h5 class="fw-semibold text-secondary">Jumlah Perempuan</h5>
                        <p class="fs-4 fw-bold text-dark"><?= mysqli_num_rows($sql_wanita); ?> <span
                                class="fs-6">Jiwa</span></p>
                    </div>
                </div>

                <!-- Total -->
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm border-0 text-center h-100 p-4 bg-white rounded-4" data-aos="zoom-in"
                        data-aos-delay="300">
                        <img src="<?= $base_url; ?>asset_user/img/4x/total@4x-8.png" alt="Total Penduduk"
                            class="img-fluid mb-3 mx-auto" style="max-height: 90px;">
                        <h5 class="fw-semibold text-secondary">Total Penduduk</h5>
                        <p class="fs-4 fw-bold text-dark"><?= mysqli_num_rows($sql_total); ?> <span
                                class="fs-6">Jiwa</span></p>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- Pendidikan -->
    <section id="Pendidikan" class="services section-bg">
        <div class="container" data-aos="fade-up">

            <div class="section-title">
                <h2>Infografis Pendidikan</h2>
                <p>Pendidikan</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/belumsekolah@4x-8.png" alt="">
                        </div>
                        <h4 class="title"><a href="">Belum Sekolah</a></h4>
                        <p class="description">Jumlah penduduk yang belum sekolah di <?= $row_profil->nama_desa; ?>
                            adalah <b><?= mysqli_num_rows($sql_belum_sekolah); ?></b> Jiwa</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/putussekolah@4x-8.png" alt="">
                        </div>
                        <h4 class="title"><a href="">Tidak Tamat SD</a></h4>
                        <p class="description">Jumlah penduduk yang tidak tamat SD di <?= $row_profil->nama_desa; ?>
                            adalah <b><?= mysqli_num_rows($sql_tidak_tamat_sd); ?></b> Jiwa</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/sd_1@4x-8.png" alt=""></div>
                        <h4 class="title"><a href="">Tamat SD/Sederajat</a></h4>
                        <p class="description">Jumlah penduduk yang tamat SD/Sederajat di <?= $row_profil->nama_desa; ?>
                            adalah <b><?= mysqli_num_rows($sql_sd); ?></b> Jiwa</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/smp@4x-8.png" alt=""></div>
                        <h4 class="title"><a href="">SLTP/Sederajat</a></h4>
                        <p class="description">Jumlah penduduk yang tamat SLTP/Sederajat di Desa Butu adalah
                            <b><?= mysqli_num_rows($sql_smp); ?></b> Jiwa
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/sma@4x-8.png" alt=""></div>
                        <h4 class="title"><a href="">SLTA/Sederajat</a></h4>
                        <p class="description">Jumlah penduduk yang tamat SLTA/Sederajat di
                            <?= $row_profil->nama_desa; ?> adalah <b><?= mysqli_num_rows($sql_sma); ?></b> Jiwa</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/study/d3@4x-8.png" alt=""></div>
                        <h4 class="title"><a href="">Diploma 1-3</a></h4>
                        <p class="description">Jumlah penduduk yang Diploma 1-3 di <?= $row_profil->nama_desa; ?> adalah
                            <b><?= mysqli_num_rows($sql_diploma); ?></b> Jiwa
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/study/s1@4x-8.png" alt=""></div>
                        <h4 class="title"><a href="">Strata 1</a></h4>
                        <p class="description">Jumlah penduduk yang Strata 1 di <?= $row_profil->nama_desa; ?> adalah
                            <b><?= mysqli_num_rows($sql_s1); ?></b> Jiwa
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/study/s2@4x-8.png" alt=""></div>
                        <h4 class="title"><a href="">Strata 2</a></h4>
                        <p class="description">Jumlah penduduk yang Strata 2 di <?= $row_profil->nama_desa; ?> adalah
                            <b><?= mysqli_num_rows($sql_s2); ?></b> Jiwa
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/study/s3@4x-8.png" alt=""></div>
                        <h4 class="title"><a href="">Strata 3</a></h4>
                        <p class="description">Jumlah penduduk yang Strata di <?= $row_profil->nama_desa; ?> adalah
                            <b><?= mysqli_num_rows($sql_s3); ?></b> Jiwa
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </section>
    <!-- Akhir pendidikan -->



    <!-- Pekerjaan -->

    <section id="Pekerjaan" class="services section-bg">
        <div class="container" data-aos="fade-up">

            <div class="section-title">
                <h2>Infografis Pekerjaan</h2>
                <p>Pekerjaan</p>
            </div>

            <?php
            $sql_blmbekerja = $mysqli->query("SELECT * FROM tabel_kependudukan JOIN tabel_pekerjaan ON tabel_kependudukan.NIK = tabel_pekerjaan.NIK WHERE tabel_pekerjaan.PEKERJAAN='Tidak Bekerja'");
            $sql_petani = $mysqli->query("SELECT * FROM tabel_kependudukan JOIN tabel_pekerjaan ON tabel_kependudukan.NIK = tabel_pekerjaan.NIK WHERE tabel_pekerjaan.PEKERJAAN='Petani'");
            $sql_buruh_tani = $mysqli->query("SELECT * FROM tabel_kependudukan JOIN tabel_pekerjaan ON tabel_kependudukan.NIK = tabel_pekerjaan.NIK WHERE tabel_pekerjaan.PEKERJAAN='Buruh Tani'");
            $sql_buruh_kebun = $mysqli->query("SELECT * FROM tabel_kependudukan JOIN tabel_pekerjaan ON tabel_kependudukan.NIK = tabel_pekerjaan.NIK WHERE tabel_pekerjaan.PEKERJAAN='Buruh Perkebunan'");
            $sql_buruh_bangunan = $mysqli->query("SELECT * FROM tabel_kependudukan JOIN tabel_pekerjaan ON tabel_kependudukan.NIK = tabel_pekerjaan.NIK WHERE tabel_pekerjaan.PEKERJAAN='Buruh Bangunan'");
            $sql_nelayan = $mysqli->query("SELECT * FROM tabel_kependudukan JOIN tabel_pekerjaan ON tabel_kependudukan.NIK = tabel_pekerjaan.NIK WHERE tabel_pekerjaan.PEKERJAAN='Nelayan'");
            $sql_guru = $mysqli->query("SELECT * FROM tabel_kependudukan JOIN tabel_pekerjaan ON tabel_kependudukan.NIK = tabel_pekerjaan.NIK WHERE tabel_pekerjaan.PEKERJAAN='Guru'");
            $sql_pedagang_kecil = $mysqli->query("SELECT * FROM tabel_kependudukan JOIN tabel_pekerjaan ON tabel_kependudukan.NIK = tabel_pekerjaan.NIK WHERE tabel_pekerjaan.PEKERJAAN='Pedagang Kecil'");
            $sql_pedagang_besar = $mysqli->query("SELECT * FROM tabel_kependudukan JOIN tabel_pekerjaan ON tabel_kependudukan.NIK = tabel_pekerjaan.NIK WHERE tabel_pekerjaan.PEKERJAAN='Pedagang Besar'");
            $sql_industri = $mysqli->query("SELECT * FROM tabel_kependudukan JOIN tabel_pekerjaan ON tabel_kependudukan.NIK = tabel_pekerjaan.NIK WHERE tabel_pekerjaan.PEKERJAAN='Pengolahan/Industri'");
            $sql_pns = $mysqli->query("SELECT * FROM tabel_kependudukan JOIN tabel_pekerjaan ON tabel_kependudukan.NIK = tabel_pekerjaan.NIK WHERE tabel_pekerjaan.PEKERJAAN='PNS'");
            $sql_pensiun = $mysqli->query("SELECT * FROM tabel_kependudukan JOIN tabel_pekerjaan ON tabel_kependudukan.NIK = tabel_pekerjaan.NIK WHERE tabel_pekerjaan.PEKERJAAN='Pensiunan'");
            $sql_perdesa = $mysqli->query("SELECT * FROM tabel_kependudukan JOIN tabel_pekerjaan ON tabel_kependudukan.NIK = tabel_pekerjaan.NIK WHERE tabel_pekerjaan.PEKERJAAN='Perangkat Desa'");
            $sql_tki = $mysqli->query("SELECT * FROM tabel_kependudukan JOIN tabel_pekerjaan ON tabel_kependudukan.NIK = tabel_pekerjaan.NIK WHERE tabel_pekerjaan.PEKERJAAN='TKI'");
            ?>

            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/belumberkerja@4x-8.png" alt="">
                        </div>
                        <h4 class="title"><a href="">Belum/Tidak Berkerja</a></h4>
                        <p class="description">Jumlah penduduk yang belum/tidak berkerja di
                            <?= $row_profil->nama_desa; ?> adalah <b><?= mysqli_num_rows($sql_blmbekerja); ?></b> Jiwa
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/job/petani.png" alt=""
                                class="mt-3 mb-4" width="50%"></div>
                        <h4 class="title"><a href="">Petani/Pekebun</a></h4>
                        <p class="description">Jumlah penduduk yang berkerja sebagai Petani/Pekebun di
                            <?= $row_profil->nama_desa; ?> adalah <b><?= mysqli_num_rows($sql_petani); ?></b> Jiwa</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/job/buruh_tani.png" alt=""
                                class="mt-3 mb-4" width="50%"></div>
                        <h4 class="title"><a href="">Buruh Tani</a></h4>
                        <p class="description">Jumlah penduduk yang berkerja sebagai Buruh Tani di
                            <?= $row_profil->nama_desa; ?> adalah <b><?= mysqli_num_rows($sql_buruh_tani); ?></b> Jiwa
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/job/buruh_kebun.png" alt=""
                                class="mt-3 mb-4" width="50%"></div>
                        <h4 class="title"><a href="">Buruh Perkebunan</a></h4>
                        <p class="description">Jumlah penduduk yang berkerja sebagai Buruh Perkebunan di
                            <?= $row_profil->nama_desa; ?> adalah <b><?= mysqli_num_rows($sql_buruh_kebun); ?></b> Jiwa
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/job/buruh_bangunan.png" alt=""
                                class="mt-3 mb-4" width="50%"></div>
                        <h4 class="title"><a href="">Buruh Bangunan</a></h4>
                        <p class="description">Jumlah penduduk yang berkerja sebagai Buruh Bangunan di
                            <?= $row_profil->nama_desa; ?> adalah <b><?= mysqli_num_rows($sql_buruh_bangunan); ?></b>
                            Jiwa</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/job/nelayan.png" alt=""
                                class="mt-3 mb-4" width="50%"></div>
                        <h4 class="title"><a href="">Nelayan</a></h4>
                        <p class="description">Jumlah penduduk yang berkerja sebagai Nelayan di
                            <?= $row_profil->nama_desa; ?> adalah <b><?= mysqli_num_rows($sql_nelayan); ?></b> Jiwa</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/job/pedagang.png" alt=""
                                class="mt-3 mb-4" width="50%"></div>
                        <h4 class="title"><a href="">Pedagang Kecil</a></h4>
                        <p class="description">Jumlah penduduk yang berkerja sebagai Pedagang di
                            <?= $row_profil->nama_desa; ?> adalah <b><?= mysqli_num_rows($sql_pedagang_kecil); ?></b>
                            Jiwa</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/job/pedagang.png" alt=""
                                class="mt-3 mb-4" width="50%"></div>
                        <h4 class="title"><a href="">Pedagang Besar</a></h4>
                        <p class="description">Jumlah penduduk yang berkerja sebagai Pedagang di
                            <?= $row_profil->nama_desa; ?> adalah <b><?= mysqli_num_rows($sql_pedagang_besar); ?></b>
                            Jiwa</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/job/industry.png" alt=""
                                class="mt-3 mb-4" width="50%"></div>
                        <h4 class="title"><a href="">Industri</a></h4>
                        <p class="description">Jumlah penduduk yang berkerja sebagai Industri di
                            <?= $row_profil->nama_desa; ?> adalah <b><?= mysqli_num_rows($sql_industri); ?></b> Jiwa</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/job/guru.png" alt=""
                                class="mt-3 mb-4" width="50%"></div>
                        <h4 class="title"><a href="">Guru</a></h4>
                        <p class="description">Jumlah penduduk yang berkerja sebagai Guru di
                            <?= $row_profil->nama_desa; ?> adalah <b><?= mysqli_num_rows($sql_guru); ?></b> Jiwa</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/job/pns.png" alt=""
                                class="mt-3 mb-4" width="50%"></div>
                        <h4 class="title"><a href="">PNS</a></h4>
                        <p class="description">Jumlah penduduk yang berkerja sebagai PNS di
                            <?= $row_profil->nama_desa; ?> adalah <b><?= mysqli_num_rows($sql_pns); ?></b> Jiwa</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/job/pensiunan.png" alt=""
                                class="mt-3 mb-4" width="50%"></div>
                        <h4 class="title"><a href="">Pensiunan</a></h4>
                        <p class="description">Jumlah penduduk yang berkerja sebagai Pensiunan di
                            <?= $row_profil->nama_desa; ?> adalah <b><?= mysqli_num_rows($sql_pensiun); ?></b> Jiwa</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/job/perangkat_desa.png" alt=""
                                class="mt-3 mb-4" width="50%"></div>
                        <h4 class="title"><a href="">Perangkat Desa</a></h4>
                        <p class="description">Jumlah penduduk yang berkerja sebagai Perangkat Desa di
                            <?= $row_profil->nama_desa; ?> adalah <b><?= mysqli_num_rows($sql_perdesa); ?></b> Jiwa</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/job/TKI.png" alt=""
                                class="mt-3 mb-4" width="50%"></div>
                        <h4 class="title"><a href="">TKI</a></h4>
                        <p class="description">Jumlah penduduk yang berkerja sebagai TKI di
                            <?= $row_profil->nama_desa; ?> adalah <b><?= mysqli_num_rows($sql_tki); ?></b> Jiwa</p>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- Akhir Pekerjaan -->


    <!-- Kelompok umur -->

    <section id="Kelompok" class="services section-bg">
        <div class="container" data-aos="fade-up">

            <div class="section-title">
                <h2>Infografis Umur</h2>
                <p>Kelompok Umur</p>
            </div>

            <?php
            $sql_umur_bayi = $mysqli->query("SELECT * FROM tabel_kependudukan WHERE TAHUN BETWEEN 0 AND 4");
            $sql_umur_anak = $mysqli->query("SELECT * FROM tabel_kependudukan WHERE TAHUN BETWEEN 5 AND 11");
            $sql_umur_remaja = $mysqli->query("SELECT * FROM tabel_kependudukan WHERE TAHUN BETWEEN 12 AND 25");
            $sql_umur_dewasa = $mysqli->query("SELECT * FROM tabel_kependudukan WHERE TAHUN BETWEEN 26 AND 45");
            $sql_umur_lansia = $mysqli->query("SELECT * FROM tabel_kependudukan WHERE TAHUN > 45");
            ?>

            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/bayi_1@4x-8.png" alt=""></div>
                        <h4 class="title"><a href="">Bayi</a></h4>
                        <p class="description">Jumlah bayi yang berada di <?= $row_profil->nama_desa; ?> adalah
                            <b><?= mysqli_num_rows($sql_umur_bayi); ?></b> Jiwa
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/anak@4x-8.png" alt=""></div>
                        <h4 class="title"><a href="">Anak-anak</a></h4>
                        <p class="description">Jumlah anak-anak yang berada di <?= $row_profil->nama_desa; ?> adalah
                            <b><?= mysqli_num_rows($sql_umur_anak); ?></b> Jiwa
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/remaja_1@4x-8.png" alt=""></div>
                        <h4 class="title"><a href="">Remaja</a></h4>
                        <p class="description">Jumlah remaja yang berada di <?= $row_profil->nama_desa; ?> adalah
                            <b><?= mysqli_num_rows($sql_umur_remaja); ?></b> Jiwa
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/dewasa_1@4x-8.png" alt=""></div>
                        <h4 class="title"><a href="">Dewasa</a></h4>
                        <p class="description">Jumlah orang dewasa yang berada adi <?= $row_profil->nama_desa; ?> adalah
                            <b><?= mysqli_num_rows($sql_umur_dewasa); ?></b> Jiwa
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/orang tua_1@4x-8.png" alt="">
                        </div>
                        <h4 class="title"><a href="">Lansia</a></h4>
                        <p class="description">Jumlah orang tua yang berada di <?= $row_profil->nama_desa; ?> adalah
                            <b><?= mysqli_num_rows($sql_umur_lansia); ?></b> Jiwa
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- end kelopok umur   -->


    <!-- Agama -->
    <section id="Agama" class="services section-bg">
        <div class="container" data-aos="fade-up">

            <div class="section-title">
                <h2>Infografis Agama</h2>
                <p>Agama</p>
            </div>

            <?php
            $sql_islam = $mysqli->query("SELECT * FROM tabel_kependudukan WHERE AGAMA='islam'");
            $sql_kristen = $mysqli->query("SELECT * FROM tabel_kependudukan WHERE AGAMA='kristen'");
            $sql_katolik = $mysqli->query("SELECT * FROM tabel_kependudukan WHERE AGAMA='katolik'");
            $sql_budha = $mysqli->query("SELECT * FROM tabel_kependudukan WHERE AGAMA='budha'");
            $sql_hindu = $mysqli->query("SELECT * FROM tabel_kependudukan WHERE AGAMA='hindu'");
            $sql_khonghucu = $mysqli->query("SELECT * FROM tabel_kependudukan WHERE AGAMA='khonghucu'");
            ?>

            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/religion/islam.png" alt=""
                                class="p-3" width="50%"></div>
                        <h4 class="title"><a href="">Islam</a></h4>
                        <p class="description">Jumlah orang yang memeluk agama Islam di <?= $row_profil->nama_desa; ?>
                            adalah <b><?= mysqli_num_rows($sql_islam); ?></b> Jiwa</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/religion/christian.png" alt=""
                                class="p-3" width="50%"></div>
                        <h4 class="title"><a href="">Kristen</a></h4>
                        <p class="description">Jumlah orang yang memeluk agama Kristen di <?= $row_profil->nama_desa; ?>
                            adalah <b><?= mysqli_num_rows($sql_kristen); ?></b> Jiwa</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/religion/christian.png" alt=""
                                class="p-3" width="50%"></div>
                        <h4 class="title"><a href="">Katolik</a></h4>
                        <p class="description">Jumlah orang yang memeluk agama Kristen di <?= $row_profil->nama_desa; ?>
                            adalah <b><?= mysqli_num_rows($sql_katolik); ?></b> Jiwa</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon">
                            <img src="<?= $base_url; ?>asset_user/img/4x/religion/buddhism.png" alt="" class="p-3"
                                width="50%">
                        </div>
                        <h4 class="title"><a href="">Budha</a></h4>
                        <p class="description">Jumlah orang yang memeluk agama Kristen di <?= $row_profil->nama_desa; ?>
                            adalah <b><?= mysqli_num_rows($sql_budha); ?></b> Jiwa</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/religion/hinduism.png" alt=""
                                class="p-3" width="50%"></div>
                        <h4 class="title"><a href="">Hindu</a></h4>
                        <p class="description">Jumlah orang yang memeluk agama Kristen di <?= $row_profil->nama_desa; ?>
                            adalah <b><?= mysqli_num_rows($sql_hindu); ?></b> Jiwa</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/religion/confucianism.png" alt=""
                                class="p-3" width="50%"></div>
                        <h4 class="title"><a href="">Khonghucu</a></h4>
                        <p class="description">Jumlah orang yang memeluk agama Kristen di <?= $row_profil->nama_desa; ?>
                            adalah <b><?= mysqli_num_rows($sql_khonghucu); ?></b> Jiwa</p>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- end agama -->


    <!-- Dusun -->

    <section id="Dusun" class="services section-bg">
        <div class="container" data-aos="fade-up">

            <div class="section-title">
                <h2>Infografis Dusun</h2>
                <p>Dusun</p>
            </div>

            <div class="row justify-content-center">
                <?php
                $query_dusun = $mysqli->query("SELECT * FROM tabel_dusun");
                while ($rows_dusun = $query_dusun->fetch_assoc()) {
                ?>
                <div class="col-md-6 col-lg-3 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><img src="<?= $base_url; ?>asset_user/img/4x/dusun_1@4x-8.png" alt=""></div>
                        <h4 class="title"><a href=""><?= $rows_dusun['dusun']; ?></a></h4>
                        <p class="description">
                            Jumlah penduduk yang berada di <?= $rows_dusun['dusun']; ?> di
                            <?= $row_profil->nama_desa; ?> adalah
                            <b>
                                <?php
                                    $tot_dusun = $mysqli->query("SELECT * FROM tabel_kependudukan WHERE DSN='$rows_dusun[id]'");
                                    echo mysqli_num_rows($tot_dusun);
                                    ?>
                            </b>
                            Jiwa
                        </p>
                    </div>
                </div>
                <?php
                }
                ?>
            </div>

        </div>
    </section>

    <!-- end dusun -->

    <!-- End Kependudukan -->


    <!-- ======= Contact Us Section ======= -->
    <section id="contact" class="contact py-5">
        <div class="container" data-aos="fade-up">

            <div class="section-title mb-4">
                <h2 style="color: #1d3557;">Hubungi Kami</h2>
                <p style="color: #457b9d;">Hubungi kami untuk melalui</p>
            </div>

            <div class="row align-items-stretch">
                <!-- Kolom Info Lokasi dan Email -->
                <div class="col-lg-5 mb-4 mb-lg-0">
                    <div class="info p-4 h-100 shadow-sm rounded bg-white">
                        <div class="mb-4">
                            <i class="bi bi-geo-alt" style="font-size: 24px; color: #e63946;"></i>
                            <h4 class="mt-2">Lokasi:</h4>
                            <p class="mb-0"><?= $row_profil->alamat; ?></p>
                        </div>

                        <div>
                            <i class="bi bi-envelope" style="font-size: 24px; color: #457b9d;"></i>
                            <h4 class="mt-2">Email:</h4>
                            <p class="mb-0">
                                <a href="mailto:<?= $row_profil->email; ?>" style="text-decoration: none; color: #000;">
                                    <?= $row_profil->email; ?>
                                </a>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Kolom Google Maps -->
                <div class="col-lg-7">
                    <div class="h-100 shadow-sm rounded overflow-hidden">
                        <div style="height: 100%; min-height: 300px;">
                            <?= html_entity_decode($row_profil->maps); ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <!-- End Contact Us Section -->


</main><!-- End #main -->