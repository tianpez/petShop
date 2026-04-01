<!--------navbar general---------->
<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <div class="navbar-header">
            <a class="navbar-brand" href="index.php?controlador=App&accion=homeUser">petSHOP</a>
            <ul class="nav navbar-nav justify-content-center menu-iconos">
                <li class="nav-item">
                    <a class="btn-menu" href="index.php?controlador=CategoriaServicio&accion=listarServiciosUsuario">
                        <i class=""></i> Servicios
                    </a>
                </li>
                <li class="nav-item">
                    <a class="btn-menu" href="index.php?controlador=Carrito&accion=listar">
                        <i class="fa-solid fa-cart-shopping"></i> Carrito
                        <span id="cart-count" class="badge badge-pill badge-primary" style="display: none;">0</span>
                    </a>
                </li>
                <li class="nav-item">
                <?php if (isset($_SESSION['usr_app'])): ?>
                    <span class="navbar-text mx-2">
                        <i class="fa-solid fa-user"></i>
                        <?php echo htmlspecialchars($_SESSION['usr_app']['usr_email']); ?>
                    </span>
                    <a class="btn-menu" href="index.php?controlador=User&accion=perfilUser">
                        Perfil
                    </a>
                    <a class="btn-menu" href="index.php?controlador=App&accion=logout">
                        <i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión
                    </a>
                <?php else: ?>
                    <a id="loginBtn" class="btn-menu" href="index.php?controlador=App&accion=login">
                        <i class="fa-regular fa-user"></i> Iniciar Sesión
                    </a>
                <?php endif; ?>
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
<!--------fin navbar general---------->