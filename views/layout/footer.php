<!-- ======= FOOTER ======= -->
<footer class="main-footer" style="background-color: #00695C; color: #ffffff;">
    <strong>
        &copy;
        <script>
        document.write(new Date().getFullYear());
        </script>

    </strong>
    All rights reserved. |
    <a href="#" title="Pemerintah Desa Watu Rambung" target="_blank" style="color: #00bfff;">Pemerintah Desa Watu
        Rambung</a>

    <div class="float-right d-none d-sm-inline-block">
        <b>Versi</b> 1.0
    </div>
</footer>
</div> <!-- End of wrapper -->

<!-- ======= SCRIPTS ======= -->
<!-- jQuery -->
<script src="<?= $base_url; ?>plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="<?= $base_url; ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE -->
<script src="<?= $base_url; ?>dist/js/adminlte.min.js"></script>
<script src="<?= $base_url; ?>dist/js/demo.js"></script>

<!-- DataTables -->
<script src="<?= $base_url; ?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?= $base_url; ?>plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= $base_url; ?>plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?= $base_url; ?>plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>

<!-- Select2 -->
<script src="<?= $base_url; ?>plugins/select2/js/select2.full.min.js"></script>

<!-- ======= CUSTOM SCRIPT ======= -->
<script>
$(document).ready(function() {
    // Inisialisasi DataTables
    $("#example1, #example2, #example3, #example4, .example2, .example3").DataTable({
        responsive: true,
        autoWidth: false
    });

    // Inisialisasi Select2
    $('.select2bs4').select2({
        theme: 'bootstrap4'
    });

    // Cek kondisi tabungan
    const tabungan = $('input[name=kepem_tabungan]:checked').val();
    $('.cekKepem').prop('disabled', tabungan === "0");

    // Cek kondisi penerima bantuan
    const bantuan = $('input[name=penerima_bantuan]:checked').val();
    $('.ceks').prop('disabled', bantuan === "0");

    // Event radio - kepemilikan tabungan
    $("input[name=kepem_tabungan]").on('click', function() {
        $('.cekKepem').prop('disabled', $(this).val() === "0");
    });

    // Event radio - penerima bantuan
    $("input[name=penerima_bantuan]").on('click', function() {
        $('.ceks').prop('disabled', $(this).val() === "0");
    });

    // Tambah form ibu hamil jika kategori tertentu dipilih
    $(".jkjk").change(function() {
        if ($(this).val() === "3") {
            if ($("#jkjkjk").length === 0) {
                const html = `
                    <div class="form-group" id="jkjkjk">
                        <label>Ibu Hamil?</label>
                        <div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="ibu_hamil" value="1">
                                <label class="form-check-label">Ya</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="ibu_hamil" value="0">
                                <label class="form-check-label">Tidak</label>
                            </div>
                        </div>
                    </div>
                `;
                $(".formjkjk").append(html);
            }
        } else {
            $("#jkjkjk").remove();
        }

        // Sembunyikan data konsumsi dan tabungan
        const hiddenValues = ["3", "4", "6", "7", "9"];
        if (hiddenValues.includes($(this).val())) {
            $("#dataKonsumsi, #dataTabunganBantuan").hide();
        } else {
            $("#dataKonsumsi, #dataTabunganBantuan").show();
        }
    });
});

// Fungsi fetch data kepala keluarga
function fetch_select(val) {
    $.post('<?= $base_url; ?>app/post/post_forFetch.php', {
        get_option: val
    }, function(response) {
        if (val === '') {
            alert('Mohon pilih data dengan benar!');
        } else {
            $("#infoDataKepkel").html(response);
        }
    });
}
</script>
</body>

</html>