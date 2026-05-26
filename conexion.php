<?php
$conexion = new mysqli("localhost", "root", "", "pwa_tareas_equipos");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>