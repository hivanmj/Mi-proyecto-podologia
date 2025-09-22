<?php
require_once '../../config/database.php';
session_start();

// Verificación de sesión
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'podologo') {
    header('Location: ../../views/auth/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reserva_id = $_POST['reserva_id'];
    $recomendaciones = $_POST['recomendaciones'] ?? [];
    $recomendacion_personalizada = trim($_POST['recomendacion_personalizada']);
    $producto_ids = $_POST['producto_id'] ?? [];
    $cantidades = $_POST['cantidad_utilizada'] ?? [];

    try {
        $pdo->beginTransaction();

        // Guardar recomendaciones predefinidas
        foreach ($recomendaciones as $rec) {
            $stmt = $pdo->prepare("INSERT INTO recomendaciones_postatencion (reserva_id, texto) VALUES (?, ?)");
            $stmt->execute([$reserva_id, $rec]);
        }

        // Guardar recomendación personalizada si existe
        if (!empty($recomendacion_personalizada)) {
            $stmt = $pdo->prepare("INSERT INTO recomendaciones_postatencion (reserva_id, texto) VALUES (?, ?)");
            $stmt->execute([$reserva_id, $recomendacion_personalizada]);
        }

        // Guardar productos usados y actualizar stock
        for ($i = 0; $i < count($producto_ids); $i++) {
            $prod_id = $producto_ids[$i];
            $cantidad_usada = (int)$cantidades[$i];

            if ($cantidad_usada > 0) {
                // Registrar en productos_usados
                $stmt = $pdo->prepare("INSERT INTO productos_usados (reserva_id, producto_id, cantidad_usada) VALUES (?, ?, ?)");
                $stmt->execute([$reserva_id, $prod_id, $cantidad_usada]);

                // Rebajar stock
                $stmt = $pdo->prepare("UPDATE inventario SET cantidad_actual = cantidad_actual - ? WHERE id = ?");
                $stmt->execute([$cantidad_usada, $prod_id]);
            }
        }

        // Marcar la reserva como realizada
        $stmt = $pdo->prepare("UPDATE reservas SET estado = 'realizada' WHERE id = ?");
        $stmt->execute([$reserva_id]);

        $pdo->commit();

        // Redirigir con éxito
        header("Location: ../../views/podologo/panel.php?success=1");
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        echo "Error al procesar: " . $e->getMessage();
    }
} else {
    echo "Acceso no permitido.";
}
