<?php include_once __DIR__ . "/../common/header.php"; ?>

<body>
    <?php include_once __DIR__ . "/menuUsrView.php"; ?>

    <div class="container mt-5 text-center">
        <div class="card p-5 mx-auto" style="max-width: 500px;">
            <i class="fa-solid fa-circle-xmark text-danger" style="font-size: 4rem;"></i>
            <h2 class="mt-3">Pago cancelado</h2>
            <p class="text-muted">Has cancelado el pago. Tu carrito sigue guardado.</p>
            <a href="index.php?controlador=Carrito&accion=listar" class="btn btn-primary mt-3">
                Volver al carrito
            </a>
        </div>
    </div>

    <?php include_once __DIR__ . "/../common/footer.php"; ?>
</body>
</html>
