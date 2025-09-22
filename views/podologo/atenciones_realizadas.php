<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'podologo') {
    header('Location: ../../views/auth/login.php');
    exit;
}
include __DIR__ . '/../includes/header.php';
require_once '../../config/database.php';

$podologo_id = $_SESSION['usuario']['id'];

// Consulta actualizada para incluir monto y método de pago
$stmt = $pdo->prepare("
    SELECT r.id, u.nombre, u.apellido, d.fecha, d.hora_inicio AS hora, r.tratamiento,
           p.estado_pago, p.monto, p.metodo_pago
    FROM reservas r
    INNER JOIN users u ON r.paciente_id = u.id
    INNER JOIN disponibilidades d ON r.disponibilidad_id = d.id
    LEFT JOIN pagos p ON p.reserva_id = r.id
    WHERE d.podologo_id = :podologo_id AND r.estado = 'realizada'
    ORDER BY d.fecha DESC, d.hora_inicio DESC
");
$stmt->execute(['podologo_id' => $podologo_id]);
$atenciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Atenciones Realizadas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../public/css/global.css" />
    <style>
        .table-pendiente {
            background-color: #fff3f3;
        }
    </style>
</head>
<body>

<?php include '../../views/includes/navbar.php'; ?>


<div class="container mt-4">
    <h2>Atenciones Realizadas</h2>

    <?php if (empty($atenciones)): ?>
        <div class="alert alert-info">No hay atenciones registradas como realizadas.</div>
    <?php else: ?>
        <a href="exportar_atenciones_pdf.php" class="btn btn-sm btn-danger mb-3" target="_blank">Exportar a PDF</a>
        <a href="panel.php" class="btn btn-sn btn-primary mb-3"><i class="bi bi-arrow-left"></i> Volver Panel Principal</a>
        <table class="table table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Paciente</th>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Tratamiento</th>
                    <th>Monto</th>
                    <th>Método de Pago</th>
                    <th>Pago</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($atenciones as $atencion): ?>
                    <tr class="<?= $atencion['estado_pago'] !== 'pagado' ? 'table-pendiente' : '' ?>">
                        <td><?= htmlspecialchars($atencion['nombre'] . ' ' . $atencion['apellido']) ?></td>
                        <td><?= htmlspecialchars(date("d/m/y", strtotime($atencion['fecha']))) ?></td>
                        <td><?= htmlspecialchars(substr($atencion['hora'], 0, 5)) ?></td>
                        <td><?= htmlspecialchars($atencion['tratamiento']) ?></td>
                        <td>
                            <?= $atencion['monto'] !== null ? '$' . number_format($atencion['monto'], 0, ',', '.') : '-' ?>
                        </td>
                        <td>
                            <?= $atencion['metodo_pago'] ? htmlspecialchars(ucfirst($atencion['metodo_pago'])) : '-' ?>
                        </td>
                        <td>
                            <?php if ($atencion['estado_pago'] === 'pagado'): ?>
                                <span class="badge bg-success">Pagado</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Pendiente</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="exportar_detalle_pdf.php?id=<?= $atencion['id'] ?>" target="_blank" class="btn btn-sm btn-danger">PDF</a>

                            <?php if ($atencion['estado_pago'] !== 'pagado'): ?>
                                <form action="../../controllers/pago_controller.php" method="POST" class="d-inline">
                                    <input type="hidden" name="reserva_id" value="<?= $atencion['id'] ?>">
                                    <input type="hidden" name="accion" value="marcar_pagado">
                                    <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('¿Confirmar que esta atención fue pagada?');">Pagado</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
