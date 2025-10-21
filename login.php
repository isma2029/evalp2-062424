<?php
session_start();

// Si ya está autenticado, ir directo al panel
if (isset($_SESSION["usuario"])) {
    header("Location: panel.php");
    exit();
}
require_once __DIR__ . '/db_connection.php';

// Sanitizar entrada
$usuario = '';
$clave = '';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
    $clave   = isset($_POST['clave']) ? trim($_POST['clave']) : '';

    // Autenticación con consulta preparada
    if ($stmt = $mysqli->prepare('SELECT `password` FROM `users` WHERE `username` = ? LIMIT 1')) {
        $stmt->bind_param('s', $usuario);
        $stmt->execute();
        $stmt->bind_result($password_db);
        if ($stmt->fetch()) {
            // Comparación simple (contraseña en texto plano en .sql). Para producción usar password_hash/verify
            if ($clave === $password_db) {
                $_SESSION['usuario'] = $usuario;
                $stmt->close();
                header('Location: panel.php');
                exit();
            }
        }
        $stmt->close();
    }
    $error = 'Usuario o contraseña inválidos.';
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width:420px;">
        <h2 class="text-center">Inicio de Sesión</h2>
        
        <?php if (isset($error)) : ?>
            <div class="alert alert-danger mt-3"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        <form method="POST" class="p-3 bg-white rounded shadow-sm mt-3">
            <div class="mb-2">
                <input type="text" name="usuario" class="form-control" placeholder="Usuario" value="<?php echo htmlspecialchars($usuario, ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="mb-3">
                <input type="password" name="clave" class="form-control" placeholder="Contraseña" required>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">Ingresar</button>
                <button type="reset" class="btn btn-outline-secondary flex-fill">Limpiar</button>
            </div>
        </form>
    </div>
</body>
</html>
