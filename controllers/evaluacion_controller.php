<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reserva_id = $_POST['reserva_id'] ?? null;
    $puntaje = $_POST['puntaje'] ?? null;
    $comentario = $_POST['comentario'] ?? '';
    $paciente_id = $_SESSION['usuario']['id'] ?? null;

    if (!$reserva_id || !$puntaje || !$paciente_id) {
        $_SESSION['error'] = "Faltan datos para procesar la evaluación.";
        header('Location: ../views/paciente/panel.php');
        exit;
    }

    // Verifica que la evaluación no exista aún
    $stmt = $pdo->prepare("SELECT * FROM evaluaciones WHERE reserva_id = :reserva_id");
    $stmt->execute(['reserva_id' => $reserva_id]);
    if ($stmt->fetch()) {
        $_SESSION['error'] = "Ya has evaluado esta reserva.";
        header('Location: ../views/paciente/panel.php');
        exit;
    }

    // Insertar evaluación
    $stmt = $pdo->prepare("INSERT INTO evaluaciones (reserva_id, paciente_id, puntaje, comentario) VALUES (:reserva_id, :paciente_id, :puntaje, :comentario)");
    $stmt->execute([
        'reserva_id' => $reserva_id,
        'paciente_id' => $paciente_id,
        'puntaje' => $puntaje,
        'comentario' => $comentario
    ]);

    $_SESSION['success'] = "Gracias por evaluar tu atención.";
    header('Location: ../views/paciente/panel.php');
    exit;
}
