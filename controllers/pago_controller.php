<?php
require_once '../config/database.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    switch ($accion) {

        // Registrar un nuevo pago
        case 'registrar_pago':
            $reserva_id = $_POST['reserva_id'] ?? null;
            $monto = $_POST['monto'] ?? null;
            $metodo_pago = $_POST['metodo_pago'] ?? '';
            $estado_pago = $_POST['estado_pago'] ?? 'pendiente';

            if ($reserva_id && $monto && $metodo_pago) {
                $stmt = $pdo->prepare("INSERT INTO pagos (reserva_id, monto, metodo_pago, estado_pago) VALUES (?, ?, ?, ?)");
                $stmt->execute([$reserva_id, $monto, $metodo_pago, $estado_pago]);
                $_SESSION['success'] = "Pago registrado exitosamente.";
            } else {
                $_SESSION['error'] = "Todos los campos son obligatorios.";
            }
            break;

        // Actualizar el estado de un pago usando su ID
        case 'actualizar_estado_pago':
            $pago_id = $_POST['pago_id'] ?? null;
            $nuevo_estado = $_POST['nuevo_estado'] ?? 'pendiente';

            if ($pago_id) {
                $stmt = $pdo->prepare("UPDATE pagos SET estado_pago = ? WHERE id = ?");
                $stmt->execute([$nuevo_estado, $pago_id]);
                $_SESSION['success'] = "Estado del pago actualizado.";
            } else {
                $_SESSION['error'] = "No se proporcionó ID de pago.";
            }
            break;

        // Marcar como pagado usando el ID de la reserva
        case 'marcar_pagado':
            $reserva_id = $_POST['reserva_id'] ?? null;
            if ($reserva_id) {
                // Verificar si existe el registro de pago
                $stmt = $pdo->prepare("SELECT id FROM pagos WHERE reserva_id = ?");
                $stmt->execute([$reserva_id]);
                $pago = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($pago) {
                    // Si existe, actualizar estado
                    $stmt = $pdo->prepare("UPDATE pagos SET estado_pago = 'pagado' WHERE reserva_id = ?");
                    $stmt->execute([$reserva_id]);
                } else {
                    // Si no existe, insertar un registro nuevo como pagado con monto 0
                    $stmt = $pdo->prepare("INSERT INTO pagos (reserva_id, monto, metodo_pago, estado_pago) VALUES (?, 0, 'desconocido', 'pagado')");
                    $stmt->execute([$reserva_id]);
                }
                $_SESSION['success'] = "El pago se marcó como pagado.";
            } else {
                $_SESSION['error'] = "No se proporcionó ID de reserva.";
            }
            break;

        default:
            $_SESSION['error'] = "Acción no reconocida.";
    }

    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;
}
?>
