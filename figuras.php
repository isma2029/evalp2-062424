<?php
session_start();
// Sanitización y valores por defecto
$b = isset($_POST['base']) ? filter_var($_POST['base'], FILTER_VALIDATE_FLOAT) : '';
$h = isset($_POST['altura']) ? filter_var($_POST['altura'], FILTER_VALIDATE_FLOAT) : '';
$r = isset($_POST['radio']) ? filter_var($_POST['radio'], FILTER_VALIDATE_FLOAT) : '';
$hC = isset($_POST['alturaC']) ? filter_var($_POST['alturaC'], FILTER_VALIDATE_FLOAT) : '';

// Mensajes separados por cada formulario, persistentes en sesión
if (!isset($_SESSION['mensajeRect'])) $_SESSION['mensajeRect'] = '';
if (!isset($_SESSION['mensajeCil']))  $_SESSION['mensajeCil']  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Limpiar resultados (mantener valores)
    if (isset($_POST['limpiar_rect'])) {
        $_SESSION['mensajeRect'] = '';
    } elseif (isset($_POST['rectangulo'])) {
        if ($b !== false && $h !== false && $b > 0 && $h > 0) {
            $area = $b * $h;
            $perimetro = 2 * ($b + $h);
            $_SESSION['mensajeRect'] = "<div class='alert alert-info mt-3'>Área: " . round($area, 2) . " | Perímetro: " . round($perimetro, 2) . "</div>";
        } else {
            $_SESSION['mensajeRect'] = "<div class='alert alert-danger mt-3'>Ingrese valores numéricos positivos para base y altura.</div>";
        }
    } elseif (isset($_POST['limpiar_cil'])) {
        $_SESSION['mensajeCil'] = '';
    } elseif (isset($_POST['cilindro'])) {
        if ($r !== false && $hC !== false && $r > 0 && $hC > 0) {
            $area = 2 * M_PI * $r * ($hC + $r);
            $volumen = M_PI * pow($r, 2) * $hC;
            $_SESSION['mensajeCil'] = "<div class='alert alert-info mt-3'>Área: " . round($area, 2) . " | Volumen: " . round($volumen, 2) . "</div>";
        } else {
            $_SESSION['mensajeCil'] = "<div class='alert alert-danger mt-3'>Ingrese valores numéricos positivos para radio y altura.</div>";
        }
    }
}

// Traer mensajes actuales desde sesión
$mensajeRect = $_SESSION['mensajeRect'];
$mensajeCil  = $_SESSION['mensajeCil'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Figuras Geométricas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2>Ejercicio: Cálculo de Áreas y Volúmenes</h2>
    <div class="mb-3">
        <a href="index.php" class="btn btn-link p-0">← Regresar al inicio</a>
    </div>

    <form method="POST" class="p-3 bg-light rounded">
        <h4>Rectángulo</h4>
        <input type="number" name="base" class="form-control mb-2" placeholder="Base" step="any" min="0.000001" value="<?php echo htmlspecialchars($b === '' ? '' : (string)$b, ENT_QUOTES, 'UTF-8'); ?>" required>
        <input type="number" name="altura" class="form-control mb-2" placeholder="Altura" step="any" min="0.000001" value="<?php echo htmlspecialchars($h === '' ? '' : (string)$h, ENT_QUOTES, 'UTF-8'); ?>" required>
        <div class="d-flex gap-2">
            <button name="rectangulo" class="btn btn-success">Calcular Rectángulo</button>
            <button type="submit" name="limpiar_rect" class="btn btn-outline-secondary">Limpiar resultados</button>
        </div>
    </form>
    <?php if (!empty($mensajeRect)) { echo $mensajeRect; } ?>

    <form method="POST" class="p-3 bg-light rounded mt-4">
        <h4>Cilindro</h4>
        <input type="number" name="radio" class="form-control mb-2" placeholder="Radio" step="any" min="0.000001" value="<?php echo htmlspecialchars($r === '' ? '' : (string)$r, ENT_QUOTES, 'UTF-8'); ?>" required>
        <input type="number" name="alturaC" class="form-control mb-2" placeholder="Altura" step="any" min="0.000001" value="<?php echo htmlspecialchars($hC === '' ? '' : (string)$hC, ENT_QUOTES, 'UTF-8'); ?>" required>
        <div class="d-flex gap-2">
            <button name="cilindro" class="btn btn-primary">Calcular Cilindro</button>
            <button type="submit" name="limpiar_cil" class="btn btn-outline-secondary">Limpiar resultados</button>
        </div>
    </form>
    <?php if (!empty($mensajeCil)) { echo $mensajeCil; } ?>
</body>
</html>
