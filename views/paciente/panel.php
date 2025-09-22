<?php
session_start();

include __DIR__ . '/../includes/header.php';

// ===========================
// SEGURIDAD: solo pacientes logueados
// ===========================
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'paciente') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../../config/database.php';

$paciente_id = $_SESSION['usuario']['id'];

// ===========================
// CONSULTAS PRINCIPALES
// ===========================

// 1. Reservas futuras (que no estén canceladas ni realizadas)
$stmt = $pdo->prepare("
    SELECT r.id, d.fecha, d.hora_inicio, r.estado, r.tratamiento, u.nombre AS podologo_nombre, u.apellido AS podologo_apellido
    FROM reservas r
    JOIN disponibilidades d ON r.disponibilidad_id = d.id
    JOIN users u ON d.podologo_id = u.id
    WHERE r.paciente_id = ? AND r.estado NOT IN ('cancelada', 'realizada')
    ORDER BY d.fecha, d.hora_inicio
");
$stmt->execute([$paciente_id]);
$reservas_futuras = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 2. Historial de atenciones (ya realizadas) + evaluaciones
$stmt = $pdo->prepare("
    SELECT r.id, d.fecha, d.hora_inicio, r.tratamiento, e.puntaje, e.comentario, u.nombre AS podologo_nombre, u.apellido AS podologo_apellido
    FROM reservas r
    JOIN disponibilidades d ON r.disponibilidad_id = d.id
    JOIN users u ON d.podologo_id = u.id
    LEFT JOIN evaluaciones e ON r.id = e.reserva_id
    WHERE r.paciente_id = ? AND r.estado = 'realizada'
    ORDER BY d.fecha DESC
");
$stmt->execute([$paciente_id]);
$historial = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 3. Disponibilidades abiertas para reservar
$stmt = $pdo->query("
    SELECT d.id, d.fecha, d.hora_inicio, u.nombre AS podologo
    FROM disponibilidades d
    JOIN users u ON d.podologo_id = u.id
    WHERE d.disponible = 1 AND d.fecha >= CURDATE()
    ORDER BY d.fecha, d.hora_inicio
");
$disponibles = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 4. Reservas realizadas pero sin pago
$stmt = $pdo->prepare("
    SELECT r.id, d.fecha, d.hora_inicio
    FROM reservas r
    JOIN disponibilidades d ON r.disponibilidad_id = d.id
    LEFT JOIN pagos p ON r.id = p.reserva_id
    WHERE r.paciente_id = ? AND r.estado = 'realizada' AND p.id IS NULL
");
$stmt->execute([$paciente_id]);
$reservas_sin_pago = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 5. Historial de pagos del paciente
$stmt = $pdo->prepare("
    SELECT p.*, d.fecha, d.hora_inicio
    FROM pagos p
    JOIN reservas r ON p.reserva_id = r.id
    JOIN disponibilidades d ON r.disponibilidad_id = d.id
    WHERE r.paciente_id = ?
    ORDER BY d.fecha DESC
");
$stmt->execute([$paciente_id]);
$pagos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel del Paciente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../public/css/global.css" />
</head>
<body>
<?php include '../includes/navbarpac.php'; ?>

<div class="container my-4">
    <!-- Bienvenida -->
    <h2>Bienvenido/a, <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?></h2>

    <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <!-- Menú en pestañas -->
    <ul class="nav nav-tabs" id="panelTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="reservas-tab" data-bs-toggle="tab" data-bs-target="#reservas" type="button" role="tab">Mis Próximas Reservas</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="historial-tab" data-bs-toggle="tab" data-bs-target="#historial" type="button" role="tab">Historial de Atenciones</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="pago-tab" data-bs-toggle="tab" data-bs-target="#pago" type="button" role="tab">Registrar Pago</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="nueva-tab" data-bs-toggle="tab" data-bs-target="#reservar_nueva" type="button" role="tab">Reservar Nueva Hora</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="pagos-tab" data-bs-toggle="tab" data-bs-target="#pagos" type="button" role="tab">Historial de Pagos</button>
        </li>
    
        <li class="nav-item">
            <a class="nav-link" id="cambiarPassword-tab" data-bs-toggle="tab" href="#cambiarPassword" role="tab">Cambiar Contraseña</a>
        </li>
</ul>

    <div class="tab-content pt-4">
        <!-- ================== Próximas Reservas ================== -->
        <div class="tab-pane fade show active" id="reservas" role="tabpanel">
            <?php if (empty($reservas_futuras)): ?>
                <p>No tienes reservas programadas.</p>
            <?php else: ?>
                <table class="table table-bordered">
                    <thead>
                        <tr><th>Fecha</th><th>Hora</th><th>Tratamiento</th><th>Podólogo</th><th>Acciones</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reservas_futuras as $res): ?>
                            <tr>

                                <td><?= htmlspecialchars(date("d/m/Y", strtotime($res['fecha']))) ?></td>
                                <td><?= substr($res['hora_inicio'], 0, 5) ?></td>
                                <td><?= htmlspecialchars($res['tratamiento']) ?></td>
                                <td><?= $res['podologo_nombre'] . ' ' . $res['podologo_apellido'] ?></td>
                                <td>
                                    <form action="../../controllers/ReservaController.php" method="POST" onsubmit="return confirm('¿Cancelar esta reserva?');">
                                        <input type="hidden" name="accion" value="cancelar_reserva">
                                        <input type="hidden" name="reserva_id" value="<?= $res['id'] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">Cancelar</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        
        <!-- ================== Cambiar Contraseña ================== -->
        <div class="tab-pane fade" id="cambiarPassword" role="tabpanel">
            <form action="../../controllers/cambiar_password.php" method="POST" class="card p-4 mb-4 shadow-sm">
                <div class="mb-3">
                    <label for="actual" class="form-label">Contraseña actual</label>
                    <input type="password" name="actual" id="actual" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="nueva" class="form-label">Nueva contraseña</label>
                    <input type="password" name="nueva" id="nueva" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="confirmar" class="form-label">Confirmar nueva contraseña</label>
                    <input type="password" name="confirmar" id="confirmar" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Actualizar Contraseña</button>
            </form>
        </div>

         <!-- ================== Historial ================== -->
        <div class="tab-pane fade" id="historial" role="tabpanel">
            <?php if (empty($historial)): ?>
                <p>No tienes atenciones previas.</p>
            <?php else: ?>
                <?php foreach ($historial as $h): ?>
                    <div class="card mb-3">
                        <div class="card-body">

                            <strong><?= date('d/m/Y', strtotime($h['fecha'])) ?> - <?= substr($h['hora_inicio'], 0, 5) ?></strong><br>

                            Tratamiento: <?= htmlspecialchars($h['tratamiento']) ?><br>
                            Podólogo: <?= $h['podologo_nombre'] . ' ' . $h['podologo_apellido'] ?><br>
                            <a href="../../views/paciente/exportar_detalle_pdf_paciente.php?id=<?= $h['id'] ?>" class="btn btn-sm btn-danger" target="_blank">
                                Ver PDF
                            </a>


                            <?php if ($h['puntaje']): ?>
                                <p class="mt-2 mb-0">Evaluación: <?= str_repeat('⭐', (int)$h['puntaje']) ?><br>
                                Comentario: <?= nl2br(htmlspecialchars($h['comentario'])) ?></p>
                            <?php else: ?>
                                <form action="../../controllers/evaluacion_controller.php" method="POST" class="mt-2">
                                    <input type="hidden" name="reserva_id" value="<?= $h['id'] ?>">
                                    <label>Puntaje:</label>
                                    <select name="puntaje" class="form-select form-select-sm mb-2" required>
                                        <option value="">Seleccione</option>
                                        <option value="1">⭐ Malo</option>
                                        <option value="2">⭐⭐ Regular</option>
                                        <option value="3">⭐⭐⭐ Bueno</option>
                                        <option value="4">⭐⭐⭐⭐ Muy bueno</option>
                                        <option value="5">⭐⭐⭐⭐⭐ Excelente</option>
                                    </select>
                                    <textarea name="comentario" class="form-control form-control-sm mb-2" placeholder="Comentario (opcional)" rows="2"></textarea>
                                    <button type="submit" name="evaluar" class="btn btn-primary btn-sm">Enviar Evaluación</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- ================== Registrar Pago ================== -->
        <div class="tab-pane fade" id="pago" role="tabpanel">
            <?php if (count($reservas_sin_pago) > 0): ?>
                <form action="../../controllers/pago_controller.php" method="POST" class="card p-4 mb-4 shadow-sm">
                    <input type="hidden" name="accion" value="registrar_pago">
                    <div class="mb-3">
                        <label for="reserva_id" class="form-label">Reserva</label>
                        <select name="reserva_id" id="reserva_id" class="form-select" required>
                            <option value="">Seleccione una reserva</option>
                            <?php foreach ($reservas_sin_pago as $res): ?>
                                <option value="<?= $res['id'] ?>"><?= date('d/m/Y', strtotime($res['fecha'])) ?> - <?= substr($res['hora_inicio'], 0, 5) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="monto" class="form-label">Monto</label>
                        <input type="number" step="0.01" name="monto" id="monto" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="metodo_pago" class="form-label">Método de Pago</label>
                        <select name="metodo_pago" id="metodo_pago" class="form-select" required>
                            <option value="">Seleccione</option>
                            <option value="Efectivo">Efectivo</option>
                            <option value="Transferencia">Transferencia</option>
                            <option value="Webpay">Webpay</option>
                         <!--   <option value="Tarjeta Crédito">Tarjeta Crédito</option> -->
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Registrar Pago</button>
                </form>
            <?php else: ?>
                <div class="alert alert-info">No tienes reservas pendientes de pago.</div>
            <?php endif; ?>
        </div>

        <!-- ================== Reservar Nueva Hora ================== -->

        <div class="tab-pane fade" id="reservar_nueva" role="tabpanel">

            <?php if (!empty($disponibles)): ?>
                <?php foreach ($disponibles as $hora): ?>
                    <div class="card mb-2">
                        <div class="card-body">
                            <?= date('d/m/Y', strtotime($hora['fecha'])) ?> - <?= substr($hora['hora_inicio'],0,5) ?> con <?= htmlspecialchars($hora['podologo']) ?>
                            <form action="../../controllers/ReservaController.php" method="POST" class="mt-2">
                                <input type="hidden" name="disponibilidad_id" value="<?= $hora['id'] ?>">
                                <input type="text" name="tratamiento" class="form-control mb-2" placeholder="Motivo o tratamiento" required>
                                <button type="submit" name="reservar_hora" class="btn btn-success btn-sm">Reservar</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No hay horas disponibles actualmente.</p>
            <?php endif; ?>
        </div>


        <!-- ================== Historial de Pagos ================== -->
        <div class="tab-pane fade" id="pagos" role="tabpanel">
            <?php if (empty($pagos)): ?>
                <p>No se han registrado pagos.</p>
            <?php else: ?>
                <table class="table table-striped">
                    <thead>
                        <tr><th>Fecha</th><th>Hora</th><th>Monto</th><th>Método</th><th>Estado</th><th>Fecha de Pago</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pagos as $p): ?>
                            <tr>
                                <td><?= date('d/m/Y', strtotime($p['fecha'])) ?></td>
                                <td><?= substr($p['hora_inicio'], 0, 5) ?></td>
                                <td>$<?= number_format($p['monto'], 0, ',', '.') ?></td>
                                <td><?= htmlspecialchars($p['metodo_pago']) ?></td>
                                <td>
                                    <?php if ($p['estado_pago'] === 'pendiente'): ?>
                                        <span class="badge bg-warning text-dark">Pendiente</span>
                                    <?php elseif ($p['estado_pago'] === 'pagado'): ?>
                                        <span class="badge bg-success">Pagado</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><?= $p['estado_pago'] ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?= date('d-m-Y H:i', strtotime($p['fecha_pago'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
