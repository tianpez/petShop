<!-- Incluimos la header -->
<?php include_once __DIR__ . "/../common/header.php"; ?>

<body>
	<?php include_once __DIR__ . "/menuAdmView.php"; ?>
	<div class="container-fluid">

		<h2>Nuevo Usuario</h2>

		 <div class="card shadow-lg border-0">
                <div class="card-body p-4">

		<?php
		// Mostramos errores si los hay
		if (isset($errores) && !empty($errores)): ?>
			<div class="alert alert-danger">
				<?php foreach ($errores as $error): ?>
					<p class="mb-0"><?php echo $error; ?></p>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<form action="index.php" method="post">
			<input type="hidden" name="controlador" value="Usuario">
			<input type="hidden" name="accion" value="nuevo">

			<!-- Nombre y Apellido -->
			<div class="container d-flex gap-2">
				<div class="col form-group">
					<label for="nombre">Nombre</label>
					<input type="text" class="form-control" name="nombre" value="<?php echo $_REQUEST['nombre'] ?? ''; ?>">
				</div>
				<div class="col form-group">
					<label for="apellido">Apellido</label>
					<input type="text" class="form-control" name="apellido" value="<?php echo $_REQUEST['apellido'] ?? ''; ?>">
				</div>
			</div>

			<!-- Email y Password -->
			<div class="container d-flex gap-2">
				<div class="col form-group">
					<label for="email">Email</label>
					<input type="email" class="form-control" name="email" value="<?php echo $_REQUEST['email'] ?? ''; ?>">
				</div>
				<div class="col form-group">
					<label for="password">Password</label>
					<input type="password" class="form-control" name="password" value="">
				</div>
			</div>

			<!-- Rol -->
			<div class="container d-flex gap-2 mt-2">
				<div class="col form-group">
					<label for="id_rol">Rol</label>
					<select class="form-control" name="id_rol" id="id_rol" onchange="toggleDomicilio()">
						<option value="">Selecciona un rol</option>
						<option value="admin" <?php echo (isset($_REQUEST['id_rol']) && $_REQUEST['id_rol'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
						<option value="cliente" <?php echo (!isset($_REQUEST['id_rol']) || $_REQUEST['id_rol'] == 'cliente') ? 'selected' : ''; ?>>Cliente</option>
					</select>
				</div>
			</div>

			<!-- Campos de domicilio (solo para clientes) -->
			<div id="domicilio-fields">
				<div class="container d-flex gap-2 mt-2">
					<div class="col form-group">
						<label for="telefono">Teléfono</label>
						<input type="tel" class="form-control" name="telefono" value="<?php echo $_REQUEST['telefono'] ?? ''; ?>">
					</div>
					<div class="col form-group">
						<label for="direccion">Dirección</label>
						<input type="text" class="form-control" name="direccion" value="<?php echo $_REQUEST['direccion'] ?? ''; ?>">
					</div>
				</div>
				<div class="container d-flex gap-2 mt-2">
					<div class="col form-group">
						<label for="ciudad">Ciudad</label>
						<input type="text" class="form-control" name="ciudad" value="<?php echo $_REQUEST['ciudad'] ?? ''; ?>">
					</div>
					<div class="col form-group">
						<label for="provincia">Provincia</label>
						<input type="text" class="form-control" name="provincia" value="<?php echo $_REQUEST['provincia'] ?? ''; ?>">
					</div>
					<div class="col form-group">
						<label for="codigo_postal">Código postal</label>
						<input type="text" class="form-control" name="codigo_postal" value="<?php echo $_REQUEST['codigo_postal'] ?? ''; ?>">
					</div>
					<div class="col form-group">
						<label for="pais">País</label>
						<input type="text" class="form-control" name="pais" value="<?php echo $_REQUEST['pais'] ?? 'España'; ?>">
					</div>
				</div>
			</div>

			<div class="mt-3">
				<input class="btn btn-primary" type="submit" name="submit" value="Guardar">
				<a href="index.php?controlador=Usuario&accion=listarUsuariosAdmin" class="btn btn-secondary">Cancelar</a>
			</div>
		</form>
	</div>
	</div>
	</div>

	<script>
		function toggleDomicilio() {
			var rol = document.getElementById('id_rol').value;
			var campos = document.getElementById('domicilio-fields');
			campos.style.display = (rol === 'admin') ? 'none' : 'block';
		}
		// Ejecutar al cargar para que se oculte si ya está seleccionado admin
		toggleDomicilio();
	</script>


	<?php include_once(__DIR__ . "/../common/footer.php"); ?>
</body>

</html>