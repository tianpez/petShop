<?php include_once("common/header.php"); 
?>

<body class="bg-light">

<div class="container-fluid d-flex justify-content-center align-items-center vh-100">

    <div class="card shadow-lg border-0" style="max-width: 420px; width: 100%;">
        <div class="card-body p-4">

            <div class="text-center mb-4">
                <a href="index.php?controlador=App&accion=home">
                    <img src="images/logo.png" alt="Logo Pet Shop" class="img-fluid mb-2" style="max-width: 120px;">
                </a>
                <h3 class="mt-2">Pet Shop</h3>
                <p class="text-muted">¡Bienvenido! Inicia sesión</p>
            </div>

            <form action="index.php" method="post">

                <input type="hidden" name="controlador" value="App">
                <input type="hidden" name="accion" value="login">

                <?php if (isset($exito)): ?>
                    <div class="alert alert-success py-2"><?= htmlspecialchars($exito) ?></div>
                <?php endif; ?>

                <?php if (isset($errores["auth"])): ?>
                    <div class="alert alert-danger py-2"><?= $errores["auth"] ?></div>
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input class="form-control" type="email" name="email" required>
                    <?php if (isset($errores["email"])): ?>
                        <small class="text-danger"><?= $errores["email"] ?></small>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input class="form-control" type="password" name="password" required>
                    <?php if (isset($errores["password"])): ?>
                        <small class="text-danger"><?= $errores["password"] ?></small>
                    <?php endif; ?>
                </div>

                <button class="btn btn-primary w-100 mt-2" type="submit">Entrar</button>

                <div class="text-center mt-3">
                    <a href="index.php?controlador=App&accion=recuperarPassword">¿Olvidaste tu contraseña?</a>
                </div>

            </form>

        </div>
    </div>

</div>

<?php include_once("common/footer.php"); ?>
</body>
</html>