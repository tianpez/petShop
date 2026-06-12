<?php include_once("common/header.php"); ?>

<body class="bg-light">

<div class="container-fluid d-flex justify-content-center align-items-center vh-100">

    <div class="card shadow-lg border-0" style="max-width: 420px; width: 100%;">
        <div class="card-body p-4">

            <div class="text-center mb-4">
                <h3 class="mt-2">Nueva contraseña</h3>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
                <div class="text-center mt-3">
                    <a href="index.php?controlador=App&accion=recuperarPassword">Solicitar un enlace nuevo</a>
                </div>
            <?php else: ?>
                <form action="index.php" method="post">
                    <input type="hidden" name="controlador" value="App">
                    <input type="hidden" name="accion" value="restablecerPassword">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

                    <div class="mb-3">
                        <label class="form-label">Nueva contraseña</label>
                        <input class="form-control" type="password" name="password" required>
                        <?php if (isset($errores['password'])): ?>
                            <small class="text-danger"><?= $errores['password'] ?></small>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Repite la contraseña</label>
                        <input class="form-control" type="password" name="password2" required>
                        <?php if (isset($errores['password2'])): ?>
                            <small class="text-danger"><?= $errores['password2'] ?></small>
                        <?php endif; ?>
                    </div>

                    <button class="btn btn-primary w-100 mt-2" type="submit">Guardar contraseña</button>
                </form>
            <?php endif; ?>

        </div>
    </div>

</div>

<?php include_once("common/footer.php"); ?>
</body>
</html>
