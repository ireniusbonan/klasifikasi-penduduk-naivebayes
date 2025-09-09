<?php

function tampil_dusun($mysqli)
{
    $sql = "SELECT * FROM tabel_dusun";
    $result = $mysqli->query($sql);
    $no = 1;

    while ($row = $result->fetch_object()) {
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= htmlspecialchars($row->dusun); ?></td>
    <td>
        <form action="" method="post" class="d-inline">
            <!-- Tombol Edit -->
            <button type="button" class="btn btn-sm btn-warning text-light" data-toggle="modal"
                data-target="#modal-edit<?= $row->id; ?>">
                <i class="fas fa-edit"></i>
            </button>

            <!-- Tombol Hapus -->
            <input type="hidden" name="id_dusun" value="<?= $row->id; ?>">
            <button type="submit" name="hapus_dusun" class="btn btn-sm btn-danger"
                onclick="return confirm('Yakin ingin menghapus data ini?')">
                <i class="fas fa-trash"></i>
            </button>
        </form>
    </td>
</tr>

<!-- Modal Edit Dusun -->
<div class="modal fade" id="modal-edit<?= $row->id; ?>" tabindex="-1" role="dialog"
    aria-labelledby="editDusunLabel<?= $row->id; ?>" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="" method="post">
                <input type="hidden" name="id_dusun" value="<?= $row->id; ?>">
                <div class="modal-header">
                    <h5 class="modal-title" id="editDusunLabel<?= $row->id; ?>">Edit Dusun</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <label for="dusun<?= $row->id; ?>">Nama Dusun</label>
                    <input type="text" class="form-control" name="dusun" id="dusun<?= $row->id; ?>"
                        value="<?= htmlspecialchars($row->dusun); ?>" required>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    <button type="submit" name="edit_dusun" class="btn btn-success">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php
    }
}
?>