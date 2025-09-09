<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3><i class="fas fa-plus-square"></i> Input Data Kependudukan</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="data_kependudukan">Data Kependudukan</a></li>
                    <li class="breadcrumb-item active">Input Data Kependudukan</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <form action="data_kependudukan" method="POST">
        <a href="data_kependudukan" class="btn text-light" style="background-color: #042165;"><i
                class="fas fa-arrow-alt-circle-left"></i> Kembali</a>

        <div class="card mt-3">
            <div class="card-header" style="background-color: #042165;">
                <h3 class="card-title text-white">Data Individu</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="no_kk">No KK</label>
                            <input type="number" name="no_kk" class="form-control" id="no_kk"
                                placeholder="Masukkan No.KK" required>
                        </div>
                        <div class="form-group">
                            <label for="nik">NIK</label>
                            <input type="number" name="nik" class="form-control" id="nik" placeholder="Masukkan NIK"
                                required>
                        </div>
                        <div class="form-group">
                            <label for="nama">Nama</label>
                            <input type="text" name="nm" class="form-control" id="nama"
                                placeholder="Masukkan Nama Lengkap" required>
                        </div>

                        <div class="form-group">
                            <label for="jenis_kelamin">Jenis Kelamin</label>
                            <select class="form-control select2" name="jk" id="jenis_kelamin" style="width: 100%;"
                                required>
                                <option value="" hidden>--Pilih Jenis Kelamin--</option>
                                <option value="1">Laki-laki</option>
                                <option value="2">Perempuan</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="tempat_lahir">Tempat Lahir</label>
                            <input type="text" name="tmp_lahir" class="form-control" id="tempat_lahir"
                                placeholder="Masukkan Tempat Lahir" required>
                        </div>
                        <div class="form-group">
                            <label for="tanggal_lahir">Tanggal Lahir</label>
                            <input type="date" name="tgl_lahir" class="form-control" id="tanggal_lahir" required>
                        </div>
                        <div class="form-group">
                            <label for="agama">Agama</label>
                            <select class="form-control select2" name="agama" id="agama" style="width: 100%;" required>
                                <option value="" hidden>--Pilih Agama--</option>
                                <option value="islam">Islam</option>
                                <option value="kristen">Kristen</option>
                                <option value="katolik">Katolik</option>
                                <option value="budha">Budha</option>
                                <option value="hindu">Hindu</option>
                                <option value="khonghucu">Khonghucu</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Disabilitas ?</label>
                            <div style="margin-bottom:-9.5px;">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="disabilitas" id="disabilitas_ya"
                                        value="1" required>
                                    <label class="form-check-label" for="disabilitas_ya">Ya</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="disabilitas"
                                        id="disabilitas_tidak" value="0" required>
                                    <label class="form-check-label" for="disabilitas_tidak">Tidak</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="hubungan_keluarga">Hubungan Keluarga</label>
                            <select class="form-control select2" name="hubkel" id="hubungan_keluarga"
                                style="width: 100%;" required>
                                <option value="" hidden>--Pilih Hubungan Keluarga--</option>
                                <option value="1">Kepala Keluarga</option>
                                <option value="3">Istri</option>
                                <option value="9">Anak</option>
                                <option value="7">Kakek</option>
                                <option value="6">Nenek</option>
                                <option value="4">Family Lain</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="nama_ayah">Nama Ayah</label>
                            <input type="text" name="nm_ayah" class="form-control" id="nama_ayah"
                                placeholder="Masukkan Nama Ayah" required>
                        </div>
                        <div class="form-group">
                            <label for="nama_ibu">Nama Ibu</label>
                            <input type="text" name="nm_ibu" class="form-control" id="nama_ibu"
                                placeholder="Masukkan Nama Ibu" required>
                        </div>
                        <div class="form-group">
                            <label for="pendidikan_terakhir">Pendidikan Terakhir</label>
                            <select class="form-control select2" name="pend_terakhir" id="pendidikan_terakhir"
                                style="width: 100%;" required>
                                <option value="" hidden>--Pilih Pendidikan--</option>
                                <option value="Tidak Sekolah">Tidak Sekolah</option>
                                <option value="Tidak Tamat SD">Tidak Tamat SD</option>
                                <option value="SD dan Sederajat">SD dan Sederajat</option>
                                <option value="SMP dan Sederajat">SMP dan Sederajat</option>
                                <option value="SMA dan Sederajat">SMA dan Sederajat</option>
                                <option value="Diploma 1-3">Diploma 1-3</option>
                                <option value="S1 dan Sederajat">S1 dan Sederajat</option>
                                <option value="S2 dan Sederajat">S2 dan Sederajat</option>
                                <option value="S3 dan Sederajat">S3 dan Sederajat</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="pekerjaan">Pekerjaan Utama</label>
                            <select class="form-control select2" name="pekerjaan" id="pekerjaan" style="width: 100%;"
                                required>
                                <option value="" hidden>--Pilih Pekerjaan--</option>
                                <option value="Tidak Bekerja">Tidak Bekerja</option>
                                <option value="Petani">Petani</option>
                                <option value="Buruh Tani">Buruh Tani</option>
                                <option value="Buruh Tani">Ibu Rumah Tangga</option>
                                <option value="Buruh Bangunan">Buruh Bangunan</option>
                                <option value="Buruh Perkebunan">Buruh Perkebunan</option>
                                <option value="Nelayan">Nelayan</option>
                                <option value="Guru">Guru</option>
                                <option value="Pedagang Besar">Pedagang Besar</option>
                                <option value="Pedagang Kecil">Pedagang Kecil</option>
                                <option value="Pengolahan/Industri">Pengolahan/Industri</option>
                                <option value="PNS">PNS</option>
                                <option value="Pensiunan">Pensiunan</option>
                                <option value="Perangkat Desa">Perangkat Desa</option>
                                <option value="TKI">TKI</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="penghasilan">Penghasilan Per Bulan</label>
                            <input type="number" name="penghasilan" class="form-control" id="penghasilan"
                                placeholder="Penghasilan Per Bulan" required>
                        </div>
                        <div class="form-group">
                            <label for="dusun">Dusun</label>
                            <select class="form-control select2" name="dusun" id="dusun" style="width: 100%;" required>
                                <option value="" hidden>--Pilih Dusun--</option>
                                <?php
                                    // This PHP part will be processed on the server-side.
                                    // Assuming $mysqli is already connected and defined.
                                    $result_dusun = $mysqli->query("SELECT * FROM tabel_dusun");
                                    while($rows_dusun = $result_dusun->fetch_object()) {
                                        echo "<option value='{$rows_dusun->id}'>{$rows_dusun->dusun}</option>";
                                    }
                                ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card" id="dataKonsumsi">
            <div class="card-header" style="background-color: #042165;">
                <h3 class="card-title text-white">Data Konsumsi</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="bhn_makanan">Bahan Makanan</label>
                            <select class="form-control select2" name="bhn_makanan" id="bhn_makanan"
                                style="width: 100%;" required>
                                <option value="" hidden>--Pilih Bahan Makanan--</option>
                                <option value="1">Daging</option>
                                <option value="2">Susu</option>
                                <option value="3">Ayam</option>
                                <!-- <option value="sayuran">Sayuran</option>
                                <option value="beras">Beras</option>
                                <option value="umbi">Umbi-umbian</option> -->
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="pakaian_pertahun">Pakaian Per Tahun</label>
                            <select class="form-control select2" name="pakaian_pertahun" id="pakaian_pertahun"
                                style="width: 100%;" required>
                                <option value="" hidden>--Pilih Pakaian Baru Per Tahun--</option>
                                <option value="0">Tidak Pernah</option>
                                <option value="1">1 Stel</option>
                                <option value="2">2 Stel</option>
                                <option value="3">3 Stel</option>
                                <option value="4">Lainnya</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="biaya_pengobatan">Biaya Pengobatan</label>
                            <select class="form-control select2" name="biaya_pengobatan" id="biaya_pengobatan"
                                style="width: 100%;" required>
                                <option value="" hidden>--Pilih Biaya Pengobatan--</option>
                                <option value="0">BPJS Gratis</option>
                                <option value="1">BPJS Mandiri</option>
                                <option value="2">Lainnya</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="frekuensi_perminggu">Frekuensi Per Minggu</label>
                            <select class="form-control select2" name="frekuensi_perminggu" id="frekuensi_perminggu"
                                style="width: 100%;" required>
                                <option value="" hidden>--Pilih Frekuensi--</option>
                                <option value="0">Tidak Pernah</option>
                                <option value="1">1 Kali Seminggu</option>
                                <option value="2">2 Kali Seminggu</option>
                                <option value="3">3 Kali Seminggu</option>
                                <option value="4">Hampir Tiap Hari</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="makan_perhari">Makan Per Hari</label>
                            <select class="form-control select2" name="makan_perhari" id="makan_perhari"
                                style="width: 100%;" required>
                                <option value="" hidden>--Pilih Banyak Makan Dalam Sehari--</option>
                                <option value="0">Tidak Pernah</option>
                                <option value="1">1 Kali Sehari</option>
                                <option value="2">2 Kali Sehari</option>
                                <option value="3">3 Kali Sehari</option>
                                <option value="4">Lainnya</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row" id="dataTabunganBantuan">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header" style="background-color: #042165;">
                        <h3 class="card-title text-white">Data Tabungan</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-auto">
                                <div class="form-group">
                                    <label>Kepemilikan Tabungan</label><br>
                                    <div class="form-check-inline mt-2">
                                        <label class="form-check-label">
                                            <input type="radio" name="kepem_tabungan" class="form-check-input" value="0"
                                                id="kepem_tabungan_tidak" required>Tidak
                                        </label>
                                    </div>
                                    <div class="form-check-inline mt-2">
                                        <label class="form-check-label">
                                            <input type="radio" name="kepem_tabungan" class="form-check-input" value="1"
                                                id="kepem_tabungan_ya" required>Ya
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group">
                                    <label for="jenis_tabungan">Jenis Tabungan</label>
                                    <select class="form-control select2" name="jenis_tabungan" id="jenis_tabungan"
                                        style="width: 100%;" disabled>
                                        <option value="" hidden>--Pilih Jenis Tabungan--</option>
                                        <option value="1">Sepeda Motor Kredit</option>
                                        <option value="2">Emas</option>
                                        <option value="3">Hewan Ternak</option>
                                        <option value="4">Kapal Motor</option>
                                        <option value="5">Barang Modal Lainnya</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="harga_tabungan">Harga</label>
                            <input type="number" name="harga" class="form-control" id="harga_tabungan"
                                placeholder="Harga Tabungan" disabled>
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
                            <div class="col-auto">
                                <div class="form-group">
                                    <label>Penerima Bantuan?</label><br>
                                    <div class="form-check-inline mt-2">
                                        <label class="form-check-label">
                                            <input type="radio" name="penerima_bantuan" class="form-check-input"
                                                value="0" id="penerima_bantuan_tidak" required>Tidak
                                        </label>
                                    </div>
                                    <div class="form-check-inline mt-2">
                                        <label class="form-check-label">
                                            <input type="radio" name="penerima_bantuan" class="form-check-input"
                                                value="1" id="penerima_bantuan_ya" required>Ya
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group">
                                    <label for="jenis_bantuan">Jenis Bantuan</label>
                                    <select class="form-control select2" name="jenis_bantuan" id="jenis_bantuan"
                                        style="width: 100%;" disabled>
                                        <option value="" hidden>--Pilih Jenis Bantuan--</option>
                                        <option value="BPNT">Bantuan Sembako (BPNT)</option>
                                        <option value="PKH">Bantuan PKH</option>
                                        <option value="BST">Bantuan Sosial Tunai (BST)</option>
                                        <option value="BLT">Bantuan Langsung Tunai Dana Desa (BLT-Dana Desa)</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 mb-3">
                <button type="submit" name="simpan_data" class="btn btn-block btn-success float-right"><i
                        class="fas fa-save"></i> Simpan Data</button>
            </div>
        </div>
    </form>
</section>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize Select2 if it's used
    // Make sure to uncomment the Select2 script above if you use this
    // $('.select2').select2();

    // --- Logic for Data Tabungan (Savings Data) ---
    // This function enables/disables and sets required status for savings fields
    function toggleSavingsFields() {
        const isHavingSavings = $('input[name="kepem_tabungan"]:checked').val() === '1';
        $('#jenis_tabungan').prop('disabled', !isHavingSavings);
        $('#harga_tabungan').prop('disabled', !isHavingSavings);

        if (!isHavingSavings) {
            $('#jenis_tabungan').val('').trigger('change'); // Clear select2 and trigger change
            $('#harga_tabungan').val('');
            $('#jenis_tabungan').removeAttr('required');
            $('#harga_tabungan').removeAttr('required');
        } else {
            $('#jenis_tabungan').attr('required', 'required');
            $('#harga_tabungan').attr('required', 'required');
        }
    }

    // Attach event listener to the radio buttons for "Kepemilikan Tabungan"
    $('input[name="kepem_tabungan"]').on('change', toggleSavingsFields);

    // Call the function on page load to set initial state
    toggleSavingsFields();

    // --- Logic for Data Bantuan (Aid Data) ---
    // This function enables/disables and sets required status for aid fields
    function toggleAidFields() {
        const isRecipient = $('input[name="penerima_bantuan"]:checked').val() === '1';
        $('#jenis_bantuan').prop('disabled', !isRecipient);

        if (!isRecipient) {
            $('#jenis_bantuan').val('').trigger('change'); // Clear select2 and trigger change
            $('#jenis_bantuan').removeAttr('required');
        } else {
            $('#jenis_bantuan').attr('required', 'required');
        }
    }

    // Attach event listener to the radio buttons for "Penerima Bantuan"
    $('input[name="penerima_bantuan"]').on('change', toggleAidFields);

    // Call the function on page load to set initial state
    toggleAidFields();

    // NO ADDITIONAL JAVASCRIPT IS NEEDED TO CONTROL VISIBILITY OF
    // "Data Konsumsi", "Data Tabungan", and "Data Bantuan" SECTIONS
    // based on "Hubungan Keluarga".
    // They are designed to be ALWAYS VISIBLE by default in this code.
    // If they were previously hidden, it was due to other JS that needs to be removed.
});
</script>