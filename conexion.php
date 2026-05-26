<?php
$conexion = new mysqli("sql308.infinityfree.com", "if0_41988877", "p6lN9VsS3qVZMTC", "if0_41988877_tareas5");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>