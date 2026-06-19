<!-- Incluimos la header -->
<?php include_once __DIR__ . "/../common/header.php";
include_once __DIR__ . "/../common/functions.php"; ?>

<body>
    <?php include_once __DIR__ . "/menuAdmView.php"; ?>
    <div class="container-fluid">
        <div class="card shadow-lg border-0">
            <div class="card-body p-4">

                <ul class="list-group">
                    <?php
                    if (isset($lstPedidos) && is_array($lstPedidos)) {
                        foreach ($lstPedidos as $item) {

                            $estado = strtolower($item->getEstado());

                    ?>  
                        <a class="list-group-item-action" href="index.php?controlador=Pedido&accion=pedidoDetalle&id_pedido=<?php echo $item->getId(); ?>">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>Pedido #<?php echo $item->getId(); ?></strong>
                                    <small>
                                        <?php echo formatDate($item->getFecha()); ?> 
                                    </small>
                                    <div class="text-muted">
                                        <?php echo $item->getNombreUsuario($item->getIdUsuario()); ?>
                                        
                                    </div>
                                    <div class="text-muted">
                                        Total: <?php echo number_format($item->getTotal(), 2) . '€'; ?>
                                    </div>

                                </div>

                                <span class="badge bg-<?php echo colorEstado($item->getEstado()); ?>">
                                    <?php echo ucfirst($item->getEstado()); ?>
                                </span>
                            </li>
                        </a>
                    <?php
                        }
                    } else {
                        echo '<li class="list-group-item">No hay pedidos disponibles</li>';
                    }
                    ?>
                </ul>

            </div>
        </div>
    </div>

        <?php include_once(__DIR__ . "/../common/footer.php"); ?>

        <!-- fin de pie de página -->
</body>

</html>