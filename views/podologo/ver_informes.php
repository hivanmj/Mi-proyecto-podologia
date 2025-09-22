<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'podologo') {
    header('Location: ../../views/auth/login.php');
    exit;
}
include __DIR__ . '/../includes/header.php';
require_once '../../config/database.php';

$podologo_id = $_SESSION['usuario']['id'];

// Obtener lista de pacientes con informes de este pod��logo
$stmtPacientes = $pdo->prepare("SELECT DISTINCT u.id, u.nombre, u.apellido
                                FROM informes_podologia i
                                INNER JOIN users u ON i.paciente_id = u.id
                                WHERE i.podologo_id = ?");
$stmtPacientes->execute([$podologo_id]);
$pacientes = $stmtPacientes->fetchAll(PDO::FETCH_ASSOC);

// Filtro seleccionado
$paciente_id = $_GET['paciente_id'] ?? null;

if ($paciente_id) {
    $query = "SELECT i.*, u.nombre, u.apellido
              FROM informes_podologia i
              INNER JOIN users u ON i.paciente_id = u.id
              WHERE i.podologo_id = ? AND i.paciente_id = ?
              ORDER BY i.fecha_generado DESC";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$podologo_id, $paciente_id]);
} else {
    $query = "SELECT i.*, u.nombre, u.apellido
              FROM informes_podologia i
              INNER JOIN users u ON i.paciente_id = u.id
              WHERE i.podologo_id = ?
              ORDER BY i.fecha_generado DESC";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$podologo_id]);
}

$informes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Informes Generados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../public/css/global.css" />
</head>
<body>
<div class="container mt-4">
    <h3>Informes Generados (PDF)</h3>
    <a href="panel.php" class="btn btn-secondary mb-3">Volver al Panel</a>

    <!-- Filtro por paciente -->
    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-6">
            <select name="paciente_id" class="form-select">
                <option value="">-- Ver todos los pacientes --</option>
                <?php foreach ($pacientes as $p): ?>
                    <option value="<?= $p['id'] ?>" <?= ($paciente_id == $p['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['nombre'] . ' ' . $p['apellido']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary">Filtrar</button>
        </div>
    </form>

    <?php if (empty($informes)): ?>
        <div class="alert alert-info">No se encontraron informes.</div>
    <?php else: ?>
        <ul class="list-group">
            <?php foreach ($informes as $pdf): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong><?= htmlspecialchars($pdf['nombre'] ?? "Informe cl��nico") ?></strong><br>
                        Paciente: <?= htmlspecialchars($pdf['nombre'] . " " . $pdf['apellido']) ?><br>
                        Fecha: <?= htmlspecialchars(date("d/m/Y", strtotime($pdf['fecha_generado']))) ?>
                    </div>
                    <a href="../../uploads/informes/<?= htmlspecialchars($pdf['ruta_pdf']) ?>" target="_blank" class="btn btn-danger btn-sm">Ver PDF</a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
