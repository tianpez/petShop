<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script defer src="assets/js/reservasControl.js"></script>

<!-- Incluimos la header -->
<?php include_once __DIR__ . "/../common/header.php"; ?>
 <body>
     <?php include_once __DIR__ . "/menuAdmView.php"; ?>
     <div class="container-fluid">
      <div class="card shadow-lg border-0">
                <div class="card-body p-4">
<div class="container mt-4">

    <h3 class="mb-3">Calendario de Reservas</h3>

    <!-- Calendario -->
    <div id="calendar"></div>

    <!-- Contenedor donde se mostrarán las citas del día -->
    <div id="detalle-citas" class="mt-4">
        <h4 class="mb-3">Citas del día seleccionado</h4>
        <div id="lista-citas"></div>
    </div>

</div>
</div>
    </div>
     <?php include_once(__DIR__ . "/../common/footer.php"); ?>

     <!-- fin de pie de página -->
 </body>


 </html>