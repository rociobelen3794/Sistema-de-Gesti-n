<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Condiciones del Servicio</title>
    <link rel="stylesheet" href="path/to/tu/estilo.css"> <!-- Si tienes un archivo CSS -->
    <style>
        /* Estilo para el fondo */
        body {
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.7)), url('<?php echo RUTA_URL; ?>/public/img/diaguita-paisaje.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
            color: white;
            overflow-x: hidden;
        }

        /* Efecto Glass para el fondo */
        header, footer, main, section {
            background: rgba(255, 255, 255, 0.1); /* Fondo semitransparente */
            backdrop-filter: blur(15px); /* Filtro para crear el efecto de vidrio */
            border-radius: 10px; /* Bordes redondeados */
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        header, footer {
            text-align: center;
        }

        h1, h2 {
            font-size: 2.5em;
            margin-bottom: 10px;
            font-weight: 600;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.7); /* Sombra para mejorar visibilidad */
        }

        p {
            line-height: 1.8;
            font-size: 1.1em;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.7); /* Sombra suave para los párrafos */
        }

        /* Estilo para las listas */
        ul {
            margin-top: 0;
        }

        ul li {
            margin-bottom: 8px;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.7); /* Sombra suave para las listas */
        }

        /* Asegurar que los elementos principales dentro de "main" tengan buena visibilidad */
        main {
            width: 90%;
            max-width: 900px;
            margin: 20px auto;
        }

        /* Agregar márgenes para las secciones */
        section {
            margin-bottom: 20px;
        }

        footer p {
            font-size: 0.9em;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.7); /* Sombra para el texto del footer */
        }

        /* Estilo para el botón gris */
        .button {
            background: linear-gradient(45deg, #A9A9A9, #D3D3D3); /* Gradiente gris */
            color: white;
            padding: 14px 32px;
            font-size: 1.2em;
            border: none;
            border-radius: 50px; /* Bordes redondeados para un toque elegante */
            text-decoration: none;
            cursor: pointer;
            display: inline-block;
            margin-top: 20px;
            text-align: center;
            transition: all 0.3s ease; /* Animación de transición suave */
            position: relative;
            left: 50%;
            transform: translateX(-50%); /* Centrar el botón */
        }

        .button:hover {
            color: black; /* Solo cambiamos el color del texto a negro */
        }

        .button:active {
            transform: translateY(0); /* Volver a la posición original al hacer clic */
            box-shadow: none; /* Eliminar sombra al hacer clic */
        }
    </style>
</head>
<body>
    <header>
        <h1>Condiciones del Servicio</h1>
    </header>
    
    <main>
        <section>
            <h2>1. Aceptación de las Condiciones</h2>
            <p>Al acceder y utilizar los servicios proporcionados por Gestión Recursos Humanos S.A. (en adelante "la Empresa"), el usuario (en adelante "el Usuario") acepta cumplir con estas Condiciones del Servicio y cualquier política adicional que se derive del uso de la plataforma. Si el Usuario no está de acuerdo con alguna de estas condiciones, no debe usar los servicios de la Empresa.</p>
        </section>

        <section>
            <h2>2. Descripción de los Servicios</h2>
            <p>La Empresa proporciona una plataforma destinada a la gestión de recursos humanos, que incluye pero no se limita a: la administración de empleados, la solicitud de vacaciones, la gestión de beneficios, y el acceso a información sobre el personal.</p>
        </section>

        <section>
            <h2>3. Acceso y Uso del Servicio</h2>
            <p>Para acceder a los servicios, el Usuario debe ser mayor de edad y cumplir con los requisitos establecidos por la Empresa, como la creación de una cuenta de usuario. La Empresa se reserva el derecho de suspender o cancelar cuentas por cualquier uso inapropiado de los servicios.</p>
        </section>

        <section>
            <h2>4. Responsabilidades del Usuario</h2>
            <p>El Usuario es responsable de:</p>
            <ul>
                <li>Proveer información veraz y completa al registrarse.</li>
                <li>Mantener la confidencialidad de su contraseña y otros datos de acceso.</li>
                <li>No utilizar la plataforma para fines ilegales o prohibidos por estas condiciones.</li>
                <li>Informar inmediatamente a la Empresa sobre cualquier acceso no autorizado a su cuenta.</li>
            </ul>
        </section>

        <section>
            <h2>5. Propiedad Intelectual</h2>
            <p>Todo el contenido disponible en la plataforma, incluyendo texto, gráficos, logotipos, imágenes, y software, es propiedad de Gestión Recursos Humanos S.A. o sus licenciantes. Queda prohibido el uso no autorizado de estos materiales.</p>
        </section>

        <section>
            <h2>6. Privacidad y Protección de Datos</h2>
            <p>La Empresa se compromete a proteger la privacidad y seguridad de los datos del Usuario. El tratamiento de datos personales se realiza de acuerdo con la Política de Privacidad disponible en el sitio web de la Empresa.</p>
        </section>

        <section>
            <h2>7. Modificaciones a las Condiciones del Servicio</h2>
            <p>La Empresa se reserva el derecho de modificar estas Condiciones del Servicio en cualquier momento. Las modificaciones serán notificadas al Usuario mediante un aviso en la plataforma o por correo electrónico. El uso continuado de los servicios después de dichos cambios implica la aceptación de las nuevas condiciones.</p>
        </section>

        <section>
            <h2>8. Limitación de Responsabilidad</h2>
            <p>La Empresa no será responsable por daños indirectos, incidentales, especiales o punitivos que surjan del uso de la plataforma, incluyendo pero no limitado a la pérdida de datos, ingresos o beneficios.</p>
        </section>

        <section>
            <h2>9. Terminación</h2>
            <p>La Empresa puede suspender o cancelar el acceso del Usuario a los servicios en cualquier momento si se considera que el Usuario ha incumplido con estas Condiciones del Servicio.</p>
        </section>

        <section>
            <div class="form">
                <a href="tu_enlace_a_aceptar.php" class="button">Volver a Inicio</a> <!-- Aquí va el enlace de aceptación -->
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2024 Gestión Recursos Humanos S.A. - Todos los derechos reservados.</p>
    </footer>
</body>
</html>
