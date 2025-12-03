<?php require RUTA_APP . '/views/layout/admin/header.php'; ?>

<h3 class="titulo-fuente text-black titulo-fuente-container">Modificar área</h3>
<a href="<?php echo RUTA_URL; ?>/adminController/abmAreas" class="btn btn-primary">Volver a listado</a>

<!-- FORM -->
<div class="container form-container mt-5">
    <h2 class="text-center mb-4">Modificar Área</h2>

    <!-- Mostrar mensaje de éxito o error -->
    <?php if (!empty($data['mensaje'])): ?>
        <div class="alert alert-info"><?php echo $data['mensaje']; ?></div>
    <?php endif; ?>

    <!-- Verificar si se obtuvo un área para modificar -->
    <?php if ($data['area']): ?>
    <form method="POST" action="<?php echo RUTA_URL; ?>/adminController/modificarAreaAction">
        <div class="form-group">
            <!-- ID del Área (NO editable, pero visible) -->
            ID del área: <?php echo $data['area']->IdArea ?> 

            <br/>
            <!-- Nombre del área (Editable) -->
            <label for="nombreArea" class="form-label">Nombre del área:</label>
            <input type="text" class="form-control" id="nombreArea" name="nombre-area"
                value="<?php echo isset($data['area']->NombreArea) ? htmlspecialchars($data['area']->NombreArea) : ''; ?>" required>

            <!-- Responsable (Nuevo campo) -->
            <label for="responsableArea" class="form-label">Responsable:</label>
            <input type="text" class="form-control" id="responsableArea" name="responsable-area"
                value="<?php echo isset($data['area']->responsableDeArea) ? htmlspecialchars($data['area']->responsableDeArea) : ''; ?>" required>

            <!-- Descripción del área -->
            <label for="descripcionArea" class="form-label">Descripción:</label>
            <textarea class="form-control" id="descripcionArea" name="descripcion-area" rows="3" required><?php echo isset($data['area']->descripcion) ? htmlspecialchars($data['area']->descripcion) : ''; ?></textarea>

            <input type="hidden" name="IdArea" value="<?php echo isset($data['area']->IdArea) ? $data['area']->IdArea : ''; ?>">
        </div>

        <!-- Mensaje de error en caso de que falle la modificación -->
        <?php if (!empty($data['error_modificar_area'])): ?>
            <div class="alert alert-danger"><?php echo $data['error_modificar_area']; ?></div>
        <?php endif; ?>

        <button type="submit" class="estilo-botones w-100 my-2">Modificar</button>
    </form>
    <?php else: ?>
        <p class="alert alert-warning text-center">No se encontró el área para modificar.</p>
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
