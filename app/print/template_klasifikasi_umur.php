<?php
require_once '../koneksi.php';
$url = "http://$_SERVER[HTTP_HOST]/simkbs/";
$sql_profil = "SELECT * FROM tabel_control WHERE id=1";
$result_profil = $mysqli->query($sql_profil);
$row_profil = $result_profil->fetch_object();

$tahun = date("Y");

// range umur (min, max, label)
$umur_ranges = [
    [0, 5, "0-5"],
    [6, 10, "6-10"],
    [11, 15, "11-15"],
    [16, 20, "16-20"],
    [21, 25, "21-25"],
    [26, 30, "26-30"],
    [31, 35, "31-35"],
    [36, 40, "36-40"],
    [41, 45, "41-45"],
    [46, 50, "46-50"],
    [51, 55, "51-55"],
    [56, 60, "56-60"],
    [61, null, "61+"]
];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <title>Klasifikasi Berdasarkan Umur</title>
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
            <td><img src="<?= $url; ?>dist/img/<?= $row_profil->logo_desa; ?>" alt="logo-kab" width="50"></td>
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
    <h4>Klasifikasi Data Kependudukan Berdasarkan Umur<br>
        Periode <?= $tahun; ?>
    </h4>

    <!-- Tabel -->
    <table width="100%" class="display-data">
        <thead>
            <tr>
                <th rowspan="3">No</th>
                <th rowspan="3">Dusun</th>
                <th colspan="<?= count($umur_ranges) * 2; ?>">Umur</th>
                <th rowspan="3">Jumlah</th>
            </tr>
            <tr>
                <?php foreach ($umur_ranges as $range): ?>
                <th colspan="2"><?= $range[2]; ?></th>
                <?php endforeach; ?>
            </tr>
            <tr>
                <?php foreach ($umur_ranges as $range): ?>
                <th>L</th>
                <th>P</th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php
            $nomor = 1;
            $total_per_range = []; // untuk total semua dusun
            $total_all = 0;

            $dusunQ = $mysqli->query("SELECT * FROM tabel_dusun");
            while ($dusun = $dusunQ->fetch_assoc()):
                $id_dusun = $dusun['id'];
                $jumlahDusun = 0;
            ?>
            <tr>
                <td><?= $nomor++; ?></td>
                <td><?= $dusun['dusun']; ?></td>
                <?php foreach ($umur_ranges as $range): 
                    $min = $range[0];
                    $max = $range[1];

                    // Laki-laki
                    $sqlL = "SELECT COUNT(*) AS jml FROM tabel_kependudukan 
                             WHERE DSN='$id_dusun' AND JK='1' AND ";
                    $sqlL .= is_null($max) ? "TAHUN >= $min" : "TAHUN BETWEEN $min AND $max";
                    $l = $mysqli->query($sqlL)->fetch_assoc()['jml'];

                    // Perempuan
                    $sqlP = "SELECT COUNT(*) AS jml FROM tabel_kependudukan 
                             WHERE DSN='$id_dusun' AND JK='2' AND ";
                    $sqlP .= is_null($max) ? "TAHUN >= $min" : "TAHUN BETWEEN $min AND $max";
                    $p = $mysqli->query($sqlP)->fetch_assoc()['jml'];

                    $jumlahDusun += ($l + $p);

                    // total keseluruhan per range
                    $total_per_range[$range[2]]['L'] = ($total_per_range[$range[2]]['L'] ?? 0) + $l;
                    $total_per_range[$range[2]]['P'] = ($total_per_range[$range[2]]['P'] ?? 0) + $p;
                ?>
                <td><?= $l; ?></td>
                <td><?= $p; ?></td>
                <?php endforeach; ?>
                <th><?= $jumlahDusun; ?></th>
            </tr>
            <?php 
                $total_all += $jumlahDusun;
            endwhile; 
            ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="2">Jumlah</th>
                <?php foreach ($umur_ranges as $range): 
                    $label = $range[2];
                    $l = $total_per_range[$label]['L'] ?? 0;
                    $p = $total_per_range[$label]['P'] ?? 0;
                ?>
                <th><?= $l; ?></th>
                <th><?= $p; ?></th>
                <?php endforeach; ?>
                <th><?= $total_all; ?></th>
            </tr>
        </tfoot>
    </table>
</body>

</html>