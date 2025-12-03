<?php require RUTA_APP . '/views/layout/empleado/header.php'; ?>

<!-- Estilos CSS integrados -->
<style>
/* Estilo para los campos del formulario */
.styled-input {
    background: rgba(255, 255, 255, 0.8); /* Fondo translúcido */
    border: 1px solid rgba(0, 0, 0, 0.1); /* Borde sutil */
    border-radius: 12px; /* Bordes redondeados */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Sombra difusa */
    padding: 10px 15px; /* Espaciado interno */
    transition: all 0.3s ease; /* Efecto suave al interactuar */
}

/* Efecto hover/focus */
.styled-input:focus,
.styled-input:hover {
    background: rgba(255, 255, 255, 0.95); /* Fondo más claro al enfocar */
    border-color: rgba(0, 123, 255, 0.5); /* Cambia el color del borde */
    box-shadow: 0 6px 12px rgba(0, 123, 255, 0.3); /* Realza la sombra */
    outline: none; /* Quita el borde azul predeterminado */
}

/* Mejora la legibilidad de los títulos */
.form-title {
    background: rgba(0, 0, 0, 0.6); /* Fondo semitransparente */
    color: #fff; /* Texto blanco */
    padding: 10px 15px; /* Espaciado interno */
    border-radius: 8px; /* Bordes redondeados */
    text-align: center; /* Centrar el texto */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Sombra */
    margin-bottom: 20px; /* Separación con el formulario */
}

/* Estilo para las etiquetas */
.form-label {
    background: rgba(0, 0, 0, 0.4); /* Fondo semitransparente */
    color: #fff; /* Texto blanco */
    padding: 5px 10px; /* Espaciado interno */
    border-radius: 4px; /* Bordes redondeados */
    display: inline-block; /* Ajusta el tamaño del fondo */
    font-weight: bold; /* Negrita para resaltar */
}

/* Botón estilizado */
.btn-primary {
    background: rgba(0, 0, 0, 0.6); /* Fondo semitransparente */
    color: #fff; /* Texto blanco */
    border: 1px solid rgba(255, 255, 255, 0.2); /* Borde sutil */
    padding: 10px 20px; /* Tamaño cómodo */
    border-radius: 8px; /* Bordes redondeados */
    text-transform: uppercase; /* Texto en mayúsculas */
    font-weight: bold; /* Resaltado */
    transition: all 0.4s ease; /* Animación suave */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Sombra inicial */
}

/* Efecto hover */
.btn-primary:hover {
    background: rgba(255, 255, 255, 0.8); /* Fondo más claro */
    color: #000; /* Texto negro */
    transform: scale(1.1); /* Zoom al pasar el mouse */
    box-shadow: 0 8px 16px rgba(255, 255, 255, 0.3); /* Realza la sombra */
    border-color: rgba(0, 0, 0, 0.3); /* Cambia el color del borde */
}

/* Animación cuando se presiona */
.btn-primary:active {
    transform: scale(0.95); /* Reducir un poco el tamaño */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Reduce la sombra */
}
</style>

<div class="container mt-5">
    <h2 class="form-title">Formulario Empleado</h2>

    <!-- Mostrar mensaje de éxito o error -->
    <?php if (!empty($data['exito_editar_perfil'])): ?>
        <div class="alert alert-success" role="alert">
            <?= htmlspecialchars($data['exito_editar_perfil']) ?>
        </div>
    <?php elseif (!empty($data['error_editar_perfil'])): ?>
        <div class="alert alert-danger" role="alert">
            <?= htmlspecialchars($data['error_editar_perfil']) ?>
        </div>
    <?php endif; ?>

    <!-- Formulario -->
    <form action="<?php echo RUTA_URL; ?>/empleadoController/editarPerfilAction" class="row g-3" method="POST">
        <!-- Nombre -->
        <div class="col-md-6">
            <label for="Nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control styled-input"
                name="nombre-empleado"
                value="<?= htmlspecialchars($_POST['Nombre'] ?? $data['empleado']->Nombre ?? '') ?>"
                id="Nombre" placeholder="Ingrese el nombre" required>
        </div>
        <!-- Apellido -->
        <div class="col-md-6">
            <label for="Apellido" class="form-label">Apellido</label>
            <input type="text" class="form-control styled-input"
                name="apellido-empleado"
                value="<?= htmlspecialchars($_POST['Apellido'] ?? $data['empleado']->Apellido ?? '') ?>"
                id="Apellido" placeholder="Ingrese el apellido" required>
        </div>
        <!-- Email -->
        <div class="col-md-12">
            <label for="emailEmpleado" class="form-label">Email</label>
            <input type="email" class="form-control styled-input"
                name="email_empleado"
                value="<?= htmlspecialchars($_POST['email_empleado'] ?? $data['empleado']->email_empleado ?? '') ?>"
                id="emailEmpleado" placeholder="Ingrese el correo electrónico" required>
        </div>
        
        <!-- Botón de envío -->
        <div class="col-12 text-center mt-4">
            <button type="submit" class="btn btn-primary px-5">Enviar</button>
        </div>
    </form>
</div>

<?php require RUTA_APP . '/views/layout/empleado/footer.php'; ?>
