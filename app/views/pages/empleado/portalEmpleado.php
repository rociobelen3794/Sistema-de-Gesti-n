<?php require RUTA_APP . '/views/layout/empleado/header.php'; ?>

<!-- Contenido principal -->
<div class="container my-5">
    <h1 class="title text-center" style="color: white; text-shadow: 0 0 10px #333333, 0 0 20px #333333, 0 0 30px #333333, 0 0 40px #333333;">
        Consulta tus beneficios y lleva un control fácil de tus días de vacaciones.
    </h1>
</div>

    <!-- Contenedor con fondo semitransparente -->
    <div class="menu-container p-3 rounded mx-auto">
        <!-- Menú de navegación centrado -->
        <ul class="nav col-lg-auto mb-2 justify-content-center mb-md-0">
            
            <li class="nav-item">
                <a href="<?php echo RUTA_URL; ?>/empleadoController/listarVacacionesEmpleado" class="nav-link px-3">
                    <i class="fas fa-sun me-2"></i>VACACIONES
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo RUTA_URL; ?>/empleadoController/listarBeneficiosEmpleado" class="nav-link px-3">
                    <i class="fas fa-gift me-2"></i>BENEFICIOS
                </a>
            </li>
        </ul>
    </div>

<?php require RUTA_APP . '/views/layout/empleado/footer.php'; ?>
