<?php



class UsuarioModel
{
    protected $db;

    private $id_usuario;
    private $nombre;
    private $email;
    private $password;
    private $telefono;
    private $direccion;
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
    public function getEmail() { return $this->email; }
    public function getPassword() { return $this->password; }
    public function getTelefono() { return $this->telefono; }
    public function getDireccion() { return $this->direccion; }
    public function getRol() { return $this->rol; }
    public function getFechaRegistro() { return $this->fecha_registro; }

    // ---------------------
    // SETTERS
    // ---------------------
    public function setIdUsuario($v) { $this->id_usuario = $v; }
    public function setNombre($v) { $this->nombre = $v; }
    public function setEmail($v) { $this->email = $v; }
    public function setPassword($v) { $this->password = $v; }
    public function setTelefono($v) { $this->telefono = $v; }
    public function setDireccion($v) { $this->direccion = $v; }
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
}
