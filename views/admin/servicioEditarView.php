<!-- verificamos si esta iniciada la sesion -->

<!-- Incluimos la header -->
<?php include_once __DIR__ . "/../common/header.php"; ?>

<body>
	<?php include_once __DIR__ . "/menuAdmView.php"; ?>
	<div class="container-fluid">
		<input type="hidden" id="id_usuario" name="id_usuario" value="<?php echo $_SESSION['usr_app']['usr_codigo']; ?>">
		<?php
		// Ensure $servicio is defined; if not, redirect
		if (!isset($servicio) || $servicio === null) {
			header("Location: index.php?controlador=Servicio&accion=listar");
			exit;
		}
		?>

		<h2>Editar Servicio</h2>
		<form action="index.php" method="post">
			<input type="hidden" name="controlador" value="Servicio">
			<input type="hidden" name="accion" value="editar">
			<input type="hidden" name="id_servicio" value="<?php echo $_REQUEST['id_servicio'];?>">
			<input type="hidden" name="id_categoria_servicio" value="<?php echo $servicio->getIdCategoriaServicio(); ?>">
			<div class="form-group mb-3">
				<label for="nombre">Nombre</label>
				<input type="text" class="form-control" name="nombre" value="<?php echo $servicio->getNombre();?>" required>
			</div>
			<div class="form-group mb-3">
				<label for="descripcion">Descripcion</label>
				<input type="text" class="form-control" name="descripcion" value="<?php echo $servicio->getDescripcion(); ?>">
			</div>
			<div class="container d-flex gap-5">
				<div class="col form-group mb-3">
					<label for="precio">Precio</label>
					<input type="number" step="1" class="form-control" name="precio" value="<?php echo $servicio->getPrecio(); ?>" min="0">
				</div>
				<div class="col form-group mb-3">
					<label for="duracion">Duracion en minutos</label>
					<input type="number" class="form-control" name="duracion" value="<?php echo $servicio->getDuracionMin(); ?>" min="30" step="30">
				</div>
				<div class="col form-check mt-4">
					<label for="activo">Activo</label>
					<input type="checkbox" class="form-check-input" name="activo" <?php echo $servicio->getActivo() ? 'checked' : ''; ?>>
				</div>
			</div>

			</br>

			<input class="btn btn-primary" type="submit" name="submit" value="Guardar">
			

			<a href="index.php?controlador=Servicio&accion=borrar&id_servicio=<?php echo $servicio->getId(); ?>" class="btn btn-danger"onclick="return confirm('¿Estás seguro de que deseas borrar este servicio?');">Eliminar</a>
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
		</div>
		</div>
	<!-- Incluimos el pie de la página -->
	
	<?php include_once(__DIR__ . "/../common/footer.php"); ?>

	<!-- fin de pie de página -->
</body>

</html>