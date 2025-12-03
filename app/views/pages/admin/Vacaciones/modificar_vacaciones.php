<?php require RUTA_APP . '/views/layout/admin/header.php'; ?>

<h3 class="titulo-fuente text-black titulo-fuente-container">Modificar Vacación</h3>
<a href="<?php echo RUTA_URL; ?>/adminController/abmVacaciones" class="btn btn-primary">Volver a listado</a>

<!-- FORM -->
<div class="container form-container mt-5">
    <h2 class="text-center mb-4">Modificar Vacación</h2>

    <!-- Mostrar mensaje de éxito o error -->
    <?php if (!empty($data['mensaje'])): ?>
        <div class="alert alert-info"><?php echo $data['mensaje']; ?></div>
    <?php endif; ?>

    <!-- Verificar si se obtuvo una vacación para modificar -->
    <?php if ($data['vacacion']): ?>
        <form method="POST" action="<?php echo RUTA_URL; ?>/adminController/modificarVacacionAction">
            <div class="form-group">
                <label for="idVacacion" class="form-label">ID de vacación (no editable):</label>
                <input type="text" class="form-control" id="idVacacion" name="id-vacacion"
                    value="<?php echo $data['vacacion']->idVacacion; ?>" readonly>

                <label for="empleado" class="form-label">Empleado:</label>
                <input type="text" class="form-control" id="empleado" name="empleado"
                    value="<?php echo htmlspecialchars($data['vacacion']->empleado); ?>" required>

                <label for="fechaInicio" class="form-label">Fecha de Inicio:</label>
                <input type="date" class="form-control" id="fechaInicio" name="fecha-inicio"
                    value="<?php echo $data['vacacion']->fechaInicio; ?>" required>

                <label for="fechaFin" class="form-label">Fecha de Fin:</label>
                <input type="date" class="form-control" id="fechaFin" name="fecha-fin"
                    value="<?php echo $data['vacacion']->fechaFin; ?>" required>

                <label for="estado" class="form-label">Estado:</label>
                <select class="form-control" id="estado" name="estado" required>
                    <option value="Pendiente" <?php echo $data['vacacion']->estado == 'Pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                    <option value="Aprobada" <?php echo $data['vacacion']->estado == 'Aprobada' ? 'selected' : ''; ?>>Aprobada</option>
                    <option value="Rechazada" <?php echo $data['vacacion']->estado == 'Rechazada' ? 'selected' : ''; ?>>Rechazada</option>
                </select>
            </div>

            <!-- Mensaje de error en caso de que falle la modificación -->
            <?php if (!empty($data['error_modificar_vacacion'])): ?>
                <div class="alert alert-danger"><?php echo $data['error_modificar_vacacion']; ?></div>
            <?php endif; ?>

            <button type="submit" class="estilo-botones w-100 my-2">Modificar</button>
        </form>
    <?php else: ?>
        <p class="alert alert-warning text-center">No se encontró la vacación para modificar.</p>
    <?php endif; ?>
</div>

<?php require RUTA_APP . '/views/layout/admin/footer.php'; ?>
<style>
    .titulo-fuente-container {
        background-color: #2c3e50;
        padding: 15px;
        border-radius: 8px;
        text-align: center;
    }

    .titulo-fuente {
        color: white;
        font-weight: bold;
        text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.7);
        font-size: 24px;
    }

    .btn {
        padding: 10px 20px;
        font-size: 16px;
        font-weight: bold;
        border-radius: 8px;
        transition: all 0.3s ease;
        border: none;
    }

    .btn-primary {
        background-color: #2c3e50;
        color: white;
    }

    .btn-primary:hover {
        background-color: #34495e;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .form-container {
        background-color: rgba(245, 245, 245, 0.9);
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .form-label {
        font-size: 16px;
        color: #333;
        margin-bottom: 8px;
    }

    .form-control {
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 5px;
        background-color: #f9f9f9;
        margin-bottom: 15px;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .form-control:focus {
        border-color: #4CAF50;
        box-shadow: 0 0 8px rgba(76, 175, 80, 0.5);
        outline: none;
    }

    .estilo-botones {
        background-color: #16a085;
        color: white;
        padding: 12px;
        border-radius: 5px;
        font-size: 16px;
        font-weight: bold;
        transition: all 0.3s ease;
    }

    .estilo-botones:hover {
        background-color: #1abc9c;
        transform: translateY(-2px);
    }

    .alert {
        border-radius: 5px;
        padding: 15px;
        font-size: 14px;
    }
</style>

