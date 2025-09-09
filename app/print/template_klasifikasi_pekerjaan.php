<?php 
require_once '../koneksi.php';
$url= "http://$_SERVER[HTTP_HOST]/simkbs/";
$sql_profil = "SELECT * FROM tabel_control WHERE id=1";
$result_profil = $mysqli->query($sql_profil);
$row_profil = $result_profil->fetch_object();

// daftar pekerjaan yang mau ditampilkan
$pekerjaan_list = [
    "Petani",
    "Buruh Tani",
    "Nelayan",
    "Buruh Bangunan",
    "Buruh Perkebunan",
    "Pedagang",
    "Pengolahan/Industri",
    "Guru",
    "PNS",
    "Pensiunan",
    "Perangkat Desa",
    "TKI",
    "Lainnya"
];
$tahun = date("Y"); // otomatis tahun berjalan
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <title>Klasifikasi Berdasarkan Pekerjaan Utama</title>
    <style>
    .display-data {
        font-size: 12px;
        border: 1px solid black;
        width: 100%;
        border-collapse: collapse;
    }

    .display-data th,
    .display-data td {
        border: 1px solid black;
        text-align: center;
        padding: 4px;
    }

    .display-header {
        margin-bottom: 1rem;
    }

    .display-header td {
        text-align: center;
    }

    h4 {
        text-align: center;
        margin: 10px 0;
    }
    </style>
</head>

<body>
    <!-- Header -->
    <table width="100%" class="display-header">
        <tr>
            <td>
                <img src="<?= $url; ?>dist/img/<?= $row_profil->logo_desa; ?>" alt="logo-kab" width="50">
            </td>
        </tr>
        <tr>
            <td>
                <h3>Kantor <?= $row_profil->nama_desa; ?></h3>
            </td>
        </tr>
        <tr>
            <td>
                <small><?= $row_profil->alamat; ?></small>
            </td>
        </tr>
    </table>

    <!-- Judul -->
    <h4>Klasifikasi Data Kependudukan Berdasarkan Pekerjaan Utama<br>
        Periode <?= $tahun; ?>
    </h4>

    <!-- Tabel Data -->
    <table class="display-data">
        <thead>
            <tr>
                <th rowspan="3">NO</th>
                <th rowspan="3">DUSUN</th>
                <th colspan="<?= count($pekerjaan_list)*2; ?>">Pekerjaan Utama</th>
                <th rowspan="3">JUMLAH</th>
            </tr>
            <tr>
                <?php foreach($pekerjaan_list as $pk): ?>
                <th colspan="2"><?= $pk; ?></th>
                <?php endforeach; ?>
            </tr>
            <tr>
                <?php foreach($pekerjaan_list as $pk): ?>
                <th>L</th>
                <th>P</th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php
            $nomor=1;
            $dusunQ = $mysqli->query("SELECT * FROM tabel_dusun");
            while($dusun = $dusunQ->fetch_assoc()):
                $id_dusun = $dusun['id'];
            ?>
            <tr>
                <td><?= $nomor++; ?></td>
                <td><?= $dusun['dusun']; ?></td>
                <?php foreach($pekerjaan_list as $pk): 
                    $l = $mysqli->query("SELECT COUNT(*) AS jml FROM tabel_kependudukan 
                        JOIN tabel_pekerjaan ON tabel_kependudukan.NIK=tabel_pekerjaan.NIK
                        WHERE tabel_pekerjaan.PEKERJAAN='$pk' 
                        AND tabel_kependudukan.JK='1' 
                        AND tabel_kependudukan.DSN='$id_dusun'")->fetch_assoc()['jml'];

                    $p = $mysqli->query("SELECT COUNT(*) AS jml FROM tabel_kependudukan 
                        JOIN tabel_pekerjaan ON tabel_kependudukan.NIK=tabel_pekerjaan.NIK
                        WHERE tabel_pekerjaan.PEKERJAAN='$pk' 
                        AND tabel_kependudukan.JK='2' 
                        AND tabel_kependudukan.DSN='$id_dusun'")->fetch_assoc()['jml'];
                ?>
                <td><?= $l; ?></td>
                <td><?= $p; ?></td>
                <?php endforeach; ?>

                <?php 
                $totalDusun = $mysqli->query("SELECT COUNT(*) AS jml FROM tabel_kependudukan 
                        WHERE DSN='$id_dusun'")->fetch_assoc()['jml'];
                ?>
                <th><?= $totalDusun; ?></th>
            </tr>
            <?php endwhile; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="2">TOTAL</th>
                <?php foreach($pekerjaan_list as $pk): 
                    $l = $mysqli->query("SELECT COUNT(*) AS jml FROM tabel_kependudukan 
                        JOIN tabel_pekerjaan ON tabel_kependudukan.NIK=tabel_pekerjaan.NIK
                        WHERE tabel_pekerjaan.PEKERJAAN='$pk' AND tabel_kependudukan.JK='1'")->fetch_assoc()['jml'];

                    $p = $mysqli->query("SELECT COUNT(*) AS jml FROM tabel_kependudukan 
                        JOIN tabel_pekerjaan ON tabel_kependudukan.NIK=tabel_pekerjaan.NIK
                        WHERE tabel_pekerjaan.PEKERJAAN='$pk' AND tabel_kependudukan.JK='2'")->fetch_assoc()['jml'];
                ?>
                <th><?= $l; ?></th>
                <th><?= $p; ?></th>
                <?php endforeach; ?>

                <?php 
                $totalAll = $mysqli->query("SELECT COUNT(*) AS jml FROM tabel_kependudukan")->fetch_assoc()['jml'];
                ?>
                <th><?= $totalAll; ?></th>
            </tr>
        </tfoot>
    </table>
</body>

</html>