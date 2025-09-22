<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'paciente') {
    header("Location: ../views/auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $actual = $_POST['actual'] ?? '';
    $nueva = $_POST['nueva'] ?? '';
    $confirmar = $_POST['confirmar'] ?? '';
    $user_id = $_SESSION['usuario']['id'];

    if ($nueva !== $confirmar) {
        $_SESSION['error'] = "La nueva contraseña y su confirmación no coinciden.";
        header("Location: ../views/paciente/panel.php");
        exit;
    }

    // Obtener la contraseña actual del paciente
    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ? AND tipo_usuario = 'paciente'");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($actual, $user['password'])) {
        $_SESSION['error'] = "La contraseña actual es incorrecta.";
        header("Location: ../views/paciente/panel.php");
        exit;
    }

    // Actualizar con la nueva contraseña
    $hash = password_hash($nueva, PASSWORD_DEFAULT);
    $update = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
    $update->execute([$hash, $user_id]);

    $_SESSION['success'] = "Contraseña actualizada correctamente.";
    header("Location: ../views/paciente/panel.php");
    exit;
}
?>
