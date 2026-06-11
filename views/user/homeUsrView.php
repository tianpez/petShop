<?php

require_once 'models/ProductoAutoModel.php';
require_once 'models/FavoritoModel.php';
require_once 'models/CategoriaModel.php';
require_once 'models/CategoriaServicioModel.php';

// Instancias de modelos
$productos    = new ProductoAutoModel();
$favoritos    = new FavoritoModel();
$categoria    = new CategoriaModel();
$catServicios = new CategoriaServicioModel();

// Obtener datos
$listadoProd         = $productos->getAll();
$categorias          = $categoria->getAll();
$listadoCatServicios = $catServicios->getAll();
?>


<?php 
    include_once __DIR__ . "/../common/header.php"; 

?>



<body>


<?php include_once __DIR__ . "/menuUsrView.php";?>

<?php include_once __DIR__ . "/../common/hero.php"; ?>

<?php
    //realizar un boton id_usuario escondido en el html para pasarlo a js

    echo '<input type="hidden" id="id_usuario" value="' . $_SESSION['usr_app']['usr_codigo'] . '">';
    ?>

<?php include_once __DIR__ . "/../common/section-servicios.php"; ?>

<?php include_once __DIR__ . "/../common/strip-banner.php"; ?>

<?php include_once __DIR__ . "/../common/section-productos.php"; ?>


<!------------------------------------------------------------------>
<!----FOOTER---->
<!------------------------------------------------------------------>
<?php include_once __DIR__ . "/../common/footer.php"; ?>

</body>

</html>
