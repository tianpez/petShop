<?php
/* ------------------------------------------------------------
   Si la sesión NO tiene 'usr_nombre' (porque el usuario inició
   sesión antes de añadir ese campo al login), lo recuperamos
   de la BD por su id y lo guardamos en sesión para no repetir
   la consulta en cada recarga.
   ------------------------------------------------------------ */
if (isset($_SESSION['usr_app']['usr_codigo']) && empty($_SESSION['usr_app']['usr_nombre'])) {
    require_once __DIR__ . '/../../models/UsuarioModel.php';
    $usuarioRow = (new UsuarioModel())->getById($_SESSION['usr_app']['usr_codigo']);
    if ($usuarioRow) {
        $_SESSION['usr_app']['usr_nombre'] = $usuarioRow->getNombre();
    }
}
?>
<!--------navbar general---------->
<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <div class="navbar-header">
            <!-- Logo compuesto: patita + "pet" blanco + "SHOP" verde esmeralda -->
            <a class="navbar-brand" href="index.php?controlador=App&accion=homeUser">
                <span class="brand-icon">🐾</span><span class="brand-pet">pet</span><span class="brand-shop">SHOP</span>
            </a>
            <ul class="nav navbar-nav menu-iconos">
                <li class="nav-item">
                    <a class="btn-menu" href="index.php?controlador=App&accion=homeUser#productos">
                        <i class="fa-solid fa-bag-shopping"></i> Productos
                    </a>
                </li>
                <li class="nav-item">
                    <a class="btn-menu" href="index.php?controlador=App&accion=homeUser#servicios">
                        <i class="fa-solid fa-paw"></i> Servicios
                    </a>
                </li>
                <li class="nav-item">
                    <a class="btn-menu" href="index.php?controlador=Carrito&accion=listar">
                        <i class="fa-solid fa-cart-shopping"></i> Carrito
                        <span id="cart-count" class="badge badge-pill badge-primary" style="display: none;">0</span>
                    </a>
                </li>
                <?php if (isset($_SESSION['usr_app'])): ?>
                <!-- Item de usuario empujado al lado derecho del navbar -->
                <li class="nav-item dropdown user-item">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2"
                       href="#"
                       id="menuUsuario"
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">
                        <i class="fa-solid fa-user"></i>
                        <!-- Saludo personalizado: usa el nombre guardado en sesión -->
                        <span class="user-greeting">
                            Hola, <?= htmlspecialchars($_SESSION['usr_app']['usr_nombre'] ?? 'Usuario') ?>
                        </span>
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
