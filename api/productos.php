
<?php

require_once '_config.php';
// require_once __DIR__ . '/../libs/Auth.php';

// Auth::checkAdminApi();


function buscar()
{
    header("Content-Type: application/json; charset=utf-8");

    $texto = $_GET["texto"] ?? "";

    if ($texto === "") {
        echo json_encode(["error" => "Debe enviar ?texto="]);
        return;
    }

    $model = new ProductoAutoModel();
    $productos = $model->buscarPorTexto($texto);

    $data = [];

    foreach ($productos as $p) {
        $data[] = [
            "id_producto" => $p->getCodigo(),
            "nombre" => $p->getNombre(),
            "marca" => $p->getMarca(),
            "descripcion" => $p->getDescripcion(),
            "precio" => $p->getPrecio(),
            "stock" => $p->getStock(),
            "imagen" => $p->getImgProducto(),
            "categoria" => $p->getIdCategoria()
        ];
    }

    echo json_encode($data, JSON_UNESCAPED_UNICODE);
}
?>