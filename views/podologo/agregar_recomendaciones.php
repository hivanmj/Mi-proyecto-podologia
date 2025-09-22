<?php
require_once '../../config/database.php';
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'podologo') {
    header('Location: ../../views/auth/login.php');
    exit;
}

$reserva_id = $_GET['reserva_id'] ?? null;

if (!$reserva_id) {
    echo "ID de reserva no proporcionado.";
    exit;
}

// Obtener productos del inventario
$stmt = $pdo->query("SELECT * FROM inventario ORDER BY nombre ASC");
$productos = $stmt->fetchAll();

$recomendaciones_predefinidas = [
    "Usar calzado cómodo y adecuado.",
    "Mantener el área limpia y seca.",
    "Evitar caminar descalzo.",
    "Control de seguimiento en 15 días.",
    "Aplicar crema hidratante dos veces al día.",
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Recomendaciones</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3>Recomendaciones Post-Atención</h3>
<form method="POST" action="../../controllers/podologo/recomendaciones_controller.php">
    <input type="hidden" name="reserva_id" value="<?= htmlspecialchars($reserva_id) ?>">

        <!-- Productos utilizados -->
    <h4>Productos utilizados</h4>
    <div class="row">
        <?php foreach ($productos as $producto): ?>
            <div class="col-md-6 mb-3">
                <label class="form-label"><?= htmlspecialchars($producto['nombre']) ?> (Stock: <?= $producto['cantidad_actual'] ?>)</label>
                <input type="hidden" name="producto_id[]" value="<?= $producto['id'] ?>">
                <input type="number" class="form-control" name="cantidad_utilizada[]" min="0" max="<?= $producto['cantidad_actual'] ?>" placeholder="Cantidad usada">
            </div>
        <?php endforeach; ?>
    </div>


    <div class="mb-3">
        <label class="form-label">Selecciona una o más recomendaciones:</label>
        <?php foreach ($recomendaciones_predefinidas as $rec): ?>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="recomendaciones[]" value="<?= htmlspecialchars($rec) ?>" id="<?= md5($rec) ?>">
                <label class="form-check-label" for="<?= md5($rec) ?>"><?= htmlspecialchars($rec) ?></label>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="mb-3">
        <label for="personalizada" class="form-label">Otra recomendación (opcional):</label>
        <textarea name="recomendacion_personalizada" id="personalizada" class="form-control"></textarea>
    </div>

    <button type="submit" class="btn btn-success">Guardar y Finalizar</button>
    <a href="panel.php" class="btn btn-secondary">Cancelar</a>
</form>

</body>
</html>
