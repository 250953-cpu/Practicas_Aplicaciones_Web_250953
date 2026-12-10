<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit();
}

require "conexion.php";

// Recibir datos
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$nombre = trim($_POST["nombre"] ?? "");
$email = trim($_POST["email"] ?? "");

// Validar datos
if (!$id || $nombre == "" || $email == "") {
    die("Todos los campos son obligatorios.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Correo electrónico no válido.");
}

// Verificar que el correo no pertenezca a otro usuario
$sql = "SELECT id FROM usuarios
        WHERE email = ? AND id != ?";

$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "si", $email, $id);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($resultado) > 0) {
    die("El correo ya pertenece a otro usuario.");
}

// Actualizar datos (el id solo va en WHERE, nunca se modifica)
$sql = "UPDATE usuarios
        SET nombre = ?, email = ?
        WHERE id = ?";

$stmt = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ssi",
    $nombre,
    $email,
    $id
);

if (mysqli_stmt_execute($stmt)) {
    // Si el usuario editó su propio nombre, se actualiza también en la sesión
    if ($id == $_SESSION["id"]) {
        $_SESSION["nombre"] = $nombre;
    }

    mysqli_close($conexion);
    header("Location: usuarios.php");
    exit();
} else {
    echo "Error al actualizar el usuario.";
}

mysqli_close($conexion);
?>
