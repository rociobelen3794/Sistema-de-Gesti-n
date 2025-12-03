<?php require RUTA_APP . '/views/layout/admin/header.php'; ?>

<div class="container mt-2">
    <h2>Listado de Vacaciones Activas e Inactivas</h2>
    <a href="<?php echo RUTA_URL; ?>/adminController/altaVacacionesVista" class="btn btn-primary">Agregar Vacaciones</a>

    <?php if (!empty($data['mensaje'])) : ?>
        <div class="alert alert-info"><?php echo htmlspecialchars($data['mensaje']); ?></div>
    <?php endif; ?>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Empleado</th>
                <th>Fecha Inicio</th>
                <th>Fecha Fin</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($data['vacaciones'])) : ?>
                <?php foreach ($data['vacaciones'] as $vacacion) : ?>
                    <tr>
                        <td><?= isset($vacacion->IdVacacion) ? htmlspecialchars($vacacion->IdVacacion) : 'N/A' ?></td>
                        <td><?= isset($vacacion->Empleado) ? htmlspecialchars($vacacion->Empleado) : 'No asignado' ?></td>
                        <td><?= isset($vacacion->FechaInicio) ? htmlspecialchars($vacacion->FechaInicio) : 'N/A' ?></td>
                        <td><?= isset($vacacion->FechaFin) ? htmlspecialchars($vacacion->FechaFin) : 'N/A' ?></td>
                        <td><?= isset($vacacion->Estado) ? htmlspecialchars($vacacion->Estado) : 'Pendiente' ?></td>
                        <td>
                            <!-- Enlace para cambiar el estado de la vacación (activar/desactivar) -->
                            <?php if ($vacacion->Estado == 'Pendiente') : ?>
                                <a href="<?php echo RUTA_URL; ?>/adminController/activarVacacion/<?php echo $vacacion->IdVacacion; ?>" 
                                   class="btn btn-success" 
                                   onclick="return confirm('¿Estás seguro de aprobar esta vacación?');">Aprobar</a>
                            <?php else : ?>
                                <a href="<?php echo RUTA_URL; ?>/adminController/desactivarVacacion/<?php echo $vacacion->IdVacacion; ?>" 
                                   class="btn btn-danger" 
                                   onclick="return confirm('¿Estás seguro de cancelar esta vacación?');">Cancelar</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="6" class="no-vacaciones">No hay vacaciones registradas.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div>
        <a href="<?php echo RUTA_URL; ?>/adminController/abmVacaciones" class="btn btn-action">Ver Vacaciones Activas</a>
        <a href="<?php echo RUTA_URL; ?>/adminController/abmVacacionesInactivas" class="btn btn-action">Ver Vacaciones Inactivas</a>
        <a href="<?php echo RUTA_URL; ?>/adminController/abmVacacionesTodas" class="btn btn-action">Ver Todas las Vacaciones</a>
    </div>
</div>

<?php require RUTA_APP . '/views/layout/admin/footer.php'; ?>


<!-- Agrega este código CSS directamente en tu archivo .php, dentro de un bloque <style> -->
<style>
    /* Estilo general para las filas de la tabla */
    .table th, .table td {
        background-color: rgba(255, 255, 255, 0.8); /* Fondo blanco semi-transparente */
        border: 1px solid #ddd;
        padding: 10px;
        border-radius: 8px; /* Bordes redondeados */
    }

    /* Estilo para el mensaje "No hay áreas activas registradas" */
    .table tbody tr td.no-areas {
        background-color: rgba(211, 211, 211, 0.8); /* Fondo gris semi-transparente */
        color: #333; /* Texto oscuro para buen contraste */
        font-weight: bold;
        text-align: center;
        padding: 20px;
        border-radius: 10px; /* Bordes redondeados */
    }

    /* Estilo para las cabeceras de la tabla (ID, Nombre, Responsable) */
    .table thead {
        background-color: rgba(108, 117, 125, 0.8); /* Gris oscuro semi-transparente */
        color: white;
        text-align: center;
        border-radius: 10px 10px 0 0; /* Bordes redondeados para las cabeceras */
    }

    /* Estilo para los botones */
    .btn {
        display: inline-block;
        padding: 10px 20px;
        font-size: 16px;
        font-weight: bold;
        text-align: center;
        text-decoration: none;
        border-radius: 8px;
        transition: all 0.3s ease; /* Transición suave */
        cursor: pointer;
        border: none;
    }

    /* Botón de agregar área */
    .btn-primary {
        background-color: #2c3e50; /* Azul oscuro serio */
        color: white;
    }

    .btn-primary:hover {
        background-color: #34495e; /* Azul más oscuro */
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    /* Botón de editar área */
    .btn-edit {
        background-color: #16a085; /* Verde oliva grisáceo */
        color: white;
    }

    .btn-edit:hover {
        background-color: #1abc9c; /* Verde más claro */
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    /* Botón de eliminar área */
    .btn-delete {
        background-color: #c0392b; /* Rojo oscuro */
        color: white;
    }

    .btn-delete:hover {
        background-color: #e74c3c; /* Rojo más brillante */
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    /* Botones de acción (Ver Áreas Activas, Inactivas, Todas) */
    .btn-action {
        background-color: #95a5a6; /* Gris suave */
        color: white;
    }

    .btn-action:hover {
        background-color: #7f8c8d; /* Gris más oscuro */
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    /* Efecto al pasar el cursor sobre los botones */
    .btn:hover {
        transform: translateY(-2px); /* Efecto de elevación al pasar el cursor */
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1); /* Sombras más pronunciadas */
    }
</style>
