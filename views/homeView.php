<?php

require_once 'models/ProductoAutoModel.php';
require_once 'models/FavoritoModel.php';
require_once 'models/CategoriaModel.php';
require_once 'models/ServicioModel.php';
require_once 'models/CategoriaServicioModel.php';

$productos    = new ProductoAutoModel();
$favoritos    = new FavoritoModel();
$categoria    = new CategoriaModel();
$catServicios = new CategoriaServicioModel();

$listadoProd         = $productos->getAll();
$categorias          = $categoria->getAll();
$listadoCatServicios = $catServicios->getAll();

// Redirigir a su home según el rol — cada vista es una página completa
if (isset($_SESSION['usr_app'])) {
    if ($_SESSION['usr_app']['usr_rol'] === 'admin') {
        include_once __DIR__ . "/admin/homeAdmView.php";
    } else {
        include_once __DIR__ . "/user/homeUsrView.php";
    }
    exit;
}

// Solo llega aquí si no hay sesión — home para usuarios no logueados
include_once __DIR__ . "/common/header.php";
?>

<body>

<?php include_once __DIR__ . "/menuView.php"; ?>

<?php include_once __DIR__ . "/common/hero.php"; ?>

<?php include_once __DIR__ . "/common/promo.php"; ?>

<?php include_once __DIR__ . "/common/section-servicios.php"; ?>

<input type="hidden" id="id_usuario" value="">

<?php include_once __DIR__ . "/common/strip-banner.php"; ?>

<?php include_once __DIR__ . "/common/section-productos.php"; ?>

<footer>
    <?php include_once __DIR__ . "/common/footer.php"; ?>
</footer>

</body>
</html>
