<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'paciente') {
    header('Location: views/auth/login.php');
    exit;
}

require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $paciente_id = $_SESSION['usuario']['id'];
    $disponibilidad_id = $_POST['disponibilidad_id'] ?? null;
    $tratamiento = trim($_POST['tratamiento'] ?? '');

    if (!$disponibilidad_id) {
        $_SESSION['error'] = "Debe seleccionar una fecha y hora disponibles.";
        header('Location: views/paciente/panel.php');
        exit;
    }

    // Verificar si la disponibilidad está libre (no tiene reserva)
    $stmt = $pdo->prepare("SELECT * FROM disponibilidades WHERE id = ? AND id NOT IN (SELECT disponibilidad_id FROM reservas)");
    $stmt->execute([$disponibilidad_id]);
    $disp = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$disp) {
        $_SESSION['error'] = "La hora seleccionada ya no está disponible.";
        header('Location: views/paciente/panel.php');
        exit;
    }

    // Insertar reserva
    $stmtInsert = $pdo->prepare("INSERT INTO reservas (paciente_id, disponibilidad_id, tratamiento) VALUES (?, ?, ?)");
    $res = $stmtInsert->execute([$paciente_id, $disponibilidad_id, $tratamiento]);

    if ($res) {
        $_SESSION['success'] = "Reserva realizada con éxito.";
    } else {
        $_SESSION['error'] = "Error al realizar la reserva. Intente nuevamente.";
    }

    header('Location: views/paciente/panel.php');
    exit;
} else {
    header('Location: views/paciente/panel.php');
    exit;
}
