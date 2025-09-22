<?php
session_start();

require_once(__DIR__ . '/../../config/database.php');
include __DIR__ . '/../includes/header.php';

// Verifica que el usuario sea podólogo
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'podologo') {
    header('Location: ../auth/login.php');
    exit;
}

$podologo_id = $_SESSION['usuario']['id'];

// --- Filtros de tiempo ---
$filtro = $_GET['filtro'] ?? 'todo';
$where = "WHERE r.id IS NOT NULL AND r.estado = 'realizada' AND d.podologo_id = :podologo_id";

if ($filtro === 'hoy') {
    $where .= " AND DATE(p.fecha_pago) = CURDATE()";
} elseif ($filtro === 'mes') {
    $where .= " AND MONTH(p.fecha_pago) = MONTH(CURDATE()) AND YEAR(p.fecha_pago) = YEAR(CURDATE())";
} elseif ($filtro === '30dias') {
    $where .= " AND p.fecha_pago >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
}

// --- Consulta general ---
$stmt = $pdo->prepare("
    SELECT 
        COUNT(p.id) AS total_pagos,
        SUM(CASE WHEN p.estado_pago = 'pagado' THEN p.monto ELSE 0 END) AS total_ingresos,
        SUM(CASE WHEN p.estado_pago = 'pendiente' THEN p.monto ELSE 0 END) AS total_pendiente
    FROM pagos p
    INNER JOIN reservas r ON p.reserva_id = r.id
    INNER JOIN disponibilidades d ON r.disponibilidad_id = d.id
    $where
");
$stmt->execute(['podologo_id' => $podologo_id]);
$stats = $stmt->fetch(PDO::FETCH_ASSOC);

// --- Pagos por método ---
$stmt = $pdo->prepare("
    SELECT metodo_pago, COUNT(*) AS cantidad, SUM(monto) AS total
    FROM pagos p
    INNER JOIN reservas r ON p.reserva_id = r.id
    INNER JOIN disponibilidades d ON r.disponibilidad_id = d.id
    $where
    GROUP BY metodo_pago
");
$stmt->execute(['podologo_id' => $podologo_id]);
$metodos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// --- Ingresos por mes ---
$stmt = $pdo->prepare("
    SELECT DATE_FORMAT(p.fecha_pago, '%Y-%m') AS mes, SUM(monto) AS total
    FROM pagos p
    INNER JOIN reservas r ON p.reserva_id = r.id
    INNER JOIN disponibilidades d ON r.disponibilidad_id = d.id
    $where
    GROUP BY mes
    ORDER BY mes ASC
");
$stmt->execute(['podologo_id' => $podologo_id]);
$mensual = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estadísticas de Pagos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="../../public/css/global.css" />
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="text-center mb-4">💵 Estadísticas de Pagos</h2>

    <!-- Botones de filtro -->
    <div class="text-center mb-3">
        <a href="?filtro=hoy" class="btn btn-outline-primary">Hoy</a>
        <a href="?filtro=mes" class="btn btn-outline-primary">Este mes</a>
        <a href="?filtro=30dias" class="btn btn-outline-primary">Últimos 30 días</a>
        <a href="?filtro=todo" class="btn btn-outline-secondary">Todo</a>
    </div>

    <!-- Resumen -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary">
                <div class="card-body text-center">
                    <h5>Total Pagos</h5>
                    <p class="fs-4"><?= $stats['total_pagos'] ?? 0 ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success">
                <div class="card-body text-center">
                    <h5>Total Ingresos</h5>
                    <p class="fs-4">$<?= number_format($stats['total_ingresos'] ?? 0, 0, ',', '.') ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-warning">
                <div class="card-body text-center">
                    <h5>Pendientes</h5>
                    <p class="fs-4">$<?= number_format($stats['total_pendiente'] ?? 0, 0, ',', '.') ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráfico Métodos -->
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">Distribución por Métodos de Pago</h5>
            <canvas id="chartMetodos"></canvas>
        </div>
    </div>

    <!-- Gráfico Mensual -->
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Ingresos por Mes</h5>
            <canvas id="chartMensual"></canvas>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="panel.php" class="btn btn-outline-dark">← Volver al Panel</a>
    </div>
</div>

<script>
// Datos Métodos
const dataMetodos = {
    labels: <?= json_encode(array_column($metodos, 'metodo_pago')) ?>,
    datasets: [{
        data: <?= json_encode(array_column($metodos, 'cantidad')) ?>,
        backgroundColor: ['#007bff', '#28a745', '#ffc107', '#dc3545', '#17a2b8']
    }]
};

new Chart(document.getElementById('chartMetodos'), {
    type: 'pie',
    data: dataMetodos,
    options: {
        plugins: {
            legend: {
                display: true,
                position: 'bottom'
            }
        }
    }
});

// Datos Mensuales
const dataMensual = {
    labels: <?= json_encode(array_column($mensual, 'mes')) ?>,
    datasets: [{
        label: 'Ingresos $',
        data: <?= json_encode(array_column($mensual, 'total')) ?>,
        backgroundColor: '#007bff'
    }]
};

new Chart(document.getElementById('chartMensual'), {
    type: 'bar',
    data: dataMensual,
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
