<?php

class EmpleadoModel
{
    // Propiedades
    private $db;
    private $error_mensaje;

    public function __construct()
    {
        $this->db = new Database;
    }

    // Obtener mensaje de error
    public function getMensajeError()
    {
        return $this->error_mensaje;
    }

    // Editar el perfil del empleado
    public function editarEmpleado($idEmpleado, $nombre, $apellido, $sueldo, $Puesto, $idArea = null, $idCategoria = null)
    {
        // Construcción de la consulta dinámica dependiendo de los valores proporcionados
        $queryEditarEmpleado = "UPDATE empleado 
            SET Nombre = :nombre, 
                Apellido = :apellido, 
                Sueldo = :sueldo, 
                Puesto = :Puesto";

        // Si se proporcionan área o categoría, se agregan a la consulta
        if (!empty($idArea)) {
            $queryEditarEmpleado .= ", IdArea = :idArea";
        }
        if (!empty($idCategoria)) {
            $queryEditarEmpleado .= ", IdCategoria = :idCategoria";
        }

        $queryEditarEmpleado .= " WHERE IdEmpleado = :idEmpleado";

        // Preparar y ejecutar la consulta
        $this->db->query($queryEditarEmpleado);

        $this->db->bind(':nombre', $nombre);
        $this->db->bind(':apellido', $apellido);
        $this->db->bind(':sueldo', $sueldo);
        $this->db->bind(':Puesto', $Puesto);
        $this->db->bind(':idEmpleado', $idEmpleado);

        if (!empty($idArea)) {
            $this->db->bind(':idArea', $idArea);
        }
        if (!empty($idCategoria)) {
            $this->db->bind(':idCategoria', $idCategoria);
        }

        return $this->db->execute();
    }

    // Verifica si el email existe
    public function verificarEmailExistente($email, $Dni)
    {
        // Excluir el alumno actual al verificar si el email ya está en uso
        $query = "SELECT COUNT(*) as count FROM empleado WHERE email_empleado= :email AND Dni != :Dni";

        // Ejecutar la consulta
        $this->db->query($query);
        $this->db->bind(':email', $email);
        $this->db->bind(':Dni', $Dni);

        // Obtener el resultado
        $resultado = $this->db->register();

        /// Si el resultado es mayor que 0, significa que el correo ya está registrado
        return $resultado && $resultado->count > 0;
    }

        // Verificar si un empleado ya está registrado por nombre, apellido y DNI
    public function verificarEmpleadoExistente($nombre, $apellido, $dni, $idEmpleado)
    {
        $query = "SELECT COUNT(*) as count 
                FROM empleado 
                WHERE Nombre = :nombre 
                    AND Apellido = :apellido 
                    AND Dni = :dni";

        $this->db->query($query);
        $this->db->bind(':nombre', $nombre);
        $this->db->bind(':apellido', $apellido);
        $this->db->bind(':dni', $dni);

        $resultado = $this->db->register();

        // Devuelve true si se encuentra un duplicado
        return $resultado && $resultado->count > 0;
    }


    // Obtener todos los empleados
    public function obtenerTodosEmpleados()
    {
        $query = "SELECT * FROM empleado";

        $this->db->query($query);
        return $this->db->registers();
    }

    // Eliminar un empleado lógicamente
    public function eliminarEmpleado($idEmpleado)
    {
        $query = "UPDATE empleado SET deleted_at = NOW() WHERE IdEmpleado = :idEmpleado";

        $this->db->query($query);
        $this->db->bind(':idEmpleado', $idEmpleado);

        if ($this->db->execute()) {
            return true;
        } else {
            $this->error_mensaje = "Error al eliminar el empleado.";
            return false;
        }
    }

    // Crear nuevo empleado
    public function crearEmpleado($data)
    {
        $query = "INSERT INTO empleado(IdArea, Nombre, Apellido, Sueldo, Puesto, Dni, email_empleado) VALUES (:IdArea, :Nombre, :Apellido, :Sueldo, :Puesto, :Dni, :email_empleado)";

        $this->db->query($query);
        $this->db->bind(':IdArea', $data['IdArea']);
        $this->db->bind(':Nombre', $data['Nombre']);
        $this->db->bind(':Apellido', $data['Apellido']);
        $this->db->bind(':Sueldo', $data['Sueldo']);
        $this->db->bind(':Puesto', $data['Puesto']);
        $this->db->bind(':Dni', $data['Dni']);
        $this->db->bind(':email_empleado', $data['email_empleado']);

        if ($this->db->execute()) {
            return true;
        } else {
            $this->error_mensaje = "Error al eliminar el empleado.";
            return false;
        }
    }

    public function buscarEmpleadoPorDni($dni) {
        $query = "SELECT COUNT(*) as count FROM empleado WHERE Dni = :dni";

        $this->db->query($query);
        $this->db->bind(':dni', $dni);

        $resultado = $this->db->register();

        // Devuelve true si se encuentra un duplicado
        return $resultado && $resultado->count > 0;
    }

    public function buscarEmpleadoPorId($idEmpleado) {
        $query = "SELECT * FROM empleado WHERE IdEmpleado = :idEmpleado";

        $this->db->query($query);
        $this->db->bind(':idEmpleado', $idEmpleado);

        return $this->db->register();
    }
}
