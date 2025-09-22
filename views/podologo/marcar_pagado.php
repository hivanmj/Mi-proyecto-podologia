<?php
require_once '../../config/database.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reserva_id'])) {
    $reserva_id = $_POST['reserva_id'];

    if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'podologo') {
        die('Acceso denegado');
    }

    // Si no existe el pago, lo inserta; si existe, lo actualiza
    $stmt = $pdo->prepare("SELECT * FROM pagos WHERE reserva_id = :reserva_id");
    $stmt->execute(['reserva_id' => $reserva_id]);

    if ($stmt->rowCount() > 0) {
        $update = $pdo->prepare("UPDATE pagos SET estado = 'pagado' WHERE reserva_id = :reserva_id");
        $update->execute(['reserva_id' => $reserva_id]);
    } else {
        $insert = $pdo->prepare("INSERT INTO pagos (reserva_id, estado) VALUES (:reserva_id, 'pagado')");
        $insert->execute(['reserva_id' => $reserva_id]);
    }

    header("Location: atenciones_realizadas.php");
    exit;
} else {
    die('Datos inválidos');
}
