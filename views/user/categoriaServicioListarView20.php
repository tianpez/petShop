<?php include_once __DIR__ . "/../common/header.php"; ?>
<body>

<?php include_once __DIR__ . "/menuUsrView.php"; ?>

<h2>Listado de Categorías de Servicios</h2>

<!-- input hidden para guardar selección -->
<input type="hidden" id="servicioSeleccionado" name="id_servicio">

    Haga clic en una categoría para ver los servicios disponibles.

<?php foreach ($categoriaServicios as $itemCategoriaServicio): ?>

  <div class="card categoria-card"
       data-categoria-id="<?= $itemCategoriaServicio->getId() ?>">

    <!-- Header categoría -->
    <div class="card-body categoria-header"
         data-categoria-id="<?= $itemCategoriaServicio->getId() ?>">

      <h5 class="fw-bold">
        <?= htmlspecialchars($itemCategoriaServicio->getNombre()) ?>
      </h5>

      <img class="card-img-top mb-2"
           src="/../../public/img/servicios/servicio<?= $itemCategoriaServicio->getId() ?>.jpg">

      <p class="fst-italic">
        <?= htmlspecialchars($itemCategoriaServicio->getDescripcion()) ?>
      </p>

    </div>

    <!-- Servicios -->
    <div class="servicios-carousel"
         data-categoria-id="<?= $itemCategoriaServicio->getId() ?>">

      <?php foreach ($servicios as $servicio): ?>
        <?php if ($servicio->getIdCategoriaServicio() === $itemCategoriaServicio->getId()): ?>

          <div class="servicio-card"
               data-servicio-id="<?= $servicio->getId() ?>">
            <h6><?= htmlspecialchars($servicio->getNombre()) ?></h6>
            <p><?= htmlspecialchars($servicio->getDescripcion()) ?></p>
            <strong>$<?= htmlspecialchars($servicio->getPrecio()) ?></strong>
          </div>

        <?php endif; ?>
      <?php endforeach; ?>

    </div>
  </div>
<?php endforeach; ?>


<!------------------------------------------------------------------>
<!----FOOTER---->
<!------------------------------------------------------------------>
<?php include_once __DIR__ . "/../common/footer.php"; ?>
</body>
</html>
