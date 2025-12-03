<footer class="py-3 my-4">
    <!-- Contenedor del sueldo -->
    <div class="salary-container text-center p-3 rounded mx-auto mt-4">
        <p class="salary-text">Su sueldo es de $ <span id="employee-salary">$978.318,57</span></p>
    </div>

    <!-- Línea horizontal -->
    <hr style="border: 1px solid #000; margin-top: 5rem; margin-bottom: 20px;">

    <!-- Derechos de autor con mejora visual -->
    <p class="text-center copyright-text">
        &copy; 2024 Sdg RRHH. Desarrollado por: Rocio Romero, Rodriguez Carlos, Santo Martin. Todos los derechos reservados. 
        La reproducción total o parcial está prohibida sin autorización expresa previa.
    </p>
</footer>

<!-- Estilos adicionales -->
<style>
    /* Contenedor del menú */
    .menu-container {
        background-color: rgba(0, 0, 0, 0.6); /* Fondo semitransparente */
        max-width: 600px; /* Tamaño máximo del recuadro */
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5); /* Sombra */
        border: 1px solid rgba(255, 255, 255, 0.2); /* Borde sutil */
    }

    /* Enlaces del menú */
    .nav-link {
        color: #fff; /* Texto blanco */
        font-weight: bold;
        font-size: 1.1rem; /* Tamaño del texto */
        transition: color 0.3s ease, background-color 0.3s ease;
    }

    .nav-link:hover {
        color: #ffc107; /* Amarillo brillante al pasar el mouse */
        background-color: rgba(255, 255, 255, 0.2); /* Fondo semitransparente en hover */
        border-radius: 5px; /* Bordes redondeados en hover */
    }

    /* Contenedor del sueldo */
    .salary-container {
        background-color: rgba(0, 0, 0, 0.6); /* Fondo semitransparente */
        max-width: 600px; /* Tamaño máximo del recuadro */
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5); /* Sombra */
        border: 1px solid rgba(255, 255, 255, 0.2); /* Borde sutil */
        color: #fff; /* Texto blanco */
    }

    /* Texto del sueldo */
    .salary-text {
        font-size: 1.2rem; /* Tamaño de texto */
        font-weight: bold;
        text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.7); /* Sombra para contraste */
        padding: 10px; /* Espaciado */
        transition: transform 0.3s ease, color 0.3s ease; /* Transiciones suaves */
    }

    .salary-text:hover {
        color: #ffc107; /* Amarillo brillante al pasar el mouse */
        transform: scale(1.1); /* Aumenta ligeramente el tamaño */
    }

    /* Estilos de los derechos de autor */
    .copyright-text {
        color: #fff; /* Texto blanco */
        font-size: 1rem; /* Tamaño adecuado para los derechos de autor */
        text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.7); /* Sombra sutil para contraste */
        background-color: rgba(0, 0, 0, 0.6); /* Fondo semitransparente */
        padding: 10px; /* Espaciado alrededor del texto */
        border-radius: 5px; /* Bordes redondeados */
        margin-top: 20px; /* Espaciado desde la línea horizontal */
    }
</style>
