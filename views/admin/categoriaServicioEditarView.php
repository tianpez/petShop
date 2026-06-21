<!-- verificamos si esta iniciada la sesion -->

<!-- Incluimos la header -->
<?php include_once __DIR__ . "/../common/header.php"; ?>


<body>

	<?php include_once __DIR__ . "/menuAdmView.php"; ?>


	<div class="container-fluid">
		<h2 class="mb-4">Editar Categoria</h2>


		<div class="card shadow-lg border-0">
			<div class="card-body p-4">
				<form action="index.php" method="post">
					<input type="hidden" name="controlador" value="categoriaServicio">
					<input type="hidden" name="accion" value="editar">
					<input type="hidden" id="id_usuario" name="id_usuario" value="<?php echo $_SESSION['usr_app']['usr_codigo']; ?>">

					<label class="form-label" for="nombre">Nombre</label>
					<div class="form-group mb-3">
						<input type="text" class="form-control" name="nombre" value="<?php echo $categoria->getNombre(); ?>" required>
					</div>
					<label class="form-label" for="descripcion">Descripcion</label>
					<div class=" form-group mb-3">

						<input type="text" class="form-control" name="descripcion" value="<?php echo $categoria->getDescripcion(); ?>">
					</div>

					<h2>Servicios de la categoria</h2>
					<table class="table table-striped table-bordered">
						<thead class="table-dark">
							<tr>
								<th>Nombre del Servicio</th>
								<!-- <th>Activo</th> -->
								<th>Acciones</th>
							</tr>
						</thead>
						<?php foreach ($servicios as $servicio): ?>
							<tbody>
								<tr>
									<td><?php echo $servicio->getNombre(); ?></td>
									<!-- <td>
	  					<div class="form-check">
                            <input class="form-check-input" type="checkbox" name="<?php echo $servicio->getId() ?>" id="<?php echo $servicio->getId() ?>" <?php echo $servicio->getActivo() ? 'checked' : '' ?>>
                        </div>
								</td> -->
									<td>
										<a href="index.php?controlador=Servicio&accion=editar&id_servicio=<?php echo $servicio->getId(); ?>" class="btn btn-sm btn-primary">Editar</a>
									</td>
								</tr>
							</tbody>
						<?php endforeach; ?>
						<?php if (empty($servicios)): ?>
							<p>No hay servicios asociados a esta categoría.</p>
						<?php endif; ?>

						<input class="btn btn-primary" type="submit" name="submit" value="Guardar">
						<a href="index.php?controlador=categoriaServicio&accion=listarServiciosAdmin" class="btn btn-secondary">Cancelar</a>

				</form>
			</div>
		</div>



		<?php

		// Si hay errores los mostramos.
		if (isset($errores)):
			foreach ($errores as $key => $error):
				echo $error . "</br>";
			endforeach;
		endif;
		?>
		<!-- Incluimos el pie de la página -->
		<!-- Incluimos el pie de la página -->

		<?php include_once(__DIR__ . "/../common/footer.php"); ?>

		<!-- fin de pie de página -->
</body>

</html>