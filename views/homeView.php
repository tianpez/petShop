<?php

require 'models/ProductoAutoModel.php';
require 'models/FavoritoModel.php';
require 'models/CategoriaModel.php';

// Instancias de modelos
$productos  = new ProductoAutoModel();
$favoritos  = new FavoritoModel();
$categoria  = new CategoriaModel();

// Obtener datos
$listadoProd = $productos->getAll();
$categorias  = $categoria->getAll();
?>


<?php 
    include_once __DIR__ . "/common/header.php"; 
    // session_start();

   

    if (isset($_SESSION['usr_app']) && $_SESSION['usr_app']['rol'] === 'admin') {
        include_once __DIR__ . "/user/homeUsrView.php";
    } else {
        ///usuario no logueado o user=1000
        // echo "usuario no logueado"
        
        // include_once __DIR__ . "/user/homeUsrView.php";
        $_SESSION['usr_app']['rol']='user'; //usuario de prueba
        // $_SESSION['usr_app']['id']=1000; //usuario de prueba
       
    }

?>



<body>


<!----------NAVBAR GENERAL--------->
<nav class="navbar  navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <div class="navbar-header">
            <a class="navbar-brand" href="index.php?controlador=App&accion=home">petSHOP</a>
      <ul class="nav navbar-nav justify-content-center menu-iconos">
    <li class="nav-item">
        <a class="btn-menu" href="index.php?controlador=CategoriaServicio&accion=listarServiciosUsuario">
            <i class=""></i> Servicios
        </a>
    </li>

    <li class="nav-item">
        <a class="btn-menu" href="index.php?controlador=Carrito&accion=listar">
            <i class="fa-solid fa-cart-shopping"></i> Carrito
        </a>
    </li>

    <li class="nav-item">
        <a class="btn-menu" href="index.php?controlador=App&accion=login">
            <i class="fa-regular fa-user"></i> Iniciar Sesión
        </a>
          <a class="btn-menu" href="index.php?controlador=App&accion=login">
            <i class="fa-solid fa-user"></i>
        </a>
    </li>

    <li class="nav-item">
        <a class="btn-menu" href="index.php?controlador=App&accion=logout">
            <i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión
        </a>
    </li>
</ul>
        </div>
    </div>
</nav>
<!----------FIN NAVBAR GENERAL--------->


<!-- //----------SECTION PROMOS----------------// -->
<?php include_once __DIR__ . "/common/promo.php"; ?>
<!-- //----------FIN SECTION PROMOS----------------// -->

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
