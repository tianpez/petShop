<?php include_once __DIR__ . "/../common/header.php"; ?>

<body>
    <?php include_once __DIR__ . "/menuUsrView.php"; ?>

    <div class="container mt-5 text-center">
        <div class="card p-5 mx-auto" style="max-width: 500px;">
            <i class="fa-solid fa-circle-check text-success" style="font-size: 4rem;"></i>
            <h2 class="mt-3">¡Pago completado!</h2>
            <p class="text-muted">Tu pedido <strong>#<?= $pedido_id ?></strong> ha sido procesado correctamente.</p>
            <p>Total pagado: <strong><?= number_format($total, 2) ?>€</strong></p>
            <a href="index.php?controlador=App&accion=homeUser" class="btn btn-success mt-3">
                Volver a la tienda
            </a>
        </div>
    </div>

    <?php include_once __DIR__ . "/../common/footer.php"; ?>
</body>
</html>
