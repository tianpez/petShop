<section class="productos">
    <h2>Nuestros Productos</h2>

    <div class="productos-grid">

        <?php if (!empty($listadoProd)): ?>
            <?php foreach ($listadoProd as $item)

                 /// mostramos solo los productos activos y cambiamos la clase del card para los productos inactivos
                    if ($item->getActivo()) {
                        
                ?>
                <div class="card-product">
                    
                        <div class="card-body">
                            <img class="card-img-top"
                            src="<?= htmlspecialchars($item->getImagen()) ?>"
                            alt="<?= htmlspecialchars($item->getNombre()) ?>" hidden>

                            <h3 class="card-title">
                                <?= htmlspecialchars($item->getMarca()) ?><span> - <?= htmlspecialchars($item->getNombre()) ?></span>
                            </h3>

                            <p class="card-text"><?= htmlspecialchars($item->getDescripcion()) ?></p>
                            <span>Precio: <?= number_format($item->getPrecio(), 2) ?>€</span>

                            <!-- BOTONES -->

                            <a class="add-to-favorite"
                                data-id="<?= $item->getCodigo(); ?>">
                               <i class="fa-regular fa-heart"></i>
                            </a>

                            <a class="add-to-car">
                                <i class="fa-solid fa-cart-plus"></i>
                            </a>

                        </div>

                </div>
            <?php } ?>
        <?php else:?>
            <p>No hay productos disponibles.</p>
        <?php endif; ?>

    </div>
</section>
