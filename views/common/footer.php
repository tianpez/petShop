<footer class="site-footer">
    <p class="mb-0">
        <span class="brand">petSHOP</span> · 2026 🐾
    </p>
    <p class="mb-0" style="opacity:.75; font-size:.85rem;">
        Sebastián López &amp; Andrés Pestana · Proyecto DAW
    </p>

    <!-- Scripts JS -->
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="assets/js/navControl.js"></script>
<script src="assets/js/favoControl.js"></script>
<script src="assets/js/serviciosControl.js"></script>
<script src="assets/js/carrito.js"></script>
<script src="assets/js/sectionProductos.js"></script>

<?php if (isset($_SESSION['carrito_toast'])): ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        Swal.fire({
            title: "¡Añadido al carrito!",
            text: "<?= htmlspecialchars($_SESSION['carrito_toast']) ?>",
            icon: "success",
            toast: true,
            position: "top-end",
            showConfirmButton: false,
            timer: 2500,
            timerProgressBar: true
        });
    });
</script>
<?php unset($_SESSION['carrito_toast']); endif; ?>

</footer>