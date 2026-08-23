<!-- Incluimos la header -->
<?php include_once __DIR__ . "/../common/header.php"; ?>

<body>
    <?php include_once __DIR__ . "/menuAdmView.php"; ?>
    <div class="container-fluid">
        <div class="card shadow-lg border-0">
            <div class="card-body p-4">
                <ul class="list-group mt-4">

                    <?php $listadoCategorias = $categorias ?? [];
                    foreach ($listadoCategorias as $item) { ?>
                        <li class="list-group-item">

                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="mb-1">
                                        <a class="text-decoration-none"
                                            href="index.php?controlador=Categoria&accion=listarPorCategoria&id_categoria=<?php echo $item->getIdCategoria(); ?>">
                                            <?php echo $item->getNombre(); ?>
                                        </a>
                                    </h5>

                                    <p class="mb-1 text-muted"><?php echo $item->getDescripcion(); ?></p>
                                </div>

                                <div class="d-flex justify-content-end align-items-center gap-2">
                                    <a href="index.php?controlador=Categoria&accion=editar&id_categoria=<?php echo $item->getIdCategoria(); ?>"
                                        class="btn btn-primary btn-sm">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>

                                    <a href="index.php?controlador=Categoria&accion=borrar&id_categoria=<?php echo $item->getIdCategoria(); ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('¿Estás seguro de que deseas borrar esta categoria?');">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </a>
                                </div>
                            </div>

                        </li>
                    <?php } ?>

                </ul>
            </div>
        </div>
        <?php include_once(__DIR__ . "/../common/footer.php"); ?>

        <!-- fin de pie de página -->
</body>

</html>