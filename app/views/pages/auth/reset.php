<?php require RUTA_APP . '/views/layout/landing/header.php'; ?>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card p-4 shadow-lg" style="width: 25rem;">
        <h2 class="text-center mb-4">Recuperar Contraseña</h2>
        <p class="text-center">Ingresa tu correo electrónico para enviarte un enlace de restablecimiento.</p>
        <form method="post" action="<?php echo RUTA_URL; ?>/authController/enviar_password">
            <div class="mb-3">
                <label for="email" class="form-label">Correo electrónico</label>
                <input type="email" class="form-control pulse-once" id="email" name="email" placeholder="Ingresa tu email" required>
            </div>
            <button type="submit" class="estilo-botones pulse-once w-100">Enviar</button>
        </form>
        <div class="mt-3 text-center">
            <a href="<?php echo RUTA_URL; ?>/authController/login">Volver al inicio de sesión</a>
        </div>
    </div>
</div>

<?php require RUTA_APP . '/views/layout/landing/footer.php'; ?>

<style>
    /* Estilo del botón con efecto de onda */
    .estilo-botones {
        position: relative;
        overflow: hidden;
        background: #0f0c29;
        background: -webkit-linear-gradient(to bottom, #24243e, #302b63, #0f0c29);
        background: linear-gradient(to bottom, #24243e, #302b63, #0f0c29);
        color: #fff;
        border: none;
        padding: 10px;
        font-weight: bold;
        text-transform: uppercase;
        cursor: pointer;
        transition: transform 0.3s ease;
    }

    .estilo-botones:before {
        content: '';
        position: absolute;
        background: rgba(255, 255, 255, 0.3);
        width: 300%;
        height: 300%;
        left: 50%;
        top: 50%;
        border-radius: 50%;
        transform: translate(-50%, -50%) scale(0);
        transition: transform 0.5s ease;
    }

    .estilo-botones:hover {
        animation: rotateScale 0.6s ease forwards;
    }

    .estilo-botones:active:before {
        transform: translate(-50%, -50%) scale(1);
    }

    /* Animación pulse */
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

    /* Animación de rotación y escalado */
    @keyframes rotateScale {
        0% { transform: scale(1) rotate(0deg); }
        25% { transform: scale(1.05) rotate(2deg); }
        50% { transform: scale(1.1) rotate(-2deg); }
        75% { transform: scale(1.05) rotate(1deg); }
        100% { transform: scale(1) rotate(0deg); }
    }
</style>

<script>
// Agregar evento de clic para activar la animación una vez en el campo de email y el botón
document.querySelectorAll('.pulse-once').forEach((element) => {
    element.addEventListener('click', function() {
        this.classList.add('clicked');
        this.addEventListener('animationend', () => {
            this.classList.remove('clicked');
        }, { once: true });
    });
});
</script>
