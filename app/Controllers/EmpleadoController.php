<?php

class EmpleadoController extends BaseController
{
    // ---- Atributos del EmpleadoController ---- //
    private $authModel;
    private $EmpleadoModel;
    private $VacacionesModel;
    private $beneficioModel;

    // ---- Constructor: Instanciamos los modelos necesarios ---- //
    public function __construct()
    {
        // AuthModel
        $this->authModel = $this->model('AuthModel');
        // EmpleadoModel
        $this->EmpleadoModel = $this->model('EmpleadoModel');
        $this->VacacionesModel = $this->model('VacacionesModel');
        $this->beneficioModel = $this->model('BeneficioModel');
    }

    // Método para mostrar el portal del Empleado
    public function index()
    {
        $this->view('pages/empleado/portalEmpleado');
    }

    // [GET] perfilEmpleadoVista: Llamamos a la vista del perfil del empleado //  
    public function perfilEmpleadoVista()
    {
        $Dni = $_SESSION['Dni'];

        $usuarioCompleto = $this->authModel->obtener_usuario_completo($Dni);

        // Inicializamos el arreglo de datos para pasar a la vista
        $data = ['usuario' => $usuarioCompleto];

        $this->view('pages/empleado/perfil/empleado_perfil', $data);
    }

    // [GET] editarClaveVista: Llamamos a la vista para editar la clave //  
    public function editarClaveVista()
    {
        $data = [
            'error_cambio_clave' => '',
            'exito_cambio_clave' => '',
        ];
        $this->view('pages/empleado/clave/editar_clave', $data);
    }

    // [POST] editarClaveAction: Llamamos a la acción para editar la clave //  
    public function editarClaveAction()
    {
        $Dni = $_SESSION['Dni'];

        $usuarioCompleto = $this->authModel->obtener_usuario_completo($Dni);

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            // Sanitizar y almacenar los datos del formulario
            $data = [
                'pass_antigua' => trim($_POST['old_password']),
                'pass_nueva' => trim($_POST['new_password']),
                'pass_nueva_confirmacion' => trim($_POST['confirm_password']),
                'error_cambio_clave' => '',
                'exito_cambio_clave' => ''
            ];

            // Validaciones y lógica de cambio de clave (igual al ejemplo anterior)
            if ($data['pass_antigua'] != $usuarioCompleto->pass) {
                $data['error_cambio_clave'] = 'La clave actual es incorrecta';
            } elseif (strlen($data['pass_nueva']) < 8) {
                $data['error_cambio_clave'] = 'La nueva contraseña debe tener al menos 8 caracteres';
            } elseif ($data['pass_nueva'] != $data['pass_nueva_confirmacion']) {
                $data['error_cambio_clave'] = 'No coinciden las nuevas claves';
            } else {
                if ($this->authModel->change_pass($data['pass_nueva'], $usuarioCompleto->id_usuario)) {
                    $data['exito_cambio_clave'] = 'Cambio de clave exitoso';
                } else {
                    $data['error_cambio_clave'] = 'No se pudo modificar la clave';
                }
            }

            $this->view('pages/empleado/clave/editar_clave', $data);
        }
    }

    // [GET] editarPerfilVista: Llamamos a la vista para editar el perfil del empleado //  
    public function editarPerfilVista()
    {
        $Dni = $_SESSION['Dni'];

        $usuarioCompleto = $this->authModel->obtener_usuario_completo($Dni);

        $data = [
            'error_editar_perfil' => '',
            'exito_editar_perfil' => '',
            'empleado' => null
        
        ];

        $data['empleado'] = $usuarioCompleto;

        $this->view('pages/empleado/perfil/editar_perfil', $data);
        var_dump($_SESSION['Dni']);

    }

    // [POST] editarPerfilAction: Función para realizar la acción de editar el perfil //  
    public function editarPerfilAction()
{
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $data = [
            'error_editar_perfil' => '',
            'exito_editar_perfil' => ''
        ];

        $Dni = $_SESSION['Dni'];
        $usuarioCompleto = $this->authModel->obtener_usuario_completo($Dni);

        // Recoger los datos del formulario
        $IdEmpleado = $usuarioCompleto->IdEmpleado;
        $Nombre = $_POST['Nombre'] ?? '';
        $Apellido = $_POST['Apellido'] ?? '';
        $Puesto = $_POST['Puesto'] ?? '';
        $email = $_POST['email_empleado'] ?? '';
        $Sueldo = $_POST['Sueldo'] ?? null;

        // Verificar si el email ya está registrado
        if ($this->EmpleadoModel->verificarEmailExistente($email, $Dni)) {
            $data['error_editar_perfil'] = 'El correo electrónico ya está registrado.';
        } else {
            // Aquí deberías usar las variables con el nombre correcto
            if ($this->EmpleadoModel->editarEmpleado($IdEmpleado, $Nombre, $Apellido, $Sueldo, $email)) {
                $data['exito_editar_perfil'] = 'Perfil actualizado correctamente.';
                $_POST['Nombre'] = '';
                $_POST['Apellido'] = '';
                $_POST['email_empleado'] = '';
                $_POST['sueldo'] = '';
            } else {
                $data['error_editar_perfil'] = $this->EmpleadoModel->getMensajeError();
            }
        }
    }

    $data['empleado'] = $usuarioCompleto;
    $this->view('pages/empleado/perfil/editar_perfil', $data);
}

    

    // Método para obtener áreas o categorías del empleado
    public function getAreasEmpleado()
    {
        $idEmpleado = $_SESSION['id_empleado'];

        // Obtener las áreas asociadas al empleado
        $areas = $this->empleadoModel->obtenerAreasPorEmpleado($idEmpleado);

        $data = [
            'areas' => $areas,
        ];

        $this->view('pages/empleado/areas/ver_areas', $data);
    }

    // Listar vacaciones por empleado
    public function listarVacacionesEmpleado()
    {
        $idEmpleado = $_SESSION['IdUsuario'];
        
        // Obtener las vacaciones asociadas al empleado
        $vacaciones = $this->VacacionesModel->buscar_vacaciones_por_empleado($idEmpleado);

        $data = [
            'vacaciones' => $vacaciones,
        ];

        $this->view('pages/empleado/vacaciones/listar', $data);
    }

    
    // Listar vacaciones por empleado
    public function solicitarVacaciones()
    {
        $this->view('pages/empleado/vacaciones/solicitar');
    }

    public function altaVacaciones() {
        $idEmpleado = $_SESSION['IdUsuario'];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'IdEmpleado' => $idEmpleado,
                'fecha_inicio' => trim($_POST['fecha-inicio']),
                'fecha_fin' => trim($_POST['fecha-fin']),
                'motivo' => trim($_POST['motivo']),
                'error_crear_vacacion' => ''
            ];

            // Falta validar formulario, campos vacios, fechas, etc.

            // Verificar si el nombre del área ya existe
            if ($this->VacacionesModel->validarVacacionesPosibles($data['fecha_inicio'], $data['fecha_fin'])) {
                $data['error_crear_area'] = "Ya existen dos vacaciones solicitadas en este periodo, solicite nuevas fechas";
                $this->view('pages/empleado/vacaciones/solicitar', $data);
            }

            // Crear vacaciones
            if (!$this->VacacionesModel->altaVacaciones($data)) {
                $data['error_crear_area'] = $this->areaModel->getMensajeError();
                return $this->view('pages/empleado/vacaciones/solicitar', $data);
            }

                // Obtener las vacaciones asociadas al empleado
            $vacaciones = $this->VacacionesModel->buscar_vacaciones_por_empleado($idEmpleado);

            $data = [
                'vacaciones' => $vacaciones,
                'mensaje' => "Vacaciones creados exitosamente"
            ];

            
            $this->view('pages/empleado/vacaciones/listar', $data);

        }
    }

    // Listar beneficios activos
    public function listarBeneficiosEmpleado()
    {
        $beneficios = $this->beneficioModel->obtener_beneficios_activos();
        $this->view('pages/empleado/beneficios/listar', ['beneficios' => $beneficios]);
    }
}
