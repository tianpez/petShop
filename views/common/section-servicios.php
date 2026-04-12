<section class="servicios">
    <h2>Nuestros Servicios</h2>


    <div class="servicios-grid">
        <?php if (!empty($listadoCatServicios)): ?>
            <?php foreach ($listadoCatServicios as $item): ?>
               
                    <div class="card-servicio">
                        <div class="card-body">
                            <h3 class="card-title"><?= htmlspecialchars($item->getNombre()) ?></h3>
                            <p class="card-text"><?= htmlspecialchars($item->getDescripcion()) ?></p>
                           
                        </div>
                    </div>
             
            <?php endforeach; ?>
        <?php else: ?>
            <p>No hay servicios disponibles.</p>
        <?php endif; ?>
    </div>
</section>  
