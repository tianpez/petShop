<?php include_once __DIR__ . "/../common/header.php"; ?>

<body>
    <?php include_once __DIR__ . "/menuUsrView.php"; ?>

    <div class="container mt-4" style="max-width: 600px;">
        <h2>Mi Perfil</h2>
        <div class="card p-4 mt-3">
            <p><strong>Nombre:</strong> <?= htmlspecialchars($usuario->getNombre()) ?> <?= htmlspecialchars($usuario->getApellido()) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($usuario->getEmail()) ?></p>
            <p><strong>Teléfono:</strong> <?= htmlspecialchars($usuario->getTelefono() ?? '—') ?></p>
            <p><strong>Dirección:</strong> <?= htmlspecialchars($usuario->getDireccion() ?? '—') ?></p>
            <p><strong>Ciudad:</strong> <?= htmlspecialchars($usuario->getCiudad() ?? '—') ?></p>
            <p><strong>Provincia:</strong> <?= htmlspecialchars($usuario->getProvincia() ?? '—') ?></p>
            <p><strong>Código postal:</strong> <?= htmlspecialchars($usuario->getCodigoPostal() ?? '—') ?></p>
            <p><strong>País:</strong> <?= htmlspecialchars($usuario->getPais() ?? '—') ?></p>
        </div>
    </div>

    <?php include_once __DIR__ . "/../common/footer.php"; ?>
</body>
</html>
