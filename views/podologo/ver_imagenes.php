<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'podologo') {
    header('Location: ../../views/auth/login.php');
    exit;
}

require_once '../../config/database.php';
include __DIR__ . '/../includes/header.php';

$podologo_id = $_SESSION['usuario']['id'];

// Obtener lista de pacientes que tienen imágenes con este podólogo
$stmtPacientes = $pdo->prepare("SELECT DISTINCT u.id, u.nombre, u.apellido
                                FROM imagenes_podologia i
                                INNER JOIN users u ON i.paciente_id = u.id
                                WHERE i.podologo_id = ?");
$stmtPacientes->execute([$podologo_id]);
$pacientes = $stmtPacientes->fetchAll(PDO::FETCH_ASSOC);

// Filtro seleccionado
$paciente_id = $_GET['paciente_id'] ?? null;

if ($paciente_id) {
    $query = "SELECT i.*, u.nombre, u.apellido
              FROM imagenes_podologia i
              INNER JOIN users u ON i.paciente_id = u.id
              WHERE i.podologo_id = ? AND i.paciente_id = ?
              ORDER BY i.fecha_subida DESC";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$podologo_id, $paciente_id]);
} else {
    $query = "SELECT i.*, u.nombre, u.apellido
              FROM imagenes_podologia i
              INNER JOIN users u ON i.paciente_id = u.id
              WHERE i.podologo_id = ?
              ORDER BY i.fecha_subida DESC";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$podologo_id]);
}

$imagenes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Imágenes Subidas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../public/css/global.css" />
</head>
<body>
<div class="container mt-4">
    <h3>Imágenes Subidas</h3>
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

    <?php if (empty($imagenes)): ?>
        <div class="alert alert-info">No se encontraron imágenes.</div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($imagenes as $img): ?>
                <div class="col-md-3 mb-3">
                    <div class="card">
                        <img src="../../uploads/imagenes/<?= htmlspecialchars($img['ruta_imagen']) ?>" class="card-img-top" alt="Imagen clínica">
                        <div class="card-body">
                            <p class="card-text">
                                <strong>Paciente:</strong> <?= htmlspecialchars($img['nombre'] . " " . $img['apellido']) ?><br>
                                <strong>Fecha:</strong> <?= htmlspecialchars(date("d/m/Y", strtotime($img['fecha_subida']))) ?><br>
                                <small><?= htmlspecialchars($img['comentario'] ?? '') ?></small>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
