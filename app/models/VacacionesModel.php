<?php 
class VacacionesModel {
    private $db;
    private $error_mensaje;

    public function __construct() {
        $this->db = new Database; // Asumiendo que tienes una clase de base de datos
    }

    public function getMensajeError() {
        return $this->error_mensaje;
    }

    public function crear_vacaciones($data) {
        // Verificar si las vacaciones ya existen (por ejemplo, verificar si ya hay solicitudes para el mismo empleado en la misma fecha)
        if ($this->buscar_vacaciones_por_id($data['IdVacacionesEmpleado'])) {
            $this->error_mensaje = "La solicitud de vacaciones con ID " . $data['IdVacacionesEmpleado'] . " ya existe.";
            return false;
        }

        $queryCrearVacaciones = "INSERT INTO vacaciones (IdVacacionesEmpleado, fecha_inicio, fecha_fin, motivo) VALUES (:IdVacacionesEmpleado, :fecha_inicio, :fecha_fin, :motivo)";
        $this->db->query($queryCrearVacaciones);
        $this->db->bind(':IdVacacionesEmpleado', $data['IdEmpleado']);
        $this->db->bind(':fecha_inicio', $data['fecha_inicio']);
        $this->db->bind(':fecha_fin', $data['fecha_fin']);
        $this->db->bind(':motivo', $data['motivo']);
        return $this->db->execute();
    }

    public function buscar_vacaciones_por_id($IdVacaciones) {
        $queryBuscarVacaciones = "SELECT * FROM vacaciones WHERE IdVacaciones = :IdVacaciones";
        $this->db->query($queryBuscarVacaciones);
        $this->db->bind(':IdVacacionesEmpleado', $IdVacaciones);
        $result = $this->db->register();
        return $result;
    }

    public function obtener_vacaciones_todas() {
        $queryObtenerVacaciones = "SELECT * FROM vacaciones";
        $this->db->query($queryObtenerVacaciones);
        return $this->db->registers();
    }

    public function obtener_vacaciones_activas() {
        $queryObtenerVacaciones = "SELECT * FROM vacaciones WHERE deleted_at IS NULL";
        $this->db->query($queryObtenerVacaciones);
        return $this->db->registers();
    }

    public function obtener_vacaciones_inactivas() {
        $queryObtenerVacaciones = "SELECT * FROM vacaciones WHERE deleted_at IS NOT NULL";
        $this->db->query($queryObtenerVacaciones);
        return $this->db->registers();
    }

    public function editar_vacaciones($data) {
        if (!$this->buscar_vacaciones_por_id($data['IdVacaciones'])) {
            $this->error_mensaje = "La solicitud de vacaciones con ID " . $data['IdVacaciones'] . " no existe.";
            return false;
        }

        $queryEditarVacaciones = "UPDATE vacaciones SET fecha_inicio = :fecha_inicio, fecha_fin = :fecha_fin, motivo = :motivo WHERE IdVacaciones = :IdVacaciones";
        $this->db->query($queryEditarVacaciones);
        $this->db->bind(':IdVacaciones', $data['IdVacaciones']);
        $this->db->bind(':fecha_inicio', $data['fecha_inicio']);
        $this->db->bind(':fecha_fin', $data['fecha_fin']);
        $this->db->bind(':motivo', $data['motivo']);
        return $this->db->execute();
    }

    public function eliminar_vacaciones($IdVacaciones) {
        if (!$this->buscar_vacaciones_por_id($IdVacaciones)) {
            $this->error_mensaje = "La solicitud de vacaciones con ID " . $IdVacaciones . " no existe.";
            return false;
        }

        $querySoftDeleteVacaciones = "UPDATE vacaciones SET deleted_at = :deleted_at WHERE IdVacaciones = :IdVacaciones";
        $this->db->query($querySoftDeleteVacaciones);
        $this->db->bind(':IdVacaciones', $IdVacaciones);
        $this->db->bind(':deleted_at', date('Y-m-d H:i:s'));
        return $this->db->execute();
    }

    public function restaurar_vacaciones($IdVacaciones) {
        if (!$this->buscar_vacaciones_por_id($IdVacaciones)) {
            $this->error_mensaje = "La solicitud de vacaciones con ID " . $IdVacaciones . " no existe.";
            return false;
        }

        $queryRestoreVacaciones = "UPDATE vacaciones SET deleted_at = NULL WHERE IdVacaciones = :IdVacaciones";
        $this->db->query($queryRestoreVacaciones);
        $this->db->bind(':IdVacaciones', $IdVacaciones);
        return $this->db->execute();
    }

    public function buscar_vacaciones_por_empleado($idEmpleado) {
        $query = "SELECT * FROM vacaciones WHERE IdEmpleado = " . $idEmpleado;
        $this->db->query($query);
        return $this->db->registers();
    }

    public function aprobar($idVacacion) {
        $query = "UPDATE vacaciones SET EstadoVacaciones = 'aprobado' WHERE IdVacaciones = :idVacacion";
        $this->db->query($query);
        $this->db->bind(':idVacacion', $idVacacion);
        return $this->db->execute();
    }

    public function cancelar($idVacacion) {
        $query = "UPDATE vacaciones SET EstadoVacaciones = 'cancelado' WHERE IdVacaciones = :idVacacion";
        $this->db->query($query);
        $this->db->bind(':idVacacion', $idVacacion);
        return $this->db->execute();
    }
    
    public function validarVacacionesPosibles($fechaDesde, $fechaHasta) {
        return false;
    }

    
    public function altaVacaciones($data) {
        $queryCrearVacaciones = "INSERT INTO vacaciones (IdEmpleado, fecha_inicio, fecha_fin, motivo, EstadoVacaciones) VALUES (:IdEmpleado, :fecha_inicio, :fecha_fin, :motivo, 'pendiente')";

        $this->db->query($queryCrearVacaciones);
        $this->db->bind(':IdEmpleado', $data['IdEmpleado']);
        $this->db->bind(':fecha_inicio', $data['fecha_inicio']);
        $this->db->bind(':fecha_fin', $data['fecha_fin']);
        $this->db->bind(':motivo', $data['motivo']);

        return $this->db->execute();
    }

}
?>
