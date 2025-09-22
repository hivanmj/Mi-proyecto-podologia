<?php
session_start();
require_once(__DIR__ . '/../../config/database.php');
include __DIR__ . '/../includes/header.php';
// Verifica que el usuario sea podólogo
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'podologo') {
    header('Location: ../auth/login.php');
    exit;
}

/* ===========================
   Filtros de fecha
   =========================== */
$quick = $_GET['quick'] ?? ''; // hoy | mes | 30 | todo
$fecha_inicio = $_GET['inicio'] ?? '';
$fecha_fin    = $_GET['fin'] ?? '';

// Si se usa un filtro rápido (excepto "todo"), anulamos el rango manual
if ($quick && $quick !== 'todo') {
    $fecha_inicio = '';
    $fecha_fin = '';
    $hoy = date('Y-m-d');

    if ($quick === 'hoy') {
        $fecha_inicio = $hoy;
        $fecha_fin    = $hoy;
    } elseif ($quick === 'mes') {
        $fecha_inicio = date('Y-m-01');
        $fecha_fin    = date('Y-m-t');
    } elseif ($quick === '30') {
        $fecha_inicio = date('Y-m-d', strtotime('-29 days'));
        $fecha_fin    = $hoy;
    }
}

// WHERE dinámico
$where = '';
$params = [];
if (!empty($fecha_inicio) && !empty($fecha_fin)) {
    $where = "WHERE DATE(e.fecha_evaluacion) BETWEEN :inicio AND :fin";
    $params[':inicio'] = $fecha_inicio;
    $params[':fin']    = $fecha_fin;
}

/* ===========================
   Consulta de estadísticas
   =========================== */
$sql = "
    SELECT 
        COUNT(*) AS total_evaluaciones,
        AVG(e.puntaje) AS promedio,
        SUM(e.puntaje = 5) AS excelentes,
        SUM(e.puntaje = 4) AS buenos,
        SUM(e.puntaje = 3) AS regulares,
        SUM(e.puntaje <= 2) AS malos
    FROM evaluaciones e
    $where
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$stats = $stmt->fetch(PDO::FETCH_ASSOC);

// Normalizar valores nulos a 0
$stats = array_map(fn($v) => $v ?? 0, $stats);

$excelentes = (int)$stats['excelentes'];
$buenos     = (int)$stats['buenos'];
$regulares  = (int)$stats['regulares'];
$malos      = (int)$stats['malos'];

function formatoFechaES($ymd){ return date('d/m/Y', strtotime($ymd)); }
$rangoTexto = 'Todo';
if (!empty($fecha_inicio) && !empty($fecha_fin)) {
    $rangoTexto = formatoFechaES($fecha_inicio) . ' a ' . formatoFechaES($fecha_fin);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estadísticas de Evaluaciones</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../public/css/admin.css" />
    <style>
        body { background-color: #f4f6f9; }
        .card { box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .stat-icon { font-size: 2rem; }
    </style>
</head>
<body>
<div class="container py-5">
    <h2 class="text-center mb-4">📊 Estadísticas de Satisfacción del Servicio</h2>

    <!-- Filtros -->
    <div class="card p-3 mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-lg-8">
                <div class="btn-group" role="group">
                    <a href="?quick=hoy" class="btn btn-outline-primary <?= ($quick==='hoy' ? 'active' : '') ?>">Hoy</a>
                    <a href="?quick=mes" class="btn btn-outline-primary <?= ($quick==='mes' ? 'active' : '') ?>">Este mes</a>
                    <a href="?quick=30" class="btn btn-outline-primary <?= ($quick==='30' ? 'active' : '') ?>">Últimos 30 días</a>
                    <a href="?quick=todo" class="btn btn-outline-secondary <?= ($quick==='todo' || ($quick==='' && $fecha_inicio==='' && $fecha_fin==='') ? 'active' : '') ?>">Todo</a>
                </div>
                <div class="mt-2 text-muted">
                    Rango aplicado: <strong><?= htmlspecialchars($rangoTexto) ?></strong>
                </div>
            </div>
            <div class="col-lg-4">
                <form method="get" class="row g-2">
                    <div class="col-6">
                        <label class="form-label mb-1">Desde</label>
                        <input type="date" name="inicio" class="form-control" value="<?= htmlspecialchars($fecha_inicio) ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label mb-1">Hasta</label>
                        <input type="date" name="fin" class="form-control" value="<?= htmlspecialchars($fecha_fin) ?>">
                    </div>
                    <div class="col-12 d-grid">
                        <button type="submit" class="btn btn-dark">Aplicar rango</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Tus 6 tarjetas (sin cambios en títulos/íconos) -->
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary">
                <div class="card-body text-center">
                    <div class="stat-icon mb-2">📈</div>
                    <h5 class="card-title">Total Evaluaciones</h5>
                    <p class="card-text fs-4"><?= (int)$stats['total_evaluaciones'] ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-success">
                <div class="card-body text-center">
                    <div class="stat-icon mb-2">⭐</div>
                    <h5 class="card-title">Promedio de Puntaje</h5>
                    <p class="card-text fs-4"><?= number_format((float)$stats['promedio'], 2) ?>/5</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-info">
                <div class="card-body text-center">
                    <div class="stat-icon mb-2">🌟</div>
                    <h5 class="card-title">Excelentes (5)</h5>
                    <p class="card-text fs-4"><?= $excelentes ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-warning">
                <div class="card-body text-center">
                    <div class="stat-icon mb-2">👍</div>
                    <h5 class="card-title">Buenos (4)</h5>
                    <p class="card-text fs-4"><?= $buenos ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-secondary">
                <div class="card-body text-center">
                    <div class="stat-icon mb-2">👌</div>
                    <h5 class="card-title">Regulares (3)</h5>
                    <p class="card-text fs-4"><?= $regulares ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-danger">
                <div class="card-body text-center">
                    <div class="stat-icon mb-2">👎</div>
                    <h5 class="card-title">Malos (1-2)</h5>
                    <p class="card-text fs-4"><?= $malos ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráficos -->
    <div class="row g-4 mt-4">
        <div class="col-md-6">
            <div class="card p-3">
                <h5>Distribución por categoría (Barras)</h5>
                <canvas id="graficoBarras"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3">
                <h5>Proporción de evaluaciones (Circular)</h5>
                <canvas id="graficoCircular"></canvas>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <a href="panel.php" class="btn btn-outline-dark">← Volver al Panel</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const data = {
    labels: ['Excelentes (5)', 'Buenos (4)', 'Regulares (3)', 'Malos (1–2)'],
    datasets: [{
        label: 'Cantidad',
        data: [<?= $excelentes ?>, <?= $buenos ?>, <?= $regulares ?>, <?= $malos ?>],
        backgroundColor: ['#198754','#0dcaf0','#ffc107','#dc3545']
    }]
};

// Barras
new Chart(document.getElementById('graficoBarras'), {
    type: 'bar',
    data: data,
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
    }
});

// Circular
new Chart(document.getElementById('graficoCircular'), {
    type: 'pie',
    data: data,
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
