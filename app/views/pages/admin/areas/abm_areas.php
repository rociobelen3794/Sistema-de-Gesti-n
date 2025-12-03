<?php require RUTA_APP . '/views/layout/admin/header.php'; ?>

<div class="container mt-2">
    <h2>Listado de Areas Activas</h2>
    <a href="<?php echo RUTA_URL; ?>/adminController/altaAreasVista" class="btn btn-primary">Agregar Área</a>
    <?php if (!empty($data['mensaje'])) : ?>
        <div class="alert alert-info"><?php echo htmlspecialchars($data['mensaje']); ?></div>
    <?php endif; ?>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Responsable</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($data['areas'])) : ?>
                <?php foreach ($data['areas'] as $area) : ?>
                    <tr>
                        <td><?= isset($area->IdArea) ? htmlspecialchars($area->IdArea) : 'N/A' ?></td>
                        <td><?= isset($area->NombreArea) ? htmlspecialchars($area->NombreArea) : 'N/A' ?></td>
                        <td><?= isset($area->responsableDeArea) ? htmlspecialchars($area->responsableDeArea) : 'N/A' ?></td>
                        <td><?= isset($area->descripcion) ? htmlspecialchars($area->descripcion) : 'N/A' ?></td>
                        <td>
                            <a href="<?php echo RUTA_URL; ?>/adminController/modificarAreaVista/<?php echo $area->IdArea; ?>" class="btn btn-edit">Editar</a>
                            <a href="<?php echo RUTA_URL; ?>/adminController/bajarArea/<?php echo $area->IdArea; ?>" class="btn btn-delete" onclick="return confirm('¿Estás seguro de eliminar esta área?');">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="4" class="no-areas">No hay areas activas registradas.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div>
        <a href="<?php echo RUTA_URL; ?>/adminController/abmAreas" class="btn btn-action">Ver Áreas Activas</a>
        <a href="<?php echo RUTA_URL; ?>/adminController/abmAreasInactivas" class="btn btn-action">Ver Áreas Inactivas</a>
        <a href="<?php echo RUTA_URL; ?>/adminController/abmAreasTodas" class="btn btn-action">Ver Todas las Áreas</a>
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
        background: linear-gradient(145deg, #00b894, #55efc4); /* Verde con degradado */
        color: white;
        border: none;
        box-shadow: 4px 4px 8px rgba(0, 184, 148, 0.3);
        padding: 10px 20px;
        text-transform: uppercase;
        font-size: 14px;
        font-weight: bold;
        border-radius: 8px;
        transition: all 0.4s ease-in-out;
    }

    .btn-edit:hover {
        background: linear-gradient(145deg, #55efc4, #00b894); /* Inversión de colores en hover */
        box-shadow: 0 0 15px rgba(0, 184, 148, 0.5);
        transform: scale(1.05); /* Efecto de escala */
    }

    /* Botón de eliminar área */
    .btn-delete {
        background: linear-gradient(145deg, #e74c3c, #c0392b); /* Rojizo con degradado */
        color: white;
        border: none;
        box-shadow: 4px 4px 8px rgba(231, 76, 60, 0.3);
        padding: 10px 20px;
        text-transform: uppercase;
        font-size: 14px;
        font-weight: bold;
        border-radius: 8px;
        transition: all 0.4s ease-in-out;
    }

    .btn-delete:hover {
        background: linear-gradient(145deg, #c0392b, #e74c3c); /* Inversión de colores en hover */
        box-shadow: 0 0 15px rgba(231, 76, 60, 0.5);
        transform: scale(1.05); /* Efecto de escala */
    }

    /* Botones de acción (Ver Áreas Activas, Inactivas, Todas) */
    .btn-action {
        background-color: #95a5a6; 
        color: white;
    }

    .btn-action:hover {
        background-color: #7f8c8d; 
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    /* Efecto al pasar el cursor sobre los botones */
    .btn:hover {
        transform: translateY(-2px); /* Efecto de elevación al pasar el cursor */
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1); /* Sombras más pronunciadas */
    }
</style>
