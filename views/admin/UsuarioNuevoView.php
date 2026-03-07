<!-- verificamos si esta iniciada la sesion -->

<!-- Incluimos la header -->
<?php include_once __DIR__ . "/../common/header.php"; ?>

<body>
	<?php include_once __DIR__ . "/menuAdmView.php"; ?>
	<div class="container-fluid">


		<h2>Nuevo Usuario</h2>
		<form action="index.php" method="post">
			<input type="hidden" name="controlador" value="Usuario">
			<input type="hidden" name="accion" value="nuevo">
			<div class="container d-flex gap-2">
				<div class="col form-group">
					<label for="nombre">Nombre</label>
					<input type="text" class="form-control" name="nombre" value="">
				</div>
				<div class="col form-group">
					<label for="apellido">Apellido</label>
					<input type="text" class="form-control" name="apellido" value="">
				</div>
			</div>

			<div class="container d-flex gap-2 columns-2">
				<div class="col form-group">
					<label for="email">Email</label>
					<input type="text" class="form-control" name="email" value="">
				</div>
				<div class="col form-group">
					<label for="password">Password</label>
					<input type="password" class="form-control" name="password" value="">
				</div>
			</div>


			<div class="container d-flex gap-2">
				<div class="col form-group">
					<label for="direccion">Direccion</label>
					<input type="text" class="form-control" name="direccion" value="">
				</div>
				<div class="col form-group">
					<label for="ciudad">Ciudad</label>
					<input type="text" class="form-control" name="ciudad" value="">
				</div>

				<div class="col form-group mb-3">
					<label for="codigo_postal">Codigo postal</label>
					<input type="text" class="form-control" name="codigo_postal" value="">
				</div>
				<div class="col form-group mb-3">
					<label for="telefono">Telefono</label>
					<input type="tel" class="form-control" name="telefono" value="">
				</div>

			</div>
			<div class="container d-flex gap-5">

				<div class="col form-check mt-4">
					<label for="id_rol">Rol</label>
					<select class="form-control" name="id_rol">
						///establecer por defecto el rol de user para evitar que se inserte un usuario sin rol o con rol admin por error --- IGNORE ---

						<option value="">Selecciona un rol</option>
						<option value="admin">Admin</option>
						<option value="user" selected>User</option>

					</select>
					<div class="col form-group mb-3 mt-3">
						<label for="fecha">Fecha de Registro</label>
						<input type="datetime-local" class="form-control" name="fecha" value="<?php echo date('Y-m-d\TH:i'); ?>" disabled>
					</div>

				</div>
			</div>
			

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