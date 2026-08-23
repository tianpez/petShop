<?php

// Clase del modelo para trabajar con objetos Producto que se almacenan en BD en la tabla ITEMS
class ProductoAutoModel
{
    // Conexión a la BD
    protected $db;

    // Atributos del objeto Producto que coinciden con los campos de la tabla ProductoS
    private $id_producto;
    private $id_categoria_producto;
    private $nombre;
    private $marca;
    private $descripcion;
    private $precio;
    private $stock;
    private $identificador;
    private $imagen;
    private $activo;

    public function __construct()
    {
        //Traemos la única instancia de PDO
        $this->db = SPDO::singleton();
    }

    // Getters
    public function getCodigo()
    {
        return $this->id_producto;
    }

    public function getIdCategoria()
    {
        return $this->id_categoria_producto;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function getIdentificador()
    {
        return $this->identificador;
    }

    public function setIdentificador($identificador)
    {
        $this->identificador = $identificador;
        return $this;
    }

    public function getMarca()
    {
        return $this->marca;
    }

    public function setMarca($marca)
    {
        $this->marca = $marca;
        return $this;
    }

    public function getDescripcion()
    {
        return $this->descripcion;
    }

    public function getPrecio()
    {
        return $this->precio;
    }

    public function getStock()
    {
        return $this->stock;
    }

    public function getImagen()
    {
        return $this->imagen;
    }

    public function getActivo()
    {
        return $this->activo;
    }




    // Setters
    public function setCodigo($id_producto)
    {
        $this->id_producto = $id_producto;
        return $this;
    }

    public function setIdCategoria($id_categoria_producto)
    {
        $this->id_categoria_producto = $id_categoria_producto;
        return $this;
    }

    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
        return $this;
    }

    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;
        return $this;
    }

    public function setPrecio($precio)
    {
        $this->precio = $precio;
        return $this;
    }

    public function setStock($stock)
    {
        $this->stock = $stock;
        return $this;
    }

    public function setImagen($imagen)
    {
        $this->imagen = $imagen;
        return $this;
    }

    public function setActivo($activo)
    {
        $this->activo = $activo;
        return $this;
    }

    // Constructor que utiliza el patrón Singleton para tener una única instancia de la conexión a BD

    // Getters y Setters

    // Método para obtener todos los registros de la tabla ProductoS
    // Devuelve un array de objetos de la clase ProductoModel
    public function getAll()
    {
        $consulta = $this->db->prepare("SELECT * FROM productos");
        $consulta->execute();

        $filas = $consulta->fetchAll(PDO::FETCH_ASSOC);

        $resultado = [];

        foreach ($filas as $fila) {
            $producto = new ProductoAutoModel();

            $producto->setCodigo($fila['id_producto']);
            $producto->setIdCategoria($fila['id_categoria_producto']);
            $producto->setNombre($fila['nombre']);
            $producto->setMarca($fila['marca']);
            $producto->setDescripcion($fila['descripcion']);
            $producto->setPrecio($fila['precio']);
            $producto->setStock($fila['stock'] ?? 0);
            $producto->setImagen($fila['imagen'] ?? '');
            $producto->setActivo($fila['activo'] ?? 0);

            $resultado[] = $producto;
        }

        return $resultado;
    }

    // Obtener todos con orden dinámico (campos permitidos)
    public function getAllSorted($orderBy = 'nombre', $direction = 'ASC')
    {
        // Lista blanca de columnas permitidas
        $allowed = [
            'nombre' => 'p.nombre',
            'categoria' => 'c.nombre',
            'marca' => 'p.marca',
            'precio' => 'p.precio',
            'stock' => 'p.stock',
            'activo' => 'p.activo'
        ];

        $direction = strtoupper($direction) === 'DESC' ? 'DESC' : 'ASC';
        $orderByKey = array_key_exists($orderBy, $allowed) ? $orderBy : 'nombre';
        $orderExpr = $allowed[$orderByKey];

        $sql = "SELECT p.* FROM productos p LEFT JOIN categorias_productos c ON p.id_categoria_producto = c.id_categoria_producto ORDER BY $orderExpr $direction";

        $consulta = $this->db->prepare($sql);
        $consulta->execute();

        $filas = $consulta->fetchAll(PDO::FETCH_ASSOC);
        $resultado = [];

        foreach ($filas as $fila) {
            $producto = new ProductoAutoModel();

            $producto->setCodigo($fila['id_producto']);
            $producto->setIdCategoria($fila['id_categoria_producto']);
            $producto->setNombre($fila['nombre']);
            $producto->setMarca($fila['marca'] ?? '');
            $producto->setDescripcion($fila['descripcion'] ?? '');
            $producto->setPrecio($fila['precio'] ?? 0);
            $producto->setStock($fila['stock'] ?? 0);
            $producto->setImagen($fila['imagen'] ?? '');
            $producto->setActivo($fila['activo'] ?? 0);

            $resultado[] = $producto;
        }

        return $resultado;
    }




    // Método que devuelve (si existe en BD) un objeto ProductoModel con un código determinado
    public function getById($id_producto)
    {
        $gsent = $this->db->prepare(
            "SELECT * FROM productos WHERE id_producto = ?"
        );
        $gsent->bindParam(1, $id_producto);
        $gsent->execute();

        $gsent->setFetchMode(PDO::FETCH_CLASS, "ProductoAutoModel");
        $resultado = $gsent->fetch();

        return $resultado;
    }

    // Método que almacena en BD un objeto ProductoModel
    // Si tiene ya código actualiza el registro y si no tiene lo inserta
    public function save()
    {
        if (!isset($this->id_producto)) {
            $consulta = $this->db->prepare(
                "INSERT INTO productos(nombre, id_categoria_producto,identificador, marca, descripcion, precio, stock, imagen, activo)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );

            $nombre = $this->nombre ?? '';
            $id_categoria = $this->id_categoria_producto ?? 0;
            $identificador = $this->identificador ?? '';
            $marca = $this->marca ?? '';
            $descripcion = $this->descripcion ?? '';
            $precio = $this->precio ?? 0;
            $stock = $this->stock ?? 0;
            $imagen = $this->imagen ?? '';
            $activo = $this->activo ?? 1;

            $consulta->bindParam(1, $nombre);
            $consulta->bindParam(2, $id_categoria);
            $consulta->bindParam(3, $identificador);
            $consulta->bindParam(4, $marca);
            $consulta->bindParam(5, $descripcion);
            $consulta->bindParam(6, $precio);
            $consulta->bindParam(7, $stock);
            $consulta->bindParam(8, $imagen);
            $consulta->bindParam(9, $activo);
            $consulta->execute();
        } else {
            $consulta = $this->db->prepare(
                "UPDATE productos SET nombre=?, id_categoria_producto=?, identificador=?, marca=?, descripcion=?, precio=?, stock=?, imagen=?, activo=? WHERE id_producto=?"
            );
            $consulta->bindParam(1, $this->nombre);
            $consulta->bindParam(2, $this->id_categoria_producto);
            $consulta->bindParam(3, $this->identificador);
            $consulta->bindParam(4, $this->marca);
            $consulta->bindParam(5, $this->descripcion);
            $consulta->bindParam(6, $this->precio);
            $consulta->bindParam(7, $this->stock);
            $consulta->bindParam(8, $this->imagen);
            $consulta->bindParam(9, $this->activo);
            $consulta->bindParam(10, $this->id_producto);

            $consulta->execute();
        }
    }

    // Método que elimina el ProductoModel de la BD
    public function delete()
    {
        $consulta = $this->db->prepare("DELETE FROM productos WHERE id_producto=?");
        $consulta->bindParam(1, $this->id_producto);
        $consulta->execute();
    }

    public function getCategoriaNombre()
    {
        $consulta = $this->db->prepare(
            "SELECT nombre FROM categorias_productos  WHERE id_categoria_producto = ?"
        );
        $consulta->bindParam(1, $this->id_categoria_producto);
        $consulta->execute();

        $resultado = $consulta->fetch(PDO::FETCH_ASSOC);

        return $resultado ? $resultado["nombre"] : null;
    }
    // funcion para actualizar el campo activo de un producto (0 inactivo, 1 activo) desde la lista de productos
    public function updateActivo($id_producto, $activo)
    {
        try {
            $consulta = $this->db->prepare(
                "UPDATE productos SET activo = ? WHERE id_producto = ?"
            );
            $consulta->bindValue(1, (int) $activo, PDO::PARAM_INT);
            $consulta->bindValue(2, (int) $id_producto, PDO::PARAM_INT);
            return $consulta->execute();
        } catch (PDOException $e) {
            // opcional: registrar el error en logs
            return false;
        }
    }

    public function getByCategoria($id_categoria_producto)
    {
        $gsent = $this->db->prepare(
            "SELECT * FROM productos WHERE id_categoria_producto = ?"
        );
        $gsent->bindParam(1, $id_categoria_producto);
        $gsent->execute();

        $resultado = $gsent->fetchAll(PDO::FETCH_CLASS, "ProductoAutoModel");

        return $resultado;
    }


    /* ============================================================
   Devuelve la URL de una imagen Unsplash adecuada según el
   nombre/descripción del producto. Si el producto ya tiene
   imagen propia (campo BD `imagen`) se usa esa; si no, se
   elige una imagen genérica por palabras clave.

   Pensada para nivel Junior: simples ifs con strpos().

   @param ProductoAutoModel $item  Objeto producto leído del modelo.
   ============================================================ */
    public function getImgProducto(): string
    {
        // Si el producto ya tiene imagen propia en BD, la usamos
        $propia = trim((string) $this->imagen);
        if ($propia !== '') {
            return $propia;
        }

        // Texto donde buscar palabras clave (nombre + marca en minúsculas)
        $texto = mb_strtolower($this->nombre . ' ' . $this->marca);

        $base = 'https://images.unsplash.com/';
        $sufijo = '?w=600&q=80&auto=format&fit=crop';

        $mapa = [
            'filtro'     => $base . 'photo-1535591273668-578e31182c4f' . $sufijo,
            'pecera'     => $base . 'photo-1524704654690-b56c05c78a00' . $sufijo,
            'acuario'    => $base . 'photo-1524704654690-b56c05c78a00' . $sufijo,
            'mordedor'   => $base . 'photo-1583337130417-3346a1be7dee' . $sufijo,
            'juguete'    => $base . 'photo-1583337130417-3346a1be7dee' . $sufijo,
            'pienso'     => $base . 'photo-1601758228041-f3b2795255f1' . $sufijo,
            'arena'      => $base . 'photo-1518791841217-8f162f1e1131' . $sufijo,
            'rascador'   => $base . 'photo-1574144611937-0df059b5ef3e' . $sufijo,
            'jaula'      => $base . 'photo-1452570053594-1b985d6ea890' . $sufijo,
            'comedero'   => $base . 'photo-1450778869180-41d0601e046e' . $sufijo,
            'ropa'       => $base . 'photo-1517849845537-4d257902454a' . $sufijo,
            'transport'  => $base . 'photo-1543466835-00a7907e9de1' . $sufijo,
        ];

        foreach ($mapa as $palabra => $url) {
            if (strpos($texto, $palabra) !== false) {
                return $url;
            }
        }

        return $base . 'photo-1444464666168-49d633b86797' . $sufijo;
    }

    public function buscarPorTexto($texto)
    {
        $resultado = [];

        $sql = "SELECT * FROM productos 
            WHERE activo = 1
            AND (
                nombre LIKE :busqueda
                OR marca LIKE :busqueda
                OR descripcion LIKE :busqueda
            )";

        $consulta = $this->db->prepare($sql);
        // var_dump($sql);
        // var_dump([':busqueda' => '%' . $texto . '%']);
        // die();
        $consulta->execute([
            ':busqueda' => '%' . $texto . '%'
        ]);

        while ($fila = $consulta->fetch(PDO::FETCH_ASSOC)) {

            $producto = new ProductoAutoModel();

            $producto->setCodigo($fila['id_producto']);
            $producto->setNombre($fila['nombre']);
            $producto->setMarca($fila['marca'] ?? ''); // Manejar caso de marca nula
            $producto->setDescripcion($fila['descripcion'] ?? ''); // Manejar caso de descripcion nula
            $producto->setImagen($fila['imagen'] ?? ''); // Manejar caso de imagen nula
            $producto->setPrecio($fila['precio'] ?? 0); // Manejar caso de precio nulo
            $producto->setStock($fila['stock'] ?? 0); // Manejar caso de stock nulo
            $producto->setIdentificador($fila['identificador'] ?? ''); // Manejar caso de identificador nulo
            $producto->setIdCategoria($fila['id_categoria_producto'] ?? null); // Manejar caso de id_categoria_producto nulo
            $producto->setActivo($fila['activo'] ?? 0); // Manejar caso de activo nulo

            $resultado[] = $producto;
        }

        return $resultado;
    }

    public function buscarConFiltros($texto, $idCategoria = null, $marca = "", $precioMax = null)
    {
        $resultado = [];

        $sql = "SELECT p.* FROM productos p LEFT JOIN categorias_productos c ON p.id_categoria_producto = c.id_categoria_producto WHERE p.activo = 1";

        $params = [];

        if ($texto !== "") {
            $sql .= " AND (p.nombre LIKE :busqueda OR p.marca LIKE :busqueda OR p.descripcion LIKE :busqueda)";
            $params[':busqueda'] = '%' . $texto . '%';
        }

        if ($idCategoria !== null && is_numeric($idCategoria)) {
            $sql .= " AND p.id_categoria_producto = :idcategoria";
            $params[':idcategoria'] = intval($idCategoria);
        }

        if ($marca !== null && $marca !== "") {
            // Coincidencia exacta para marca (puede ajustarse a LIKE si se desea)
            $sql .= " AND p.marca = :marca";
            $params[':marca'] = $marca;
        }

        if ($precioMax !== null && is_numeric($precioMax)) {
            $sql .= " AND p.precio <= :precioMax";
            $params[':precioMax'] = floatval($precioMax);
        }

        $consulta = $this->db->prepare($sql);
        $consulta->execute($params);

        while ($fila = $consulta->fetch(PDO::FETCH_ASSOC)) {
            $producto = new ProductoAutoModel();

            $producto->setCodigo($fila['id_producto']);
            $producto->setNombre($fila['nombre'] ?? '');
            $producto->setMarca($fila['marca'] ?? '');
            $producto->setDescripcion($fila['descripcion'] ?? '');
            $producto->setImagen($fila['imagen'] ?? '');
            $producto->setPrecio($fila['precio'] ?? 0);
            $producto->setStock($fila['stock'] ?? 0);
            $producto->setIdentificador($fila['identificador'] ?? '');
            $producto->setIdCategoria($fila['id_categoria_producto'] ?? null);
            $producto->setActivo($fila['activo'] ?? 0);

            $resultado[] = $producto;
        }

        return $resultado;
    }
}
