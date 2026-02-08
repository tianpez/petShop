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
                    </a>
                </li>
                <li class="nav-item">
                    <a id="loginBtn" class="btn-menu" href="index.php?controlador=App&accion=login">
                        <i class="fa-regular fa-user"></i> Iniciar Sesión
                    </a>
                    <a id="profileBtn" class="btn-menu" href="index.php?controlador=User&accion=perfilUser">
                        <i class="fa-solid fa-user"></i>
                    </a>
                    <div id="profileDropdownMenu" class="dropdown-menu">
                        <a class="dropdown-item" href="index.php?controlador=User&accion=perfilUser">Perfil</a>
                        <a class="dropdown-item" href="index.php?controlador=App&accion=logout">Cerrar Sesión</a>
                    </div>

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