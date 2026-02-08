
<!-- Incluimos la header -->
<?php include_once __DIR__ . "/../common/header.php"; ?>

<body>

	<!-- Incluimos un menú para la aplicación -->
	<?php include_once __DIR__ . "/menuAdmView.php"; ?>
	<div class="container-fluid">
		<h2>Editar Producto</h2>
		<form action="index.php" method="post">
			<input type="hidden" name="controlador" value="ProductoAuto">
			<input type="hidden" name="accion" value="editar">
			<div class="form-floating-mb-3">
				<label for="codigo">Codigo</label>
				<input type="text" class="form-control" name="codigo" value="<?php echo $producto->getCodigo(); ?>" readonly>
			</div>


			<div class="form-floating-mb-3">
				<label for="nombre">Nombre</label>
				<input type="text" class="form-control" name="nombre" value="<?php echo $producto->getNombre(); ?>">
			</div>
			<div class="form-floating-mb-3">
				<label for="categoria">Categoria</label>
				<select class="form-control" name="id_categoria">
					<?php

					//select de categorias con la que tiene el producto seleccionado

					foreach ($categorias as $categoria) {

						$selected = ($categoria->getIdCategoria() == $producto->getIdCategoria()) ? 'selected' : '';
						echo "<option value='" . $categoria->getIdCategoria() . "' " . $selected . ">" . $categoria->getNombre() . "</option>";
					}


					///select de categorias sin seleccionar la que tiene el producto

					// foreach ($categorias as $categoria){

					// 			$selected = ($categoria->getIdCategoria() == $producto->getIdCategoria()) ? 'selected' : '';
					// 			echo "<option value='" . $categoria->getIdCategoria() . "'>" . $categoria->getNombre() . "</option>";
					// 		}	

					?>

				</select>
			</div>
			<div class="form-floating-mb-3">
				<label for="marca">Marca</label>
				<input type="text" class="form-control" name="marca" value="<?php echo $producto->getMarca(); ?>">
			</div>
			<div class="form-floating-mb-3">
				<label for="descripcion">Descripcion</label>
				<input type="text" class="form-control" name="descripcion" value="<?php echo $producto->getDescripcion(); ?>">
			</div>
			<div class="form-floating-mb-3">
				<label for="precio">Precio</label>
				<input type="number" step="0.01" class="form-control" name="precio" value="<?php echo $producto->getPrecio(); ?>" required>
			</div>
			<div class="form-floating-mb-3">
				<label for="stock">Stock</label>
				<input type="number" class="form-control" name="stock" value="<?php echo $producto->getStock(); ?>" required>
			</div>
			<div class="form-floating-mb-3">
				<label for="imagen">Imagen</label>
				<input type="file" class="form-control" name="imagen" value="<?php echo $producto->getImagen(); ?>">
				<!-- <label for="activo">Activo</label>
		<input class="form-check-input" type="checkbox" name="activo" value="1" <?php echo $producto->getActivo() ? 'checked' : ''; ?>>
		 -->

				<?php echo isset($errores["nombre"]) ? "*" : "" ?>
				</br>

				<input class="btn btn-primary" type="submit" name="submit" value="Guardar">
				<!-- boton para cancelar y volver al listado -->
				<a href="index.php?controlador=ProductoAuto&accion=listar" class="btn btn-secondary">Cancelar</a>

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
</body>

</html>