<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'paciente') {
    header('Location: ../../views/auth/login.php');
    exit;
}

$paciente_id = $_SESSION['usuario']['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $disponibilidad_id = $_POST['disponibilidad_id'] ?? null;
    $tratamiento = trim($_POST['tratamiento'] ?? '');

    if (!$disponibilidad_id) {
        $_SESSION['error'] = "Debes seleccionar una disponibilidad para reservar.";
        header('Location: ../../views/paciente/panel.php');
        exit;
    }

    // Verificar que la disponibilidad no esté ya reservada
    $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM reservas WHERE disponibilidad_id = ?");
    $stmt_check->execute([$disponibilidad_id]);
    if ($stmt_check->fetchColumn() > 0) {
        $_SESSION['error'] = "La disponibilidad seleccionada ya está reservada.";
        header('Location: ../../views/paciente/panel.php');
        exit;
    }

    // Insertar reserva
    $stmt = $pdo->prepare("INSERT INTO reservas (paciente_id, disponibilidad_id, tratamiento) VALUES (?, ?, ?)");
    $stmt->execute([$paciente_id, $disponibilidad_id, $tratamiento]);

    $_SESSION['success'] = "Hora reservada con éxito.";
    header('Location: ../../views/paciente/panel.php');
    exit;
}

// Si no es POST, redirigir
header('Location: ../../views/paciente/panel.php');
exit;
