
<!-- Incluimos la header -->
<?php include_once __DIR__ . "/../common/header.php"; ?>
<body>
	<!-- Incluimos un menú para la aplicación -->
	<?php include_once __DIR__ . "/menuAdmView.php"; ?>
	<!-- Parte específica de nuestra vista -->

	<div class="container-fluid">
		<h2>Nuevo Producto</h2>
		<form action="index.php" method="post">
			<input type="hidden" name="controlador" value="ProductoAuto">
			<input type="hidden" name="accion" value="nuevo">


			</br>
			<div class="form-floating mb-3">
				<label for="nombre">Nombre</label>
				<input type="text" class="form-control" name="nombre" ">
		</div>
		<div class=" form-floating mb-3">
				<label for="categoria">Categoria</label>
				<select class="form-control" name="id_categoria" value="" required>
					<?php

					//select de categorias sin seleccionar la que tiene el producto

					foreach ($categorias as $categoria) {

						$selected = ($categoria->getIdCategoria()) ? 'selected' : '';
						echo "<option class=\"form-select\" value='" . $categoria->getIdCategoria() . "'>" . $categoria->getNombre() . "</option>";
					}



					?>
				</select>
			</div>
			<div class="form-floating-mb-3">
				<label for="marca">Marca</label>
				<input type="text" class="form-control" name="marca" value="">
			</div>
			<div class="form-floating-mb-3">
				<label for="descripcion">Descripcion</label>
				<input type="text" class="form-control" name="descripcion" value="">
			</div>
			<div class="mb-3">
				<label for="precio">Precio</label>
				<input type="number" step="0.01" class="form-control" name="precio" value="" required>
			</div>
			<div class="mb-3">
				<label for="stock">Stock</label>
				<input type="number" class="form-control" name="stock" value="" required>
			</div>
			<div class="mb-3">
				<label for="imagen">Imagen</label>
				<input type="file" class="form-control" name="imagen" value="" >
			</div>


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

	<!-- fin de pie de página -->
</body>

</html>