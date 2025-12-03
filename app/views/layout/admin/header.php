<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <!-- Vinculamos el archivo CSS separado para estilos personalizados -->
    <link href="<?php echo RUTA_URL; ?>/public/css/custom_styles.css" rel="stylesheet">
    <!-- Cargar FontAwesome para los iconos -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    
    <!-- Estilo para la imagen de fondo -->
    <style>
        body {
            background: url('<?php echo RUTA_URL; ?>/public/img/forgot.AVIF') no-repeat center center fixed;
            background-size: cover;
            background-attachment: fixed;
            min-height: 100vh;
        }

        .header-title {
            font-size: 1.5rem;
            font-weight: bold;
        }
        
        .nav-link {
            transition: all 0.3s ease-in-out;
        }

        .nav-link:hover {
            color: #f8d082;
        }

        .header-logo {
            width: 40px;
            height: 32px;
        }

        .estilo-botones {
            background-color: #f8d082;
            border: none;
            padding: 8px 16px;
            cursor: pointer;
            font-weight: bold;
            color: #333;
        }

        .estilo-botones:hover {
            background-color: #e0c278;
        }
        
        .estilo-icono {
            color: #f8d082;
            margin-left: 5px;
            cursor: pointer;
        }

        .estilo-icono:hover {
            color: #e0c278;
        }
    </style>

    <title><?php echo NOMBRESITIO; ?> | Sistema de Recursos Humanos</title>
</head>

<body>
<!-- Cabecera del sitio -->
<header class="p-3 bg-dark text-white">
    <div class="container-fluid">
        <div class="d-flex flex-wrap align-items-center justify-content-between w-100">
            <!-- Logo del portal de RRHH -->
            <a href="<?php echo RUTA_URL; ?>/landingController/index" class="d-flex align-items-center mb-2 mb-lg-0 text-white text-decoration-none">
                <img src="<?php echo RUTA_URL; ?>/public/img/loguito.png" class="header-logo me-2" alt="Logo RRHH">
            </a>

            <!-- Título del sistema -->
            <div class="header-title text-white">
                Sistema de Recursos Humanos
            </div>

            <!-- Menú de navegación centrado -->
            <ul class="nav justify-content-center mb-2 mb-md-0 w-50">
                
                <li><a href="<?php echo RUTA_URL; ?>/adminController/listarEmpleados" class="nav-link px-2 text-white">
                    <i class="fas fa-tags me-2"></i>EMPLEADOS</a></li>
                <li><a href="<?php echo RUTA_URL; ?>/adminController/abmAreas" class="nav-link px-2 text-white">
                    <i class="fas fa-cogs me-2"></i>ÁREAS</a></li>
                <li><a href="<?php echo RUTA_URL; ?>/adminController/abmBeneficios" class="nav-link px-2 text-white">
                    <i class="fas fa-gift me-2"></i>BENEFICIOS</a></li>
                <li><a href="<?php echo RUTA_URL; ?>/adminController/abmVacaciones" class="nav-link px-2 text-white">
                    <i class="fas fa-sun me-2"></i>VACACIONES</a></li>
                <li><a href="<?php echo RUTA_URL; ?>/adminController/abmCategorias" class="nav-link px-2 text-white">
                    <i class="fas fa-tags me-2"></i>CATEGORIAS</a></li>
            </ul>

            <!-- Botón de cierre de sesión  -->
            <div class="d-flex flex-wrap align-items-center">
                <a href="<?php echo RUTA_URL; ?>/authController/logout">
                    <button type="button" class="estilo-botones mx-2">Cerrar Sesión</button>
                </a>
        </div>
    </div>
</header>

<!-- Scripts de Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
