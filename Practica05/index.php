<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>MECAGEST - Iniciar Sesión</title>
</head>
<body>

<h2>Iniciar Sesión</h2>

<form action="validar.php" method="POST">

    <label>Correo electrónico:</label>
    <input type="email" name="email" required>

    <br><br>

    <label>Contraseña:</label>
    <input type="password" name="password" required>

    <br><br>

    <button type="submit">Ingresar</button>

</form>

<p>
    ¿No tienes una cuenta?
    <a href="registro.php">Regístrate aquí</a>
</p>

</body>
</html>
