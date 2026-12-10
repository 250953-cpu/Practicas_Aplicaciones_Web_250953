<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit();
}

require "conexion.php";

// READ: consultar todos los usuarios (activos e inactivos)
$sql = "SELECT id, nombre, email, status
        FROM usuarios";

$resultado = mysqli_query($conexion, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>MECAGEST - Listado de Usuarios</title>
</head>
<body>

<h2>Listado de Usuarios</h2>

<a href="dashboard.php">Volver al Dashboard</a>

<br><br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Correo</th>
        <th>Estado</th>
        <th>Acción</th>
        <th>Editar</th>
        <th>Eliminar</th>
    </tr>

    <?php while ($usuario = mysqli_fetch_assoc($resultado)) { ?>
    <tr>
        <td><?php echo $usuario["id"]; ?></td>

        <td><?php echo htmlspecialchars($usuario["nombre"]); ?></td>

        <td><?php echo htmlspecialchars($usuario["email"]); ?></td>

        <td>
            <?php
            if ($usuario["status"] == 1) {
                echo "Activo";
            } else {
                echo "Inactivo";
            }
            ?>
        </td>

        <!-- Activar / Desactivar -->
        <td>
            <form action="cambiar_estado.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">

                <?php if ($usuario["status"] == 1) { ?>
                    <button type="submit">Desactivar</button>
                <?php } else { ?>
                    <button type="submit">Activar</button>
                <?php } ?>
            </form>
        </td>

        <!-- Editar -->
        <td>
            <a href="editar_usuario.php?id=<?php echo $usuario['id']; ?>">
                <button type="button">Editar</button>
            </a>
        </td>

        <!-- Eliminar (hard delete) -->
        <td>
            <form action="eliminar_usuario.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">
                <button type="submit">Eliminar</button>
            </form>
        </td>
    </tr>
    <?php } ?>

</table>

</body>
</html>
<?php mysqli_close($conexion); ?>
