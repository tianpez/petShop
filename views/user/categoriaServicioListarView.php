<?php include_once __DIR__ . "/../common/header.php"; ?>

<body>
  
  <?php include_once __DIR__ . "/menuUsrView.php"; ?>

  <div class="container">

    <h2>Listado de Categorías de Servicios</h2>

    <!-- input hidden para guardar selección -->
    <input type="hidden" id="servicioSeleccionado" name="id_servicio">

    Haga clic en una categoría para ver los servicios disponibles.

    <!-- Servicios -->
    <div class="card-container-servicio">

      <?php foreach ($servicios as $servicio): ?>
        <?php if ($servicio->getActivo()): ?>
        <div class="servicio-card"
          data-servicio-id="<?= $servicio->getId() ?>">
          <h6><?= htmlspecialchars($servicio->getNombre()) ?></h6>
          <p><?= htmlspecialchars($servicio->getDescripcion()) ?></p>
          <strong>$<?= htmlspecialchars($servicio->getPrecio()) ?></strong>
        </div>
      <?php endif; ?>
      <?php endforeach; ?>

    </div>



<!------------------------------------------------------------------>
<!----FOOTER---->
<!------------------------------------------------------------------>
    <?php include_once __DIR__ . "/../common/footer.php"; ?>
  </div>
</body>