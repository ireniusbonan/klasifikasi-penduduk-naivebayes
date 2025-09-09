<?php
$url = "http://$_SERVER[HTTP_HOST]/simkbs/";
include 'app/post/post_control_panel.php';
?>

<!-- Content Header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3><i class="nav-icon fas fa-cog"></i> Control Panel</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item active">Control Panel</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <!-- Profil Desa -->
            <div class="col-md-4 mb-4">
                <!-- tambahkan margin bawah -->
                <div class="card card-primary card-outline h-100">
                    <div class="card-body box-profile">
                        <div class="text-center">
                            <img class="profile-user-img border-0 img-fluid"
                                src="<?= $base_url; ?>dist/img/<?= $row_profil->logo_desa; ?>" alt="Logo Desa">
                        </div>
                        <h3 class="profile-username text-center mt-2"><?= $row_profil->nama_desa; ?></h3>
                        <p class="text-muted text-center"><?= $row_profil->alamat; ?></p>

                        <button type="button" class="btn btn-sm btn-default btn-block" data-toggle="modal"
                            data-target="#modal-edit-profil">
                            <i class="fas fa-edit"></i> Edit Profil
                        </button>

                        <ul class="list-group list-group-unbordered mt-3">
                            <li class="list-group-item">
                                <b>Email</b>
                                <span class="float-right"><?= $row_profil->email; ?></span>
                            </li>
                            <li class="list-group-item">
                                <b>Maps</b>
                                <div class="mt-2" style="height: 200px; overflow: hidden; border-radius: 5px;">
                                    <div style="height: 100%; width: 100%;">
                                        <?= html_entity_decode($row_profil->maps); ?>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Data Dusun -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title mt-1">Data Dusun</h3>
                        <button type="button" class="btn btn-sm btn-primary float-right" data-toggle="modal"
                            data-target="#modal-tambah">
                            <i class="fas fa-plus-circle"></i> Tambah Dusun
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped example3" style="font-size: 14px;">
                                <thead>
                                    <tr>
                                        <th width="10%">#</th>
                                        <th>Dusun</th>
                                        <th width="20%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php tampil_dusun($mysqli); ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- /.container-fluid -->
</section>

<!-- Modal Tambah Dusun -->
<div class="modal fade" id="modal-tambah">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="" method="post">
                <div class="modal-header">
                    <h4 class="modal-title">Form Tambah Dusun</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <label for="dusun">Dusun</label>
                    <input type="text" name="dusun" id="dusun" class="form-control" required>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
                    <button type="submit" name="tambah_dusun" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Profil -->
<div class="modal fade" id="modal-edit-profil">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id_profil" value="<?= $row_profil->id; ?>">
                <input type="hidden" name="logo_sebelumnya" value="<?= $row_profil->logo_desa; ?>">
                <div class="modal-header">
                    <h4 class="modal-title">Form Edit Profil</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="nama_desa">Nama Desa</label>
                        <input type="text" name="nama_desa" id="nama_desa" class="form-control"
                            value="<?= $row_profil->nama_desa; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="text" name="email" id="email" class="form-control"
                            value="<?= $row_profil->email; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="alamat">Alamat</label>
                        <textarea name="alamat" id="alamat" rows="2" class="form-control"
                            required><?= $row_profil->alamat; ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="maps">Maps (Embed iframe Google Maps)</label>
                        <textarea name="maps" id="maps" rows="4"
                            class="form-control"><?= htmlspecialchars($row_profil->maps); ?></textarea>
                        <small class="text-muted">Contoh: &lt;iframe src="..."&gt;&lt;/iframe&gt;</small>
                    </div>
                    <div class="form-group">
                        <label for="logo">Logo Desa</label>
                        <input type="file" name="gambar" id="logo" class="form-control-file" onchange="loadFile(event)">
                        <small class="text-muted">* Maksimal 4MB</small>
                    </div>
                    <div class="form-group">
                        <img id="img-preview" class="img-fluid" width="150">
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
                    <button type="submit" name="edit_profil" class="btn btn-success">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JS untuk Preview Logo -->
<script>
var loadFile = function(event) {
    var reader = new FileReader();
    reader.onload = function() {
        var output = document.getElementById('img-preview');
        output.src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
};
</script>