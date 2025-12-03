<?php require RUTA_APP . '/views/layout/admin/header.php'; ?>

<!-- FORM -->
<div class="container p-5">

    <!-- Botón Volver al listado -->
    <a href="<?php echo RUTA_URL; ?>/adminController/abmVacaciones" class="btn btn-primary mb-3">Volver al listado</a>

    <div class="titulo-fuente-container">
        <h3 class="titulo-fuente">Crear Vacaciones</h3>
    </div>
    <form method="POST" action="<?php echo RUTA_URL; ?>/adminController/altaVacacionesAction">
        <div class="form-container">
            <div class="form-group">
                <label for="IdVacacion" class="form-label">Ingrese ID de Vacación:</label>
                <input type="number" class="form-control" id="IdVacacion" name="id-vacacion" placeholder="Ingresa el ID de la vacación">

                <label for="empleado" class="form-label">Empleado:</label>
                <input type="text" class="form-control" id="empleado" name="empleado" placeholder="Ingresa el nombre del empleado">

                <label for="fechaInicio" class="form-label">Fecha de Inicio:</label>
                <input type="date" class="form-control" id="fechaInicio" name="fecha-inicio">

                <label for="fechaFin" class="form-label">Fecha de Fin:</label>
                <input type="date" class="form-control" id="fechaFin" name="fecha-fin">

                <label for="estado" class="form-label">Estado:</label>
                <select class="form-control" id="estado" name="estado">
                    <option value="Pendiente">Pendiente</option>
                    <option value="Aprobada">Aprobada</option>
                    <option value="Rechazada">Rechazada</option>
                </select>
            </div>
        </div>

        <!-- Mostrar mensaje de error si hay algún error -->
        <?php if (!empty($data['error_crear_vacacion'])): ?>
            <div class="alert alert-danger"><?php echo $data['error_crear_vacacion']; ?></div>
        <?php endif; ?>

        <button type="submit" class="estilo-botones w-100 my-2">Agregar</button>
    </form>
</div>

<?php require RUTA_APP . '/views/layout/admin/footer.php'; ?>


<!-- Agrega este código CSS directamente en tu archivo .php, dentro de un bloque <style> -->
<style>
    /* Estilo para el contenedor del título */
    .titulo-fuente-container {
        background-color: rgba(0, 0, 0, 0.6); /* Fondo oscuro semitransparente */
        padding: 15px;
        border-radius: 8px;
        text-align: center; /* Centrar el texto */
    }

    /* Estilo para el título */
    .titulo-fuente {
        color: white; /* Texto blanco para mayor contraste */
        font-weight: bold;
        text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.7); /* Sombra ligera en el texto */
        font-size: 24px; /* Tamaño de fuente grande */
    }

    /* Estilo para las filas de la tabla */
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

    /* Estilos adicionales para el formulario */
    .form-container {
        background-color: rgba(211, 211, 211, 0.8); /* Fondo blanco semi-transparente */
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        font-size: 16px;
        color: #333;
        margin-bottom: 8px;
    }

    .form-control {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 5px;
        background-color: #f9f9f9;
        font-size: 16px;
        color: #555;
        margin-bottom: 15px;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .form-control:focus {
        border-color: #4CAF50; /* Verde suave */
        box-shadow: 0 0 8px rgba(76, 175, 80, 0.5); /* Efecto de foco */
        outline: none;
    }

    ::placeholder {
        color: #aaa;
        font-style: italic;
    }

    .estilo-botones {
        background-color: #2c3e50;
        color: white;
        border: none;
        padding: 12px;
        font-size: 16px;
        font-weight: bold;
        border-radius: 5px;
        transition: all 0.3s ease;
    }

    .estilo-botones:hover {
        background-color: #34495e;
        transform: translateY(-2px);
    }

</style>
