<?php


class ProductoPublicController
{
    protected $view;

    public function __construct()
    {
        $this->view = new View();
        // IMPORTANTE: este controlador NO usa requireAdmin()
    }

    public function listarFiltroBusqueda()
    {
        require_once 'models/ProductoAutoModel.php';

        $busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : "";
        $categoria = isset($_GET['categoria']) && $_GET['categoria'] !== '' ? intval($_GET['categoria']) : null;
        $marca = isset($_GET['marca']) ? trim($_GET['marca']) : "";
        $precioMax = isset($_GET['precio_max']) && is_numeric($_GET['precio_max']) ? floatval($_GET['precio_max']) : null;

        $productos = new ProductoAutoModel();

        // Si se han enviado filtros adicionales, usar método con filtros; si no, usar búsqueda por texto simple
        if ($categoria !== null || $marca !== '' || $precioMax !== null) {
            $listado = $productos->buscarConFiltros($busqueda, $categoria, $marca, $precioMax);
        } else {
            $listado = $productos->buscarPorTexto($busqueda);
        }

        $resultado = [];

        foreach ($listado as $item) {
            $resultado[] = [
                "id" => $item->getCodigo(),
                "nombre" => $item->getNombre(),
                "marca" => $item->getMarca(),
                "descripcion" => $item->getDescripcion(),
                "precio" => $item->getPrecio(),
                // usar getImgProducto para garantizar una URL válida aunque imagen esté vacía en BD
                "imagen" => $item->getImgProducto(),
                "categoria" => $item->getCategoriaNombre(),
                "categoria_id" => $item->getIdCategoria()
            ];
        }
        ob_clean();
        header('Content-Type: application/json');
        echo json_encode($resultado);
        exit;
    }
}
