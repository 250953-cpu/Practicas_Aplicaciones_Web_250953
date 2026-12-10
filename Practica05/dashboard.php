<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>MECAGEST - Dashboard</title>
</head>
<body>

<h1>Bienvenido a MECAGEST</h1>

<p>
    Hola,
    <?php echo htmlspecialchars($_SESSION["nombre"]); ?>
</p>

<a href="usuarios.php">Ver usuarios</a>

<br><br>

<a href="logout.php">Cerrar sesión</a>

</body>
</html>
