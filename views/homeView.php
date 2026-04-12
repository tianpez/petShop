<?php

require_once 'models/ProductoAutoModel.php';
require_once 'models/FavoritoModel.php';
require_once 'models/CategoriaModel.php';
require_once 'models/ServicioModel.php';
require_once 'models/CategoriaServicioModel.php';

// Instancias de modelos
$productos  = new ProductoAutoModel();
$favoritos  = new FavoritoModel();
$categoria  = new CategoriaModel();
$catServicios = new CategoriaServicioModel();

// Obtener datos
$listadoProd = $productos->getAll();
$categorias  = $categoria->getAll();
$listadoCatServicios = $catServicios->getAll(); // Método para obtener servicios agrupados por categoría
?>

<?php 
    include_once __DIR__ . "/common/header.php"; 

    if (isset($_SESSION['usr_app']) && $_SESSION['usr_app']['usr_rol'] === 'admin') {
        include_once __DIR__ . "/admin/homeAdmView.php";
    } elseif (isset($_SESSION['usr_app']) && $_SESSION['usr_app']['usr_rol'] === 'cliente') {
        include_once __DIR__ . "/user/homeUsrView.php";
    } else {

   // Usuario no logueado - mostrar home general
    }
        // include_once __DIR__ . "/common/section-productos.php";
    
?>



<body>

<!----------NAVBAR GENERAL--------->
<?php include_once __DIR__ . "/menuView.php"; ?>
<!----------FIN NAVBAR GENERAL--------->

<!-- //----------SECTION PROMOS----------------// -->
<?php include_once __DIR__ . "/common/promo.php"; ?>
<!-- //----------FIN SECTION PROMOS----------------// -->

<!-- //----------SECTION SERVICIOS----------------// -->
<?php include_once __DIR__ . "/common/section-servicios.php"; ?>
<!-- //----------FIN SECTION SERVICIOS----------------// -->

<?php 
// Incluir el id del usuario en un campo oculto para usarlo en JavaScript
$idUsuario = $_SESSION['usr_app']['usr_codigo'] ?? '';
echo '<input type="hidden" id="id_usuario" value="' . $idUsuario . '">';
?>


<?php include_once __DIR__ . "/common/section-productos.php"; ?>

<footer>
    <?php include_once(__DIR__ . "/common/footer.php"); ?>
</footer>

</body>

</html>
