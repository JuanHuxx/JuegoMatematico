<?php
$host = "localhost";
$usuario = "root";       // Cambia si tu usuario es diferente
$contrasena = "";        // Contraseña de MySQL
$base_datos = "JuegoMatematico";

$conexion = new mysqli($host, $usuario, $contrasena, $base_datos);

if ($conexion->connect_error) {
    die("❌ Error de conexión: " . $conexion->connect_error);
}
// echo "✅ Conexión exitosa";
?>
