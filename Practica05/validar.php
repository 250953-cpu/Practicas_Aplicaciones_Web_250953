<?php
session_start();

require "conexion.php";

$email = $_POST["email"] ?? "";
$password = $_POST["password"] ?? "";

// Solo pueden entrar los usuarios activos (status = 1)
$sql = "SELECT id, nombre, password
        FROM usuarios
        WHERE email = ? AND status = 1";

$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$usuario = mysqli_fetch_assoc($resultado);

$acceso = false;

if ($usuario) {
    if (password_verify($password, $usuario["password"])) {
        // Contraseña creada con password_hash() (registro.php)
        $acceso = true;
    } elseif (md5($password) === $usuario["password"]) {
        // Contraseña antigua guardada con md5() desde el script SQL.
        // Se acepta y se convierte a password_hash() para que quede segura.
        $acceso = true;

        $nuevo_hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE usuarios SET password = ? WHERE id = ?";
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "si", $nuevo_hash, $usuario["id"]);
        mysqli_stmt_execute($stmt);
    }
}

if ($acceso) {
    session_regenerate_id(true);

    $_SESSION["id"] = $usuario["id"];
    $_SESSION["nombre"] = $usuario["nombre"];

    mysqli_close($conexion);
    header("Location: dashboard.php");
    exit();
} else {
    echo "Correo o contraseña incorrectos.";
    echo "<br><br>";
    echo "<a href='index.php'>Volver a intentar</a>";
}

mysqli_close($conexion);
?>
