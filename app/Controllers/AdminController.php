<?php
class AdminController extends BaseController
{
 
    private $areaModel;
    private $beneficioModel;
    private $categoriaModel;
    private $vacacionesModel;
    private $EmpleadoModel;
    private $authModel;

    public function __construct()
    {
        $this->areaModel = $this->model('AreaModel');
        $this->categoriaModel = $this->model('CategoriaModel');
        $this->beneficioModel = $this->model('BeneficioModel');
        $this->vacacionesModel = $this->model('VacacionesModel');
        $this->empleadoModel = $this->model('EmpleadoModel');
    }

    public function index() {
        $this->view('pages/admin/portalAdmin');
    }


    //--------------------ABM ÁREAS----------------------------//

    public function abmAreas()
    {
        $areas = $this->areaModel->obtener_areas_activas();
        $this->view('pages/admin/areas/abm_areas', ['areas' => $areas]);
    }

    public function abmAreasInactivas()
    {
        $areas = $this->areaModel->obtener_areas_inactivas();
        $this->view('pages/admin/areas/abm_areas_inactivas', ['areas' => $areas]);
    }

    public function abmAreasTodas()
    {
        $areas = $this->areaModel->obtener_areas_todas();
        $this->view('pages/admin/areas/abm_areas_todas', ['areas' => $areas]);
    }

    public function altaAreasVista()
    {
        $this->view('pages/admin/areas/alta_areas');
    }

    public function altaAreaAction()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'NombreArea' => trim($_POST['nombre-area']),
                'responsableDeArea' => trim($_POST['responsable-de-area']),
                'descripcion' => trim($_POST['descripcion-area']),
                'error_crear_area' => ''
            ];

            // Verificar si el nombre del área ya existe
            if ($this->areaModel->buscar_area_por_nombre($data['NombreArea'])) {
                $data['error_crear_area'] = "El área con el nombre '{$data['NombreArea']}' ya existe.";
                $this->view('pages/admin/areas/alta_areas', $data);
            } else {
                // Crear área si no existe
                if (!$this->areaModel->crear_area($data)) {
                    $data['error_crear_area'] = $this->areaModel->getMensajeError();
                    $this->view('pages/admin/areas/alta_areas', $data);
                } else {
                    $areas = $this->areaModel->obtener_areas_activas();
                    $mensaje = "El área fue agregada exitosamente.";
                    $this->view('pages/admin/areas/abm_areas', ['areas' => $areas, 'mensaje' => $mensaje]);
                }
            }
        } else {
            $this->view('pages/admin/areas/alta_areas');
        }
    }

    public function modificarAreaAction()
    {
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'NombreArea' => trim($_POST['nombre-area']),
                'descripcion' => trim($_POST['descripcion-area']),
                'responsableDeArea' => trim($_POST['responsable-area']),
                'IdArea' => trim($_POST['IdArea']),
                'error_modificar_area' => ''
            ];
            // Verificar si ya existe un área con ese nombre
            $buscarArea = $this->areaModel->buscar_area_por_nombre($data['NombreArea']);
            
            $test = $buscarArea->IdArea;
            if ($buscarArea && $buscarArea->IdArea != trim($_POST['IdArea'])) {
                $data['error_modificar_area'] = "El área con el nombre '{$data['NombreArea']}' ya existe.";
            
                $this->view('pages/admin/areas/modificar_areas', $data);
            } else {
                // Modificar área si el nombre no existe
                if (!$this->areaModel->editar_area($data)) {
                    $data['error_modificar_area'] = $this->areaModel->getMensajeError();
                    $this->view('pages/admin/areas/modificar_areas', $data);
                } else {
                
                    $areas = $this->areaModel->obtener_areas_activas();
                    $mensaje = "Área con el nombre '{$data['NombreArea']}' editada correctamente.";
                    $this->view('pages/admin/areas/abm_areas', ['areas' => $areas, 'mensaje' => $mensaje]);
                }
            }
        } else {
            $this->view('pages/admin/areas/modificar_areas');
        }
    }

    //GET
    public function modificarAreaVista($IdArea = null, $mensaje = '')
    {
        // Inicializamos el arreglo de datos para pasar a la vista
        $data = [
            'IdArea' => null,
            'mensaje' => $mensaje
        ];

        // Si se proporciona un ID de área, intentamos obtener el área
        if ($IdArea) {
            $area = $this->areaModel->buscar_area_por_id($IdArea);

            if ($area) {
                // Cargar el área encontrada en los datos a enviar a la vista
                $data['area'] = $area;
            } else {
                // Si el área no existe, cargar un mensaje de error
                $data['mensaje'] = "El área con ID $IdArea no se encontró.";
            }
        }

        // Cargar la vista de modificación de áreas con los datos del área y mensaje
        $this->view('pages/admin/areas/modificar_areas', $data);
    }

    public function bajarArea($IdArea = null)
    {
        $mensaje = '';

        if ($IdArea) {
            if (!$this->areaModel->eliminar_area($IdArea)) {
                $mensaje = $this->areaModel->getMensajeError();
            } else {
                $mensaje = "Área con ID $IdArea ha sido dada de baja.";
            }
        } else {
            $mensaje = "No se proporcionó un ID de área válido.";
        }

        $areas = $this->areaModel->obtener_areas_activas();
        $this->view('pages/admin/areas/abm_areas', ['areas' => $areas, 'mensaje' => $mensaje]);
    }

    public function subirArea($IdArea = null)
    {
        $mensaje = '';

        if ($IdArea) {
            if (!$this->areaModel->subir_area($IdArea)) {
                $mensaje = $this->areaModel->getMensajeError();
            } else {
                $mensaje = "Área con ID $IdArea ha sido dada de alta nuevamente.";
            }
        } else {
            $mensaje = "No se proporcionó un ID de área válido.";
        }

        $areas = $this->areaModel->obtener_areas_activas();
        $this->view('pages/admin/areas/abm_areas', ['areas' => $areas, 'mensaje' => $mensaje]);
    }



                // ---- Métodos para el ABM de Categorías ---- //







    public function abmCategorias() {
        $categorias = $this->categoriaModel->obtener_Categorias_Activas();
        $this->view('pages/admin/categorias/abm_categorias', ['categorias' => $categorias]);
    }

    public function abmCategoriasInactivas() {
        $categorias = $this->categoriaModel->obtener_Categorias_Inactivas();
        $this->view('pages/admin/categorias/abm_categorias_inactivas', ['categorias' => $categorias]);
    }

    public function abmCategoriasTodas() {
        $categorias = $this->categoriaModel->obtener_Categorias_Todas();
        $this->view('pages/admin/categorias/abm_categorias_todas', ['categorias' => $categorias]);
    }

    public function altaCategoriaVista() {
        $this->view('pages/admin/categorias/alta_categorias');
    }

    public function altaCategoriaAction() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'NombreCategoria' => trim($_POST['nombre-categoria']),
                'descripcion_categoria' => trim($_POST['descripcion-categoria']),
                'error_crear_categoria' => ''
            ];

            if (!$this->categoriaModel->crearCategoria($data)) {
                $data['error_crear_categoria'] = $this->categoriaModel->getMensajeError();
                $this->view('pages/admin/categorias/alta_categorias', $data);
            } else {
                $categorias = $this->categoriaModel->obtenerCategoriasActivas();
                $mensaje = "La categoría fue agregada exitosamente.";
                $this->view('pages/admin/categorias/abm_categorias', [
                    'categorias' => $categorias,
                    'mensaje' => $mensaje
                ]);
            }
        } else {
            $this->view('pages/admin/categorias/alta_categorias');
        }
    }

    public function modificarCategoriaAction() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'id' => trim($_POST['id']),
                'NombreCategoria' => trim($_POST['nombre']),
                'descripcion_categoria' => trim($_POST['descripcion-categoria']),
                'error_modificar_categoria' => ''
            ];

            if (!$this->categoriaModel->modificarCategoria($data)) {
                $data['error_modificar_categoria'] = $this->categoriaModel->getMensajeError();
                $this->view('pages/admin/categorias/modificar_categorias', $data);
            } else {
                $categorias = $this->categoriaModel->obtenerCategoriasActivas();
                $mensaje = "Categoría con ID {$data['id']} editada correctamente.";
                $this->view('pages/admin/categorias/abm_categorias', [
                    'categorias' => $categorias,
                    'mensaje' => $mensaje
                ]);
            }
        } else {
            $this->view('pages/admin/categorias/modificar_categorias');
        }
    }

    public function modificarCategoriaVista($id = null, $mensaje = '') {
        $data = ['categoria' => null, 'mensaje' => $mensaje];
        if ($id) {
            $categoria = $this->categoriaModel->buscarCategoriaPorId($id);
            if ($categoria) {
                $data['categoria'] = $categoria;
            } else {
                $data['mensaje'] = "La categoría con ID $id no se encontró.";
            }
        }
        $this->view('pages/admin/categorias/modificar_categorias', $data);
    }

    public function bajaCategoria($id = null) {
        $mensaje = '';
        if ($id) {
            if (!$this->categoriaModel->eliminarCategoria($id)) {
                $mensaje = $this->categoriaModel->getMensajeError();
            } else {
                $mensaje = "Categoría con ID $id ha sido dada de baja.";
            }
        } else {
            $mensaje = "No se proporcionó un ID válido.";
        }
        $categorias = $this->categoriaModel->obtener_Categorias_Activas();
        $this->view('pages/admin/categorias/abm_categorias', [
            'categorias' => $categorias,
            'mensaje' => $mensaje
        ]);
    }

    public function altaCategoria($id = null) {
        $mensaje = '';
        if ($id) {
            if (!$this->categoriaModel->reactivarCategoria($id)) {
                $mensaje = $this->categoriaModel->getMensajeError();
            } else {
                $mensaje = "Categoría con ID $id ha sido activada nuevamente.";
            }
        } else {
            $mensaje = "No se proporcionó un ID válido.";
        }
        $categorias = $this->categoriaModel->obtener_Categorias_Activas();
        $this->view('pages/admin/categorias/abm_categorias', [
            'categorias' => $categorias,
            'mensaje' => $mensaje
        ]);

    }




        //--------------- Método para mostrar la vista del ABM de beneficios activos-----------------//




    public function abmBeneficios()
    {
        $beneficios = $this->beneficioModel->obtener_beneficios_activos();
        $this->view('pages/admin/beneficios/abm_beneficios', ['beneficios' => $beneficios]);
    }

    public function abmBeneficiosInactivos()
    {
        $beneficios = $this->beneficioModel->obtener_beneficios_inactivos();
        $this->view('pages/admin/beneficios/abm_beneficios_inactivos', ['beneficios' => $beneficios]);
    }

    public function abmBeneficiosTodos()
    {
        $beneficios = $this->beneficioModel->obtener_beneficios_todos();
        $this->view('pages/admin/beneficios/abm_beneficios_todos', ['beneficios' => $beneficios]);
    }

    public function altaBeneficioVista()
    {
        $this->view('pages/admin/beneficios/alta_beneficios');
    }
    public function altaBeneficioAction()
{
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Recoger los datos del formulario
        $data = [
            'beneficio' => trim($_POST['nombre-beneficio']),
            'descripcion' => trim($_POST['descripcion-beneficio']),
            'error_crear_beneficio' => ''
        ];

        // Verificar si el beneficio con ese nombre ya existe
        if ($this->beneficioModel->buscar_beneficio_por_nombre($data['beneficio'])) { // Aquí debe ser 'beneficio', no 'Beneficio'
            $data['error_crear_beneficio'] = "El beneficio con el nombre '{$data['beneficio']}' ya existe."; // Igual aquí
            $this->view('pages/admin/beneficios/alta_beneficios', $data);
        } else {
            // Crear el beneficio si no existe
            if (!$this->beneficioModel->crear_beneficio($data)) {
                $data['error_crear_beneficio'] = $this->beneficioModel->getMensajeError();
                $this->view('pages/admin/beneficios/alta_beneficios', $data);
            } else {
                // Obtener los beneficios activos y mostrar un mensaje de éxito
                $beneficios = $this->beneficioModel->obtener_beneficios_activos();
                $mensaje = "El beneficio fue agregado exitosamente.";
                $this->view('pages/admin/beneficios/abm_beneficios', ['beneficios' => $beneficios, 'mensaje' => $mensaje]);
            }
        }
    } else {
        // Mostrar el formulario de alta de beneficio si no es una solicitud POST
        $this->view('pages/admin/beneficios/alta_beneficios');
    }
}



    public function modificarBeneficioAction() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $data = [
                'Beneficio' => trim($_POST['nombre-beneficio']),
                'IdBeneficio' => trim($_POST['Id-Beneficio']),
                'descripcion_beneficio' => trim($_POST['descripcion-beneficio']),
                'error_modificar_beneficio' => '',
            ];
    
            $buscarBeneficio = $this->beneficioModel->buscar_beneficio_por_nombre($data['Beneficio']);
            // Verificar si ya existe un beneficio con ese nombre
            if ( $buscarBeneficio && $buscarBeneficio->IdBeneficio != $data['IdBeneficio']) { 
                $data['error_modificar_beneficio'] = "El beneficio con el nombre '{$data['Beneficio']}' ya existe.";
                $this->view('pages/admin/beneficios/modificar_beneficios', $data);
            } else {
                // Modificar beneficio si el nombre no existe
                if (!$this->beneficioModel->editar_beneficio($data)) {
                    $data['error_modificar_beneficio'] = $this->beneficioModel->getMensajeError();
                    print_r($this->beneficioModel->getMensajeError());
                    $this->view('pages/admin/beneficios/modificar_beneficios', $data);
                } else {
                    $beneficios = $this->beneficioModel->obtener_beneficios_activos();
                    $mensaje = "Beneficio con el nombre '{$data['Beneficio']}' editado correctamente.";
                    $this->view('pages/admin/beneficios/abm_beneficios', ['beneficios' => $beneficios, 'mensaje' => $mensaje]);
                }
            }
        } else {
    
                $this->view('pages/admin/beneficios/modificar_beneficios', $data);
            }
    }
    
    

  
    


   // GET
    public function modificarBeneficioVista($IdBeneficio = null, $mensaje = '')
    {
        // Inicializamos el arreglo de datos para pasar a la vista
        $data = [
            'IdBeneficio' => $IdBeneficio,
            'mensaje' => $mensaje
        ];

        // Si se proporciona un ID de beneficio, intentamos obtener el beneficio
        if ($IdBeneficio) {
            $beneficio = $this->beneficioModel->buscar_beneficio_por_id($IdBeneficio);

            if ($beneficio) {
                // Cargar el beneficio encontrado en los datos a enviar a la vista
                $data['beneficio'] = $beneficio;
            } else {
                // Si el beneficio no existe, cargar un mensaje de error
                $data['mensaje'] = "El beneficio con ID $IdBeneficio no se encontró.";
            }
        }

        // Cargar la vista de modificación de beneficios con los datos del beneficio y mensaje
        $this->view('pages/admin/beneficios/modificar_beneficios', $data);
    }

    public function bajarBeneficio($id_beneficio = null)
    {
        $mensaje = '';

        if ($id_beneficio) {
            if (!$this->beneficioModel->eliminar_beneficio($id_beneficio)) {
                $mensaje = $this->beneficioModel->getMensajeError();
            } else {
                $mensaje = "Beneficio con ID $id_beneficio ha sido dado de baja.";
            }
        } else {
            $mensaje = "No se proporcionó un ID de beneficio válido.";
        }

        $beneficios = $this->beneficioModel->obtener_beneficios_activos();
        $this->view('pages/admin/beneficios/abm_beneficios', ['beneficios' => $beneficios, 'mensaje' => $mensaje]);
    }

    public function subirBeneficio($id_beneficio = null)
    {
        $mensaje = '';

        if ($id_beneficio) {
            if (!$this->beneficioModel->subir_beneficio($id_beneficio)) {
                $mensaje = $this->beneficioModel->getMensajeError();
            } else {
                $mensaje = "Beneficio con ID $id_beneficio ha sido dado de alta nuevamente.";
            }
        } else {
            $mensaje = "No se proporcionó un ID de beneficio válido.";
        }

        $beneficios = $this->beneficioModel->obtener_beneficios_activos();
        $this->view('pages/admin/beneficios/abm_beneficios', ['beneficios' => $beneficios, 'mensaje' => $mensaje]);
    }

                    // --- Método para mostrar la vista del ABM de vacaciones activas ---





    public function abmVacaciones()
    {
        $vacaciones = $this->vacacionesModel->obtener_vacaciones_activas();
        $this->view('pages/admin/vacaciones/listar', ['vacaciones' => $vacaciones]);
    }

    // --- Método para mostrar la vista del ABM de vacaciones inactivas ---
    public function abmVacacionesInactivas()
    {
        $vacaciones = $this->vacacionesModel->obtener_vacaciones_inactivas();
        $this->view('pages/admin/vacaciones/abm_vacaciones_inactivas', ['vacaciones' => $vacaciones]);
    }

    // --- Método para mostrar la vista del ABM de todas las vacaciones (activas e inactivas) ---
    public function abmVacacionesTodas()
    {
        $vacaciones = $this->vacacionesModel->obtener_vacaciones_todas();
        $this->view('pages/admin/vacaciones/abm_vacaciones_todas', ['vacaciones' => $vacaciones]);
    }

    // --- Método para mostrar la vista de alta de vacaciones ---
    public function altaVacacionesVista()
    {
        $this->view('pages/admin/vacaciones/alta_vacaciones');
    }

    public function altaVacacionesAction()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'IdVacacionesEmpleado' => trim($_POST['id-empleado']),
                'fechaInicio' => trim($_POST['fecha-inicio']),
                'fechaFin' => trim($_POST['fecha-fin']),
                'error_crear_vacaciones' => ''
            ];

            if (!$this->vacacionesModel->crear_vacaciones($data)) {
                $data['error_crear_vacaciones'] = $this->vacacionesModel->getMensajeError();
                $this->view('pages/admin/vacaciones/alta_vacaciones', $data);
            } else {
                $vacaciones = $this->vacacionesModel->obtener_vacaciones_activas();
                $mensaje = "Las vacaciones fueron agregadas exitosamente.";
                $this->view('pages/admin/vacaciones/abm_vacaciones', ['vacaciones' => $vacaciones, 'mensaje' => $mensaje]);
            }
        } else {
            $this->view('pages/admin/vacaciones/alta_vacaciones');
        }
    }

    public function modificarVacacionesAction()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'idVacacion' => trim($_POST['id-vacacion']),
                'fechaInicio' => trim($_POST['fecha-inicio']),
                'fechaFin' => trim($_POST['fecha-fin']),
                'error_modificar_vacaciones' => ''
            ];

            if (!$this->vacacionesModel->editar_vacaciones($data)) {
                $data['error_modificar_vacaciones'] = $this->vacacionesModel->getMensajeError();
                $this->view('pages/admin/vacaciones/modificar_vacaciones', $data);
            } else {
                $vacaciones = $this->vacacionesModel->obtener_vacaciones_activas();
                $mensaje = "Vacaciones con ID " . htmlspecialchars($data['idVacacion']) . " editadas correctamente.";
                $this->view('pages/admin/vacaciones/abm_vacaciones', ['vacaciones' => $vacaciones, 'mensaje' => $mensaje]);
            }
        } else {
            $this->view('pages/admin/vacaciones/modificar_vacaciones');
        }
    }

    public function modificarVacacionesVista($id_vacacion = null, $mensaje = '')
    {
        $data = ['vacacion' => null, 'mensaje' => $mensaje];

        if ($id_vacacion) {
            $vacacion = $this->vacacionesModel->buscar_vacacion_por_id($id_vacacion);
            $data['vacacion'] = $vacacion ? $vacacion : null;
            $data['mensaje'] = $vacacion ? $mensaje : "La solicitud de vacaciones con ID $id_vacacion no se encontró.";
        }

        $this->view('pages/admin/vacaciones/modificar_vacaciones', $data);
    }

    public function eliminarVacaciones($id_vacacion = null)
    {
        $mensaje = '';

        if ($id_vacacion) {
            if (!$this->vacacionesModel->eliminar_vacaciones($id_vacacion)) {
                $mensaje = $this->vacacionesModel->getMensajeError();
            } else {
                $mensaje = "Vacaciones con ID $id_vacacion han sido dadas de baja.";
            }
        } else {
            $mensaje = "No se proporcionó un ID de vacaciones válido.";
        }

        $vacaciones = $this->vacacionesModel->obtener_vacaciones_activas();
        $this->view('pages/admin/vacaciones/abm_vacaciones', ['vacaciones' => $vacaciones, 'mensaje' => $mensaje]);
    }

    public function reactivarVacaciones($id_vacacion = null)
    {
        $mensaje = '';

        if ($id_vacacion) {
            if (!$this->vacacionesModel->reactivar_vacaciones($id_vacacion)) {
                $mensaje = $this->vacacionesModel->getMensajeError();
            } else {
                $mensaje = "Vacaciones con ID $id_vacacion han sido reactivadas.";
            }
        } else {
            $mensaje = "No se proporcionó un ID de vacaciones válido.";
        }

        $vacaciones = $this->vacacionesModel->obtener_vacaciones_activas();
        $this->view('pages/admin/vacaciones/abm_vacaciones', ['vacaciones' => $vacaciones, 'mensaje' => $mensaje]);
    }

    public function vacacionesAprobar($id_vacacion = null)
    {
        $mensaje = '';

        if ($id_vacacion) {
            if (!$this->vacacionesModel->aprobar($id_vacacion)) {
                $mensaje = $this->vacacionesModel->getMensajeError();
            } else {
                $mensaje = "Vacaciones con ID $id_vacacion han sido aprobada.";
            }
        } else {
            $mensaje = "No se proporcionó un ID de vacaciones válido.";
        }

        $vacaciones = $this->vacacionesModel->obtener_vacaciones_activas();
        $this->view('pages/admin/vacaciones/listar', ['vacaciones' => $vacaciones]);
    }

    public function vacacionesCancelar($id_vacacion = null)
    {
        $mensaje = '';

        if ($id_vacacion) {
            if (!$this->vacacionesModel->cancelar($id_vacacion)) {
                $mensaje = $this->vacacionesModel->getMensajeError();
            } else {
                $mensaje = "Vacaciones con ID $id_vacacion han sido cancelada.";
            }
        } else {
            $mensaje = "No se proporcionó un ID de vacaciones válido.";
        }

        $vacaciones = $this->vacacionesModel->obtener_vacaciones_activas();
        $this->view('pages/admin/vacaciones/listar', ['vacaciones' => $vacaciones]);
    }

    
    /*** Vista empleados ADMIN ***/

    // Listar empleados
    public function listarEmpleados() {
        $empleados = $this->empleadoModel->obtenerTodosEmpleados();
        $this->view('pages/admin/empleados/listar', ['empleados' => $empleados]);
    }

    // Mostrar formulario de alta de empleados
    public function altaEmpleado() {
        return $this->view('pages/admin/empleados/alta_empleado');
    }

    public function crearEmpleado() {
        $idEmpleado = $_SESSION['IdUsuario'];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            print_r($_POST);
            $data = [
                'IdArea' => trim($_POST['area']),
                'Nombre' => trim($_POST['mombre']),
                'Apellido' => trim($_POST['apellido']),
                'Sueldo' => trim($_POST['sueldo']),
                'Puesto' => trim($_POST['puesto']),
                'Dni' => trim($_POST['dni']),
                'email_empleado' => trim($_POST['email_empleado']),
                'error_crear_empleado' => ''
            ];

            // Verificar si el empleado ya existe    
            if($this->empleadoModel->buscarEmpleadoPorDni($_POST['dni'])) {
                $data['error_crear_empleado'] = "Ya existe un usuario con el DNI utilizado";
                return $this->view('pages/admin/empleados/alta_empleado', $data);
            }

            // Crear usuario
            if (!$this->empleadoModel->crearEmpleado($data)) {
                $data['error_crear_empleado'] = $this->areaModel->getMensajeError();;
                return $this->view('pages/empleado/vacaciones/solicitar', $data);
            }

            $empleados = $this->empleadoModel->obtenerTodosEmpleados();

            // Obtener las vacaciones asociadas al empleado
            $dataVista = [
                'empleados' => $empleados,
                'mensaje' => "Empleado creado exitosamente"
            ];

            
            $this->view('pages/admin/empleados/listar', $dataVista);

        }
    }

    public function modificarEmpleado($idEmpleado) {
        $empleado = $this->empleadoModel->buscarEmpleadoPorId($idEmpleado);

        $data = [
            'empleado' => $empleado,
            'error_crear_empleado' => ''
        ];

        return $this->view('pages/admin/empleados/modificar_empleado', $data);
    }

    public function editarEmpleado() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Editar empleado
            if (!$this->empleadoModel->editarEmpleado($_POST['idEmpleado'], $_POST['mombre'], $_POST['apellido'], $_POST['sueldo'], $_POST['puesto'], $_POST['area'])) {
                $data['error_crear_empleado'] = $this->areaModel->getMensajeError();;
                return $this->view('pages/empleado/vacaciones/solicitar', $data);
            }

            $empleados = $this->empleadoModel->obtenerTodosEmpleados();

            // Obtener las vacaciones asociadas al empleado
            $dataVista = [
                'empleados' => $empleados,
                'mensaje' => "Empleado editado exitosamente"
            ];

            
            $this->view('pages/admin/empleados/listar', $dataVista);

        }
    }
}
    