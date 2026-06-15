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

        $productos = new ProductoAutoModel();
        $listado = $productos->buscarPorTexto($busqueda);

        $resultado = [];

        foreach ($listado as $item) {
            $resultado[] = [
                "id" => $item->getCodigo(),
                "nombre" => $item->getNombre(),
                "marca" => $item->getMarca(),
                "descripcion" => $item->getDescripcion(),
                "precio" => $item->getPrecio(),
                "imagen" => $item->getImgProducto()
            ];
        }
        // Descartamos cualquier salida accidental previa solo si hay buffer activo
        // (en hostings sin output_buffering, ob_clean() lanzaria un warning).
        if (ob_get_level() > 0) {
            ob_clean();
        }
        header('Content-Type: application/json');
        echo json_encode($resultado);
        exit;
    }
}
