<?php

class BeneficioModel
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

    public function crear_beneficio($data)
    {
    
    
        // Cambié 'Beneficio' por 'beneficio' para mantener consistencia en el uso de claves.
        if ($this->buscar_beneficio_por_nombre($data['beneficio'])) {
            $this->error_mensaje = "El beneficio con ID " . $data['beneficio'] . " ya existe.";
            return false; 
        }
    
        $queryCrearBeneficio = "INSERT INTO beneficio (Beneficio, descripcion)
                                VALUES (:Beneficio, :descripcion)";
    
        $this->db->query($queryCrearBeneficio);
    
        // Asegúrate de usar siempre la clave 'beneficio' (minúscula) como en el arreglo $data.
        $this->db->bind(':Beneficio', $data['beneficio']);
        $this->db->bind(':descripcion', $data['descripcion']);
    
        return $this->db->execute();
    }
    

    public function buscar_beneficio_por_id($IdBeneficio)
    {
        $query = "SELECT * FROM beneficio WHERE IdBeneficio = :IdBeneficio AND deleted_at IS NULL";
        $this->db->query($query);
        $this->db->bind(':IdBeneficio', $IdBeneficio);
        return $this->db->register(); // Retorna un solo registro o NULL
    }


    public function buscar_beneficio_por_nombre($Beneficio)
    {
        $queryExisteBeneficio = "SELECT * FROM beneficio WHERE Beneficio = :Beneficio";

        $this->db->query($queryExisteBeneficio);
        $this->db->bind(':Beneficio', $Beneficio);

        $result = $this->db->register();

        return $result;
    }


    public function obtener_beneficios_todos()
    {
        $queryObtenerBeneficios = "SELECT * FROM beneficio";
        $this->db->query($queryObtenerBeneficios);
        return $this->db->registers();
    }

    public function obtener_beneficios_activos()
    {
        $queryObtenerBeneficios = "SELECT * FROM beneficio WHERE deleted_At IS NULL";
        $this->db->query($queryObtenerBeneficios);
        return $this->db->registers();
    }

    public function obtener_beneficios_inactivos()
    {
        $queryObtenerBeneficios = "SELECT * FROM beneficio WHERE deleted_At IS NOT NULL";
        $this->db->query($queryObtenerBeneficios);
        return $this->db->registers();
    }

    public function editar_beneficio($data)
    {
        print_r($data);
        if (!$this->buscar_beneficio_por_id($data['IdBeneficio'])) {
            $this->error_mensaje = "El beneficio con ID: " . $data['IdBeneficio'] . " no existe.";
            return false;
        }

        $queryEditarBeneficio = "UPDATE beneficio 
                                 SET Beneficio = :Beneficio, descripcion = :descripcion 
                                 WHERE IdBeneficio = :IdBeneficio";
        $this->db->query($queryEditarBeneficio);
        $this->db->bind(':IdBeneficio', $data['IdBeneficio']);
        $this->db->bind(':Beneficio', $data['Beneficio']);
        $this->db->bind(':descripcion', $data['descripcion_beneficio']);
        return $this->db->execute();
    }

    public function eliminar_beneficio($IdBeneficio)
    {
        if (!$this->buscar_beneficio_por_id($IdBeneficio)) {
            $this->error_mensaje = "El beneficio con ID " . $IdBeneficio . " no existe.";
            return false;
        }

        $querySoftDeleteBeneficio = "UPDATE beneficio 
                                     SET deleted_At = :deleted_At 
                                     WHERE IdBeneficio = :IdBeneficio";
        $this->db->query($querySoftDeleteBeneficio);
        $this->db->bind(':IdBeneficio', $IdBeneficio);
        $this->db->bind(':deleted_At', date('Y-m-d H:i:s'));
        return $this->db->execute();
    }

    public function restaurar_beneficio($IdBeneficio)
    {
        if (!$this->buscar_beneficio_por_id($IdBeneficio)) {
            $this->error_mensaje = "El beneficio con ID " . $IdBeneficio . " no existe.";
            return false;
        }

        $queryRestoreBeneficio = "UPDATE beneficio 
                                  SET deleted_At = NULL 
                                  WHERE IdBeneficio = :IdBeneficio";
        $this->db->query($queryRestoreBeneficio);
        $this->db->bind(':IdBeneficio', $IdBeneficio);
        return $this->db->execute();
    }
}
