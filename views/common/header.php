<!DOCTYPE html>
<html lang="es">
    <?php
    
require_once __DIR__ . "/../../libs/Auth.php";
$auth = new Auth();
$rol = $auth->role() ?? 'null';
?>

<input type="hidden" id="id_usuario" value="<?= $rol ?>">



<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Tienda de mascotas: productos, servicios y más.">
    <meta name="author" content="Sebastián López|Andrés Pestana">

    <title>Tienda de Mascotas</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Estilos propios se reescriben los estilos de Bootstrap.
         Se añade ?v=<timestamp> para forzar al navegador a recargar
         el CSS cada vez que se modifica (evita caché obsoleta). -->
    <link rel="stylesheet"
          href="assets/css/estilos.css?v=<?= @filemtime(__DIR__ . '/../../assets/css/estilos.css') ?>"
          type="text/css">
</head>

