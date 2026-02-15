<?php include_once __DIR__ . "/../common/header.php"; ?>

<body>

    <?php include_once __DIR__ . "/menuAdmView.php"; ?>

    <div class="container-fluid">
        <div class="container d-flex flex-row">
            <div>
                <h2>Listado de Categorías de Servicios</h2>
            </div>
            <div class="ms-auto">
                <a class="btn-submenu" href="index.php?controlador=CategoriaServicio&accion=nuevo">
                    <i class="fa-solid fa-square-plus"></i>Nueva categoria de Servicios</a>

            </div>
        </div>

        <input type="hidden" id="id_usuario" name="id_usuario"
            value="<?php echo $_SESSION['usr_app']['usr_codigo']; ?>">

        <table class="table table-striped table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Nombre de la categoría</th>
                    <th>Servicios asociados</th>
                    <th class="text-center">Nuevo Servicio</th>
                    <th class="text-center">Editar</th>
                    <th class="text-center">Borrar</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($categoriaServicios as $categoria): ?>
                    <tr>

                        <!-- Nombre categoría -->
                        <td>
                            <?= htmlspecialchars($categoria->getNombre()); ?>
                        </td>

                        <!-- Servicios asociados -->
                        <td>
                            <?php $tieneServiciosActivos = false; ?>
                            <?php foreach ($servicios as $servicio): ?>
                                <?php if ($servicio->getIdCategoriaServicio() === $categoria->getId() && $servicio->getActivo() == 1): ?>
                                    <?php $tieneServiciosActivos = true; ?>
                                    <a class="text-decoration-none btn btn-link btn-sm"
                                        href="index.php?controlador=Servicio&accion=editar&id_servicio=<?= htmlspecialchars($servicio->getId()); ?>">
                                        <?= htmlspecialchars($servicio->getNombre()); ?>
                                    </a>
                                <?php endif; ?>
                            <?php endforeach; ?>

                            <?php if (!$tieneServiciosActivos): ?>
                                <span class='text-muted'>Sin servicios activos</span>
                            <?php endif; ?>
                        </td>

                        <!-- Nuevo servicio -->
                        <td class="text-center">
                            <a href="index.php?controlador=Servicio&accion=nuevo&id_categoria_servicio=<?= htmlspecialchars($categoria->getId()); ?>"
                                class="btn btn-success btn-sm">
                                <span class="fa fa-plus"></span> Servicio
                            </a>
                        </td>

                        <!-- Editar categoría -->
                        <td class="text-center">
                            <a href="index.php?controlador=CategoriaServicio&accion=editar&id_categoria_servicio=<?= htmlspecialchars($categoria->getId()); ?>"
                                class="btn btn-primary btn-sm">
                                <i class="fa-regular fa-pen-to-square"></i>
                            </a>
                        </td>

                        <!-- Borrar categoría -->
                        <td class="text-center">
                            <a href="index.php?controlador=CategoriaServicio&accion=borrar&id_categoria_servicio=<?= htmlspecialchars($categoria->getId()); ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('¿Desea eliminar esta categoría?');">
                                <i class="fa-regular fa-trash-can"></i>
                            </a>
                        </td>

                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>
    </div>

    <?php include_once __DIR__ . "/../common/footer.php"; ?>

</body>

</html>