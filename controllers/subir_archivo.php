<?php
require_once '../config/database.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    $reserva_id = $_POST['reserva_id'] ?? null;

    if (!$reserva_id) {
        $_SESSION['error'] = "Reserva no especificada.";
        header("Location: ../views/podologo/panel.php");
        exit;
    }

    // Buscar paciente de la reserva
    $stmt = $pdo->prepare("SELECT paciente_id FROM reservas WHERE id = ?");
    $stmt->execute([$reserva_id]);
    $paciente = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$paciente) {
        $_SESSION['error'] = "No se encontró el paciente asociado.";
        header("Location: ../views/podologo/panel.php");
        exit;
    }
    $paciente_id = $paciente['paciente_id'];

    switch ($accion) {
        case 'subir_imagen':
            if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
                $nombreArchivo = time() . "_" . basename($_FILES['imagen']['name']);
                $rutaDestino = "../uploads/imagenes/" . $nombreArchivo;

                if (move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaDestino)) {
                    $stmt = $pdo->prepare("INSERT INTO imagenes_podologia (paciente_id, archivo) VALUES (?, ?)");
                    $stmt->execute([$paciente_id, $nombreArchivo]);

                    $_SESSION['success'] = "Imagen subida correctamente.";
                } else {
                    $_SESSION['error'] = "Error al guardar la imagen.";
                }
            }
            break;

        case 'subir_informe':
            if (isset($_FILES['informe']) && $_FILES['informe']['error'] === UPLOAD_ERR_OK) {
                $nombreArchivo = time() . "_" . basename($_FILES['informe']['name']);
                $rutaDestino = "../uploads/informes/" . $nombreArchivo;

                if (move_uploaded_file($_FILES['informe']['tmp_name'], $rutaDestino)) {
                    $stmt = $pdo->prepare("INSERT INTO informes_podologia (paciente_id, reserva_id, nombre, archivo) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$paciente_id, $reserva_id, $_FILES['informe']['name'], $nombreArchivo]);

                    $_SESSION['success'] = "Informe subido correctamente.";
                } else {
                    $_SESSION['error'] = "Error al guardar el informe.";
                }
            }
            break;

        default:
            $_SESSION['error'] = "Acción no válida.";
    }

    header("Location: ../views/podologo/ver_reserva.php?id=" . $reserva_id);
    exit;
}
?>
