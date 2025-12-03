<?php

class AuthModel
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

    public function crear_usuario($data)
    {
        if ($this->buscar_por_dni(['Dni' => $data['Dni']])) {
            $this->error_mensaje = "El usuario ya existe, por favor intente otro Dni.";
            return false;
        }

        $keyw = "keyword";

        $queryCrearUsuario = "INSERT INTO autenticacion (Dni, clave_usuario) VALUES (:Dni, aes_encrypt(:clave_usuario, :keyw))";

        $this->db->query($queryCrearUsuario);

        $this->db->bind('Dni', $data['Dni']);
        $this->db->bind('clave_usuario', $data['clave_usuario']);
        $this->db->bind('keyw', $keyw);

        if ($this->db->execute()) {
            return true;
        } else {
            $this->error_mensaje = "Error al crear el usuario.";
            return false;
        }
    }

    public function buscar_por_dni($data)
{
    $queryBuscarUsuario = "SELECT IdUsuario, Dni, aes_decrypt(clave_usuario, '123facultad') AS pass, user_role
                           FROM autenticacion 
                           WHERE Dni = :Dni";

    $this->db->query($queryBuscarUsuario);

    $this->db->bind(':Dni', $data['Dni']); 

    $result = $this->db->register();

    return $result;
}

// Read: Busar por email para comprobar si existe
public function buscar_por_email($email)
{
    // Consulta para obtener el usuario a partir del email
    $query = "SELECT a.IdUsuario 
          FROM empleado al 
          INNER JOIN autenticacion a 
          ON al.IdUsuario = a.IdUsuario 
          WHERE al.email_empleado = :email";

    // Preparar la consulta
    $this->db->query($query);

    // Asociar el email al parámetro
    $this->db->bind(':email', $email);

    // Ejecutar y devolver el registro encontrado
    return $this->db->register();
}


    public function obtener_usuario_completo($Dni)
    {
        // Asegúrate de que 'IdEmpleado' sea parte de la consulta
        $query = "
        SELECT 
            a.IdUsuario, 
            a.Dni, 
            aes_decrypt(clave_usuario, '123facultad') AS pass, 
            a.created_At,
            a.deleted_At, 
            al.IdEmpleado,  -- Asegúrate de incluir esta columna
            al.Nombre, 
            al.Apellido, 
            al.email_empleado,  
            al.IdArea, 
            al.Puesto, 
            c.NombreArea
        FROM 
            autenticacion AS a
        LEFT JOIN 
            empleado AS al 
        ON 
            a.IdUsuario = al.IdUsuario
        LEFT JOIN 
            area AS c
        ON 
            al.IdArea = c.IdArea
        WHERE 
            a.Dni = :dni";

        // Pasamos la query al método
        $this->db->query($query);

        // Vinculamos el parámetro
        $this->db->bind(':dni', $Dni);

        // Obtenemos un resultado
        return $this->db->register();  // Asegúrate de que 'register' esté devolviendo el resultado esperado
    }




    // Read: Obtener una lista de los usuarios
    public function obtener_usuarios()
    {

        // Preparo la query
        $queryObtenerUsuarios = "SELECT * FROM autenticacion WHERE autenticacion.IdUsuario >= 2";

        // Paso la query a la funcion para realizar la cosulta
        $this->db->query($queryObtenerUsuarios);

        // Ejecuto la consulta y me devuelve un registro de los usuarios
        return $this->db->registers();
    }
    //Read: Obtener la lista de usuarios activos
    public function obtener_usuarios_activos()
    {
        $queryObtenerUsuariosActivos = "SELECT * FROM autenticacion WHERE autenticacion.deletedAt IS NULL AND autenticacion.id_usuario >= 2";
        $this->db->query($queryObtenerUsuariosActivos);
        return $this->db->registers();
    }

    //Read: Obtener la lista de usuarios inactivos
    public function obtener_usuarios_inactivos()
    {
        $queryObtenerUsuariosInactivos = "SELECT * FROM autenticacion WHERE autenticacion.deletedAt IS NOT NULL";
        $this->db->query($queryObtenerUsuariosInactivos);
        return $this->db->registers();
    }

    public function eliminar_usuario($IdUsuario)
    {
        $this->db->query(
            "UPDATE autenticacion SET
             deleted_at = CURRENT_TIMESTAMP
             WHERE IdUsuario = :IdUsuario"
        );

        $this->db->bind('IdUsuario', $IdUsuario);

        if ($this->db->execute()) {
            return true;
        } else {
            $this->error_mensaje = "Error al eliminar el usuario.";
            return false;
        }
    }
}
?>
