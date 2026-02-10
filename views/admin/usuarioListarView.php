<!-- Incluimos la header -->
<?php include_once __DIR__ . "/../common/header.php"; ?>

<body>
    <?php include_once __DIR__ . "/menuAdmView.php"; ?>
    <div class="container-fluid">

        <div class="container d-flex flex-row">
            <div>
                <h2>Listado de Usuarios</h2>
            </div>
            <div class="ms-auto sub">
                <a class="btn-submenu" href="index.php?controlador=Usuario&accion=nuevo" class="btn btn-success">
                    <i class="fa-solid fa-square-plus"></i>Nuevo</a>
                <a class="btn-submenu" type="submit">
                    <i class="fa-solid fa-floppy-disk"></i>Guardar
                </a>
            </div>
        </div>


        <input type="hidden" id="id_usuario" name="id_usuario" value="">
        <table class="table table-striped table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Telefono</th>
                    <th>Direccion</th>
                    <th>Rol</th>
                    <th>Fecha Registro</th>
                    <th>Editar</th>
                    <th>Borrar</th>
                </tr>
            </thead>
            <tbody>
                <form action="index.php" method="post">
                    <input type="hidden" name="controlador" value="ProductoAuto">
                    <input type="hidden" name="accion" value="actualizar">
                    <?php
                    foreach ($usuarios as $item) {
                    ?>
                        <tr>
                            <td><?php echo $item->getNombre() ?></td>
                            <td><?php echo $item->getEmail() ?></td>
                            <td><?php echo $item->getTelefono() ?></td>
                            <td><?php echo $item->getDireccion() ?></td>
                            <td>
                             <?php echo $item->getRol() ?>


                            </td>

                            <td><?php echo $item->getFechaRegistro() ?></td>
                            <td>
                                <a href="index.php?controlador=Usuario&accion=editar&id_usuario=<?php echo $item->getIdUsuario() ?>" class="btn btn-primary btn-xs">
                                    <i class="fa-regular fa-pen-to-square"></i>
                                </a>
                            </td>
                            <td>
                                <!-- //establecer un alert de confirmacion antes de borrar -->
                                <a href="index.php?controlador=Usuario&accion=borrar&id_usuario=<?php echo $item->getIdUsuario() ?>" class="btn btn-danger btn-xs" onclick="return confirm('¿Estás seguro de que deseas borrar este usuario?');">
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

    <!-- //incluimos el footer de la pagina -->
    <?php include_once(__DIR__ . "/../common/footer.php"); ?>
    <!-- //fin footer de la pagina -->
</body>

</html>