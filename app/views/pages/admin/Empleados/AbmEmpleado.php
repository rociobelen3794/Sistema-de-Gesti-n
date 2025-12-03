<!-- ABMEmpleado.php -->
<h2>Gestión de Empleados</h2>

<!-- Formulario para crear un nuevo empleado -->
<form action="ruta_a_crear_empleado" method="POST">
    <!-- Campos del formulario (Nombre, Apellido, Sueldo, etc.) -->
</form>

<!-- Tabla de empleados -->
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <!-- Lista de empleados -->
        <tr>
            <td>1</td>
            <td>Juan</td>
            <td>Pérez</td>
            <td>
                <a href="editar_empleado/1">Editar</a>
                <a href="eliminar_empleado/1">Eliminar</a>
            </td>
        </tr>
    </tbody>
</table>
