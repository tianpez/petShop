<?php

class UsuarioModel
{
    protected $db;

    private $id_usuario;
    private $nombre;
    private $apellido;
    private $email;
    private $password;
    private $telefono;
    private $direccion;
    private $ciudad;
    private $provincia;
    private $codigo_postal;
    private $pais;
    private $rol;
    private $activo;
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
    public function getTelefono() { return $this->telefono; }
    public function getDireccion() { return $this->direccion; }
    public function getCiudad() { return $this->ciudad; }
    public function getProvincia() { return $this->provincia; }
    public function getCodigoPostal() { return $this->codigo_postal; }
    public function getPais() { return $this->pais; }
    public function getRol() { return $this->rol; }
    public function getActivo() { return $this->activo; }
    public function getFechaRegistro() { return $this->fecha_registro; }

    // ---------------------
    // SETTERS
    // ---------------------
    public function setIdUsuario($v) { $this->id_usuario = $v; }
    public function setNombre($v) { $this->nombre = $v; }
    public function setApellido($v) { $this->apellido = $v; }
    public function setEmail($v) { $this->email = $v; }
    public function setPassword($v) { $this->password = $v; }
    public function setTelefono($v) { $this->telefono = $v; }
    public function setDireccion($v) { $this->direccion = $v; }
    public function setCiudad($v) { $this->ciudad = $v; }
    public function setProvincia($v) { $this->provincia = $v; }
    public function setCodigoPostal($v) { $this->codigo_postal = $v; }
    public function setPais($v) { $this->pais = $v; }
    public function setActivo($v) { $this->activo = $v; }
    public function setRol($v) { $this->rol = $v; }
    public function setFechaRegistro($v) { $this->fecha_registro = $v; }

    // ---------------------
    // OBTENER TODOS
    // ---------------------
    public function getAll()
    {
        $q = $this->db->prepare("SELECT * FROM usuarios");
        $q->execute();
        return $q->fetchAll(PDO::FETCH_CLASS, "UsuarioModel");
    }

    // ---------------------
    // OBTENER POR ID
    // ---------------------
    public function getById($id)
    {
        $q = $this->db->prepare("SELECT * FROM usuarios WHERE id_usuario = ?");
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
        $q = $this->db->prepare("SELECT * FROM usuarios WHERE email = ?");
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
        $password_hash = hash("sha256", $password);

        $q = $this->db->prepare("SELECT * FROM usuarios WHERE email = ? AND password = ?");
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
        $q = $this->db->prepare("SELECT * FROM usuarios WHERE email = ?");
        $q->bindParam(1, $email);
        $q->execute();

        return $q->fetch() ? true : false;
    }

    // ---------------------
    // GUARDAR (INSERTAR O ACTUALIZAR)
    // ---------------------
    public function save()
    {
        $password_hash = hash("sha256", $this->password);

        if (isset($this->id_usuario)) {
            // UPDATE
            $q = $this->db->prepare("UPDATE usuarios SET nombre = ?, apellido = ?, email = ?, password = ?, telefono = ?, direccion = ?, ciudad = ?, provincia = ?, codigo_postal = ?, pais = ?, rol = ?, fecha_registro = ? WHERE id_usuario = ?");
            $q->bindParam(1, $this->nombre);
            $q->bindParam(2, $this->apellido);
            $q->bindParam(3, $this->email);
            $q->bindParam(4, $password_hash);
            $q->bindParam(5, $this->telefono);
            $q->bindParam(6, $this->direccion);
            $q->bindParam(7, $this->ciudad);
            $q->bindParam(8, $this->provincia);
            $q->bindParam(9, $this->codigo_postal);
            $q->bindParam(10, $this->pais);
            $q->bindParam(11, $this->rol);
            $q->bindParam(12, $this->fecha_registro);
            $q->bindParam(13, $this->id_usuario);
            return $q->execute();
        } else {
            // INSERT
            $fecha = date("Y-m-d H:i:s");
            $q = $this->db->prepare("INSERT INTO usuarios (nombre, apellido, email, password, telefono, direccion, ciudad, provincia, codigo_postal, pais, rol, fecha_registro) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $q->bindParam(1, $this->nombre);
            $q->bindParam(2, $this->apellido);
            $q->bindParam(3, $this->email);
            $q->bindParam(4, $password_hash);
            $q->bindParam(5, $this->telefono);
            $q->bindParam(6, $this->direccion);
            $q->bindParam(7, $this->ciudad);
            $q->bindParam(8, $this->provincia);
            $q->bindParam(9, $this->codigo_postal);
            $q->bindParam(10, $this->pais);
            $q->bindParam(11, $this->rol);
            $q->bindParam(12, $fecha);
            return $q->execute();
        }
    }

    public function delete()
    {
        $q = $this->db->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
        $q->bindParam(1, $this->id_usuario);
        return $q->execute();
    }
}