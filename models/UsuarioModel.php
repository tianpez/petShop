<?php



class UsuarioModel
{
    protected $db;

    private $id_usuario;
    private $nombre;
    private $apellido;
    private $email;
    private $password;
    private $direccion;
    private $ciudad;
    private $codigo_postal;
    private $telefono;
    private $rol;
    private $fecha_registro;

    public function __construct()
    {
        $this->db = SPDO::singleton();
    }

    // ---------------------
    // GETTERS
    // ---------------------
    public function getIdUsuario() { return $this->id_usuario; }
    public function getNombre() { return $this->nombre; }
    public function getApellido() { return $this->apellido; }
    public function getEmail() { return $this->email; }
    public function getPassword() { return $this->password; }
    public function getDireccion() { return $this->direccion; }
    public function getCiudad() { return $this->ciudad; }
    public function getCodigoPostal() { return $this->codigo_postal; }
    public function getTelefono() { return $this->telefono; }
    public function getRol() { return $this->rol; }
    public function getFechaRegistro() { return $this->fecha_registro; }

    // ---------------------
    // SETTERS
    // ---------------------
    public function setIdUsuario($v) { $this->id_usuario = $v; }
    public function setNombre($v) { $this->nombre = $v; }
    public function setApellido($v) { $this->apellido = $v; }
    public function setEmail($v) { $this->email = $v; }
    public function setPassword($v) { $this->password = $v; }
    public function setDireccion($v) { $this->direccion = $v; }
    public function setCiudad($v) { $this->ciudad = $v; }
    public function setCodigoPostal($v) { $this->codigo_postal = $v; }
     public function setTelefono($v) { $this->telefono = $v; }
    public function setRol($v) { $this->rol = $v; }
    public function setFechaRegistro($v) { $this->fecha_registro = $v; }

    // ---------------------
    // OBTENER TODOS
    // ---------------------
    public function getAll()
    {
        $q = $this->db->prepare("SELECT * FROM USUARIOS");
        $q->execute();
        return $q->fetchAll(PDO::FETCH_CLASS, "UsuarioModel");
    }

    // ---------------------
    // OBTENER POR ID
    // ---------------------
    public function getById($id)
    {
        $q = $this->db->prepare("SELECT * FROM USUARIOS WHERE id_usuario = ?");
        $q->bindParam(1, $id);
        $q->execute();

        $q->setFetchMode(PDO::FETCH_CLASS, "UsuarioModel");
        return $q->fetch();
    }

    // ---------------------
    // OBTENER POR EMAIL
    // ---------------------
    public function getByLogin($email)
    {
        $q = $this->db->prepare("SELECT * FROM USUARIOS WHERE email = ?");
        $q->bindParam(1, $email);
        $q->execute();

        $q->setFetchMode(PDO::FETCH_CLASS, "UsuarioModel");
        return $q->fetch();
    }

    // ---------------------
    // AUTENTICAR
    // ---------------------
    public function autenticar($email, $password): bool
    {
        $password_hash = hash("sha512", $password);

        $q = $this->db->prepare("SELECT * FROM USUARIOS WHERE email = ? AND password = ?");
        $q->bindParam(1, $email);
        $q->bindParam(2, $password_hash);
        $q->execute();

        return $q->fetch() ? true : false;
    }




    // ---------------------
    // COMPROBAR EMAIL
    // ---------------------
    public function comprobarEmail($email): bool
    {
        $q = $this->db->prepare("SELECT * FROM USUARIOS WHERE email = ?");
        $q->bindParam(1, $email);
        $q->execute();

        return $q->fetch() ? true : false;
    }

    // ---------------------
    // GUARDAR (INSERTAR O ACTUALIZAR)
    // ---------------------
    public function save()
    {
        if (isset($this->id_usuario)) {
            // UPDATE
            $q = $this->db->prepare("UPDATE USUARIOS SET nombre = ?, email = ?, password = ?, telefono = ?, direccion = ?, rol = ?, fecha_registro = ? WHERE id_usuario = ?");
            $q->bindParam(1, $this->nombre);
            $q->bindParam(2, $this->email);
            $q->bindParam(3, hash("sha512", $this->password));
            $q->bindParam(4, $this->telefono);
            $q->bindParam(5, $this->direccion);
            $q->bindParam(6, $this->rol);
            $q->bindParam(7, $this->fecha_registro);
            $q->bindParam(8, $this->id_usuario);
            return $q->execute();
        } else {
            // INSERT
            $q = $this->db->prepare("INSERT INTO USUARIOS (nombre, email, password, telefono, direccion, rol, fecha_registro) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $q->bindParam(1, $this->nombre);
            $q->bindParam(2, $this->email);
            $q->bindParam(3, hash("sha512", $this->password));
            $q->bindParam(4, $this->telefono);
            $q->bindParam(5, $this->direccion);
            $q->bindParam(6, $this->rol);
            $q->bindParam(7, date("Y-m-d H:i:s"));
            return $q->execute();
        }
    }

}


