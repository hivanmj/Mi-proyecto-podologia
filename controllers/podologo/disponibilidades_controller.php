<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'podologo') {
    header('Location: ../../views/auth/login.php');
    exit;
}

$podologo_id = $_SESSION['usuario']['id'];

// --- EDITAR ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['accion'] === 'editar') {
    $id = $_POST['id'];
    $fecha = $_POST['fecha'];
    $hora_inicio = $_POST['hora_inicio'];
    $hora_fin = $_POST['hora_fin'];

    // Verificar si hay reservas asignadas
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM reservas WHERE disponibilidad_id = ?");
    $stmt->execute([$id]);
    $count = $stmt->fetchColumn();

    if ($count > 0) {
        $_SESSION['error'] = "No se puede editar esta disponibilidad porque ya tiene reservas asignadas.";
    } else {
        $stmt = $pdo->prepare("UPDATE disponibilidades SET fecha = ?, hora_inicio = ?, hora_fin = ? WHERE id = ? AND podologo_id = ?");
        $stmt->execute([$fecha, $hora_inicio, $hora_fin, $id, $podologo_id]);
        $_SESSION['success'] = "Disponibilidad actualizada correctamente.";
    }

    header("Location: ../../views/podologo/panel.php");
    exit;
}

// --- DELETE ---
$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? '';

if ($action === 'delete' && $id) {
    // Validar si la disponibilidad tiene reservas asociadas
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM reservas WHERE disponibilidad_id = ?");
    $stmt->execute([$id]);
    $count = $stmt->fetchColumn();

    if ($count > 0) {
        $_SESSION['error'] = "No se puede eliminar esta disponibilidad porque tiene reservas asignadas.";
    } else {
        $stmt = $pdo->prepare("DELETE FROM disponibilidades WHERE id = ? AND podologo_id = ?");
        $stmt->execute([$id, $podologo_id]);
        $_SESSION['success'] = "Disponibilidad eliminada.";
    }
}

header('Location: ../../views/podologo/panel.php');
exit;
