<?php
session_start();
require 'conexion.php';
if (!isset($_SESSION['rol'])) { header("Location: index.php"); exit(); }

$rol = $_SESSION['rol'];
$user_id = $_SESSION['id'];

// Acciones de procesamiento
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['crear_usuario']) && $rol == 'Administrador') {
        $nom = $_POST['nombre']; $em = $_POST['email']; $pass = $_POST['contrasena']; $r = $_POST['rol_u'];
        $conexion->query("INSERT INTO usuarios (nombre, email, contrasena, rol) VALUES ('$nom', '$em', '$pass', '$r')");
    }
    if (isset($_POST['crear_tarea']) && $rol == 'Gerente') {
        $tit = $_POST['titulo']; $desc = $_POST['descripcion']; $asig = $_POST['asignado_a'];
        $conexion->query("INSERT INTO tareas (titulo, descripcion, asignado_a) VALUES ('$tit', '$desc', '$asig')");
    }
    if (isset($_POST['actualizar_estado']) && $rol == 'Miembro') {
        $t_id = $_POST['tarea_id']; $est = $_POST['estado'];
        $conexion->query("UPDATE tareas SET estado='$est' WHERE id='$t_id' AND asignado_a='$user_id'");
    }
    header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Tareas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container-fluid">
            <span class="navbar-brand">Panel: <?= $_SESSION['nombre'] ?> (<?= $rol ?>)</span>
            <a href="logout.php" class="btn btn-danger btn-sm">Cerrar Sesión</a>
        </div>
    </nav>

    <div class="container">
        <?php if ($rol == 'Administrador'): ?>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">Crear Usuario</div>
                        <div class="card-body">
                            <form method="POST">
                                <input type="hidden" name="crear_usuario" value="1">
                                <div class="mb-2"><input type="text" name="nombre" class="form-control" placeholder="Nombre" required></div>
                                <div class="mb-2"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
                                <div class="mb-2"><input type="password" name="contrasena" class="form-control" placeholder="Clave" required></div>
                                <div class="mb-2">
                                    <select name="rol_u" class="form-select">
                                        <option>Gerente</option>
                                        <option>Miembro</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 btn-sm">Registrar</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="card shadow-sm">
                        <div class="card-header bg-dark text-white">Usuarios del Sistema</div>
                        <div class="card-body">
                            <table class="table table-striped table-sm">
                                <thead><tr><th>ID</th><th>Nombre</th><th>Email</th><th>Rol</th></tr></thead>
                                <tbody>
                                    <?php $u = $conexion->query("SELECT * FROM usuarios"); while($row = $u->fetch_assoc()) { echo "<tr><td>{$row['id']}</td><td>{$row['nombre']}</td><td>{$row['email']}</td><td>{$row['rol']}</td></tr>"; } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        <?php elseif ($rol == 'Gerente'): ?>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-success text-white">Crear y Asignar Tarea</div>
                        <div class="card-body">
                            <form method="POST">
                                <input type="hidden" name="crear_tarea" value="1">
                                <div class="mb-2"><input type="text" name="titulo" class="form-control" placeholder="Título Tarea" required></div>
                                <div class="mb-2"><textarea name="descripcion" class="form-control" placeholder="Descripción"></textarea></div>
                                <div class="mb-2">
                                    <label class="small text-muted">Asignar a Miembro:</label>
                                    <select name="asignado_a" class="form-select">
                                        <?php $m = $conexion->query("SELECT id, nombre FROM usuarios WHERE rol='Miembro'"); while($miem = $m->fetch_assoc()) { echo "<option value='{$miem['id']}'>{$miem['nombre']}</option>"; } ?>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-success w-100 btn-sm">Crear Tarea</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="card shadow-sm">
                        <div class="card-header bg-dark text-white">Monitoreo Global de Tareas</div>
                        <div class="card-body">
                            <table class="table table-bordered table-sm">
                                <thead><tr><th>Tarea</th><th>Descripción</th><th>Asignado A</th><th>Estado</th></tr></thead>
                                <tbody>
                                    <?php $t = $conexion->query("SELECT t.*, u.nombre FROM tareas t LEFT JOIN usuarios u ON t.asignado_a = u.id"); while($row = $t->fetch_assoc()) { echo "<tr><td>{$row['titulo']}</td><td>{$row['descripcion']}</td><td>{$row['nombre']}</td><td><span class='badge bg-secondary'>{$row['estado']}</span></td></tr>"; } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        <?php elseif ($rol == 'Miembro'): ?>
            <div class="card shadow-sm col-md-10 mx-auto">
                <div class="card-header bg-info text-dark font-weight-bold">Mis Tareas Asignadas</div>
                <div class="card-body">
                    <table class="table table-hover">
                        <thead><tr><th>Título</th><th>Descripción</th><th>Estado Actual</th><th>Cambiar Estado</th></tr></thead>
                        <tbody>
                            <?php 
                            $mis_t = $conexion->query("SELECT * FROM tareas WHERE asignado_a = '$user_id'");
                            while($row = $mis_t->fetch_assoc()):
                            ?>
                            <tr>
                                <td><?= $row['titulo'] ?></td>
                                <td><?= $row['descripcion'] ?></td>
                                <td><span class="badge bg-warning text-dark"><?= $row['estado'] ?></span></td>
                                <td>
                                    <form method="POST" class="d-flex gap-2">
                                        <input type="hidden" name="actualizar_estado" value="1">
                                        <input type="hidden" name="tarea_id" value="<?= $row['id'] ?>">
                                        <select name="estado" class="form-select form-select-sm">
                                            <option value="Pendiente">Pendiente</option>
                                            <option value="En Progreso">En Progreso</option>
                                            <option value="Completada">Completada</option>
                                        </select>
                                        <button type="submit" class="btn btn-dark btn-sm">Ok</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>