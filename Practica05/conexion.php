<?php
// Conexión a la base de datos de MECAGEST
$conexion = mysqli_connect(
    "localhost",   // Servidor
    "root",        // Usuario de MySQL
    "",            // Contraseña de MySQL (en XAMPP normalmente va vacía)
    "db_mecagest"  // Nombre de la base de datos
);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Para que los acentos y la ñ se guarden y muestren bien
mysqli_set_charset($conexion, "utf8mb4");
?>
