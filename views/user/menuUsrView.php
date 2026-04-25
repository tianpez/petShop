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
                <?php if (isset($_SESSION['usr_app'])): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2"
                       href="#"
                       id="menuUsuario"
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">
                        <i class="fa-solid fa-user"></i>
                        <span><?= htmlspecialchars($_SESSION['usr_app']['usr_email']) ?></span>
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="menuUsuario">
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2"
                               href="index.php?controlador=Usuario&accion=perfilUsuario">
                                <i class="fa-solid fa-user"></i> Perfil
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2"
                               href="index.php?controlador=Favorito&accion=listarFavoritos">
                                <i class="fa-solid fa-heart"></i> Mis Favoritos
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2"
                               href="index.php?controlador=Pedido&accion=listarPedidosUsuario">
                                <i class="fa-solid fa-cube"></i> Mis Pedidos
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2"
                               href="index.php?controlador=Cita&accion=listarCitasUsuario">
                                <i class="fa-solid fa-calendar"></i> Mis Citas
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2 text-danger"
                               href="index.php?controlador=App&accion=logout">
                                <i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión
                            </a>
                        </li>
                    </ul>
                </li>
                <?php else: ?>
                <li class="nav-item">
                    <a class="btn-menu" href="index.php?controlador=App&accion=login">
                        <i class="fa-regular fa-user"></i> Iniciar Sesión
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<!--------fin navbar general---------->
