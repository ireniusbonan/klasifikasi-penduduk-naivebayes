<?php
require_once '../koneksi.php';
$url = "http://$_SERVER[HTTP_HOST]/simkbs/";
$sql_profil = "SELECT * FROM tabel_control WHERE id=1";
$result_profil = $mysqli->query($sql_profil);
$row_profil = $result_profil->fetch_object();

$tahun = date("Y"); // otomatis tahun sekarang
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <title>Klasifikasi Berdasarkan Pendidikan Terakhir</title>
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
            <td><img src="<?= $url; ?>dist/img/<?= $row_profil->logo_desa; ?>" alt="logo-desa" width="50"></td>
        </tr>
        <tr>
            <td>
                <h3>Kantor <?= $row_profil->nama_desa; ?></h3>
            </td>
        </tr>
        <tr>
            <td><small><?= $row_profil->alamat; ?></small></td>
        </tr>
    </table>

    <!-- Judul -->
    <h4>Klasifikasi Data Kependudukan Berdasarkan Pendidikan Terakhir<br>
        Periode <?= $tahun; ?>
    </h4>

    <!-- Tabel -->
    <table width="100%" class="display-data">
        <thead>
            <tr>
                <th rowspan="3">NO</th>
                <th rowspan="3">DUSUN</th>
                <th colspan="18">Pendidikan Terakhir</th>
                <th rowspan="3">JUMLAH</th>
            </tr>
            <tr>
                <th colspan="2">Tidak Sekolah</th>
                <th colspan="2">Tidak Tamat SD</th>
                <th colspan="2">SD</th>
                <th colspan="2">SMP</th>
                <th colspan="2">SMA</th>
                <th colspan="2">D3</th>
                <th colspan="2">S1</th>
                <th colspan="2">S2</th>
                <th colspan="2">S3</th>
            </tr>
            <tr>
                <?php for($i=0;$i<9;$i++): ?>
                <th>L</th>
                <th>P</th>
                <?php endfor; ?>
            </tr>
        </thead>
        <tbody>
            <?php
            $nomor = 1;
            $dusunQ = $mysqli->query("SELECT * FROM tabel_dusun");
            $pendidikan_list = [
                "Tidak Sekolah",
                "Tidak Tamat SD",
                "SD dan Sederajat",
                "SMP dan Sederajat",
                "SMA dan Sederajat",
                "Diploma 1-3",
                "S1 dan Sederajat",
                "S2 dan Sederajat",
                "S3 dan Sederajat"
            ];

            while ($dusun = $dusunQ->fetch_assoc()):
                $id_dusun = $dusun['id'];
            ?>
            <tr>
                <td><?= $nomor++; ?></td>
                <td><?= $dusun['dusun']; ?></td>

                <?php foreach($pendidikan_list as $pend): 
                    // Laki-laki
                    $l = $mysqli->query("SELECT COUNT(*) AS jml FROM tabel_kependudukan 
                            JOIN tabel_pendidikan ON tabel_kependudukan.NIK=tabel_pendidikan.NIK
                            WHERE tabel_kependudukan.DSN='$id_dusun'
                            AND tabel_kependudukan.JK='1'
                            AND tabel_pendidikan.PENDIDIKAN_TERAKHIR='$pend'")->fetch_assoc()['jml'];
                    // Perempuan
                    $p = $mysqli->query("SELECT COUNT(*) AS jml FROM tabel_kependudukan 
                            JOIN tabel_pendidikan ON tabel_kependudukan.NIK=tabel_pendidikan.NIK
                            WHERE tabel_kependudukan.DSN='$id_dusun'
                            AND tabel_kependudukan.JK='2'
                            AND tabel_pendidikan.PENDIDIKAN_TERAKHIR='$pend'")->fetch_assoc()['jml'];
                ?>
                <td><?= $l; ?></td>
                <td><?= $p; ?></td>
                <?php endforeach; ?>

                <?php 
                $totalDusun = $mysqli->query("SELECT COUNT(*) AS jml FROM tabel_kependudukan 
                        JOIN tabel_pendidikan ON tabel_kependudukan.NIK=tabel_pendidikan.NIK
                        WHERE tabel_kependudukan.DSN='$id_dusun'")->fetch_assoc()['jml'];
                ?>
                <th><?= $totalDusun; ?></th>
            </tr>
            <?php endwhile; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="2">TOTAL</th>
                <?php foreach($pendidikan_list as $pend): 
                    $l = $mysqli->query("SELECT COUNT(*) AS jml FROM tabel_kependudukan 
                            JOIN tabel_pendidikan ON tabel_kependudukan.NIK=tabel_pendidikan.NIK
                            WHERE tabel_kependudukan.JK='1'
                            AND tabel_pendidikan.PENDIDIKAN_TERAKHIR='$pend'")->fetch_assoc()['jml'];

                    $p = $mysqli->query("SELECT COUNT(*) AS jml FROM tabel_kependudukan 
                            JOIN tabel_pendidikan ON tabel_kependudukan.NIK=tabel_pendidikan.NIK
                            WHERE tabel_kependudukan.JK='2'
                            AND tabel_pendidikan.PENDIDIKAN_TERAKHIR='$pend'")->fetch_assoc()['jml'];
                ?>
                <th><?= $l; ?></th>
                <th><?= $p; ?></th>
                <?php endforeach; ?>

                <?php 
                $totalAll = $mysqli->query("SELECT COUNT(*) AS jml FROM tabel_kependudukan 
                        JOIN tabel_pendidikan ON tabel_kependudukan.NIK=tabel_pendidikan.NIK")->fetch_assoc()['jml'];
                ?>
                <th><?= $totalAll; ?></th>
            </tr>
        </tfoot>
    </table>
</body>

</html>