<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>MECAGEST - Registro de Usuarios</title>
</head>
<body>

<h2>Registro de Usuarios</h2>

<form action="guardar_usuario.php" method="POST">

    <label>Nombre:</label>
    <input type="text" name="nombre" required>

    <br><br>

    <label>Correo electrónico:</label>
    <input type="email" name="email" required>

    <br><br>

    <label>Contraseña:</label>
    <input type="password" name="password" required>

    <br><br>

    <label>Confirmar contraseña:</label>
    <input type="password" name="confirmar" required>

    <br><br>

    <button type="submit">Registrarse</button>

</form>

<p>
    ¿Ya tienes una cuenta?
    <a href="index.php">Iniciar sesión</a>
</p>

</body>
</html>
