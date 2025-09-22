<?php
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $rut = $_POST['rut'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $tipo_usuario = $_POST['tipo_usuario'];

    try {
        $stmt = $pdo->prepare("INSERT INTO users (nombre, apellido, rut, telefono, direccion, email, password, tipo_usuario) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nombre, $apellido, $rut, $telefono, $direccion, $email, $password, $tipo_usuario]);

        header("Location: ../../views/admin/gestionar_usuarios.php?success=1");
        exit;
    } catch (PDOException $e) {
        header("Location: ../../views/admin/gestionar_usuarios.php?error=db&msg=" . urlencode($e->getMessage()));
        exit;
    }
}
?>
