<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sdg RRHH</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Estilos adicionales -->
    <link href="<?php echo RUTA_URL; ?>/public/css/custom_styles.css" rel="stylesheet">
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    <!-- Imagen de fondo -->
    <div class="background-image"></div>

    <!-- Cabecera del sitio -->
    <header class="p-3 bg-dark bg-opacity-75">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center justify-content-between">
                <!-- Logo del sitio -->
                <a href="<?php echo RUTA_URL; ?>/empleadoController/index"> <img src="<?php echo RUTA_URL; ?>/public/img/loguito.png" class="bi me-2" width="40" height="32" alt="Logo"></a>

                <!-- Mensaje de bienvenida centrado (posición fija) -->
                <a href="<?php echo RUTA_URL; ?>/empleadoController/index">
                    <h1 class="title text-center mx-3 flex-grow-1 text-white">
                        Bienvenido(a) al portal de Recursos Humanos, <?php echo $_SESSION['Dni']; ?>
                    </h1>
                </a>

                <!-- Botón de cierre de sesión e ícono de engranaje -->
                <div class="d-flex align-items-center justify-content-start">
                    <button type="button" class="btn btn-warning mx-2" data-bs-toggle="modal" data-bs-target="#confirmLogoutModal">
                        <strong>Cerrar Sesión</strong>
                    </button>
                    <!-- Ícono de engranaje con el texto "Perfil" -->
                    <a href="<?php echo RUTA_URL; ?>/empleadoController/editarPerfilVista" class="btn d-flex align-items-center text-white">
                        <i class="fa-solid fa-cog fa-xl text-warning"></i>
                        <span class="ms-2 fs-5 text-white" style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-weight: bold; text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.7); transition: text-shadow 0.3s;">
                            Perfil
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Modal de confirmación de cierre de sesión -->
    <div class="modal fade" id="confirmLogoutModal" tabindex="-1" aria-labelledby="confirmLogoutModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content bg-dark bg-opacity-75">
                <div class="modal-header">
                    <h5 class="modal-title text-white" id="confirmLogoutModalLabel">¿Estás seguro de cerrar sesión?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-white">
                    <!-- Mostrar nombre del usuario -->
                    <p><?php echo $_SESSION['Dni']; ?></p>
                    <p> ¿Estás seguro de que deseas Salir?</p>
                </div>
                <div class="modal-footer">
                    <!-- Botón de Cancelar con animación -->
                    <button type="button" class="btn btn-secondary cancel-btn" data-bs-dismiss="modal" aria-label="Close">Cancelar</button>
                    <!-- Botón de Aceptar con animación -->
                    <a href="<?php echo RUTA_URL; ?>/authController/logout" class="btn btn-warning accept-btn">Aceptar</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Estilos personalizados -->
    <style>
        /* Imagen de fondo fija */
        .background-image {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('<?php echo RUTA_URL; ?>/public/img/admin.webp');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            z-index: -1;
        }

        /* Encabezado con fondo semi-transparente */
        header {
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
        }

        /* Texto del mensaje de bienvenida (posición fija) */
        .title {
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7); /* Sombra para mejor contraste */
            font-size: 1.8rem;
            margin: 0; /* No se mueve */
        }

        /* Estilos del botón "Cerrar sesión" */
        .btn-warning {
            font-weight: bold;
            transition: transform 0.3s ease, box-shadow 0.3s ease, filter 0.3s ease;
        }

        /* Efecto cuando se pasa el mouse */
        .btn-warning:hover {
            transform: scale(1.2); /* Aumenta el tamaño del botón */
            box-shadow: 0 0 15px rgba(255, 193, 7, 0.8); /* Resplandor dorado */
            filter: brightness(1.2); /* Aumenta el brillo */
        }

        .btn-warning strong {
            font-weight: bold;
        }

        /* Botón con animación (aplicado a Aceptar y Cancelar) */
        .accept-btn, .cancel-btn {
            font-weight: bold;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .accept-btn:hover, .cancel-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(255, 193, 7, 0.7); /* Sombra dorada */
        }

        /* Ícono de engranaje */
        .fa-cog {
            transition: transform 0.5s ease;
        }

        .fa-cog:hover {
            transform: rotate(360deg);
        }

        /* Modal personalizado */
        .modal-content {
            background-color: rgba(0, 0, 0, 0.75); /* Fondo oscuro */
            border-radius: 10px; /* Bordes redondeados */
            border: 1px solid rgba(255, 193, 7, 0.7); /* Borde dorado */
        }

        .modal-header, .modal-body, .modal-footer {
            text-align: center;
        }

        .modal-header {
            border-bottom: 1px solid rgba(255, 193, 7, 0.5); /* Borde dorado suave */
        }

        .modal-body {
            font-size: 1.1rem;
        }

        .modal-footer .btn {
            font-weight: bold;
        }

        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
        }

        .btn-warning {
            background-color: #ffc107;
            border-color: #ffc107;
        }

        /* Efecto de sombra en el texto "Perfil" */
        .text-white {
            color: white;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.7); /* Sombra negra */
            transition: text-shadow 0.3s ease;
        }

        .text-white:hover {
            text-shadow: 0 0 15px rgba(255, 255, 255, 1); /* Sombra brillante al pasar el mouse */
        }
    </style>

    <!-- Bootstrap JS (incluirlo para que el modal funcione) -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

    <!-- Script para el botón "Cancelar" que cierra el modal -->
    <script>
        // Verificar que el modal funcione y el botón de cancelar cierre correctamente
        var cancelButton = document.querySelector('.cancel-btn');
        if (cancelButton) {
            cancelButton.addEventListener('click', function() {
                // Cierra el modal al hacer clic en el botón de "Cancelar"
                var modal = new bootstrap.Modal(document.getElementById('confirmLogoutModal'));
                modal.hide();
            });
        }
    </script>

</body>
</html>
