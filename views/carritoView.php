<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito de Compras</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Mi Carrito</h1>

        <?php if (empty($productos)): ?>
            <p>El carrito está vacío</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Imagen</th>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($productos as $prod): ?>
                        <tr>
                            <td>
                                <?php if ($prod['imagen']): ?>
                                    <img src="<?php echo $prod['imagen']; ?>" width="50" alt="Producto">
                                <?php else: ?>
                                    Sin imagen
                                <?php endif; ?>
                            </td>
                            <td><?php echo $prod['nombre']; ?></td>
                            <td><?php echo $prod['precio']; ?>€</td>
                            <td>
                                <form method="post" action="index.php?action=update" style="display: inline;">
                                    <input type="hidden" name="id_producto" value="<?php echo $prod['id_producto']; ?>">
                                    <input type="number" name="cantidad" value="<?php echo $prod['cantidad']; ?>" min="1" style="width: 60px;">
                                    <button type="submit" class="btn btn-sm btn-primary">Actualizar</button>
                                </form>
                            </td>
                            <td><?php echo $prod['subtotal']; ?>€</td>
                            <td>
                                <a href="index.php?action=remove&id_producto=<?php echo $prod['id_producto']; ?>" class="btn btn-sm btn-danger">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
<!-- 
            <h3>Total: <?php //echo $total; ?>€</h3> -->

            <a href="index.php?action=vaciar" class="btn btn-warning">Vaciar Carrito</a>
        <?php endif; ?>

        <br><br>
        <a href="productos.php" class="btn btn-secondary">Seguir Comprando</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>