<?php 
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'podologo') {
    header('Location: ../../views/auth/login.php');
    exit;
}

require_once '../../config/database.php';
include __DIR__ . '/../includes/header.php';
if (!isset($_GET['id'])) {
    echo "Reserva no especificada.";
    exit;
}

$reserva_id = $_GET['id'];

// Obtener detalles de la reserva
$query = "SELECT r.id, r.tratamiento, r.observaciones, r.estado, d.fecha, d.hora_inicio, 
                 u.id AS paciente_id, u.nombre AS paciente_nombre, u.apellido AS paciente_apellido, u.rut, u.telefono, u.email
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

$paciente_id = $reserva['paciente_id'];

// Obtener imágenes del paciente
/* $img_stmt = $pdo->prepare("SELECT * FROM imagenes_podologia WHERE paciente_id = ?");
$img_stmt->execute([$paciente_id]);
$imagenes = $img_stmt->fetchAll(PDO::FETCH_ASSOC); */

$img_stmt = $pdo->prepare("SELECT * FROM imagenes_podologia WHERE paciente_id = ? AND reserva_id = ?");
$img_stmt->execute([$paciente_id, $reserva_id]);
$imagenes = $img_stmt->fetchAll(PDO::FETCH_ASSOC);

// Obtener informes PDF del paciente
/* $pdf_stmt = $pdo->prepare("SELECT * FROM informes_podologia WHERE paciente_id = ?");
$pdf_stmt->execute([$paciente_id]);
$informes = $pdf_stmt->fetchAll(PDO::FETCH_ASSOC); */

$pdf_stmt = $pdo->prepare("SELECT * FROM informes_podologia WHERE paciente_id = ? AND reserva_id = ?");
$pdf_stmt->execute([$paciente_id, $reserva_id]);
$informes = $pdf_stmt->fetchAll(PDO::FETCH_ASSOC);

// Guardar observaciones
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar_observaciones'])) {
    $obs = $_POST['observaciones'];
    $update_stmt = $pdo->prepare("UPDATE reservas SET observaciones = ? WHERE id = ?");
    $update_stmt->execute([$obs, $reserva_id]);
    $_SESSION['success'] = "Observaciones guardadas correctamente.";
    header("Location: ver_reserva.php?id=" . $reserva_id);
    exit;
}

// Subir nueva imagen
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subir_imagen'])) {
    if (!empty($_FILES['imagen']['name'])) {
        $nombreArchivo = time() . "_" . basename($_FILES['imagen']['name']);
        $rutaDestino = "../../uploads/imagenes/" . $nombreArchivo;

        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaDestino)) {
            $comentario = $_POST['comentario'] ?? null;
            $stmt = $pdo->prepare("INSERT INTO imagenes_podologia (paciente_id, podologo_id, reserva_id, ruta_imagen, comentario, fecha_subida) 
                       VALUES (?, ?, ?, ?, ?, NOW())");
            $stmt->execute([$paciente_id, $_SESSION['usuario']['id'], $reserva_id, $nombreArchivo, $comentario]);

/*             $stmt = $pdo->prepare("INSERT INTO imagenes_podologia (paciente_id, podologo_id, ruta_imagen, comentario, fecha_subida) VALUES (?, ?, ?, ?, NOW())");
            $stmt->execute([$paciente_id, $_SESSION['usuario']['id'], $nombreArchivo, $comentario]); */
            $_SESSION['success'] = "Imagen subida correctamente.";
        } else {
            $_SESSION['error'] = "Error al subir la imagen.";
        }
    }
    header("Location: ver_reserva.php?id=" . $reserva_id);
    exit;
}

// Subir nuevo informe PDF
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subir_informe'])) {
    if (!empty($_FILES['informe']['name'])) {
        $nombreArchivo = time() . "_" . basename($_FILES['informe']['name']);
        $rutaDestino = "../../uploads/informes/" . $nombreArchivo;

        if (move_uploaded_file($_FILES['informe']['tmp_name'], $rutaDestino)) {
            $stmt = $pdo->prepare("INSERT INTO informes_podologia (paciente_id, podologo_id, reserva_id, ruta_pdf, fecha_generado) 
                      VALUES (?, ?, ?, ?, NOW())");
            $stmt->execute([$paciente_id, $_SESSION['usuario']['id'], $reserva_id, $nombreArchivo]);


/*             $stmt = $pdo->prepare("INSERT INTO informes_podologia (paciente_id, podologo_id, ruta_pdf, fecha_generado) VALUES (?, ?, ?, NOW())");
            $stmt->execute([$paciente_id, $_SESSION['usuario']['id'], $nombreArchivo]); */
            $_SESSION['success'] = "Informe PDF subido correctamente.";
        } else {
            $_SESSION['error'] = "Error al subir el informe.";
        }
    }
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
    <link rel="stylesheet" href="../../public/css/global.css" />
</head>
<body>

<div class="container mt-4">
    <h3>Detalles de la Reserva</h3>
    <hr>

    <!-- Mensajes de éxito o error -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <h5>Paciente:</h5>
    <p><strong>Nombre:</strong> <?= htmlspecialchars($reserva['paciente_nombre'] . ' ' . $reserva['paciente_apellido']) ?></p>
    <p><strong>RUT:</strong> <?= htmlspecialchars($reserva['rut']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($reserva['email']) ?></p>
    <p><strong>Teléfono:</strong> <?= htmlspecialchars($reserva['telefono']) ?></p>

    <h5>Información de la Reserva:</h5>
    <p><strong>Fecha:</strong> <?= date('d/m/Y', strtotime($reserva['fecha'])) ?></p>
    <p><strong>Hora:</strong> <?= htmlspecialchars(substr($reserva['hora_inicio'], 0, 5)) ?></p>
    <p><strong>Tratamiento:</strong> <?= htmlspecialchars($reserva['tratamiento']) ?></p>
    <p><strong>Estado:</strong> <?= htmlspecialchars($reserva['estado']) ?></p>

    <!-- Observaciones -->
    <h5>Observaciones del Podólogo</h5>
    <form method="POST">
        <div class="mb-3">
            <textarea class="form-control" name="observaciones" rows="4"><?= htmlspecialchars($reserva['observaciones'] ?? '') ?></textarea>
        </div>
        <button type="submit" name="guardar_observaciones" class="btn btn-primary">Guardar Observaciones</button>
    </form>

    <hr>
    <!-- Subir imágenes -->
    <h5>Subir Nueva Imagen Clínica</h5>
    <form method="POST" enctype="multipart/form-data" class="mb-3">
        <input type="file" name="imagen" accept="image/*" required>
        <input type="text" name="comentario" class="form-control my-2" placeholder="Comentario (opcional)">
        <button type="submit" name="subir_imagen" class="btn btn-success btn-sm">Subir Imagen</button>
    </form>

    <h5>Historial de Imágenes</h5>
    <?php if (empty($imagenes)): ?>
        <p>No hay imágenes registradas.</p>
    <?php else: ?>
        <div class="row">
            <?php foreach ($imagenes as $img): ?>
                <div class="col-md-3 mb-3 text-center">
                    <img src="../../uploads/imagenes/<?= htmlspecialchars($img['ruta_imagen']) ?>" class="img-fluid img-thumbnail" alt="Imagen clínica">
                    <?php if (!empty($img['comentario'])): ?>
                        <p class="mt-2 small text-muted"><?= htmlspecialchars($img['comentario']) ?></p>
                    <?php endif; ?>
                    <p class="small text-muted">Subida: <?= date('d/m/Y', strtotime($img['fecha_subida'])) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <hr>
    <!-- Subir informes -->
    <h5>Subir Nuevo Informe PDF</h5>
    <form method="POST" enctype="multipart/form-data" class="mb-3">
        <input type="file" name="informe" accept="application/pdf" required>
        <button type="submit" name="subir_informe" class="btn btn-primary btn-sm">Subir Informe</button>
    </form>

    <h5>Informes Generados (PDF)</h5>
    <?php if (empty($informes)): ?>
        <p>No hay informes PDF registrados.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($informes as $pdf): ?>
                <li>
                    <a href="../../uploads/informes/<?= htmlspecialchars($pdf['ruta_pdf']) ?>" target="_blank">Ver Informe PDF</a>
                    <span class="text-muted">(<?= date('d/m/Y', strtotime($pdf['fecha_generado'])) ?>)</span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <a href="panel.php" class="btn btn-secondary mt-4">Volver al Panel</a>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
