<?php
/* Devuelve un icono de Font Awesome según el nombre de la categoría
   de servicio. Simple: busca una palabra clave y, si no encuentra
   ninguna, usa una pata genérica. */
function iconoServicio(string $nombre): string
{
    $texto = mb_strtolower($nombre);
    $mapa = [
        'peluq'   => 'fa-scissors',        // Peluquería
        'veterin' => 'fa-stethoscope',     // Veterinaria
        'adiestr' => 'fa-dog',             // Adiestramiento
        'guard'   => 'fa-house',           // Guardería
        'baño'    => 'fa-shower',
        'spa'     => 'fa-spa',
    ];
    foreach ($mapa as $palabra => $icono) {
        if (strpos($texto, $palabra) !== false) {
            return $icono;
        }
    }
    return 'fa-paw'; // genérico
}
?>
<section class="servicios" id="servicios">
    <h2>Nuestros Servicios</h2>


    <div class="servicios-grid">
        <?php if (!empty($listadoCatServicios)): ?>
            <?php foreach ($listadoCatServicios as $item): ?>

                    <a class="card-servicio-link"
                       href="index.php?controlador=CategoriaServicio&accion=listarServicios#cat-<?= $item->getId() ?>">
                        <div class="card-servicio">
                            <div class="card-body">
                                <i class="fa-solid <?= iconoServicio($item->getNombre()) ?> card-icon"></i>
                                <h3 class="card-title"><?= htmlspecialchars($item->getNombre()) ?></h3>
                                <p class="card-text"><?= htmlspecialchars($item->getDescripcion()) ?></p>
                            </div>
                        </div>
                    </a>

            <?php endforeach; ?>
        <?php else: ?>
            <p>No hay servicios disponibles.</p>
        <?php endif; ?>
    </div>
</section>  
