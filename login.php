<?php
include 'app/login_cek.php';

// Mengecek apakah admin sudah login
if (isset($_SESSION['username'])) {
?>
<script>
alert('Anda sedang aktif, tidak dapat mengakses halaman ini!');
window.location.href = 'dashboard';
</script>
<?php
    return false;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SIMKBS</title>
    <link rel="shortcut icon" href="asset_user/img/mabar-campur.png" type="image/x-icon">

    <!-- Font Icon -->
    <link rel="stylesheet" href="asset_login/fonts/material-icon/css/material-design-iconic-font.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="asset_login/css/style.css">

    <!-- Custom CSS -->
    <style>
    .signin-image img {
        width: 110%;
        /* diperbesar dari ukuran default */
        max-width: 380px;
        /* batasi agar tidak terlalu besar */
        height: auto;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    .logo-container {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
        justify-content: center;
    }

    .logo-container img {
        width: 100px;
        height: auto;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    .logo-container h4 {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 600;
        line-height: 1.4;
        color: #333;
    }

    @media screen and (max-width: 768px) {
        .signin-image img {
            width: 100%;
            max-width: 300px;
        }

        .logo-container {
            flex-direction: column;
            text-align: center;
        }
    }
    </style>
</head>

<body>
    <!-- Login Section -->
    <section class="sign-in">
        <div class="container position-center">
            <div class="signin-content">
                <!-- Gambar Login -->
                <div class="signin-image">
                    <figure>
                        <img src="asset_login/images/login.jpg" alt="Login Image">
                    </figure>
                </div>

                <!-- Form Login -->
                <div class="signin-form" style="margin-top: 2rem;">
                    <div class="logo-container">
                        <img src="asset_user/img/mabar-campur.png" alt="Logo">
                        <h4>
                            Sistem Manajemen Penduduk <br>
                            & Bantuan Sosial Desa
                        </h4>
                    </div>

                    <form action="" method="POST" class="register-form" id="login-form">
                        <div class="form-group">
                            <label for="your_name"><i class="zmdi zmdi-account material-icons-name"></i></label>
                            <input type="text" name="username" id="your_name" placeholder="Username" required />
                        </div>
                        <div class="form-group">
                            <label for="your_pass"><i class="zmdi zmdi-lock"></i></label>
                            <input type="password" name="pass" id="your_pass" placeholder="Password" required />
                        </div>
                        <div class="form-group form-button display-flex-center">
                            <input type="submit" name="login" id="signin" class="form-submit" value="Log in" />
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- JS -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="js/main.js"></script>
</body>

</html>