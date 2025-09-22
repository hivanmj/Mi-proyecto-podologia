<?php
require_once '../../config/database.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reserva_id = $_POST['reserva_id'] ?? null;
    $recomendaciones = $_POST['recomendaciones'] ?? [];
    $recomendacion_personalizada = trim($_POST['recomendacion_personalizada'] ?? '');
    $productos_id = $_POST['producto_id'] ?? [];
    $cantidades_usadas = $_POST['cantidad_utilizada'] ?? [];

    if (empty($reserva_id)) {
        $_SESSION['error'] = "No se especificó reserva.";
        header("Location: ../../views/podologo/panel.php");
        exit;
    }

    try {
        $pdo->beginTransaction();

        // 1. Marcar reserva como realizada con fecha
        $stmt = $pdo->prepare("UPDATE reservas SET estado = 'realizada', fecha_realizada = NOW() WHERE id = ?");
        $stmt->execute([$reserva_id]);

        if ($stmt->rowCount() === 0) {
            throw new Exception("No se pudo actualizar la reserva. Verifica el ID.");
        }

        // 2. Guardar recomendaciones evitando duplicados
        $stmtCheckRec = $pdo->prepare("SELECT COUNT(*) FROM recomendaciones_postatencion WHERE reserva_id = ? AND recomendacion = ?");
        $stmtInsertRec = $pdo->prepare("INSERT INTO recomendaciones_postatencion (reserva_id, recomendacion) VALUES (?, ?)");

        foreach ($recomendaciones as $rec) {
            $rec = trim($rec);
            if (!empty($rec)) {
                $stmtCheckRec->execute([$reserva_id, $rec]);
                if ($stmtCheckRec->fetchColumn() == 0) {
                    $stmtInsertRec->execute([$reserva_id, $rec]);
                }
            }
        }

        if (!empty($recomendacion_personalizada)) {
            $stmtCheckRec->execute([$reserva_id, $recomendacion_personalizada]);
            if ($stmtCheckRec->fetchColumn() == 0) {
                $stmtInsertRec->execute([$reserva_id, $recomendacion_personalizada]);
            }
        }

        // 3. Agrupar productos usados y registrar sin duplicar
        $productosAgrupados = [];
        foreach ($productos_id as $index => $producto_id) {
            $cantidad = (int)$cantidades_usadas[$index];
            if ($cantidad > 0) {
                if (!isset($productosAgrupados[$producto_id])) {
                    $productosAgrupados[$producto_id] = 0;
                }
                $productosAgrupados[$producto_id] += $cantidad;
            }
        }

        $stmtInsertProd = $pdo->prepare("INSERT INTO productos_usados (reserva_id, producto_id, cantidad_usada) VALUES (?, ?, ?)");
        $stmtUpdateStock = $pdo->prepare("UPDATE inventario SET cantidad_actual = cantidad_actual - ? WHERE id = ?");

        foreach ($productosAgrupados as $producto_id => $cantidad) {
            $stmtInsertProd->execute([$reserva_id, $producto_id, $cantidad]);
            $stmtUpdateStock->execute([$cantidad, $producto_id]);
        }

        $pdo->commit();
        $_SESSION['success'] = "Reserva marcada como realizada, recomendaciones guardadas y stock actualizado.";
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error'] = "Error al procesar la reserva: " . $e->getMessage();
    }

    header("Location: ../../views/podologo/panel.php");
    exit;
}
?>
