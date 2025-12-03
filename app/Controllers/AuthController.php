<?php
class AuthController extends BaseController
{
    private $authModel;

    public function __construct()
    {
        $this->authModel = $this->model('AuthModel');
    }

    public function login()
    {
        $data = [
            'error_login' => '',
        ];
        $this->view('pages/index', $data); 
    }

    public function loginUsuario()
    {
        $data = [
            'Dni' => $_POST['Dni'],
            'clave_usuario' => $_POST['clave'],
        ];
    
        $usuario = $this->authModel->buscar_por_dni($data);

        if ($usuario) {
            if ($_POST['clave'] == $usuario->pass) {
                if ($usuario->user_role == 'admin') {
                    $_SESSION['IdUsuario'] = $usuario->IdUsuario;
                    $_SESSION['Dni'] = $usuario->Dni;
                    $this->view('pages/admin/portalAdmin', $data);
                } else {
                   // Obtenemos el usuario completo que está relacionado con el empleado
                    $usuarioCompleto = $this->authModel->obtener_usuario_completo($usuario->Dni);

                    // Obtenemos los datos de la sesión del usuario
                    $_SESSION['IdUsuario'] = $usuario->IdUsuario;
                    $_SESSION['Dni'] = $usuario->Dni;
                    $_SESSION['Nombre'] = $usuarioCompleto->Nombre; 
                    $_SESSION['Puesto'] = $usuarioCompleto->Puesto;
                    $this->view('pages/empleado/portalEmpleado', $data); // Cambiar la vista a 'portalEmpleado'
                }
            } else {
                $data = [
                    'error_login' => 'Contraseña incorrecta.',
                ];
    
                $this->view('pages/index', $data);
            }
        } else {
            $data = [
                'error_login' => 'DNI o contraseña incorrectos.',
            ];
            $this->view('pages/index', $data);
        }
    }
    
    

    public function reset()
    {
        $data = [
            'error_reset' => '',
        ];
        $this->view('pages/auth/reset', $data); 
    }

    public function enviar_password() {}

    public function update_pass() {}

    public function actualizar_password() {}

    public function logout()
    {
        session_unset();
        session_destroy();

        $this->view('pages/index');
    }

    public function resetPasswordAction()
    {

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            // Sanitizar y almacenar los datos del formulario
            $data = [
                'email_empleado' => trim($_POST['email']),
                'error_recupero_clave' => '',
                'exito_recupero_clave' => ''
            ];

            // Buscar el usuario asociado al mail
            $usuario = $this->authModel->buscar_por_email($data['email_empleado']);

            if (!$usuario) {

                // Si no se encuentra el usuario, mostrar error
                $data['error_recupero_clave'] = 'El correo electrónico ingresado no está registrado.';
                $this->view('pages/auth/reset', $data);

                return;
            }

            // Generar una clave temporal
            $nuevaClave = create_pass(8);

            // Intentar modificar la clave
            if (!$this->authModel->change_pass($nuevaClave, $usuario->IdUsuario)) {
                // Muestra el error si el usuario ya existe
                $data['error_recupero_clave'] = $this->authModel->getMensajeError();

                $this->view('pages/auth/reset', $data);
                return;
            } else {

                // Enviar un correo electrónico al usuario con la nueva contraseña
                $to = $data['email_empleado'];
                $subject = "Recuperación de contraseña";
                $message = "
                Hola,
                
                Tu contraseña ha sido reestablecida exitosamente. Aquí está tu nueva contraseña:
                
                Contraseña: $nuevaClave
                
                Te recomendamos cambiar tu contraseña una vez inicies sesión.
                
                Saludos,
                Equipo de Soporte.
            ";
                $headers = "From: no-reply@tu-sitio.com\r\n";
                $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

                // Enviar correo
                if (mail($to, $subject, $message, $headers)) {
                    $data['exito_recupero_clave'] = 'Recupero de clave exitoso. Revisa tu correo.';
                } else {
                    $data['error_recupero_clave'] = 'No se pudo enviar el correo con la nueva contraseña.';
                }

                // Mostrar mensajes en la vista
                $this->view('pages/auth/reset', $data);
            }
        } else {
            $data = ['error_crear_usuario' => ''];
            $data = ['exito_recupero_clave' => ''];
            $this->view('pages/auth/reset', $data);
        }
    }

}


