<?php
session_start();
if(!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel Principal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="text-center mb-4">
            <h2 class="fw-semibold mb-1">Bienvenido, <?php echo htmlspecialchars($_SESSION["usuario"], ENT_QUOTES, 'UTF-8'); ?> ✅</h2>
            <p class="text-muted">Selecciona una opción para continuar</p>
        </div>

        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="figuras.php" class="btn btn-success btn-lg">Ejercicio Figuras</a>
            <a href="triangulos.php" class="btn btn-warning btn-lg">Ejercicio Triángulos</a>
            <a href="logout.php" class="btn btn-outline-danger btn-lg">Cerrar Sesión</a>
        </div>
    </div>
</body>
</html>
