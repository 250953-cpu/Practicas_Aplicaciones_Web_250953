<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit();
}

require "conexion.php";

// Recibir ID mediante GET
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("ID de usuario no válido.");
}

// Consultar usuario
$sql = "SELECT id, nombre, email
        FROM usuarios
        WHERE id = ?";

$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$usuario = mysqli_fetch_assoc($resultado);

if (!$usuario) {
    die("Usuario no encontrado.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>MECAGEST - Editar Usuario</title>
</head>
<body>

<h2>Actualizar Usuario</h2>

<form action="actualizar_usuario.php" method="POST">

    <label>ID:</label>
    <!-- Se muestra pero no se puede modificar (disabled no se envía) -->
    <input type="number" value="<?php echo $usuario['id']; ?>" disabled>

    <!-- ID enviado de forma oculta -->
    <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">

    <br><br>

    <label>Nombre:</label>
    <input type="text" name="nombre"
           value="<?php echo htmlspecialchars($usuario['nombre'], ENT_QUOTES, 'UTF-8'); ?>"
           required>

    <br><br>

    <label>Correo electrónico:</label>
    <input type="email" name="email"
           value="<?php echo htmlspecialchars($usuario['email'], ENT_QUOTES, 'UTF-8'); ?>"
           required>

    <br><br>

    <button type="submit">Actualizar</button>
    <a href="usuarios.php">Cancelar</a>

</form>

</body>
</html>
<?php mysqli_close($conexion); ?>
