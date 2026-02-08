<!-- verificamos si esta iniciada la sesion -->

<!-- Incluimos la header -->
<?php include_once __DIR__ . "/../common/header.php"; ?>


<body>

<?php include_once __DIR__ . "/menuAdmView.php"; ?>


	<div class="container-fluid">
		<h2>Editar Categoria</h2>
		<form action="index.php" method="post">
			<input type="hidden" name="controlador" value="categoriaServicio">
			<input type="hidden" name="accion" value="editar">
			<input type="hidden" id="id_usuario" name="id_usuario" value="<?php echo $_SESSION['usr_app']['usr_codigo']; ?>">
			

			</br>
			<label class="form-label" for="nombre">Nombre</label>
			<div class="form-floating mb-3">
				<input type="text" class="form-control" name="nombre" value="<?php echo $categoria->getNombre(); ?>" required>
			</div>
			<label  class="form-label" for="descripcion">Descripcion</label>
			<div class=" form-floating mb-3">
				
				<input type="text" class="form-control" name="descripcion" value="<?php echo $categoria->getDescripcion(); ?>">
			</div>


			</br>

			<input class="btn btn-primary" type="submit" name="submit" value="Guardar">


			<a href="index.php?controlador=categoriaServicio&accion=listarServiciosAdmin" class="btn btn-secondary">Cancelar</a>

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
<!-- Incluimos el pie de la página -->

    <?php include_once(__DIR__ . "/../common/footer.php"); ?>
    
<!-- fin de pie de página -->
</body>

</html>