
<?php

class ReservaServiciosModel
{
    protected $db;
    private $id_reserva;
    private $id_usuario;
    private $id_mascota;
    private $id_servicio;
    private $fecha_inicio;
    private $fecha_fin;
    private $estado;
    private $notas;


      public function __construct()
    {
        $this->db = SPDO::singleton();
    }
   

    // ===== GETTERS & SETTERS =====

    public function getIdReserva() {
        return $this->id_reserva;
    }

    public function setIdReserva($id_reserva) {
        $this->id_reserva = $id_reserva;
    }

    public function getIdUsuario() {
        return $this->id_usuario;
    }

    public function setIdUsuario($id_usuario) {
        $this->id_usuario = $id_usuario;
    }

    public function getIdMascota() {
        return $this->id_mascota;
    }

    public function setIdMascota($id_mascota) {
        $this->id_mascota = $id_mascota;
    }

    public function getIdServicio() {
        return $this->id_servicio;
    }

    public function setIdServicio($id_servicio) {
        $this->id_servicio = $id_servicio;
    }

    public function getFechaInicio() {
        return $this->fecha_inicio;
    }

    public function setFechaInicio($fecha_inicio) {
        $this->fecha_inicio = $fecha_inicio;
    }

    public function getFechaFin() {
        return $this->fecha_fin;
    }

    public function setFechaFin($fecha_fin) {
        $this->fecha_fin = $fecha_fin;
    }

    public function getEstado() {
        return $this->estado;
    }

    public function setEstado($estado) {
        $this->estado = $estado;
    }

    public function getNotas() {
        return $this->notas;
    }

    public function setNotas($notas) {
        $this->notas = $notas;
    }
    
  

 

    // ===== MÉTODOS DE ACCESO A DATOS =====

    public function getAll()
    {
        $consulta = $this->db->prepare("SELECT * FROM reservas_servicios");
        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_CLASS, "ReservaServiciosModel");
    }

    public function getAllOrderbyDate($fecha_inicio)
    {
        $consulta = $this->db->prepare(
            "SELECT * FROM reservas_servicios WHERE fecha_inicio = ? ORDER BY fecha_inicio ASC"
        );
        $consulta->bindParam(1, $fecha_inicio);
        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_CLASS, "ReservaServiciosModel");
    }

    public function getById($id_reserva)
    {
        $consulta = $this->db->prepare(
            "SELECT * FROM reservas_servicios WHERE id_reserva = ?"
        );
        $consulta->bindParam(1, $id_reserva);
        $consulta->execute();

        $consulta->setFetchMode(PDO::FETCH_CLASS, "ReservaServiciosModel");
        return $consulta->fetch();
    }


    public function save()
    {
        if (!isset($this->id_reserva)) {
            $consulta = $this->db->prepare(
                "INSERT INTO reservas_servicios
                (id_usuario, id_mascota, id_servicio, fecha_inicio, fecha_fin, estado, notas)
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );
            $consulta->execute([
                $this->id_usuario,
                $this->id_mascota,
                $this->id_servicio,
                $this->fecha_inicio,
                $this->fecha_fin,
                $this->estado,
                $this->notas
            ]);
        } else {
            $consulta = $this->db->prepare(
                "UPDATE reservas_servicios SET
                    id_usuario = ?,
                    id_mascota = ?,
                    id_servicio = ?,
                    fecha_inicio = ?,
                    fecha_fin = ?,
                    estado = ?,
                    notas = ?
                 WHERE id_reserva = ?"
            );
            $consulta->execute([
                $this->id_usuario,
                $this->id_mascota,
                $this->id_servicio,
                $this->fecha_inicio,
                $this->fecha_fin,
                $this->estado,
                $this->notas,
                $this->id_reserva
            ]);
        }
    }

    public function delete()
    {
        $consulta = $this->db->prepare(
            "DELETE FROM reservas_servicios WHERE id_reserva = ?"
        );
        $consulta->bindParam(1, $this->id_reserva);
        $consulta->execute();
    }

}