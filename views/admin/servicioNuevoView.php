<!-- verificamos si esta iniciada la sesion -->

<!-- Incluimos la header -->
<?php include_once __DIR__ . "/../common/header.php"; ?>

<body>
	<?php include_once __DIR__ . "/menuAdmView.php"; ?>
	<div class="container-fluid">
		<input type="hidden" id="id_usuario" name="id_usuario" value="<?php echo $_SESSION['usr_app']['usr_codigo']; ?>">

		<h2>Nuevo Servicio en : <?php 
		
		$id_categoria_servicio = $_REQUEST['id_categoria_servicio'];
		
		echo htmlspecialchars($categorias[$id_categoria_servicio-1]->getNombre()); ?></h2>
		 <div class="card shadow-lg border-0">
                <div class="card-body p-4">
		<form action="index.php" method="post">
			<input type="hidden" name="controlador" value="Servicio">
			<input type="hidden" name="accion" value="nuevo">
			<input type="hidden" name="id_categoria_servicio" value="<?php echo $_REQUEST['id_categoria_servicio']; ?>">
			<div class="form-group mb-3">
				<label for="nombre">Nombre</label>
				<input type="text" class="form-control" name="nombre" value="">
			</div>
			<div class=" form-group mb-3">
				<label for="descripcion">Descripcion</label>
				<input type="text" class="form-control" name="descripcion" value="">
			</div>
			<div class="container d-flex gap-5">
				<div class="col form-group mb-3">
					<label for="precio">Precio</label>
					<input type="number" step="1" class="form-control" name="precio" value="">
				</div>
				<div class="col form-group mb-3">
					<label for="duracion">Duracion en minutos</label>
					<input type="number" class="form-control" name="duracion" value="" min="30" step="30">
				</div>
				<div class="col form-check mt-4">
					<label for="id_categoria_servicio">Activo</label>
					<input type="checkbox" class="form-check-input" name="activo" value="1" checked>
				</div>
			</div>



			</br>

			<input class="btn btn-primary" type="submit" name="submit" value="Guardar">


			<a href="index.php?controlador=CategoriaServicio&accion=listarServiciosAdmin" class="btn btn-secondary">Cancelar</a>

		</form>



		<?php

		// Si hay errores los mostramos.
		if (isset($errores)):
			foreach ($errores as $key => $error):
				echo $error . "</br>";
			endforeach;
		endif;
		?>
	</div>
	<!-- Incluimos el pie de la página -->
	
	<?php include_once(__DIR__ . "/../common/footer.php"); ?>

	<!-- fin de pie de página -->
</body>

</html>