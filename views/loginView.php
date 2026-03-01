<!-- Incluimos la header -->
<?php include_once("common/header.php"); ?>

<!-- Vista para hacer login en la aplicación -->

<body>
	<!-- Incluimos un menú para la aplicación -->


	<!-- Parte específica de nuestra vista -->
	<!-- Formulario para insertar un nuevo item -->
	<div class="container">
		<div class ="row justify-content-center">
			<div class ="col-md-6 col-md-offset-3 text-center">
				<a href="index.php?controlador=App&accion=home"><img src="images/logo.png" alt="Logo Pet Shop" class="img-responsive center-block" /></a>
				</br>
				<h2>Pet Shop</h2>
				<p>¡Bienvenido a Pet Shop! Inicia sesión<p></p>
			</div>
		</div>
		<div class="row">
			<div class="col-md-6 col-md-offset-3 mx-auto">
				<form action="index.php" method="post">
					<!-- Campo oculto para indicar el controlador y la acción -->
					<input type="hidden" name="controlador" value="App">
					<input type="hidden" name="accion" value="login">


					<?php echo isset($errores["login"]) ? "*" : "" ?>
					<div class="form-group">
						<label for="login">Email</label>
						<input class="form-control" type="email" name="email">
					</div>
					</br>

					<label for="password">Password</label>
					<input class="form-control" type="password" name="password">
					</br>

					<input class="btn btn-primary btn-block" type="submit" name="submit" value="Entrar">
				</form>
			</div>
		</div>
	</div>
	</br>

	<?php
	// Si hay errores se muestran
	if (isset($errores)):
		foreach ($errores as $key => $error):
			echo $error . "</br>";
		endforeach;
	endif;
	?>

	<!-- Incluimos el pie de la página -->
	<?php include_once("common/footer.php"); ?>
</body>

</html>