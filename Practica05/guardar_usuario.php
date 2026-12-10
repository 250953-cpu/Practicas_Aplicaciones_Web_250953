<?php
require "conexion.php";

// Recibir datos del formulario
$nombre = trim($_POST["nombre"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$confirmar = $_POST["confirmar"] ?? "";

// Validar campos vacíos
if ($nombre == "" || $email == "" || $password == "") {
    die("Todos los campos son obligatorios.");
}

// Validar correo
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Correo electrónico no válido.");
}

// Validar contraseñas
if ($password != $confirmar) {
    die("Las contraseñas no coinciden.");
}

// Verificar si el correo ya existe
$sql = "SELECT id FROM usuarios WHERE email = ?";

$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($resultado) > 0) {
    die("El correo ya está registrado.");
}

// Cifrar contraseña
$password_segura = password_hash($password, PASSWORD_DEFAULT);

// Insertar usuario
$sql = "INSERT INTO usuarios (nombre, email, password)
        VALUES (?, ?, ?)";

$stmt = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "sss",
    $nombre,
    $email,
    $password_segura
);

if (mysqli_stmt_execute($stmt)) {
    echo "Usuario registrado correctamente.";
    echo "<br><br>";
    echo "<a href='index.php'>Iniciar sesión</a>";
} else {
    echo "Error al registrar usuario.";
}

mysqli_close($conexion);
?>
