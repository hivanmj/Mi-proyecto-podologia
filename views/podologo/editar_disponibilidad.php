<?php
session_start();
require_once '../../config/database.php';
include __DIR__ . '/../includes/header.php';
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'podologo') {
    header('Location: ../../views/auth/login.php');
    exit;
}

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "ID de disponibilidad no proporcionado.";
    exit;
}

// Obtener disponibilidad
$stmt = $pdo->prepare("SELECT * FROM disponibilidades WHERE id = ? AND podologo_id = ?");
$stmt->execute([$id, $_SESSION['usuario']['id']]);
$disponibilidad = $stmt->fetch();

if (!$disponibilidad) {
    echo "Disponibilidad no encontrada.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Disponibilidad</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../public/css/global.css" />
</head>
<body class="container mt-5">

<h3>Editar Disponibilidad</h3>
<form method="POST" action="../../controllers/podologo/disponibilidades_controller.php">
    <input type="hidden" name="accion" value="editar">
    <input type="hidden" name="id" value="<?= $disponibilidad['id'] ?>">

    <div class="mb-3">
        <label for="fecha" class="form-label">Fecha:</label>
        <input type="date" class="form-control" name="fecha" id="fecha" required value="<?= $disponibilidad['fecha'] ?>">
    </div>
    <div class="mb-3">
        <label for="hora_inicio" class="form-label">Hora Inicio:</label>
        <input type="time" class="form-control" name="hora_inicio" id="hora_inicio" required value="<?= $disponibilidad['hora_inicio'] ?>">
    </div>
    <div class="mb-3">
        <label for="hora_fin" class="form-label">Hora Fin:</label>
        <input type="time" class="form-control" name="hora_fin" id="hora_fin" required value="<?= $disponibilidad['hora_fin'] ?>">
    </div>
    <button type="submit" class="btn btn-success">Guardar Cambios</button>
    <a href="panel.php" class="btn btn-secondary">Cancelar</a>
</form>
<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
