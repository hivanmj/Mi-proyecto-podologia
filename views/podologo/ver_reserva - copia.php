<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'podologo') {
    header('Location: ../../views/auth/login.php');
    exit;
}

require_once '../../config/database.php';

if (!isset($_GET['id'])) {
    echo "Reserva no especificada.";
    exit;
}

$reserva_id = $_GET['id'];

// Obtener detalles de la reserva
$query = "SELECT r.id, r.tratamiento, r.observaciones, r.estado, d.fecha, d.hora_inicio, 
                 u.nombre AS paciente_nombre, u.apellido AS paciente_apellido, u.rut, u.telefono, u.email
          FROM reservas r
          INNER JOIN disponibilidades d ON r.disponibilidad_id = d.id
          INNER JOIN users u ON r.paciente_id = u.id
          WHERE r.id = ?";
$stmt = $pdo->prepare($query);
$stmt->execute([$reserva_id]);
$reserva = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$reserva) {
    echo "Reserva no encontrada.";
    exit;
}

// Obtener imágenes del paciente
$img_stmt = $pdo->prepare("SELECT * FROM imagenes_podologia WHERE paciente_id = (SELECT paciente_id FROM reservas WHERE id = ?)");
$img_stmt->execute([$reserva_id]);
$imagenes = $img_stmt->fetchAll(PDO::FETCH_ASSOC);

// Obtener informes PDF del paciente
$pdf_stmt = $pdo->prepare("SELECT * FROM informes_podologia WHERE paciente_id = (SELECT paciente_id FROM reservas WHERE id = ?)");
$pdf_stmt->execute([$reserva_id]);
$informes = $pdf_stmt->fetchAll(PDO::FETCH_ASSOC);

// Procesar observaciones
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['observaciones'])) {
    $obs = $_POST['observaciones'];
    $update_stmt = $pdo->prepare("UPDATE reservas SET observaciones = ? WHERE id = ?");
    $update_stmt->execute([$obs, $reserva_id]);
    $_SESSION['success'] = "Observaciones guardadas correctamente.";
    header("Location: ver_reserva.php?id=" . $reserva_id);
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalles de la Reserva</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h3>Detalles de la Reserva</h3>
    <hr>

    <h5>Paciente:</h5>
    <p><strong>Nombre:</strong> <?= htmlspecialchars($reserva['paciente_nombre'] . ' ' . $reserva['paciente_apellido']) ?></p>
    <p><strong>RUT:</strong> <?= htmlspecialchars($reserva['rut']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($reserva['email']) ?></p>
    <p><strong>Teléfono:</strong> <?= htmlspecialchars($reserva['telefono']) ?></p>

    <h5>Información de la Reserva:</h5>
    <p><strong>Fecha:</strong> <?= htmlspecialchars($reserva['fecha']) ?></p>
    <p><strong>Hora:</strong> <?= htmlspecialchars(substr($reserva['hora_inicio'], 0, 5)) ?></p>
    <p><strong>Tratamiento:</strong> <?= htmlspecialchars($reserva['tratamiento']) ?></p>
    <p><strong>Estado:</strong> <?= htmlspecialchars($reserva['estado']) ?></p>

    <h5>Observaciones del Podólogo</h5>
    <form method="POST">
        <div class="mb-3">
            <textarea class="form-control" name="observaciones" rows="4"><?= htmlspecialchars($reserva['observaciones'] ?? '') ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Guardar Observaciones</button>
    </form>

    <hr>
    <h5>Historial de Imágenes</h5>
    <?php if (empty($imagenes)): ?>
        <p>No hay imágenes registradas.</p>
    <?php else: ?>
        <div class="row">
            <?php foreach ($imagenes as $img): ?>
                <div class="col-md-3 mb-3">
                    <img src="../../uploads/imagenes/<?= htmlspecialchars($img['archivo']) ?>" class="img-fluid img-thumbnail" alt="Imagen clínica">
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <h5>Informes Generados (PDF)</h5>
    <?php if (empty($informes)): ?>
        <p>No hay informes PDF registrados.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($informes as $pdf): ?>
                <li><a href="../../uploads/informes/<?= htmlspecialchars($pdf['archivo']) ?>" target="_blank"><?= htmlspecialchars($pdf['nombre']) ?></a></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <a href="panel.php" class="btn btn-secondary mt-4">Volver al Panel</a>
</div>

</body>
</html>
