<!-- Incluimos la header -->
<?php include_once __DIR__ . "/../common/header.php"; ?>

<body>
	<!-- Incluimos un menú para la aplicación -->
	<?php include_once __DIR__ . "/menuAdmView.php"; ?>
	<!-- Parte específica de nuestra vista -->

	<div class="container-fluid">

		<h2>Nuevo Producto</h2>
		<div class="card shadow-lg border-0">
			<div class="card-body p-4">
				<form action="index.php" method="post" enctype="multipart/form-data">
					<div class="row">
						<input type="hidden" name="controlador" value="ProductoAuto">
						<input type="hidden" name="accion" value="nuevo">
						<div class="col-md-6">
							<!-- Nombre -->
							<div class="mb-3">
								<label class="form-label fw-semibold">Nombre del producto</label>
								<input type="text"
									class="form-control form-control-lg"
									name="nombre"
									value="">
							</div>



							<div class="mb-3">

								<label for="categoria" class="form-label fw-semibold">Categoria</label>
								<select class="form-select form-select-lg" name="id_categoria" value="" required>
									<?php

									//select de categorias sin seleccionar la que tiene el producto

									if (isset($listadoCategorias) && !empty($listadoCategorias)) {
										foreach ($listadoCategorias as $categoria) {

											$selected = ($categoria->getIdCategoria()) ? 'selected' : '';
											echo "<option class=\"form-select\" value='" . $categoria->getIdCategoria() . "'>" . $categoria->getNombre() . "</option>";
										}
									}



									?>
								</select>
							</div>


							<div class="mb-3">
								<label class="form-label fw-semibold">Marca</label>
								<input type="text"
									class="form-control form-control-lg"
									name="marca"
									value="">
							</div>



							<div class="mb-3">
								<label class="form-label fw-semibold">Descripción</label>
								<input type="text"
									class="form-control form-control-lg"
									name="descripcion"
									value="">
							</div>
						</div>
						<div class="col-md-6">

							<div class="mb-3">
								<label class="form-label fw-semibold">Precio</label>
								<input type="number" step="0.01" class="form-control form-control-lg" name="precio" value="" required>
							</div>

							<div class="mb-3">
								<label class="form-label fw-semibold">Stock</label>
								<input type="number"
									class="form-control form-control-lg"
									step="1"
									name="stock"
									value=""
									required>
							</div>

							<div class="mb-3">
								<label class="form-label fw-semibold">Imagen</label>
								<input type="file"
									class="form-control form-control-lg"
									name="imagen"
									value="">
							</div>

						</div>
					</div>
					</br>

					<input class="btn btn-primary" type="submit" name="submit" value="Guardar">
					<!-- boton para cancelar y volver al listado -->
					<a href="index.php?controlador=ProductoAuto&accion=listar" class="btn btn-secondary">Cancelar</a>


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
	</div>
	<!-- Incluimos el pie de la página -->
	<?php include_once(__DIR__ . "/../common/footer.php"); ?>

	<!-- fin de pie de página -->
</body>

</html>