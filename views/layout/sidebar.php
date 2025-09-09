<!-- Main Sidebar Container -->
<aside class="main-sidebar elevation-4" style="background-color: #34495e;">

    <!-- Brand Logo -->
    <a href="<?= $base_url; ?>dashboard" class="brand-link d-flex align-items-center text-white border-bottom"
        style="padding: 1.2rem 1.2rem;">

        <!-- Logo Desa -->
        <img src="<?= $base_url; ?>dist/img/<?= $row_profil->logo_desa; ?>" alt="Logo"
            class="brand-image img-circle elevation-3"
            style="object-fit: cover; width: 60px; height: 60px; margin-right: 12px;">

        <!-- Nama Desa -->
        <span class="brand-text font-weight-bold" style="font-size: 16px;">
            <?= $row_profil->nama_desa; ?>
        </span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">

        <!-- Sidebar user panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center border-bottom">
            <div class="image">
                <img src="<?= $base_url; ?>dist/img/admin.png" class="img-circle elevation-2" alt="User Image"
                    style="width: 35px; height: 35px; object-fit: cover;">
            </div>
            <div class="info ml-2">
                <a href="<?= $base_url; ?>dashboard" class="d-block text-white font-weight-bold">
                    <?= $_SESSION['nama']; ?>
                </a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                <li class="nav-item">
                    <a href="<?= $base_url; ?>dashboard" class="nav-link text-white">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= $base_url; ?>data_kependudukan" class="nav-link text-white">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Data Kependudukan</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= $base_url; ?>data_kondisi_rumah" class="nav-link text-white">
                        <i class="nav-icon fas fa-door-closed"></i>
                        <p>Data Kondisi Rumah</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= $base_url; ?>data_klasifikasi_kependudukan" class="nav-link text-white">
                        <i class="nav-icon fas fa-sort-numeric-up"></i>
                        <p>Klasifikasi Penduduk</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= $base_url; ?>data_klasifikasi_bantuan" class="nav-link text-white">
                        <i class="nav-icon fas fa-hands-helping"></i>
                        <p>Klasifikasi Bantuan</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= $base_url; ?>control_panel" class="nav-link text-white">
                        <i class="nav-icon fas fa-cog"></i>
                        <p>Control Panel</p>
                    </a>
                </li>

            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>