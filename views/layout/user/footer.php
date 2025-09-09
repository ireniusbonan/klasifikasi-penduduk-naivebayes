<footer id="footer" style="background-color: #00695C; color: #ffffff;">
    <div class="container py-3 text-center">
        <div class="copyright pt-1">
            &copy; 2025 <strong style="color: #ffffff;">Pemerintah Desa Watu Rambung</strong>
        </div>
    </div>
</footer>

<!-- Tombol Back to Top -->
<a href="#" class="back-to-top d-flex align-items-center justify-content-center" style="background-color: #00bfff;">
    <i class="bi bi-arrow-up-short" style="color: #ffffff; font-size: 24px;"></i>
</a>

<!-- Vendor JS Files -->
<script src="<?= $base_url; ?>plugins/jquery/jquery.min.js"></script>
<script src="<?= $base_url; ?>asset_user/vendor/aos/aos.js"></script>
<script src="<?= $base_url; ?>asset_user/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= $base_url; ?>asset_user/vendor/glightbox/js/glightbox.min.js"></script>
<script src="<?= $base_url; ?>asset_user/vendor/isotope-layout/isotope.pkgd.min.js"></script>
<script src="<?= $base_url; ?>asset_user/vendor/php-email-form/validate.js"></script>
<script src="<?= $base_url; ?>asset_user/vendor/swiper/swiper-bundle.min.js"></script>
<script src="<?= $base_url; ?>asset_user/vendor/slick/slick.min.js"></script>

<!-- DataTables -->
<script src="<?= $base_url; ?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?= $base_url; ?>plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= $base_url; ?>plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?= $base_url; ?>plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>

<!-- Template Main JS File -->
<script src="<?= $base_url; ?>asset_user/js/main.js"></script>

<!-- Custom Script -->
<script>
$(document).ready(function() {
    // Inisialisasi DataTables
    $("#example1").DataTable({
        responsive: true,
        autoWidth: false
    });

    // Logika penguncian input berdasarkan radio
    $("input[name=pencarian]:radio").on('click', function() {
        const selectedValue = $('input[name=pencarian]:checked').val();
        $('.pencek').prop("disabled", selectedValue === "rekomendasi");
    });
});
</script>
</body>

</html>