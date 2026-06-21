<?php include_once __DIR__ . "/../common/header.php"; ?>

<body>

    <?php include_once __DIR__ . "/menuAdmView.php"; ?>
    <div class="container-fluid">
        <div class="card shadow-lg border-0">
            <div class="card-body p-4">
                <ul class="list-group mt-4">

                    <?php foreach (($categoriaServicios ?? []) as $categoria): ?>

                        <li class="list-group-item">

                            <div class="d-flex justify-content-between">

                                <div>
                                    <h5 class="mb-1"><?= htmlspecialchars($categoria->getNombre()); ?></h5>

                                    <div class="text-muted small">
                                        <?php
                                        $tieneServiciosActivos = false;
                                        foreach (($servicios ?? []) as $servicio):
                                            if ($servicio->getIdCategoriaServicio() === $categoria->getId()):
                                                $tieneServiciosActivos = true;
                                                if ($servicio->getActivo() == 1): ?>
                                                    <a class="btn btn-link btn-sm p-0" style="text-decoration: none"
                                                        href="index.php?controlador=Servicio&accion=editar&id_servicio=<?= $servicio->getId(); ?>">
                                                        <?= htmlspecialchars($servicio->getNombre()); ?>
                                                    </a><br>
                                                    <?php else: ?>
                                                        <span class="text-muted"><?= htmlspecialchars($servicio->getNombre()); ?></span><br>
                                                    <?php endif; ?>
                                                    



                                            <?php
                                            endif;
                                        endforeach;

                                        if (!$tieneServiciosActivos):
                                            echo "<span class='text-muted'>Sin servicios activos</span>";
                                        endif;
                                            ?>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end align-items-center gap-2">


                                    <a href="index.php?controlador=Servicio&accion=nuevo&id_categoria_servicio=<?= $categoria->getId(); ?>"
                                        class="btn btn-success btn-sm">
                                        <i class="fa fa-plus"></i>
                                    </a>



                                    <a href="index.php?controlador=CategoriaServicio&accion=editar&id_categoria_servicio=<?= $categoria->getId(); ?>"
                                        class="btn btn-primary btn-sm">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>





                                    <a href="index.php?controlador=CategoriaServicio&accion=borrar&id_categoria_servicio=<?= $categoria->getId(); ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('¿Desea eliminar esta categoría?');">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </a>
                                </div>

                            </div>

                        </li>

                    <?php endforeach; ?>

                </ul>
            </div>
        </div>
    </div>

    <?php include_once __DIR__ . "/../common/footer.php"; ?>

</body>

</html>