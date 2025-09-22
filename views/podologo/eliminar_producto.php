<?php
require_once '../../config/database.php';
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'admin') {
    header('Location: ../../views/auth/login.php');
    exit;
}

if (!isset($_GET['id'])) {
    echo "ID de producto no proporcionado.";
    exit;
}

$id = $_GET['id'];

// Eliminar producto
$stmt = $pdo->prepare("DELETE FROM inventario WHERE id = :id");
$stmt->execute(['id' => $id]);

header('Location: inventario.php');
exit;
