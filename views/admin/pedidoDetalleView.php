


    <!-- $detallePedido = $pedido->getDetalleByPedido($pedido->getIdPedido());
        $this->view->show("admin/pedidoDetalleView.php", ["pedido" => $pedido, "detalle" => $detallePedido, "productos" => $productos]); -->
    

<?php include_once __DIR__ . "/../common/header.php";?>



<body>

    <?php include_once __DIR__ . "/menuAdmView.php";
    include_once __DIR__ . "/../common/functions.php"; ?>

    <div class="container-fluid">
      <h3 class="mb-4 text-center align-center" >Detalle del Pedido : <?php echo $pedido->getId(); ?></h3>

        <div class="card shadow-lg border-0 mb-4">
              
            <div class="card-body p-4">

                <!-- Información general del pedido -->
                <ul class="list-group mb-4">
                    <li class="list-group-item">
                        <strong>Fecha:</strong>
                        <?php echo formatDate($pedido->getFecha()); ?>
                    </li>

                    <li class="list-group-item">
                        <strong>Cliente:</strong>
                        <?php echo $pedido->getNombreUsuario($pedido->getIdUsuario()); ?>
                    </li>

                    <li class="list-group-item">
                       
                        <strong>Total:</strong>
                        <?php echo number_format($pedido->getTotal(), 2) . " € "; ?>
                         <strong>Estado:</strong>
                        <span class="badge bg-<?php echo colorEstado($pedido->getEstado()); ?>">
                            <?php echo ucfirst($pedido->getEstado()); ?>
                        </span>
                    </li>
                </ul>

              <h4 class="mb-3">Productos del pedido</h4>

<div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark text-center">
            <tr>
                <th>ID Producto</th>
                <th>Nombre</th>
                <th>Cantidad</th>
                <th>Precio Unidad</th>
                <th>Subtotal</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($detalle) && is_array($detalle)): ?>
                <?php foreach ($detalle as $item): ?>
                    <tr>
                        <td class="text-center">
                            <?php echo $item['id_producto']; ?>
                        </td>

                        <td>
                            <?php echo $productos[$item['id_producto']]->getNombre(); ?>
                        </td>

                        <td class="text-center">
                            <?php echo $item['cantidad']; ?>
                        </td>

                        <td class="text-end">
                            <?php echo number_format($item['precio_unitario'], 2) . " €"; ?>
                        </td>

                        <td class="text-end fw-semibold">
                            <?php echo number_format($item['subtotal'], 2) . " €"; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center">No hay productos en este pedido.</td>
                </tr>
            <?php endif; ?>
        </tbody>

        <tfoot>
           
        </tfoot>
    </table>
</div>


<div class="mt-4">
   <?php
$estadoActual = $pedido->getEstado();
$id = $pedido->getId();

// Mapa de transiciones permitidas
$acciones = [
    'pendiente' => [
        'pagado'    => ['label' => 'Marcar como Pagado',    'class' => 'success'],
        'enviado'   => ['label' => 'Marcar como Enviado',   'class' => 'primary'],
        'cancelado' => ['label' => 'Cancelar Pedido',       'class' => 'danger'],
    ],
    'pagado' => [
        'enviado'   => ['label' => 'Marcar como Enviado',   'class' => 'primary'],
        'cancelado' => ['label' => 'Cancelar Pedido',       'class' => 'danger'],
    ],
    'enviado' => [
        'completado' => ['label' => 'Marcar como Completado', 'class' => 'success'],
        'cancelado'  => ['label' => 'Cancelar Pedido',        'class' => 'danger'],
    ],
    'completado' => [],
    'cancelado'  => [],
];
?>

<div class="d-flex gap-2">
<?php if (!empty($acciones[$estadoActual])): ?>

    <?php foreach ($acciones[$estadoActual] as $nuevoEstado => $info): ?>
        <a href="index.php?controlador=Pedido&accion=cambiarEstado&id_pedido=<?= $id ?>&nuevo_estado=<?= $nuevoEstado ?>"
           class="btn btn-<?= $info['class'] ?>">
            <?= $info['label'] ?>
        </a>
    <?php endforeach; ?>

<?php else: ?>

    <span class="badge bg-success">Pedido Completado</span>

<?php endif; ?>
</div>




                <!-- Botón volver -->
                <div class="mt-4 text-end">
                    <a href="index.php?controlador=Pedido&accion=listarPedidosAdmin" class="btn btn-secondary btn-lg">
                        Volver a pedidos
                    </a>
                </div>

            </div>
        </div>
    </div>

    <?php include_once __DIR__ . "/../common/footer.php"; ?>

