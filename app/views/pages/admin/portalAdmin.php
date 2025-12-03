<?php require RUTA_APP . '/views/layout/admin/header.php'; ?>

<!-- Agregar estilo en línea para la imagen de fondo fijo -->
<style>
    /* Estilo para la imagen de fondo fija */
    body {
        margin: 0; /* Elimina márgenes predeterminados */
        overflow-x: hidden; /* Evita el desplazamiento horizontal */
    }

    .background-image {
        position: fixed; /* Fija la imagen de fondo */
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: url('<?php echo RUTA_URL; ?>/public/img/admin.webp');
        background-size: cover; /* Hace que la imagen ocupe todo el fondo */
        background-position: center; /* Centra la imagen en la pantalla */
        background-repeat: no-repeat; /* Evita que la imagen se repita */
        z-index: -1; /* Coloca la imagen detrás del contenido */
    }

    .title {
        color: white; /* Cambia el color del texto para hacerlo visible sobre el fondo */
        text-align: center; /* Centra el texto */
        font-size: 2rem; /* Ajusta el tamaño del texto */
        background-color: rgba(0, 0, 0, 0.5); /* Fondo semi-transparente para el texto */
        padding: 20px; /* Espaciado alrededor del texto */
        border-radius: 10px; /* Bordes redondeados */
        position: relative; /* Mantiene el texto sobre la imagen */
        z-index: 1; /* Asegura que el texto esté por encima del fondo */
    }
</style>

<!-- Agregar el div de la imagen de fondo -->
<div class="background-image"></div>

<h1 class="title">
    Bienvenido(a) al portal de Recursos Humanos55,
    <?php echo $_SESSION['Dni']; ?>
</h1>

<?php require RUTA_APP . '/views/layout/admin/footer.php'; ?>
