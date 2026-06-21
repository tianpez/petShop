<!-- Incluimos la header -->
<?php include_once __DIR__ . "/../common/header.php"; ?>

<body>
    <?php include_once __DIR__ . "/menuAdmView.php"; ?>
    <div class="container-fluid">
        <div class="card shadow-lg border-0">
            <div class="card-body p-4">
               
                <div class="d-flex justify-content-end gap-2">
                      <?php include_once __DIR__ . '/../common/section-busqueda.php'; ?>
                    <a class="btn-submenu" href="index.php?controlador=ProductoAuto&accion=nuevo">
                        <i class="fa-solid fa-square-plus"></i>Nuevo</a>
                    <a class="btn-submenu" type="submit">
                        <i class="fa-solid fa-floppy-disk"></i>Guardar
                    </a>
                </div>
                <div class="card shadow-lg border-0">
                    <div class="card-body p-4">
                        <input type="hidden" id="id_usuario" name="id_usuario" value="<?php echo $_SESSION['usr_app']['usr_codigo']; ?>">
                        <table class="table table-striped table-bordered table-hover">
                            <thead class="table-dark text-center align-middle">
                                <tr>
                                    <th>Nombre Producto</th>
                                    <th>Categoria</th>
                                    <th>Marca</th>
                                    <th>Precio/Unidad</th>
                                    <th>Stock<span></span></th>
                                    <th>Activo</th>
                                    <th>Editar</th>
                                    <th>Borrar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <form action="index.php" method="post">
                                    <input type="hidden" name="controlador" value="ProductoAuto">
                                    <input type="hidden" name="accion" value="actualizar">
                                    <?php
                                    foreach ($productos as $item) {
                                    ?>
                                        <tr>
                                            <td><?php echo $item->getNombre() ?></td>
                                            <td><?php echo $item->getCategoriaNombre() ?></td>
                                            <td><?php echo $item->getMarca() ?></td>

                                            <td><?php echo number_format($item->getPrecio(), 2) ?> €</td>
                                            <td><?php echo $item->getStock() ?></td>
                                            <td>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="<?php echo $item->getCodigo() ?>" id="<?php echo $item->getCodigo() ?>" <?php echo $item->getActivo() ? 'checked' : '' ?>>
                                                </div>
                                            </td>
                                            <td>
                                                <a href="index.php?controlador=ProductoAuto&accion=editar&codigo=<?php echo $item->getCodigo() ?>" class="btn btn-primary btn-xs">
                                                    <i class="fa-regular fa-pen-to-square"></i>
                                                </a>
                                            </td>
                                            <td>
                                                <!-- //establecer un alert de confirmacion antes de borrar -->
                                                <a href="index.php?controlador=ProductoAuto&accion=borrar&codigo=<?php echo $item->getCodigo() ?>" class="btn btn-danger btn-xs" onclick="return confirm('¿Estás seguro de que deseas borrar este producto?');">
                                                    <i class="fa-regular fa-trash-can"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                            </tbody>
                        </table>
                        </form>

                    </div>
                </div>

                <!-- //incluimos el footer de la pagina -->
                <?php include_once(__DIR__ . "/../common/footer.php"); ?>
                <!-- //fin footer de la pagina -->
</body>

</html>