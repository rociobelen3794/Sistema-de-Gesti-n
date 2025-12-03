<?php

class CategoriaModel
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

    public function crearCategoria($data)
    {
        $requiredKeys = ['descripcion_categoria', 'NombreCategoria'];
        foreach ($requiredKeys as $key) {
            if (!isset($data[$key]) || empty($data[$key])) {
                $this->error_mensaje = "Falta el dato obligatorio: $key.";
                return false;
            }
        }
    
        // Extraer datos para mayor claridad
        $descripcion_categoria = $data['descripcion_categoria'];
        $nombreCategoria = $data['NombreCategoria'];
    
        // Verificar si la categoría ya existe
        if ($this->buscar_categoria_por_nombre($NombreCategoria)) {
            $this->error_mensaje = "La categoría con el nombre $NombreCategoria ya existe.";
            return false;
        }
    
        try {
            // Crear la consulta SQL
            $queryCrearCategoria = "INSERT INTO categoria (NombreCategoria, descripcion_categoria)
                                    VALUES (:NombreCategoria, :descripcion_categoria)";
    
            // Preparar la consulta
            $this->db->query($queryCrearCategoria); 
    
            // Asociar los parámetros
            $this->db->bind(':NombreCategoria', $nombreCategoria);
            $this->db->bind(':descripcion_categoria', $descripcion_categoria);
    
            // Ejecutar la consulta
            return $this->db->execute();
        } catch (PDOException $e) {
            $this->error_mensaje = "Error al crear la categoría: " . $e->getMessage();
            return false;
        }
    }

    public function buscar_categoria_por_id($IdCategoria)
    {
        $queryExisteCategoria = "SELECT * FROM categoria WHERE IdCategoria = :IdCategoria";

        $this->db->query($queryExisteCategoria);
        $this->db->bind(':IdCategoria', $IdCategoria);

        $result = $this->db->register();

        return $result;
    }
    public function buscar_categoria_por_nombre($nombreCategoria)
    {
        $queryExisteCategoria = "SELECT * FROM cateogria WHERE NombreCategoria = :NombreCategoria AND deletedAt IS NULL";
        $this->db->query($queryExisteCategoria);
        $this->db->bind(':NombreCategoria', $nombreCategoria);
        
        // Ejecuta la consulta y devuelve el resultado (si existe)
        return $this->db->registers();
    }

    public function obtener_categorias_todas()
    {
        $queryObtenerCategorias = "SELECT * FROM categoria";
        $this->db->query($queryObtenerCategorias);
        return $this->db->registers();
    }

    public function obtener_categorias_activas()
    {
        $queryObtenerCategorias = "SELECT * FROM categoria WHERE deleted_at IS NULL";
        $this->db->query($queryObtenerCategorias);
        return $this->db->registers();
    }

    public function obtener_categorias_inactivas()
    {
        $queryObtenerCategorias = "SELECT * FROM categoria WHERE deleted_at IS NOT NULL";
        $this->db->query($queryObtenerCategorias);
        return $this->db->registers();
    }

    public function editar_categoria($data)
    {
        if (!$this->buscar_categoria_por_id($data['IdCategoria'])) {
            $this->error_mensaje = "La categoría con ID " . $data['IdCategoria'] . " no existe.";
            return false;
        }

        $queryEditarCategoria = "UPDATE categoria 
                                 SET NombreCategoria = :NombreCategoria, Descripcion = :Descripcion 
                                 WHERE IdCategoria = :IdCategoria";

        $this->db->query($queryEditarCategoria);
        $this->db->bind(':IdCategoria', $data['IdCategoria']);
        $this->db->bind(':NombreCategoria', $data['NombreCategoria']);
        $this->db->bind(':Descripcion', $data['Descripcion']);
        return $this->db->execute();
    }

    public function eliminar_categoria($IdCategoria)
    {
        if (!$this->buscar_categoria_por_id($IdCategoria)) {
            $this->error_mensaje = "La categoría con ID " . $IdCategoria . " no existe.";
            return false;
        }

        $querySoftDeleteCategoria = "UPDATE categoria 
                                     SET deleted_at = :deleted_at 
                                     WHERE IdCategoria = :IdCategoria";

        $this->db->query($querySoftDeleteCategoria);
        $this->db->bind(':IdCategoria', $IdCategoria);
        $this->db->bind(':deleted_at', date('Y-m-d H:i:s'));
        return $this->db->execute();
    }

    public function restaurar_categoria($IdCategoria)
    {
        if (!$this->buscar_categoria_por_id($IdCategoria)) {
            $this->error_mensaje = "La categoría con ID " . $IdCategoria . " no existe.";
            return false;
        }

        $queryRestoreCategoria = "UPDATE categoria 
                                  SET deleted_at = NULL 
                                  WHERE IdCategoria = :IdCategoria";

        $this->db->query($queryRestoreCategoria);
        $this->db->bind(':IdCategoria', $IdCategoria);
        return $this->db->execute();
    }
}
