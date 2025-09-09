<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Website Desa Watu Rambung</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Favicon -->
    <link rel="shortcut icon" href="<?= $base_url; ?>asset_user/img/mabar-campur.png" type="image/x-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= $base_url; ?>plugins/fontawesome-free/css/all.min.css">

    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">

    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="<?= $base_url; ?>dist/css/adminlte.min.css">

    <!-- DataTables -->
    <link rel="stylesheet" href="<?= $base_url; ?>plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="<?= $base_url; ?>plugins/datatables-responsive/css/responsive.bootstrap4.min.css">

    <!-- Select2 -->
    <link rel="stylesheet" href="<?= $base_url; ?>plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="<?= $base_url; ?>plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
</head>

<?php
// Fungsi Format Tanggal ke Bahasa Indonesia
function tgl_indo($tanggal)
{
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $pecahkan = explode('-', $tanggal);
    return $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
}
?>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        <!-- Konten akan dimulai di sini -->