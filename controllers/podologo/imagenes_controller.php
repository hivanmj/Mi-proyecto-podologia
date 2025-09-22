<?php
require_once '../../config/database.php';
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'podologo') {
    header('Location: ../../views/auth/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['imagen'])) {
    $reserva_id = $_POST['reserva_id'];

    // Obtener paciente asociado
    $stmt = $pdo->prepare("SELECT paciente_id FROM reservas WHERE id = ?");
    $stmt->execute([$reserva_id]);
    $paciente = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$paciente) {
        $_SESSION['error'] = "Reserva no encontrada.";
        header("Location: ../../views/podologo/ver_reserva.php?id=$reserva_id");
        exit;
    }

    $paciente_id = $paciente['paciente_id'];
    $carpeta = "../../uploads/imagenes/";

    // Crear carpeta si no existe
    if (!is_dir($carpeta)) {
        mkdir($carpeta, 0777, true);
    }

    $nombreArchivo = time() . "_" . basename($_FILES['imagen']['name']);
    $rutaArchivo = $carpeta . $nombreArchivo;

    if (move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaArchivo)) {
        $stmt = $pdo->prepare("INSERT INTO imagenes_podologia (paciente_id, reserva_id, archivo, fecha_subida) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$paciente_id, $reserva_id, $nombreArchivo]);

        $_SESSION['success'] = "Imagen subida correctamente.";
    } else {
        $_SESSION['error'] = "Error al subir la imagen.";
    }

    header("Location: ../../views/podologo/ver_reserva.php?id=$reserva_id");
    exit;
}
?>
