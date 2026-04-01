
<?php

require_once 'models/ProductoAutoModel.php';
require_once 'models/FavoritoModel.php';
require_once 'models/CategoriaModel.php';

// Instancias de modelos
$productos  = new ProductoAutoModel();
$favoritos  = new FavoritoModel();
$categoria  = new CategoriaModel();

// Obtener datos
$listadoProd = $productos->getAll();
$categorias  = $categoria->getAll();
?>


<?php 
    include_once __DIR__ . "/../common/header.php";
    ?>



<body>

<!-- ///////navbar usuarios ADMIN//////// -->
<?php 
    include_once __DIR__ . "/menuAdmView.php";
    ?>

<!-- ////////fin navbar usuarios ADMIN//////// -->


<!-- //Añadimos SECTION DASHBOARD DE ADMINISTRADOR -->
<?php include_once __DIR__ . "/dashboard.php"; ?>
<!-- //fin SECTION DASHBOARD DE ADMINISTRADOR -->


// //input hidden con el id del usuario logueado para usar en JS
<?php  echo '<input type="hidden" id="id_usuario" value="' . $_SESSION['usr_app']['usr_codigo'] . '">';?>

<!-- //incluimos el footer de la pagina -->
    <?php include_once(__DIR__ . "/../common/footer.php"); ?>
<!-- //fin footer de la pagina -->

</body>

</html>
