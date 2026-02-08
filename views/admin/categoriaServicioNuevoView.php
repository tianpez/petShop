<?php include_once __DIR__ . "/../common/header.php"; ?>

<body>

    <?php include_once __DIR__ . "/menuAdmView.php"; ?>

    <div class="container-fluid">

        <input type="hidden" id="id_usuario" name="id_usuario"
            value="<?php echo $_SESSION['usr_app']['usr_codigo']; ?>">

        <div class="container">

            <h2>Nueva Categoria Servicio</h2>

            <form action="index.php" method="post">

                <input type="hidden" name="controlador" value="categoriaServicio">
                <input type="hidden" name="accion" value="nuevo">

                <div class="form-group mb-3">
                    <label for="nombre">Nombre</label>
                    <input type="text" class="form-control" name="nombre" value="" required>
                </div>

                <div class="form-group mb-3">
                    <label for="descripcion">Descripcion</label>
                    <input type="text" class="form-control" name="descripcion" value="">
                </div>

                <input class="btn btn-primary" type="submit" name="submit" value="Guardar">
                <a href="index.php?controlador=CategoriaServicio&accion=listarServiciosAdmin"
                    class="btn btn-secondary">
                    Cancelar
                </a>

            </form>

            <?php
            // Si hay errores los mostramos.
            if (isset($errores)):
                foreach ($errores as $error):
                    echo $error . "<br>";
                endforeach;
            endif;
            ?>

        </div> <!-- /.container -->

    </div> <!-- /.container-fluid -->

    <?php include_once __DIR__ . "/../common/footer.php"; ?>

</body>

</html>