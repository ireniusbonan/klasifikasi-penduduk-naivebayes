<!-- ======= Header ======= -->
<header id="header" class="fixed-top d-flex align-items-center" style="background-color: #00695C;">
    <div class="container d-flex align-items-center justify-content-between">

        <!-- Logo dan Nama Desa -->
        <div class="d-flex align-items-center">
            <img src="<?= $base_url; ?>asset_user/img/mabar-putih.png" alt="Logo Desa"
                style="height: 70px; margin-right: 15px; object-fit: contain;">
            <span style="color: white; font-weight: bold; font-size: 20px;">DESA WATU RAMBUNG</span>
        </div>

        <!-- Navigasi -->
        <nav id="navbar" class="navbar">
            <ul>
                <li><a class="nav-link scrollto active text-white" href="#hero">Beranda</a></li>
                <li><a class="nav-link scrollto text-white" href="#about">Bansos</a></li>

                <!-- Dropdown Menu -->
                <li class="dropdown">
                    <a href="#" class="text-white">
                        <span>Kependudukan</span> <i class="bi bi-chevron-down"></i>
                    </a>
                    <ul style="background-color: #00695C;">
                        <li><a href="#Demografi" style="color: white;">Demografi Penduduk</a></li>
                        <li><a href="#Pendidikan" style="color: white;">Pendidikan</a></li>
                        <li><a href="#Pekerjaan" style="color: white;">Pekerjaan</a></li>
                        <li><a href="#Kelompok" style="color: white;">Kelompok Umur</a></li>
                        <li><a href="#Agama" style="color: white;">Agama</a></li>
                        <li><a href="#Dusun" style="color: white;">Dusun</a></li>
                    </ul>
                </li>

                <li><a class="nav-link scrollto text-white" href="#contact">Kontak</a></li>
                <li><a class="getstarted scrollto" href="login" style="color: #fff;">Login</a></li>
            </ul>
            <i class="bi bi-list mobile-nav-toggle text-white"></i>
        </nav><!-- .navbar -->
    </div>
</header><!-- End Header -->