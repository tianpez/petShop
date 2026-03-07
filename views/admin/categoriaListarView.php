
<!-- Incluimos la header -->
<?php include_once __DIR__ . "/../common/header.php"; ?>
 <body>
     <?php include_once __DIR__ . "/menuAdmView.php"; ?>
 <div class="container-fluid">
        <div class="container d-flex flex-row">
               
            <div>
                <h2>Listado de Categorias</h2>
            </div>
            <div class="ms-auto">
                <a class="btn-submenu" href="index.php?controlador=Categoria&accion=nuevo">
                    <i class="fa-solid fa-square-plus"></i>Nuevo</a>
              
            </div>
        </div>
     <input type="hidden" id="id_usuario" name="id_usuario" value="<?php echo $_SESSION['usr_app']['usr_codigo']; ?>">
     <table class="table table-striped table-bordered table-hover">
         <thead class="table-dark">
             <tr>
                 <th>Nombre de Categoria</th>
                 <th>Descripcion</th>
                    <th>Editar</th>
                    <th>Borrar</th>
             </tr>
         </thead>
         <tbody>
             <?php
                foreach ($categorias as $item) {
                ?>
                 <tr>

                     <td>

                         <a class="text-decoration-none btn-link" href="index.php?controlador=Categoria&accion=listarPorCategoria&id_categoria=<?php echo $item->getIdCategoria() ?>"><?php echo $item->getNombre() ?></a>
                     </td>

                     <td>
                         <?php echo $item->getDescripcion() ?>
                     <td>
                         <a href="index.php?controlador=Categoria&accion=editar&id_categoria=<?php echo $item->getIdCategoria(); ?>"
                             class="btn btn-primary btn-xs">
                             <i class="fa-regular fa-pen-to-square"></i>
                         </a>
                     </td>
                     <td>
                         <!-- //establecer un alert de confirmacion antes de borrar -->
                         <a href="index.php?controlador=Categoria&accion=borrar&id_categoria=<?php echo $item->getIdCategoria() ?>" class="btn btn-danger btn-xs" onclick="return confirm('¿Estás seguro de que deseas borrar esta categoria?');">
                             <i class="fa-regular fa-trash-can"></i>
                         </a>
                     </td>
                 </tr>
             <?php
                }
                ?>
         </tbody>
     </table>
     <!-- Incluimos el pie de la página -->
     </div>
     </div>
     <?php include_once(__DIR__ . "/../common/footer.php"); ?>

     <!-- fin de pie de página -->
 </body>

 </html>