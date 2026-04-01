<?php
session_start();
// Conexión MySQL (ajusta tus credenciales)
$mysqli = new mysqli("localhost", "root", "", "ecovigilant");
$mysqli->set_charset("utf8");

// ============ LOGIN =============
if (isset($_POST['login'])) {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $stmt = $mysqli->prepare("SELECT password FROM admin_users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->bind_result($hash);
    if ($stmt->fetch() && password_verify($password, $hash)) {
        $_SESSION["admin"] = $username;
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $login_error = "Usuario o contraseña incorrectos.";
    }
    $stmt->close();
}

// ============ LOGOUT ============
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin_dashboard.php");
    exit();
}

// ============ AGREGAR MENSAJE DESDE FORMULARIO ============
if (isset($_POST['enviar_mensaje'])) {
    $nombre = $mysqli->real_escape_string($_POST['nombre']);
    $email = $mysqli->real_escape_string($_POST['email']);
    $mensaje = $mysqli->real_escape_string($_POST['mensaje']);
    $mysqli->query("INSERT INTO contacto (nombre, email, mensaje) VALUES ('$nombre', '$email', '$mensaje')");
    $enviado = true;
}

// ============ ELIMINAR MENSAJE ============
if (isset($_GET['eliminar']) && isset($_SESSION["admin"])) {
    $id = intval($_GET['eliminar']);
    $mysqli->query("DELETE FROM contacto WHERE id=$id");
    header("Location: admin_dashboard.php");
    exit();
}

// ============ CONSULTA DE MENSAJES ============
$mensajes = [];
if (isset($_SESSION["admin"])) {
    $result = $mysqli->query("SELECT * FROM contacto ORDER BY fecha DESC");
    while ($row = $result->fetch_assoc()) {
        $mensajes[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administrador - Ecovigilant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f3fbf7; }
        .footer { background: #222; color: #fff; padding: 20px 0; }
    </style>
</head>
<body>
<div class="container my-5">

    <h2 class="mb-4 text-success">Panel de Administración - Ecovigilant</h2>

    <?php if (!isset($_SESSION["admin"])): ?>
        <!-- ========== LOGIN FORMULARIO ========== -->
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow">
                    <div class="card-body">
                        <h4 class="mb-4">Acceso Administrador</h4>
                        <?php if (!empty($login_error)): ?>
                            <div class="alert alert-danger"><?= $login_error ?></div>
                        <?php endif; ?>
                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label">Usuario</label>
                                <input type="text" name="username" class="form-control" required autofocus>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Contraseña</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <button class="btn btn-success w-100" name="login" type="submit">Ingresar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- ========== DASHBOARD MENSAJES ========== -->
        <div class="mb-3 text-end">
            <a href="admin_dashboard.php?logout=1" class="btn btn-danger btn-sm">Cerrar sesión</a>
        </div>
        <h5 class="mb-3">Mensajes recibidos desde el formulario de contacto:</h5>
        <?php if (empty($mensajes)): ?>
            <div class="alert alert-warning">No hay mensajes aún.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>#</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Mensaje</th>
                            <th>Fecha</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach($mensajes as $i => $m): ?>
                        <tr>
                            <td><?= $i+1 ?></td>
                            <td><?= htmlspecialchars($m['nombre']) ?></td>
                            <td><?= htmlspecialchars($m['email']) ?></td>
                            <td><?= nl2br(htmlspecialchars(substr($m['mensaje'],0,80))) ?>...</td>
                            <td><?= $m['fecha'] ?></td>
                            <td>
                                <a href="admin_dashboard.php?eliminar=<?= $m['id'] ?>" onclick="return confirm('¿Eliminar este mensaje?')" class="btn btn-sm btn-outline-danger">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        <?php endif ?>
    <?php endif ?>

    <hr class="my-5">

   
</div>

<div class="footer text-center mt-5">
    <small>&copy; 2025 Ecovigilant. Todos los derechos reservados.</small>
</div>
</body>
</html>
