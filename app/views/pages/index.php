<?php require RUTA_APP . '/views/layout/landing/header.php'; ?>

<div class="bg-image" style="
    background-image: url('<?php echo RUTA_URL; ?>/public/img/diaguita-paisaje.jpg'); 
    background-size: cover;
    background-position: center;
    height: 100vh;
    position: relative;
">
    <div class="container py-5" style="position: relative; z-index: 1; color: white;">
        <div class="row align-items-stretch g-5 py-5">
            <div class="col-lg-6">
                <div class="glass-effect">
                    <h1 class="display-5 fw-bold lh-1 mb-1 titulo text-left shadow-text">¡Bienvenido al Sistema de Recursos Humanos!</h1>
                    <p class="lead text-left my-2 shadow-text">Accede a tu perfil y gestiona tus solicitudes fácilmente. ¡Optimiza tu experiencia laboral!</p>
                </div>
            </div>
            <div class="col-10 col-sm-8 col-lg-6">
                <div class="card p-4 shadow-lg" style="width: 33rem; background-color: rgba(255, 255, 255, 0.7); min-height: 400px;">
                    <h2 class="text-center mb-4">Inicia sesión</h2>
                    <form method="POST" action="<?php echo RUTA_URL; ?>/authController/loginUsuario">
                        <div class="mb-3">
                            <label for="Dni" class="form-label">Dni</label>
                            <input type="text" class="form-control pulse-once" id="Dni" name="Dni" placeholder="Ingresa tu DNI" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="password" class="form-control pulse-once" id="password" name="clave" placeholder="Ingresa tu contraseña" required>
                        </div>
                        <?php if (!empty($data['error_login'])): ?>
                            <div class="alert alert-danger"><?php echo $data['error_login']; ?></div>
                        <?php endif; ?>
                        <button type="submit" class="estilo-botones pulse-once w-100 my-2" style="
                            background: #0f0c29;
                            background: -webkit-linear-gradient(to bottom, #24243e, #302b63, #0f0c29);
                            background: linear-gradient(to bottom, #24243e, #302b63, #0f0c29);
                            color: white; 
                            border: none; 
                            padding: 10px; 
                            font-size: 16px;
                            cursor: pointer;
                        ">
                            Iniciar sesión
                        </button>
                    </form>
                    <a href="<?php echo RUTA_URL; ?>/authController/reset">¿Olvidaste tu contraseña? Haz clic aquí para recuperarla.</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require RUTA_APP . '/views/layout/landing/footer.php'; ?>

<style>
/* Animación Pulse para campos de entrada y botón, ejecutada solo una vez */
.pulse-once {
    transition: all 0.3s ease;
    outline: none;
}

.pulse-once.clicked {
    animation: pulse 0.5s ease;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

/* Estilo Glass Effect */
.glass-effect {
    background: rgba(255, 255, 255, 0.2); /* Fondo semitransparente */
    backdrop-filter: blur(10px); /* Efecto de desenfoque */
    -webkit-backdrop-filter: blur(10px); /* Compatibilidad con Safari */
    border: 1px solid rgba(255, 255, 255, 0.3); /* Borde tenue */
    border-radius: 15px; /* Bordes redondeados */
    padding: 20px; /* Espaciado interno */
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2); /* Sombra tenue */
    color: #fff; /* Texto blanco */
}

/* Sombra para mejorar visibilidad del texto */
.shadow-text {
    text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8); /* Sombra con un desenfoque suave */
}
</style>

<script>
// Agregar evento de clic para activar la animación una vez en campos y botón
document.querySelectorAll('.pulse-once').forEach((element) => {
    element.addEventListener('click', function() {
        this.classList.add('clicked'); // Añade la clase para activar la animación
        this.addEventListener('animationend', () => {
            this.classList.remove('clicked'); // Remueve la clase después de que termine la animación
        }, { once: true });
    });
});
</script>
