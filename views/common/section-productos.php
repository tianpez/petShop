<?php
/* ============================================================
   Devuelve la URL de una imagen Unsplash adecuada según el
   nombre/descripción del producto. Si el producto ya tiene
   imagen propia (campo BD `imagen`) se usa esa; si no, se
   elige una imagen genérica por palabras clave.

   Pensada para nivel Junior: simples ifs con strpos().

   @param ProductoAutoModel $item  Objeto producto leído del modelo.
   ============================================================ */
function imgProducto(object $item): string
{
    // Si el producto ya tiene imagen propia en BD, la usamos
    $propia = trim((string) $item->getImagen());
    if ($propia !== '') {
        return $propia;
    }

    // Texto donde buscar palabras clave (nombre + marca en minúsculas)
    $texto = mb_strtolower($item->getNombre() . ' ' . $item->getMarca());

    // Mapa de imágenes Unsplash: una imagen distinta por cada
    // tipo de producto. La CLAVE es una palabra única que aparece
    // en el nombre del producto (ej. "pienso" → solo aparece en
    // "Pienso Premium Perro"). El primer match gana, por eso el
    // orden importa: cuanto más específica la palabra, antes va.
    $base = 'https://images.unsplash.com/';
    $sufijo = '?w=600&q=80&auto=format&fit=crop';

    // OJO con el orden: las palabras MÁS específicas deben ir
    // antes que las genéricas para que "Filtro de Repuesto para
    // Acuario" matchee con "filtro" y no con "acuario".
    $mapa = [
        'filtro'     => $base . 'photo-1535591273668-578e31182c4f' . $sufijo, // peces variados
        'pecera'     => $base . 'photo-1524704654690-b56c05c78a00' . $sufijo, // arrecife coral
        'acuario'    => $base . 'photo-1524704654690-b56c05c78a00' . $sufijo, // (alias de pecera)
        'mordedor'   => $base . 'photo-1583337130417-3346a1be7dee' . $sufijo, // perro jugando
        'juguete'    => $base . 'photo-1583337130417-3346a1be7dee' . $sufijo, // (alias de mordedor)
        'pienso'     => $base . 'photo-1601758228041-f3b2795255f1' . $sufijo, // perro contento
        'arena'      => $base . 'photo-1518791841217-8f162f1e1131' . $sufijo, // gato naranja famoso
        'rascador'   => $base . 'photo-1574144611937-0df059b5ef3e' . $sufijo, // gato distinto
        'jaula'      => $base . 'photo-1452570053594-1b985d6ea890' . $sufijo, // canario
        'comedero'   => $base . 'photo-1450778869180-41d0601e046e' . $sufijo, // perro + gato
        'ropa'       => $base . 'photo-1517849845537-4d257902454a' . $sufijo, // golden tumbado
        'transport'  => $base . 'photo-1543466835-00a7907e9de1' . $sufijo,    // golden close-up
    ];

    // Buscamos la primera palabra clave que aparezca en el nombre
    foreach ($mapa as $palabra => $url) {
        if (strpos($texto, $palabra) !== false) {
            return $url;
        }
    }

    // Fallback genérico si ninguna palabra coincide
    return $base . 'photo-1444464666168-49d633b86797' . $sufijo; // colibrí
}
?>

<section class="productos" id="productos">
    <h2>Nuestros Productos</h2>

    <div class="productos-grid">

        <?php if (!empty($listadoProd)): ?>
            <?php foreach ($listadoProd as $item)

                 /// mostramos solo los productos activos y cambiamos la clase del card para los productos inactivos
                    if ($item->getActivo()) {
                ?>
                <div class="card-product">

                    <!-- IMAGEN superior con efecto zoom en hover -->
                    <div class="card-img-wrap">
                        <img src="<?= htmlspecialchars(imgProducto($item)) ?>"
                             alt="<?= htmlspecialchars($item->getNombre()) ?>">
                    </div>

                    <div class="card-body">
                        <h3 class="card-title">
                            <?= htmlspecialchars($item->getMarca()) ?><span> - <?= htmlspecialchars($item->getNombre()) ?></span>
                        </h3>

                        <p class="card-text"><?= htmlspecialchars($item->getDescripcion()) ?></p>
                        <div class="card-price">
                        <span><?= number_format($item->getPrecio(), 2) ?></span><span>€</span>
                        </div>

                        <!-- BOTONES -->

                        <a class="add-to-favorite"
                            data-id="<?= $item->getCodigo(); ?>">
                           <i class="fa-regular fa-heart"></i>
                        </a>

                        <form method="post" action="index.php?controlador=Carrito&accion=agregar" class="d-inline">
                            <input type="hidden" name="id_producto" value="<?= $item->getCodigo(); ?>">
                            <input type="hidden" name="cantidad" value="1">
                            <button type="submit" class="btn btn-outline-primary btn-sm" data-add="btn-AddtoCart">
                                <i class="fa-solid fa-cart-plus"></i> Agregar al carrito
                            </button>
                        </form>

                    </div>

                </div>
            <?php } ?>
        <?php else: ?>
            <p>No hay productos disponibles.</p>
        <?php endif; ?>

    </div>
</section>
