<?php
session_start();
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../views/auth/login.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (!$email || !$password) {
    $_SESSION['error'] = "Por favor ingresa correo y contraseña.";
    header('Location: ../../views/auth/login.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    $_SESSION['error'] = "Usuario no encontrado.";
    header('Location: ../../views/auth/login.php');
    exit;
}

if (!password_verify($password, $usuario['password'])) {
    $_SESSION['error'] = "Contraseña incorrecta.";
    header('Location: ../../views/auth/login.php');
    exit;
}

// Regenerar sesión para mayor seguridad
session_regenerate_id(true);

// Guardar usuario en sesión
$_SESSION['usuario'] = $usuario;

// Redirigir según rol
switch ($usuario['tipo_usuario']) {
    case 'paciente':
        header('Location: ../../views/paciente/panel.php');
        exit;
    case 'podologo':
        header('Location: ../../views/podologo/panel.php');
        exit;
    case 'admin':
        header('Location: ../../views/admin/gestionar_usuarios.php');
        exit;
    default:
        $_SESSION['error'] = "Tipo de usuario inválido.";
        header('Location: ../../views/auth/login.php');
        exit;
}
