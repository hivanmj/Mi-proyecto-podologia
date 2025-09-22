<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'podologo') {
    header('Location: ../../views/auth/login.php');
    exit;
}

require_once '../../config/database.php';

$podologo_id = $_SESSION['usuario']['id'];

/* ===========================
   Filtros
   =========================== */
$quick        = $_GET['quick'] ?? ''; // hoy | mes | 30 | todo
$fecha_inicio = $_GET['inicio'] ?? '';
$fecha_fin    = $_GET['fin'] ?? '';
$nombre       = $_GET['nombre'] ?? '';

// Si se usa un filtro rápido (excepto "todo"), anulamos el rango manual
if ($quick && $quick !== 'todo') {
    $fecha_inicio = '';
    $fecha_fin    = '';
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
$where = ["d.podologo_id = :podologo_id", "r.estado = 'realizada'"];
$params = [":podologo_id" => $podologo_id];

if (!empty($fecha_inicio) && !empty($fecha_fin)) {
    $where[] = "DATE(d.fecha) BETWEEN :inicio AND :fin";
    $params[':inicio'] = $fecha_inicio;
    $params[':fin']    = $fecha_fin;
}

if (!empty($nombre)) {
    $where[] = "u.nombre LIKE :nombre OR u.apellido LIKE :nombre";
    $params[':nombre'] = "%" . $nombre . "%";
}

$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Consulta
$sql = "
    SELECT u.nombre, u.apellido, u.email, d.fecha, d.hora_inicio
    FROM reservas r
    JOIN disponibilidades d ON r.disponibilidad_id = d.id
    JOIN users u ON r.paciente_id = u.id
    $whereSQL
    ORDER BY d.fecha DESC, d.hora_inicio DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$reservas_realizadas = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_atendidos = count($reservas_realizadas);

function formatoFechaES($ymd) {
    return date('d/m/Y', strtotime($ymd));
}

$rangoTexto = 'Todo';
if (!empty($fecha_inicio) && !empty($fecha_fin)) {
    $rangoTexto = formatoFechaES($fecha_inicio) . ' a ' . formatoFechaES($fecha_fin);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pacientes Atendidos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../../public/css/admin.css" />
</head>
<body>
<?php include __DIR__ . '/../includes/header.php'; ?>
<!-- <?php include '../views/includes/navbar.php'; ?> -->

<div class="container my-4">
    <h2>Pacientes Atendidos</h2>
    <p class="text-muted">Listado de todas las atenciones realizadas</p>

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
                    <div class="col-12">
                        <label class="form-label mb-1">Nombre del paciente</label>
                        <input type="text" name="nombre" class="form-control" placeholder="Ej: Juan Pérez" value="<?= htmlspecialchars($nombre) ?>">
                    </div>
                    <div class="col-12 d-grid">
                        <button type="submit" class="btn btn-dark">Aplicar filtros</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Contador -->
    <div class="alert alert-success">
        <i class="bi bi-person-check"></i>
        Total de pacientes atendidos: <strong><?= $total_atendidos ?></strong>
    </div>

    <?php if ($total_atendidos === 0): ?>
        <div class="alert alert-info">No hay pacientes atendidos aún.</div>
    <?php else: ?>
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Email</th>
                    <th>Fecha</th>
                    <th>Hora</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reservas_realizadas as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['nombre']) ?></td>
                        <td><?= htmlspecialchars($r['apellido']) ?></td>
                        <td><?= htmlspecialchars($r['email']) ?></td>
                        <td><?= date('d/m/Y', strtotime($r['fecha'])) ?></td>
                        <td><?= htmlspecialchars(substr($r['hora_inicio'], 0, 5)) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <a href="panel.php" class="btn btn-secondary mt-3"><i class="bi bi-arrow-left"></i> Volver al Panel</a>
</div>

</body>
</html>
