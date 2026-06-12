<?php include_once("common/header.php"); ?>

<body class="bg-light">

<div class="container-fluid d-flex justify-content-center align-items-center vh-100">

    <div class="card shadow-lg border-0" style="max-width: 420px; width: 100%;">
        <div class="card-body p-4">

            <div class="text-center mb-4">
                <h3 class="mt-2">Recuperar contraseña</h3>
                <p class="text-muted">Escribe tu email y te daremos un enlace para crear una nueva contraseña.</p>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if (isset($enlace)): ?>
                <!-- En un proyecto real este enlace se enviaría por correo.
                     Aquí lo mostramos en pantalla para poder probarlo. -->
                <div class="alert alert-success py-2">
                    Enlace para restablecer tu contraseña (válido 1 hora):<br>
                    <a href="<?= htmlspecialchars($enlace) ?>"><?= htmlspecialchars($enlace) ?></a>
                </div>
            <?php else: ?>
                <form action="index.php" method="post">
                    <input type="hidden" name="controlador" value="App">
                    <input type="hidden" name="accion" value="recuperarPassword">

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input class="form-control" type="email" name="email" required>
                    </div>

                    <button class="btn btn-primary w-100 mt-2" type="submit">Enviar enlace</button>
                </form>
            <?php endif; ?>

            <div class="text-center mt-3">
                <a href="index.php?controlador=App&accion=login">Volver al inicio de sesión</a>
            </div>

        </div>
    </div>

</div>

<?php include_once("common/footer.php"); ?>
</body>
</html>
