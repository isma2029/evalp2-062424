<?php
// Sanitizar y preservar valores
$a = isset($_POST['lado1']) ? filter_var($_POST['lado1'], FILTER_VALIDATE_FLOAT) : '';
$b = isset($_POST['lado2']) ? filter_var($_POST['lado2'], FILTER_VALIDATE_FLOAT) : '';
$c = isset($_POST['lado3']) ? filter_var($_POST['lado3'], FILTER_VALIDATE_FLOAT) : '';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['limpiar_result'])) {
        $msg = '';
    } else if ($a !== false && $b !== false && $c !== false && $a > 0 && $b > 0 && $c > 0) {
        if (($a + $b > $c) && ($a + $c > $b) && ($b + $c > $a)) {
            if ($a == $b && $b == $c) {
                $msg = "<div class='alert alert-success mt-3'>Triángulo Equilátero</div>";
            } elseif ($a == $b || $a == $c || $b == $c) {
                $msg = "<div class='alert alert-warning mt-3'>Triángulo Isósceles</div>";
            } else {
                $msg = "<div class='alert alert-info mt-3'>Triángulo Escaleno</div>";
            }
        } else {
            $msg = "<div class='alert alert-danger mt-3'>Los lados no forman un triángulo válido.</div>";
        }
    } else {
        $msg = "<div class='alert alert-danger mt-3'>Los lados deben ser numéricos y positivos.</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Clasificación de Triángulos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2>Ejercicio: Clasificación de Triángulos</h2>
    <div class="mb-3">
        <a href="index.php" class="btn btn-link p-0">← Regresar al inicio</a>
    </div>

    <form method="POST" class="p-3 bg-light rounded">
        <input type="number" name="lado1" class="form-control mb-2" placeholder="Lado 1" step="any" min="0.000001" value="<?php echo htmlspecialchars($a === '' ? '' : (string)$a, ENT_QUOTES, 'UTF-8'); ?>" required>
        <input type="number" name="lado2" class="form-control mb-2" placeholder="Lado 2" step="any" min="0.000001" value="<?php echo htmlspecialchars($b === '' ? '' : (string)$b, ENT_QUOTES, 'UTF-8'); ?>" required>
        <input type="number" name="lado3" class="form-control mb-2" placeholder="Lado 3" step="any" min="0.000001" value="<?php echo htmlspecialchars($c === '' ? '' : (string)$c, ENT_QUOTES, 'UTF-8'); ?>" required>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary w-100">Clasificar</button>
            <button type="submit" name="limpiar_result" class="btn btn-outline-secondary w-100">Limpiar resultados</button>
        </div>
    </form>

    <?php if (!empty($msg)) { echo $msg; } ?>
</body>
</html>
