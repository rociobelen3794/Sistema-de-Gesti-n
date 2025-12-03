<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <div class="sidebar-brand d-flex align-items-center justify-content-center" href="">
        <div>
            <img class="avatar" src="<?php echo RUTA_AVATAR . $_SESSION['avatar']; ?>" alt="">
        </div>
        <div class="sidebar-brand-text mx-3"><?php echo $_SESSION['nombre']; ?></div>
    </div>

    <hr class="sidebar-divider my-0">

    <li class="nav-item active">
        <a class="nav-link" href="<?php echo RUTA_URL; ?>/DashboardController/index">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">
        Gestión
    </div>

    <li class="nav-item">
        <a class="nav-link" href="<?php echo RUTA_URL; ?>/BeneficioController/listarBeneficios">
            <i class="fas fa-tags"></i>
            <span>Beneficios</span></a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?php echo RUTA_URL; ?>/VacacionController/solicitarVacacion">
            <i class="fas fa-sun"></i>
            <span>Solicitar Vacaciones</span></a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?php echo RUTA_URL; ?>/EmpleadoController/listarEmpleados">
            <i class="fas fa-user-friends"></i>
            <span>Empleados</span></a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">
        Administración
    </div>

    <li class="nav-item">
        <a class="nav-link" href="<?php echo RUTA_URL; ?>/AreaController/listarAreas">
            <i class="fas fa-sitemap"></i>
            <span>Áreas</span></a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?php echo RUTA_URL; ?>/VacacionController/listarVacaciones">
            <i class="fas fa-calendar-alt"></i>
            <span>Listado de Vacaciones</span></a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?php echo RUTA_URL; ?>/BeneficioController/gestionarBeneficios">
            <i class="fas fa-cogs"></i>
            <span>Gestión de Beneficios</span></a>
    </li>

    <hr class="sidebar-divider">

</ul>
