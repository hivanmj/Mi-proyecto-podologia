<?php
require_once '../../config/database.php';
session_start();

// Obtener las reservas pendientes de pago del paciente
$paciente_id = $_SESSION['user_id'] ?? null;

$stmt = $pdo->prepare("SELECT r.id, r.fecha, r.hora FROM reservas r
                       LEFT JOIN pagos p ON r.id = p.reserva_id
                       WHERE r.paciente_id = ? AND p.id IS NULL AND r.estado = 'realizada'");
$stmt->execute([$paciente_id]);
$reservas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <h4 class="mb-4">Registrar Pago</h4>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php elseif (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <?php if (count($reservas) > 0): ?>
    <form action="../../controllers/pago_controller.php" method="POST" class="card p-4 shadow-sm">
        <input type="hidden" name="accion" value="registrar_pago">

        <div class="mb-3">
            <label for="reserva_id" class="form-label">Seleccionar Reserva</label>
            <select name="reserva_id" id="reserva_id" class="form-select" required>
                <option value="">-- Seleccione una reserva --</option>
                <?php foreach ($reservas as $reserva): ?>
                    <option value="<?= $reserva['id'] ?>">
                        <?= $reserva['fecha'] ?> a las <?= $reserva['hora'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="monto" class="form-label">Monto a Pagar</label>
            <input type="number" step="0.01" name="monto" id="monto" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="metodo_pago" class="form-label">Método de Pago</label>
            <select name="metodo_pago" id="metodo_pago" class="form-select" required>
                <option value="">-- Seleccione --</option>
                <option value="Efectivo">Efectivo</option>
                <option value="Transferencia">Transferencia</option>
                <option value="Tarjeta Débito">Tarjeta Débito</option>
                <option value="Tarjeta Crédito">Tarjeta Crédito</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Registrar Pago</button>
    </form>
    <?php else: ?>
        <div class="alert alert-info">
            No tienes reservas realizadas pendientes de pago.
        </div>
    <?php endif; ?>
</div>
