<!-- ///////navbar usuarios ADMIN//////// -->
<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <div class="navbar-header">
            <!-- Logo compuesto: patita + "pet" blanco + "SHOP" verde esmeralda -->
            <a class="navbar-brand" href="index.php?controlador=App&accion=homeAdmin">
                <span class="brand-icon">🐾</span><span class="brand-pet">pet</span><span class="brand-shop">SHOP</span>
            </a>
            <ul class="nav navbar-nav menu-iconos">
                <li class="nav-item">
                    <a class="btn-menu" href="index.php?controlador=ProductoAuto&accion=listar">
                        <i class="fa-solid fa-box-open"></i> Listar Productos
                    </a>
                </li>
                <li class="nav-item">
                    <a class="btn-menu" href="index.php?controlador=Categoria&accion=listar">
                        <i class="fa-solid fa-tags"></i> Listar Categorias
                    </a>
                </li>
                <li class="nav-item">
                    <a class="btn-menu" href="index.php?controlador=CategoriaServicio&accion=listarServiciosAdmin">
                        <i class="fa-solid fa-concierge-bell"></i> Servicios
                    </a>
                </li>

                     <li class="nav-item">
                    <a class="btn-menu" href="index.php?controlador=Pedido&accion=listarPedidosAdmin">
                        <i class="fa-solid fa-cube"></i> Listar pedidos
                    </a>
                </li>

                     <li class="nav-item">
                    <a class="btn-menu" href="index.php?controlador=ReservaServicios&accion=listarByDate">
                        <i class="fa-solid fa-calendar"></i> Listar Reservas
                    </a>
                </li>

                     <li class="nav-item">
                    <a class="btn-menu" href="index.php?controlador=Usuario&accion=listarUsuariosAdmin">
                        <i class="fa-solid fa-people-group"></i> Listar Usuarios
                    </a>
                </li>

                <li class="nav-item">
                    <a id="loginBtn" class="btn-menu" href="index.php?controlador=App&accion=login">
                        <i class="fa-regular fa-user"></i> Iniciar Sesión
                    </a>
                    <a id="profileBtn" class="btn-menu" href="index.php?controlador=User&accion=perfilAdmin" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                      <i class="fa-solid fa-user"></i>
                    </a>
                    
                </li>

                <li class="nav-item">
                    <a id="logoutBtn" class="btn-menu" href="index.php?controlador=App&accion=logout">
                        <i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión
                    </a>
                </li>
            </ul>

        </div>
    </div>
</nav>
<!-- ////////fin navbar usuarios ADMIN//////// -->