<?php
require 'config/database.php';

// Datos del usuario admin a crear
$nombre = 'Admin';
$apellido = 'Principal';
$email = 'admin@podologia.com';
$telefono = '123456789';
$direccion = 'Calle Falsa 123';
$rut = '12345678-9';
$tipo_usuario = 'administrador';
$password_plain = 'Admin1234'; // Cambia esta contraseña

// Hashear contraseña
$password_hash = password_hash($password_plain, PASSWORD_DEFAULT);

// Verificar si ya existe usuario con ese email
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    die("El usuario con ese email ya existe.\n");
}

// Insertar usuario
$stmt = $pdo->prepare("INSERT INTO users (nombre, apellido, email, telefono, direccion, rut, tipo_usuario, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$res = $stmt->execute([$nombre, $apellido, $email, $telefono, $direccion, $rut, $tipo_usuario, $password_hash]);

if ($res) {
    echo "Usuario administrador creado exitosamente.\n";
    echo "Email: $email\n";
    echo "Contraseña: $password_plain\n";
} else {
    echo "Error al crear el usuario.\n";
}
