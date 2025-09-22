<?php
// controllers/AuthController.php
session_start();
require_once '../config/database.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $_SESSION['error'] = "Todos los campos son obligatorios.";
        header('Location: ../views/auth/login.php');
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($password, $usuario['password'])) {
        $_SESSION['usuario'] = [
            'id' => $usuario['id'],
            'nombre' => $usuario['nombre'],
            'tipo_usuario' => $usuario['tipo_usuario']
        ];
        
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
            $stmt->execute([$email]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($usuario && password_verify($password, $usuario['password'])) {
                // Guardar en sesión
                 $_SESSION['usuario'] = $usuario;

                 // Registrar acceso en logs_accesos
                $ip = $_SERVER['REMOTE_ADDR'];
                 $navegador = $_SERVER['HTTP_USER_AGENT'];
                 $stmt = $pdo->prepare("INSERT INTO logs_accesos (usuario_id, ip, navegador) VALUES (?, ?, ?)");
                $stmt->execute([$usuario['id'], $ip, $navegador]);
            }
        
        
        
        
        
        
        
        header('Location: ../index.php');
    } else {
        $_SESSION['error'] = "Credenciales inválidas.";
        header('Location: ../views/auth/login.php');
    }
}
