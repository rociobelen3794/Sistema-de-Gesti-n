<?php
include(RUTA_APP."/external/Mailer/src/PHPMailer.php");
include(RUTA_APP."/external/Mailer/src/SMTP.php");
include(RUTA_APP."/external/Mailer/src/Exception.php");
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$new_pass = create_pass(8);

// Validar correo electrónico
if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    echo "La dirección de correo electrónico no es válida.";
    exit();
}

// Cambia esta línea según tu modelo
$this->authModel->change_pass($new_pass,$_POST['email']);

$email = "rodriguezcarlos98@hotmail.com"; // Cambia esto
$pass = "159universidad"; // Cambia esto
$from_name = "RRHH";
$host = "smtp.gmail.com";
$port = 465;
$smtp_auth = true;
$smtp_secure = 'ssl';
$link = RUTA_URL."/AuthController/update_pass/";
$body = "<p>Hola,<br>
          Tu nueva contraseña para acceder a la plataforma de Recursos Humanos es: <b>{$new_pass}</b><br>
          Puedes cambiar esta contraseña en tu perfil una vez que inicies sesión.<br>
          Saludos,<br>
          El equipo de <b>Nombre de tu Empresa</b>
          </p>";

$mail = new PHPMailer();
try {
    $mail->isSMTP();
    $mail->SMTPAuth = $smtp_auth;
    $mail->Host = $host;
    $mail->Username = $email;
    $mail->Password = $pass;
    $mail->Port = $port;
    $mail->SMTPSecure = $smtp_secure;
    $mail->CharSet = 'utf-8'; 
    $mail->setFrom($email, $from_name);
    $mail->addAddress($_POST['email']);
    $mail->isHTML(true);
    $mail->Subject = 'Recuperación de Contraseña - Recursos Humanos';
    $mail->Body = $body;

    if (!$mail->send()) {
        echo "NO SE PUDO ENVIAR"; 
        die();
    }
    
    // Mensaje de éxito
    $data = [
        "mail" => "<div class='alert alert-success text-center' role='alert'>
                        Te llegará una nueva contraseña por correo.
                    </div>",
        "error_mail" =>'',
    ];
    $this->view('pages/auth/forgot-password', $data);

} catch (Exception $e) {
    echo "El mensaje no pudo ser enviado. Error de Mailer: {$mail->ErrorInfo}";
}
?>
