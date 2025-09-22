<?php
session_start();
require_once(__DIR__ . '/../../config/database.php');

// Verifica que sea administrador
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// Total accesos
$total_stmt = $pdo->query("SELECT COUNT(*) AS total FROM logs_accesos");
$total = $total_stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Accesos últimos 30 días por tipo de usuario
$stmt = $pdo->query("
    SELECT DATE(l.fecha_ingreso) AS fecha, u.tipo_usuario, COUNT(*) AS cantidad
    FROM logs_accesos l
    INNER JOIN users u ON l.usuario_id = u.id
    WHERE l.fecha_ingreso >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
    GROUP BY fecha, u.tipo_usuario
    ORDER BY fecha ASC
");
$accesos_tipo = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Reorganizar datos para Chart.js
$fechas = [];
$datos = [
    'paciente' => [],
    'podologo' => [],
    'admin' => []
];

foreach ($accesos_tipo as $fila) {
    $fecha = $fila['fecha'];
    if (!in_array($fecha, $fechas)) {
        $fechas[] = $fecha;
    }
    $tipo = $fila['tipo_usuario'];
    $datos[$tipo][$fecha] = $fila['cantidad'];
}

// Rellenar ceros
foreach ($fechas as $f) {
    foreach ($datos as $tipo => $arr) {
        if (!isset($datos[$tipo][$f])) {
            $datos[$tipo][$f] = 0;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estadísticas de Accesos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="text-center mb-4">📊 Estadísticas de Accesos al Sistema</h2>

    <div class="card mb-4">
        <div class="card-body text-center">
            <h5>Total de Inicios de Sesión</h5>
            <p class="fs-4"><?= $total ?></p>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h5>Accesos por tipo de usuario (últimos 30 días)</h5>
            <canvas id="chartAccesos"></canvas>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="panel.php" class="btn btn-outline-dark">← Volver al Panel</a>
    </div>
</div>

<script>
const dataAccesos = {
    labels: <?= json_encode($fechas) ?>,
    datasets: [
        {
            label: 'Pacientes',
            data: <?= json_encode(array_values($datos['paciente'])) ?>,
            backgroundColor: '#0d6efd'
        },
        {
            label: 'Podólogos',
            data: <?= json_encode(array_values($datos['podologo'])) ?>,
            backgroundColor: '#28a745'
        },
        {
            label: 'Administradores',
            data: <?= json_encode(array_values($datos['admin'])) ?>,
            backgroundColor: '#ffc107'
        }
    ]
};

new Chart(document.getElementById('chartAccesos'), {
    type: 'bar',
    data: dataAccesos,
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'top' }
        },
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>
</body>
</html>
