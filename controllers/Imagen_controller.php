<?php
require '../config/database.php';

if (isset($_POST['subir_imagen'])) {
    $reserva_id = $_POST['reserva_id'];
    $imagen = $_FILES['imagen']['tmp_name'];
    $nombre = basename($_FILES['imagen']['name']);
    $destino = "../public/uploads/" . $nombre;

    if (move_uploaded_file($imagen, $destino)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO imagenes_podologia (reserva_id, ruta_imagen, fecha_subida) VALUES (?, ?, NOW())");
            $stmt->execute([$reserva_id, $destino]);
            header("Location: ../views/podologo/ver_reserva.php?id=$reserva_id&mensaje=imagen_subida");
            exit();
        } catch (PDOException $e) {
            echo "Error al guardar en base de datos: " . $e->getMessage();
        }
    } else {
        echo "Error al subir la imagen.";
    }
}
