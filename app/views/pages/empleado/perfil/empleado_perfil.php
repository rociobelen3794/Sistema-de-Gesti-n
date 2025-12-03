<?php require RUTA_APP . '/views/layout/empleado/header.php'; ?>

<div class="container my-5">
    <h2>Detalle del Usuario</h2>
    <?php if ($data['usuario']) : ?>
        <p><strong>Nombre de Usuario:</strong> <?= htmlspecialchars($data['usuario']->nombre_usuario) ?></p>
        <p><strong>Fecha de Alta:</strong> 
            <?php
                echo !empty($data['usuario']->createdAt) ? date('d/m/Y', strtotime($data['usuario']->createdAt)) : 'Sin especificar';
            ?>
        </p>
        <a href="<?php echo RUTA_URL; ?>/empleadoController/editarClaveVista" class="mb-3 btn btn-warning">Cambiar clave</a>
        <h3>Datos del Empleado</h3>

        <?php if (!empty($data['usuario']->dni_empleado)) : ?>
            <p><strong>DNI Empleado:</strong> <?= htmlspecialchars($data['usuario']->dni_empleado) ?></p>
            <p><strong>Fecha de Nacimiento Empleado:</strong>
                <?php
                echo !empty($data['usuario']->fecha_nacimiento) ? date('d/m/Y', strtotime($data['usuario']->fecha_nacimiento)) : 'Sin especificar';
                ?>
            </p>
            <p><strong>Nombre Empleado:</strong> <?= htmlspecialchars($data['usuario']->nombre_empleado) ?></p>
            <p><strong>Apellido Empleado:</strong> <?= htmlspecialchars($data['usuario']->apellido_empleado) ?></p>
            <p><strong>Departamento Empleado:</strong> <?= htmlspecialchars($data['usuario']->nombre_departamento) ?></p>
            <p><strong>Email Empleado:</strong> <?= htmlspecialchars($data['usuario']->email_empleado) ?></p>
            <a href="<?php echo RUTA_URL; ?>/empleadoController/editarPerfilVista" class="mb-3 btn btn-warning">Editar Perfil</a>
        <?php else : ?>
            <p>No hay un empleado relacionado con este usuario.</p>
        <?php endif; ?>
    <?php else : ?>
        <p><?= htmlspecialchars($data['mensaje']) ?></p>
    <?php endif; ?>
</div>

<!-- Footer -->
<?php require RUTA_APP . '/views/layout/empleado/footer.php'; ?>
