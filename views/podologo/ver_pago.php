<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'podologo') {
    header('Location: ../../views/auth/login.php');
    exit;
}

if (!isset($_GET['reserva_id'])) {
    echo "Reserva no especificada.";
    exit;
}

require_once '../../config/database.php';

$reserva_id = $_GET['reserva_id'];

$stmt = $pdo->prepare("
    SELECT p.*, u.nombre, u.apellido, d.fecha, d.hora_inicio 
    FROM pagos p
    JOIN reservas r ON p.reserva_id = r.id
    JOIN users u ON r.paciente_id = u.id
    JOIN disponibilidades d ON r.disponibilidad_id = d.id
    WHERE p.reserva_id = ?
");
$stmt->execute([$reserva_id]);
$pago = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pago) {
    echo "No se encontró información de pago para esta reserva.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle de Pago</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">Detalle del Pago de la Reserva</h2>

    <div class="card shadow">
        <div class="card-body">
            <h5 class="card-title">Paciente: <?= htmlspecialchars($pago['nombre'] . ' ' . $pago['apellido']) ?></h5>
            <p class="card-text"><strong>Fecha de la reserva:</strong> <?= htmlspecialchars($pago['fecha']) ?> a las <?= substr($pago['hora_inicio'], 0, 5) ?></p>
            <p class="card-text"><strong>Monto:</strong> $<?= number_format($pago['monto'], 0, ',', '.') ?></p>
            <p class="card-text"><strong>Método de Pago:</strong> <?= htmlspecialchars($pago['metodo_pago']) ?></p>
            <p class="card-text"><strong>Estado del Pago:</strong> 
                <?php
                    $estado_color = match ($pago['estado_pago']) {
                        'pendiente' => 'text-warning',
                        'pagado' => 'text-success',
                        'rechazado' => 'text-danger',
                        default => 'text-secondary'
                    };
                ?>
                <span class="<?= $estado_color ?>"><?= ucfirst($pago['estado_pago']) ?></span>
            </p>
            <p class="card-text"><strong>Fecha de Registro:</strong> <?= htmlspecialchars($pago['fecha_registro']) ?></p>
        </div>
    </div>

    <a href="panel.php" class="btn btn-secondary mt-3">Volver al Panel</a>
</div>

</body>
</html>
