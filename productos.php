<?php
// Conectar a BD usando la configuración central
$app = require __DIR__ . '/config/config.php';
$db = new PDO(
    "mysql:host={$app['db']['host']};port={$app['db']['port']};dbname={$app['db']['name']};charset=utf8mb4",
    $app['db']['user'],
    $app['db']['pass']
);

// Obtener productos
$stmt = $db->query("SELECT id_producto, nombre, precio, imagen FROM productos WHERE activo = 1");
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Productos</h1>
        <a href="index.php?action=ver" class="btn btn-primary mb-3">Ver Carrito</a>

        <div class="row">
            <?php foreach ($productos as $prod): ?>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <?php if ($prod['imagen']): ?>
                            <img src="<?php echo $prod['imagen']; ?>" class="card-img-top" alt="Producto">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $prod['nombre']; ?></h5>
                            <p class="card-text"><?php echo $prod['precio']; ?>€</p>
                            <button class="btn btn-success add-to-cart" data-id="<?php echo $prod['id_producto']; ?>">
                                Añadir al Carrito
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script src="assets/js/carrito.js"></script>
</body>
</html>