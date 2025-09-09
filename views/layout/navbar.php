<!-- Navbar Admin -->
<nav class="main-header navbar navbar-expand navbar-light" style="background-color: #00695C;">
    <!-- Sidebar toggle button-->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link text-white" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>
    </ul>

    <!-- Navbar Right Menu -->
    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <a href="<?= $base_url; ?>app/logout.php" class="nav-link text-white"
                onclick="return confirm('Yakin ingin keluar dari akun ini?')">
                <i class="fas fa-sign-out-alt mr-1"></i> Logout
            </a>
        </li>
    </ul>
</nav>