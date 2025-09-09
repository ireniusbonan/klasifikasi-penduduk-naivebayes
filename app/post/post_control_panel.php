<?php
include 'app/function/function_control_panel.php';
include 'app/upload_img.php';


// Tambah Dusun
if (isset($_POST['tambah_dusun'])) {
    $dusun = trim($_POST['dusun']);

    $stmt = $mysqli->prepare("INSERT INTO tabel_dusun (dusun) VALUES (?)");
    $stmt->bind_param("s", $dusun);

    if ($stmt->execute()) {
        echo "<script>alert('Data berhasil disimpan.'); document.location.href='control_panel';</script>";
    }
    $stmt->close();
}


// Edit Dusun
if (isset($_POST['edit_dusun'])) {
    $id = $_POST['id_dusun'];
    $dusun = trim($_POST['dusun']);

    $stmt = $mysqli->prepare("UPDATE tabel_dusun SET dusun = ? WHERE id = ?");
    $stmt->bind_param("si", $dusun, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Data berhasil diubah.'); document.location.href='control_panel';</script>";
    }
    $stmt->close();
}


// Hapus Dusun
if (isset($_POST['hapus_dusun'])) {
    $id = $_POST['id_dusun'];

    $stmt = $mysqli->prepare("DELETE FROM tabel_dusun WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('Data berhasil dihapus.'); document.location.href='control_panel';</script>";
    }
    $stmt->close();
}


// Edit Profil Desa
if (isset($_POST['edit_profil'])) {
    $id         = $_POST['id_profil'];
    $nama_desa  = trim($_POST['nama_desa']);
    $email      = trim($_POST['email']);
    $alamat     = trim($_POST['alamat']);
    $maps       = trim($_POST['maps']);
    $logoLama   = $_POST['logo_sebelumnya'];

    // Jika tidak ganti gambar
    if ($_FILES['gambar']['error'] === 4) {
        $logo = $logoLama;
    } else {
        $logo = upload_img($url);
    }

    $stmt = $mysqli->prepare("UPDATE tabel_control SET nama_desa = ?, logo_desa = ?, alamat = ?, maps = ?, email = ? WHERE id = ?");
    $stmt->bind_param("sssssi", $nama_desa, $logo, $alamat, $maps, $email, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Profil berhasil diubah.'); document.location.href='control_panel';</script>";
    }
    $stmt->close();
}
?>