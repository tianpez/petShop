<!-- verificamos si esta iniciada la sesion -->

<!-- Incluimos la header -->
<?php include_once __DIR__ . "/../common/header.php"; ?>


<body>
	<?php include_once __DIR__ . "/menuAdmView.php"; ?>
	

	<div class="container-fluid">
		 <div class="card shadow-lg border-0">
                <div class="card-body p-4">
		<h2>Nuevo Producto</h2>
		<form action="index.php" method="post">
			<input type="hidden" name="controlador" value="categoria">
			<input type="hidden" name="accion" value="nuevo">


			</br>
			<div class="form-group mb-3">
				<label for="nombre">Nombre</label>
				<input type="text" class="form-control" name="nombre" value="">
			</div>
			<div class=" form-group mb-3">
				<label for="descripcion">Descripcion</label>
				<input type="text" class="form-control" name="descripcion" value="">
			</div>


			</br>

			<input class="btn btn-primary" type="submit" name="submit" value="Guardar">

			<a href="index.php?controlador=Categoria&accion=listar" class="btn btn-secondary">Cancelar</a>

		</form>
	


	<?php

	// Si hay errores los mostramos.
	if (isset($errores)):
		foreach ($errores as $key => $error):
			echo $error . "</br>";
		endforeach;
	endif;
	?>
<!-- Incluimos el pie de la página -->
</div>
    <?php include_once(__DIR__ . "/../common/footer.php"); ?>
    
<!-- fin de pie de página -->
</body>

</html>