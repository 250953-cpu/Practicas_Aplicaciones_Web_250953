<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit();
}

require "conexion.php";

// Recibir ID del usuario
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("ID de usuario no válido.");
}

// Evitar eliminar la propia cuenta
if ($id == $_SESSION["id"]) {
    die("No puedes eliminar tu propia cuenta. <br><br><a href='usuarios.php'>Volver</a>");
}

// Eliminación física (Hard Delete)
// ¡Cuidado! El registro desaparece y no se puede recuperar sin un respaldo.
$sql = "DELETE FROM usuarios WHERE id = ?";

$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

mysqli_close($conexion);

// Regresar al listado
header("Location: usuarios.php");
exit();
?>
