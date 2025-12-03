<?php

class AreaModel
{
    private $db;
    private $error_mensaje;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getMensajeError()
    {
        return $this->error_mensaje;
    }

        public function crear_area($data)
    {
        // Validar si ya existe un área con el mismo nombre
        if ($this->buscar_area_por_nombre($data['NombreArea'])) {
            $this->error_mensaje = "El área con el nombre '" . $data['NombreArea'] . "' ya existe.";
            return false;
        }

        // Consulta para insertar un nuevo área
        $queryCrearArea = "INSERT INTO area (NombreArea, descripcion, responsableDeArea, IdEmpleado)
                            VALUES (:NombreArea, :descripcion, :responsableDeArea, 1)";
        print_r($queryCrearArea);
        print_r($data);
        $this->db->query($queryCrearArea);
        $this->db->bind(':NombreArea', $data['NombreArea']);
        $this->db->bind(':descripcion', $data['descripcion']);
        $this->db->bind(':responsableDeArea', $data['responsableDeArea']);

        return $this->db->execute();
    }

    public function desvincularEmpleadoDeArea($IdArea, $IdEmpleado)
    {
        $this->db->query("
            DELETE FROM area_empleado 
            WHERE idarea = :IdArea AND Id_Empleado = :Id_empleado
        ");
        
        $this->db->bind(':IdArea', $IdArea);
        $this->db->bind(':IdEmpleado', $IdEmpleado);
        
        return $this->db->execute();
    }

    public function buscar_area_por_nombre($nombreArea)
    {
        $queryExisteArea = "SELECT * FROM area WHERE NombreArea = :NombreArea AND deletedAt IS NULL";
        $this->db->query($queryExisteArea);
        $this->db->bind(':NombreArea', $nombreArea);
        
        // Ejecuta la consulta y devuelve el resultado (si existe)
        return $this->db->register();
    }

    public function buscar_area_por_id($IdArea)
    {
        // Consulta para verificar si el área existe
        $queryExisteArea = "SELECT IdArea, NombreArea, descripcion, responsableDeArea FROM area WHERE IdArea = :IdArea";
        
        $this->db->query($queryExisteArea);
        $this->db->bind(':IdArea', $IdArea);
        
        // Obtener el resultado único
        $result = $this->db->register();
        
        // Verificar si la consulta encontró algún área
        return $result;
    }

    public function obtener_areas_todas()
    {
        $queryObtenerAreas = "SELECT IdArea, NombreArea, descripcion, responsableDeArea FROM area";
        $this->db->query($queryObtenerAreas);
        return $this->db->registers();
    }

    public function obtener_areas_activas()
    {
        $queryObtenerAreas = "SELECT IdArea, NombreArea, descripcion, responsableDeArea FROM area WHERE deletedAt IS NULL";
        $this->db->query($queryObtenerAreas);
        return $this->db->registers();
    }

    public function obtener_areas_inactivas()
    {
        $queryObtenerAreas = "SELECT IdArea, NombreArea, descripcion, responsableDeArea FROM area WHERE deletedAt IS NOT NULL";
        $this->db->query($queryObtenerAreas);
        return $this->db->registers();
    }

    public function editar_area($data)
    {
        // Cambié la búsqueda de ID por la de nombre
        if (!$this->buscar_area_por_id($data['IdArea'])) {
            $this->error_mensaje = "El área con el ID '" . $data['IdArea'] . "' no existe.";
            return false;
        }

        $queryEditarArea = "UPDATE area 
                            SET NombreArea = :NombreArea, 
                                descripcion = :descripcion, 
                                responsableDeArea = :responsableDeArea 
                            WHERE IdArea = :IdArea";  

        $this->db->query($queryEditarArea);
        $this->db->bind(':IdArea', $data['IdArea']);
        $this->db->bind(':NombreArea', $data['NombreArea']);
        $this->db->bind(':descripcion', $data['descripcion']);
        $this->db->bind(':responsableDeArea', $data['responsableDeArea']);
        return $this->db->execute();
    }

    public function eliminar_area($IdArea)
    {
        // Cambié la búsqueda de ID por la de nombre
        if (!$this->buscar_area_por_id($IdArea)) {
            $this->error_mensaje = "El área con el id '" . $IdArea . "' no existe.";
            return false;
        }

        $querySoftDeleteArea = "UPDATE area 
                                SET deletedAt = :deletedAt 
                                WHERE IdArea = :IdArea";
        $this->db->query($querySoftDeleteArea);
        $this->db->bind(':IdArea', $IdArea);
        $this->db->bind(':deletedAt', date('Y-m-d H:i:s'));
        return $this->db->execute();
    }

    public function restaurar_area($nombreArea)
    {
        // Cambié la búsqueda de ID por la de nombre
        if (!$this->buscar_area_por_nombre($nombreArea)) {
            $this->error_mensaje = "El área con el nombre '" . $nombreArea . "' no existe.";
            return false;
        }

        $queryRestoreArea = "UPDATE area 
                            SET deletedAt = NULL 
                            WHERE NombreArea = :NombreArea";
        $this->db->query($queryRestoreArea);
        $this->db->bind(':NombreArea', $nombreArea);
        return $this->db->execute();
    }
}
