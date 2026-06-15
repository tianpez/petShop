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
                "imagen" => $item->getImagen()
            ];
        }
        ob_clean();
        header('Content-Type: application/json');
        echo json_encode($resultado);
        exit;
    }
}
