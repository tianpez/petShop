<?php include_once __DIR__ . "/../common/header.php"; ?>

<body>

  <?php include_once __DIR__ . "/menuUsrView.php"; ?>

  <div class="container">

    <h2>Nuestros Servicios</h2>

    <!-- Boton para volver al home -->
    <a href="index.php?controlador=App&accion=homeUser" class="btn btn-outline-primary btn-sm mb-3">
      <i class="fa-solid fa-arrow-left"></i> Volver al inicio
    </a>

    <?php
    // Agrupar los servicios por id de categoria para mostrarlos por bloques
    $agrupados = [];
    foreach ($servicios as $servicio) {
      if (!$servicio->getActivo()) continue;
      $idCat = $servicio->getIdCategoriaServicio();
      $agrupados[$idCat][] = $servicio;
    }
    ?>

    <?php foreach ($categoriaServicios as $categoria): ?>
      <?php $idCat = $categoria->getId(); ?>
      <?php if (empty($agrupados[$idCat])) continue; ?>

      <div class="categoria-bloque" id="cat-<?= $idCat ?>">
        <h3 class="categoria-titulo"><?= htmlspecialchars($categoria->getNombre()) ?></h3>
        <p class="categoria-desc"><?= htmlspecialchars($categoria->getDescripcion()) ?></p>

        <div class="card-container-servicio">
          <?php foreach ($agrupados[$idCat] as $servicio): ?>
            <div class="servicio-card">
              <h6><?= htmlspecialchars($servicio->getNombre()) ?></h6>
              <p><?= htmlspecialchars($servicio->getDescripcion()) ?></p>

              <!-- Precio y boton agrupados al pie de cada tarjeta -->
              <div class="servicio-footer">
                <span class="servicio-precio"><?= number_format($servicio->getPrecio(), 2) ?>€</span>
                <form method="post" action="index.php?controlador=Carrito&accion=agregarServicio" class="d-inline">
                  <input type="hidden" name="id_servicio" value="<?= $servicio->getId() ?>">
                  <input type="hidden" name="cantidad" value="1">
                  <button type="submit" class="btn btn-outline-primary btn-sm">
                    <i class="fa-solid fa-cart-plus"></i> Agregar al carrito
                  </button>
                </form>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

    <?php endforeach; ?>

<!------------------------------------------------------------------>
<!----FOOTER---->
<!------------------------------------------------------------------>
    <?php include_once __DIR__ . "/../common/footer.php"; ?>
  </div>
</body>
