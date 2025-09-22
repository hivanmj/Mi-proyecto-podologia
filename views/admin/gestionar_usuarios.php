<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'admin') {
    header('Location: ../../views/auth/login.php');
    exit;
}

require_once '../../config/database.php';
include __DIR__ . '/../includes/header.php';
// Obtener todos los usuarios
$stmt = $pdo->query("SELECT id, nombre, apellido, email, telefono, direccion, rut, tipo_usuario FROM users ORDER BY id DESC");
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Mensajes flash
$success = $_SESSION['success'] ?? null;
$error = $_SESSION['error'] ?? null;
unset($_SESSION['success'], $_SESSION['error']);

// =============================
// 🔹 ESTADÍSTICAS DE ACCESOS
// =============================

$filtro = $_GET['filtro'] ?? '30dias';
$where = "1=1";

if ($filtro === 'hoy') {
    $where = "DATE(l.fecha_ingreso) = CURDATE()";
} elseif ($filtro === 'mes') {
    $where = "MONTH(l.fecha_ingreso) = MONTH(CURDATE()) AND YEAR(l.fecha_ingreso) = YEAR(CURDATE())";
} elseif ($filtro === '30dias') {
    $where = "l.fecha_ingreso >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
}

// Total accesos
$total_stmt = $pdo->query("SELECT COUNT(*) AS total FROM logs_accesos l WHERE $where");
$total_accesos = $total_stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Accesos por día y tipo
$stmt = $pdo->query("
    SELECT DATE(l.fecha_ingreso) AS fecha, u.tipo_usuario, COUNT(*) AS cantidad
    FROM logs_accesos l
    INNER JOIN users u ON l.usuario_id = u.id
    WHERE $where
    GROUP BY fecha, u.tipo_usuario
    ORDER BY fecha ASC
");
$accesos_tipo = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Reorganizar datos
$fechas = [];
$datos = ['paciente' => [], 'podologo' => [], 'admin' => []];

foreach ($accesos_tipo as $fila) {
    $fecha = $fila['fecha'];
    if (!in_array($fecha, $fechas)) $fechas[] = $fecha;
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

// Totales para gráfico circular
$totales_tipo = [
    'paciente' => array_sum($datos['paciente']),
    'podologo' => array_sum($datos['podologo']),
    'admin' => array_sum($datos['admin'])
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Gestión de Usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <link rel="stylesheet" href="../../public/css/admin.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="container my-4">
    <h2>Gestión de Usuarios</h2>

    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($success) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($error) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php endif; ?>

    <a href="usuario_form.php" class="btn btn-primary mb-3">
        <i class="bi bi-plus-circle"></i> Nuevo Usuario
    </a>

    <!-- 🔹 TABLA DE USUARIOS -->
    <table class="table table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre Completo</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Dirección</th>
                <th>RUT</th>
                <th>Tipo Usuario</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $user): ?>
                <tr>
                    <td><?= $user['id'] ?></td>
                    <td><?= htmlspecialchars($user['nombre'] . ' ' . $user['apellido']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= htmlspecialchars($user['telefono']) ?></td>
                    <td><?= htmlspecialchars($user['direccion']) ?></td>
                    <td><?= htmlspecialchars($user['rut']) ?></td>
                    <td><?= htmlspecialchars($user['tipo_usuario']) ?></td>
                    <td>
                        <a href="usuario_form.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-warning" title="Editar">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="../../controllers/admin/usuarios_controller.php?action=delete&id=<?= $user['id'] ?>" 
                           class="btn btn-sm btn-danger" title="Eliminar"
                           onclick="return confirm('¿Confirmas eliminar este usuario?');">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- 🔹 ESTADÍSTICAS DE ACCESOS (al final) -->
<div class="container my-5">
    <div class="card">
        <div class="card-body">
            <h4>📊 Estadísticas de Accesos</h4>

            <!-- Filtros -->
            <div class="mb-3">
                <a href="?filtro=hoy" class="btn btn-outline-primary btn-sm">Hoy</a>
                <a href="?filtro=mes" class="btn btn-outline-primary btn-sm">Este mes</a>
                <a href="?filtro=30dias" class="btn btn-outline-primary btn-sm">Últimos 30 días</a>
                <a href="?filtro=todo" class="btn btn-outline-secondary btn-sm">Todo</a>
            </div>

            <p><strong>Total accesos registrados:</strong> <?= $total_accesos ?></p>

            <div class="row">
                <div class="col-md-8">
                    <canvas id="chartAccesos"></canvas>
                </div>
                <div class="col-md-4">
                    <canvas id="chartPie"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Botón salir -->
<div class="d-flex justify-content-between align-items-center mb-3 container">
    <a href="../../logout.php" class="btn btn-danger">Cerrar sesión</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Datos accesos por tipo (últimos)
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
    options: { responsive: true, scales: { y: { beginAtZero: true } } }
});

// Datos accesos totales por tipo (pie)
const dataPie = {
    labels: ['Pacientes', 'Podólogos', 'Administradores'],
    datasets: [{
        data: [
            <?= $totales_tipo['paciente'] ?>,
            <?= $totales_tipo['podologo'] ?>,
            <?= $totales_tipo['admin'] ?>
        ],
        backgroundColor: ['#0d6efd','#28a745','#ffc107']
    }]
};
new Chart(document.getElementById('chartPie'), {
    type: 'pie',
    data: dataPie
});
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
