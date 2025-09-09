<?php
$nik = $_GET['id'];
error_reporting(0);
include 'app/post/post_data_kependudukan.php';
// You might also need to include a database connection file if not already included in post_data_kependudukan.php
// For example: include 'koneksi.php'; or whatever your connection file is named.

// Function to format date to Indonesian format (assuming it's defined elsewhere, e.g., in post_data_kependudukan.php or another included file)
if (!function_exists('tgl_indo')) {
    function tgl_indo($tanggal)
    {
        $bulan = array(
            1 =>   'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        );
        $pecahkan = explode('-', $tanggal);
        return $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
    }
}
?>

<section class="content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3><i class="nav-icon fas fa-user"></i> Detail Data Kependudukan</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item active">Data Kependudukan</li>
                    <li class="breadcrumb-item">Detail Data Penduduk</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<?php
// Main query to get all data for the specific NIK
// Ensure $mysqli is an active database connection object
$query = $mysqli->query("SELECT *
                         FROM tabel_kependudukan tk
                         LEFT JOIN tabel_konsumsi tc ON tk.NIK = tc.NIK
                         LEFT JOIN tabel_pekerjaan tp ON tk.NIK = tp.NIK
                         LEFT JOIN tabel_pendidikan tpend ON tk.NIK = tpend.NIK
                         LEFT JOIN tabel_tabungan ttab ON tk.NIK = ttab.NIK
                         WHERE tk.NIK = '$nik'");

$row = $query->fetch_assoc();

// Check if data is found for the given NIK
if (!$row) {
    echo '<section class="content"><div class="container-fluid"><div class="alert alert-warning">Data penduduk dengan NIK ini tidak ditemukan.</div></div></section>';
    exit; // Stop execution if no data found
}
?>
<section class="content">
    <div class="container-fluid">
        <a href="../data_kependudukan" class="btn text-light" style="background-color: #042165;"><i
                class="fas fa-arrow-alt-circle-left"></i> Kembali</a>
        <div class="row">
            <div class="col-12">
                <div class="card mt-3">
                    <div class="card-header" style="background-color: #042165;">
                        <h3 class="card-title text-white">Data Individu</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">No KK :</label>
                                    <div class="text-primary"><?= htmlspecialchars($row['NO_KK']) ?></div>
                                </div>
                                <div class="form-group">
                                    <label for="">NIK</label>
                                    <div class="text-primary"><?= htmlspecialchars($row['NIK']) ?></div>
                                </div>
                                <div class="form-group">
                                    <label for="">Nama</label>
                                    <div class="text-primary"><?= htmlspecialchars($row['NAMA_LGKP']) ?></div>
                                </div>
                                <div class="form-group">
                                    <label>Jenis Kelamin</label>
                                    <div class="text-primary"><?= $row['JK'] == '1' ? 'Laki Laki' : 'Perempuan' ?></div>
                                </div>
                                <div class="form-group">
                                    <label for="">Tempat Lahir</label>
                                    <div class="text-primary"><?= htmlspecialchars($row['TMPT_LHR']) ?></div>
                                </div>
                                <div class="form-group">
                                    <label for="">Tanggal Lahir</label>
                                    <div class="text-primary"><?= tgl_indo($row['TGL_LHR']) ?></div>
                                </div>
                                <div class="form-group">
                                    <label>Agama</label>
                                    <div class="text-primary"><?= htmlspecialchars($row['AGAMA']) ?></div>
                                </div>
                                <div class="form-group">
                                    <label>Disabilitas</label>
                                    <div class="text-primary"><?= $row['DISABILITAS'] == '1' ? 'Ya' : 'Tidak' ?></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Hubungan Keluarga</label>
                                    <div class="text-primary">
                                        <?php
                                        if ($row['HBKEL'] == '1') {
                                            echo 'Kepala Keluarga';
                                        } else if ($row['HBKEL'] == '3') {
                                            echo "Istri";
                                        } else if ($row['HBKEL'] == '9') {
                                            echo "Anak";
                                        } else if ($row['HBKEL'] == '7') {
                                            echo "Kakek";
                                        } else if ($row['HBKEL'] == '6') {
                                            echo "Nenek";
                                        } else if ($row['HBKEL'] == '4') {
                                            echo "Family Lain";
                                        }
                                        ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="">Nama Ayah</label>
                                    <div class="text-primary"><?= htmlspecialchars($row['NAMA_LGKP_AYAH']) ?></div>
                                </div>
                                <div class="form-group">
                                    <label for="">Nama Ibu</label>
                                    <div class="text-primary"><?= htmlspecialchars($row['NAMA_LGKP_IBU']) ?></div>
                                </div>
                                <div class="form-group">
                                    <label>Pendidikan Terakhir</label>
                                    <div class="text-primary"><?= htmlspecialchars($row['PENDIDIKAN_TERAKHIR']) ?></div>
                                </div>
                                <div class="form-group">
                                    <label>Pekerjaan Utama</label>
                                    <div class="text-primary"><?= htmlspecialchars($row['PEKERJAAN']) ?></div>
                                </div>
                                <div class="form-group">
                                    <label for="">Penghasilan Per Bulan</label>
                                    <div class="text-primary">Rp. <?= number_format($row['PENGHASILAN_PER_BULAN']) ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="">Dusun</label>
                                    <div class="text-primary">
                                        <?php
                                        // Fetch dusun name from tabel_dusun using the ID from tabel_kependudukan
                                        $dusun_id = $row['DSN'];
                                        $query_dusun = $mysqli->query("SELECT dusun FROM tabel_dusun WHERE id = '$dusun_id'");
                                        $dusun_name = $query_dusun->fetch_assoc();
                                        echo htmlspecialchars($dusun_name['dusun'] ?? 'N/A'); // Display dusun name
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header" style="background-color: #042165;">
                        <h3 class="card-title text-white">Data Konsumsi</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Bahan Makanan</label>
                                    <div class="text-primary">
                                        <?php
                                        switch ($row['BAHAN_MAKANAN']) {
                                            case '1':
                                                echo "Daging";
                                                break;
                                            case '2':
                                                echo "Susu";
                                                break;
                                            case '3':
                                                echo "Ayam";
                                                break;
                                            case 'sayuran':
                                                echo "Sayuran";
                                                break;
                                            case 'beras':
                                                echo "Beras";
                                                break;
                                            case 'umbi':
                                                echo "Umbi-umbian";
                                                break;
                                            default:
                                                echo "Lainnya"; // Or "Tidak Ada Data" if no specific value matches
                                                break;
                                        }
                                        ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Pakaian Per Tahun</label>
                                    <div class="text-primary">
                                        <?php
                                        if ($row['PAKAIAN_PER_TAHUN'] == '0') {
                                            echo 'Tidak Pernah';
                                        } else if ($row['PAKAIAN_PER_TAHUN'] == '1') {
                                            echo "1 Stel";
                                        } else if ($row['PAKAIAN_PER_TAHUN'] == '2') {
                                            echo "2 Stel";
                                        } else if ($row['PAKAIAN_PER_TAHUN'] == '3') {
                                            echo "3 Stel";
                                        } else {
                                            echo "Lainnya";
                                        }
                                        ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Biaya Pengobatan PUSKESMAS</label><br>
                                    <div class="text-primary">
                                        <?php
                                        if ($row['BIAYA_PENGOBATAN'] == '0') {
                                            echo 'BPJS Gratis'; // Changed from 'Tidak Sanggup Membayar' based on input options
                                        } else if ($row['BIAYA_PENGOBATAN'] == '1') {
                                            echo "BPJS Mandiri"; // Changed from 'Sanggup Membayar' based on input options
                                        } else {
                                            echo "Lainnya";
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Frekuensi Per Minggu</label>
                                    <div class="text-primary">
                                        <?php
                                        if ($row['FREKUENSI_PER_MINGGU'] == '0') {
                                            echo 'Tidak Pernah';
                                        } else if ($row['FREKUENSI_PER_MINGGU'] == '1') {
                                            echo "1 Kali Seminggu";
                                        } else if ($row['FREKUENSI_PER_MINGGU'] == '2') {
                                            echo "2 Kali Seminggu";
                                        } else if ($row['FREKUENSI_PER_MINGGU'] == '3') {
                                            echo "3 Kali Seminggu";
                                        } else {
                                            echo "Hampir Tiap Hari";
                                        }
                                        ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Makan Per Hari</label>
                                    <div class="text-primary">
                                        <?php
                                        if ($row['MAKAN_PER_HARI'] == '0') {
                                            echo 'Tidak Pernah';
                                        } else if ($row['MAKAN_PER_HARI'] == '1') {
                                            echo "1 Kali Sehari";
                                        } else if ($row['MAKAN_PER_HARI'] == '2') {
                                            echo "2 Kali Sehari";
                                        } else if ($row['MAKAN_PER_HARI'] == '3') {
                                            echo "3 Kali Sehari";
                                        } else {
                                            echo "Lainnya";
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header" style="background-color: #042165;">
                        <h3 class="card-title text-white">Data Tabungan</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Kepemilikan Tabungan</label><br>
                                    <div class="text-primary">
                                        <?php
                                        if ($row['KEPEMILIKAN_TABUNGAN'] == '0') {
                                            echo 'Tidak';
                                        } else {
                                            echo "Ya";
                                        }
                                        ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Jenis Tabungan</label>
                                    <div class="text-primary">
                                        <?php
                                        if ($row['KEPEMILIKAN_TABUNGAN'] == '0') { // If no savings, display "Tidak Memiliki Tabungan"
                                            echo "Tidak Memiliki Tabungan";
                                        } else {
                                            switch ($row['JENIS_TABUNGAN']) {
                                                case '1':
                                                    echo 'Sepeda Motor Kredit';
                                                    break;
                                                case '2':
                                                    echo 'Emas';
                                                    break;
                                                case '3':
                                                    echo 'Hewan Ternak';
                                                    break;
                                                case '4':
                                                    echo 'Kapal Motor';
                                                    break;
                                                case '5':
                                                    echo 'Barang Modal Lainnya';
                                                    break;
                                                default:
                                                    echo 'Tidak Diketahui'; // Fallback if value is not in expected range
                                                    break;
                                            }
                                        }
                                        ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="">Harga</label>
                                    <div class="text-primary">
                                        <?php
                                        if ($row['KEPEMILIKAN_TABUNGAN'] == '0' || empty($row['HARGA'])) {
                                            echo 'Tidak Ada Harga (Tidak Memiliki Tabungan)'; // Adjusted based on logic from input form
                                        } else {
                                            echo 'Rp. ' . number_format($row['HARGA']);
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header" style="background-color: #042165;">
                        <h3 class="card-title text-white">Data Bantuan</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Penerima Bantuan?</label><br>
                                    <div class="text-primary">
                                        <?php
                                        if ($row['bantuan'] == '0') {
                                            echo 'Tidak';
                                        } else if ($row['bantuan'] == '1') {
                                            echo "Ya";
                                        } else {
                                            echo "Tidak Ada Data"; // Fallback if value is not 0 or 1
                                        }
                                        ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Jenis Bantuan</label>
                                    <div class="text-primary">
                                        <?php
                                        // Check if 'bantuan' is '0' (Tidak) or 'jenis_bantuan' is empty/default
                                        if ($row['bantuan'] == '0' || empty($row['jenis_bantuan']) || $row['jenis_bantuan'] == '--Pilih Jenis Bantuan--') {
                                            echo 'Tidak Memiliki Bantuan';
                                        } else {
                                            echo htmlspecialchars($row['jenis_bantuan']);
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>