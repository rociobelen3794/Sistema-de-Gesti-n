<?php require RUTA_APP . '/views/layout/admin/header.php'; ?>

<div class="container mt-2">
    <h2>Listado de Categorías Inactivas</h2>
    <a href="<?php echo RUTA_URL; ?>/adminController/altaCategoriaVista" class="btn btn-primary">Agregar Categoría</a>

    <?php if (!empty($data['mensaje'])) : ?>
        <div class="alert alert-info"><?php echo htmlspecialchars($data['mensaje']); ?></div>
    <?php endif; ?>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($data['categorias'])) : ?>
                <?php foreach ($data['categorias'] as $categoria) : ?>
                    <tr>
                        <td><?= isset($categoria->IdCategoria) ? htmlspecialchars($categoria->IdCategoria) : 'N/A' ?></td>
                        <td><?= isset($categoria->NombreCategoria) ? htmlspecialchars($categoria->NombreCategoria) : 'N/A' ?></td>
                        <td><?= isset($categoria->descripcion_categoria) ? htmlspecialchars($categoria->descripcion_categoria) : 'N/A' ?></td>
                        <td>
                            <!-- Enlace de activar con el ID de la categoría como parámetro -->
                            <a href="<?php echo RUTA_URL; ?>/adminController/activarCategoria/<?php echo $categoria->IdCategoria; ?>" 
                               class="btn btn-warning" 
                               onclick="return confirm('¿Estás seguro de reactivar esta categoría?');">Activar</a> 
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="4" class="no-categorias">No hay categorías inactivas.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div>
        <a href="<?php echo RUTA_URL; ?>/adminController/abmCategorias" class="btn btn-action">Ver Categorías Activas</a>
        <a href="<?php echo RUTA_URL; ?>/adminController/abmCategoriasInactivas" class="btn btn-action">Ver Categorías Inactivas</a>
        <a href="<?php echo RUTA_URL; ?>/adminController/abmCategoriasTodas" class="btn btn-action">Ver Todas las Categorías</a>
    </div>
</div>

<?php require RUTA_APP . '/views/layout/admin/footer.php'; ?>

<!-- Agrega este código CSS directamente en tu archivo .php, dentro de un bloque <style> -->
<style>
    .table th, .table td {
        background-color: rgba(255, 255, 255, 0.8);
        border: 1px solid #ddd;
        padding: 10px;
        border-radius: 8px;
    }

    .table tbody tr td.no-categorias {
        background-color: rgba(211, 211, 211, 0.8);
        color: #333;
        font-weight: bold;
        text-align: center;
        padding: 20px;
        border-radius: 10px;
    }

    .table thead {
        background-color: rgba(108, 117, 125, 0.8);
        color: white;
        text-align: center;
        border-radius: 10px 10px 0 0;
    }

    .btn {
        display: inline-block;
        padding: 10px 20px;
        font-size: 16px;
        font-weight: bold;
        text-align: center;
        text-decoration: none;
        border-radius: 8px;
        transition: all 0.3s ease;
        cursor: pointer;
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

    .btn-action {
        background-color: #95a5a6;
        color: white;
    }

    .btn-action:hover {
        background-color: #7f8c8d;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }
</style>
