<!-- Incluimos la header -->
<?php include_once __DIR__ . "/../common/header.php"; ?>

<body>

    <!-- Incluimos un menú para la aplicación -->
    <?php include_once __DIR__ . "/menuAdmView.php"; ?>



    <?php if (!isset($producto) || $producto === null): ?>
        <div class="alert alert-danger" role="alert">
            Error: El producto no fue cargado correctamente.
        </div>
    <?php else: ?>
        <div class="container-fluid">
            <h2 class="mb-4">Editar Producto</h2>

            <div class="card shadow-lg border-0">
                <div class="card-body p-4">

                    <form action="index.php" method="post" enctype="multipart/form-data">
                        <div class="row">
                            <input type="hidden" name="controlador" value="ProductoAuto">
                            <input type="hidden" name="accion" value="editar">
                            <div class="col-md-6">
                                <!-- Código -->
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Código</label>
                                    <input type="text"
                                        class="form-control form-control-lg readonly"
                                        name="codigo"
                                        value="<?php echo $producto->getCodigo(); ?>"
                                        readonly>
                                </div>

                                <!-- Nombre -->
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Nombre del producto</label>
                                    <input type="text"
                                        class="form-control form-control-lg"
                                        name="nombre"
                                        value="<?php echo $producto->getNombre(); ?>">
                                </div>

                                <!-- Categoría -->
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Categoría</label>
                                    <select class="form-select form-select-lg" name="id_categoria">
                                        <?php if (isset($categorias) && !empty($categorias)): ?>
                                            <?php foreach ($categorias as $categoria): ?>
                                                <?php $selected = ($categoria->getIdCategoria() == $producto->getIdCategoria()) ? 'selected' : ''; ?>
                                                <option value="<?= $categoria->getIdCategoria(); ?>" <?= $selected; ?>>
                                                    <?= $categoria->getNombre(); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>

                                <!-- Marca -->
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Marca</label>
                                    <input type="text"
                                        class="form-control form-control-lg"
                                        name="marca"
                                        value="<?php echo $producto->getMarca(); ?>">
                                </div>

                                <!-- Descripción -->
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Descripción</label>
                                    <textarea class="form-control"
                                        name="descripcion"
                                        rows="3"><?php echo $producto->getDescripcion(); ?></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <!-- Precio -->
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Precio</label>
                                    <input type="number"
                                        step="0.01"
                                        class="form-control form-control-lg"
                                        name="precio"
                                        value="<?php echo $producto->getPrecio(); ?>">
                                </div>

                                <!-- Stock -->
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Stock</label>
                                    <input type="number"
                                        class="form-control form-control-lg"
                                        name="stock"
                                        value="<?php echo $producto->getStock(); ?>">
                                </div>

                                <!-- Imagen -->
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Imagen del producto</label>
                                    <input type="file"
                                        class="form-control form-control-lg"
                                        name="imagen" value="<?php echo $producto->getImagen(); ?>">

                                </div>
                            </div>
                        </div>

                        <!-- Botones -->
                        <div class="d-flex justify-content-end gap-3 mt-4">

                            <a href="index.php?controlador=ProductoAuto&accion=listar"
                                class="btn btn-secondary btn-lg px-4">
                                Cancelar
                            </a>

                            <button type="submit" name="submit" class="btn btn-primary btn-lg px-4">
                                Guardar
                            </button>

                        </div>
                </div>
                </form>

            </div>
        </div>

        </div>


        <?php

        // Si hay errores los mostramos.
        if (isset($errores)):
            foreach ($errores as $key => $error):
                echo $error . "</br>";
            endforeach;
        endif;
        ?>

        </div>

    <?php endif; ?>
    <!-- Incluimos el pie de la página -->
    <?php include_once(__DIR__ . "/../common/footer.php"); ?>
</body>

</html>