<?php include_once __DIR__ . "/../common/header.php"; ?>

<body>
    <?php include_once __DIR__ . "/menuUsrView.php"; ?>

    <div class="container-fluid mt-4">
        <h2>Mi Carrito de Compras</h2>

        <?php
        // Mostrar mensajes de éxito/error
        if (isset($_SESSION['success'])) {
            echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
            unset($_SESSION['success']);
        }
        if (isset($_SESSION['error'])) {
            echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
            unset($_SESSION['error']);
        }
        ?>

        <?php if (empty($items)): ?>
            <div class="alert alert-info">
                <h4>Tu carrito está vacío</h4>
                <p><a href="index.php?controlador=App&accion=homeUser" class="btn btn-primary">Continuar comprando</a></p>
            </div>
        <?php else: ?>
            <?php
            $total = 0;
            foreach ($items as $item) {
                $total += $item['subtotal'];
            }
            ?>
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5>Productos y servicios en tu carrito</h5>
                        </div>
                        <div class="card-body">
                            <?php foreach ($items as $item): ?>
                                <?php $esServicio = ($item['tipo'] === 'servicio'); ?>
                                <div class="row mb-3 border-bottom pb-3">
                                    <div class="col-md-2">
                                        <?php if (!$esServicio && $item['imagen']): ?>
                                            <img src="public/img/productos/<?php echo htmlspecialchars($item['imagen']); ?>"
                                                 alt="<?php echo htmlspecialchars($item['nombre']); ?>"
                                                 class="img-fluid" style="max-height: 80px;">
                                        <?php else: ?>
                                            <div class="bg-light d-flex align-items-center justify-content-center"
                                                 style="height: 80px; width: 80px;">
                                                <span class="text-muted">
                                                    <?= $esServicio ? 'Servicio' : 'Sin imagen' ?>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-4">
                                        <h6><?php echo htmlspecialchars($item['nombre']); ?></h6>
                                        <?php if ($esServicio): ?>
                                            <p class="text-muted">Servicio</p>
                                        <?php else: ?>
                                            <p class="text-muted">Stock disponible: <?php echo $item['stock']; ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-2">
                                        <?php if (!$esServicio): ?>
                                            <!-- Solo dejamos cambiar cantidad en productos -->
                                            <form method="post" action="index.php?controlador=Carrito&accion=actualizar" class="d-inline">
                                                <input type="hidden" name="id_producto" value="<?php echo $item['id_producto']; ?>">
                                                <div class="input-group input-group-sm">
                                                    <input type="number" name="cantidad" value="<?php echo $item['cantidad']; ?>"
                                                           min="1" max="<?php echo $item['stock']; ?>" class="form-control"
                                                           onchange="this.form.submit()">
                                                    <div class="input-group-append">
                                                        <button type="submit" class="btn btn-outline-secondary btn-sm">Actualizar</button>
                                                    </div>
                                                </div>
                                            </form>
                                        <?php else: ?>
                                            <span>Cantidad: <?php echo $item['cantidad']; ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-2 text-right">
                                        <p class="mb-1"><strong><?php echo number_format($item['precio'], 2); ?>€</strong></p>
                                        <p class="text-muted">Subtotal: <?php echo number_format($item['subtotal'], 2); ?>€</p>
                                    </div>
                                    <div class="col-md-2 text-right">
                                        <?php if ($esServicio): ?>
                                            <a href="index.php?controlador=Carrito&accion=quitarServicio&id_servicio=<?php echo $item['id_servicio']; ?>"
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('¿Eliminar este servicio del carrito?')">
                                                <i class="fas fa-trash"></i> Eliminar
                                            </a>
                                        <?php else: ?>
                                            <a href="index.php?controlador=Carrito&accion=quitar&id_producto=<?php echo $item['id_producto']; ?>"
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('¿Estás seguro de que deseas eliminar este producto?')">
                                                <i class="fas fa-trash"></i> Eliminar
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5>Resumen del pedido</h5>
                        </div>
                        <div class="card-body">
                            <p class="d-flex justify-content-between">
                                <span>Total items:</span>
                                <span><?php echo count($items); ?></span>
                            </p>
                            <p class="d-flex justify-content-between">
                                <span>Total a pagar:</span>
                                <strong><?php echo number_format($total, 2); ?>€</strong>
                            </p>
                            <hr>
                            <div class="d-grid gap-2">
                                <a href="index.php?controlador=Pedido&accion=checkout" class="btn btn-success btn-lg">
                                    Proceder al pago
                                </a>
                                <a href="index.php?controlador=Carrito&accion=vaciar" class="btn btn-outline-danger"
                                   onclick="return confirm('¿Estás seguro de que deseas vaciar el carrito?')">
                                    Vaciar carrito
                                </a>
                                <a href="index.php?controlador=App&accion=homeUser" class="btn btn-outline-primary">
                                    Continuar comprando
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php include_once __DIR__ . "/../common/footer.php"; ?>
</body>

</html>
