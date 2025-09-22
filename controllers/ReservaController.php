
<?php
session_start();
require_once '../config/database.php';

// require_once '../../vendor/autoload.php'; // ajusta ruta si es necesario
require_once __DIR__ . '/../vendor/autoload.php';


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


// Verificar sesión
if (!isset($_SESSION['usuario'])) {
    header('Location: ../views/auth/login.php');
    exit;
}

// Cancelar una reserva (paciente)

// if (isset($_POST['cancelar_reserva'])) {
if (isset($_POST['accion']) && $_POST['accion'] === 'cancelar_reserva') {

   
    $reserva_id = $_POST['reserva_id'] ?? null;

    if (!$reserva_id) {
        $_SESSION['error'] = "No se especificó reserva para cancelar.";
        header('Location: ../views/paciente/panel.php');
        exit;
    }

    // Obtener la reserva y validar que el usuario sea el dueño
    $stmt = $pdo->prepare("SELECT disponibilidad_id, paciente_id FROM reservas WHERE id = :id");
    $stmt->execute(['id' => $reserva_id]);
    $reserva = $stmt->fetch();

    if (!$reserva) {
        $_SESSION['error'] = "Reserva no encontrada.";
        header('Location: ../views/paciente/panel.php');
        exit;
    }

    if ($reserva['paciente_id'] != $_SESSION['usuario']['id']) {
        $_SESSION['error'] = "No tienes permiso para cancelar esta reserva.";
        header('Location: ../views/paciente/panel.php');
        exit;
    }

    // Actualizar estado a cancelada
    $pdo->prepare("UPDATE reservas SET estado = 'cancelada' WHERE id = :id")
        ->execute(['id' => $reserva_id]);

    // Liberar disponibilidad
    $pdo->prepare("UPDATE disponibilidades SET disponible = 1 WHERE id = :id")
        ->execute(['id' => $reserva['disponibilidad_id']]);

    $_SESSION['success'] = "Reserva cancelada correctamente.";
    header('Location: ../views/paciente/panel.php');
    exit;
}



// Reservar una nueva hora (paciente)
if (isset($_POST['reservar_hora'])) {
    $paciente_id = $_SESSION['usuario']['id'];
    $disponibilidad_id = $_POST['disponibilidad_id'] ?? null;
    $tratamiento = $_POST['tratamiento'] ?? '';

    if (!$disponibilidad_id || trim($tratamiento) === '') {
        $_SESSION['error'] = "Todos los campos son obligatorios.";
        header('Location: ../views/paciente/panel.php');
        exit;
    }

    // Verifica que aún esté disponible
    $stmt = $pdo->prepare("SELECT * FROM disponibilidades WHERE id = :id AND disponible = 1");
    $stmt->execute(['id' => $disponibilidad_id]);
    $disponibilidad = $stmt->fetch();

    if ($disponibilidad) {
        // Inserta reserva
        $stmt = $pdo->prepare("INSERT INTO reservas (paciente_id, disponibilidad_id, tratamiento, estado) 
                               VALUES (:paciente_id, :disponibilidad_id, :tratamiento, 'pendiente')");
        $stmt->execute([
            'paciente_id' => $paciente_id,
            'disponibilidad_id' => $disponibilidad_id,
            'tratamiento' => $tratamiento
        ]);

        // Actualiza disponibilidad
        $pdo->prepare("UPDATE disponibilidades SET disponible = 0 WHERE id = :id")
            ->execute(['id' => $disponibilidad_id]);

        // ✅ Enviar correo al podólogo

        // Obtener datos del podólogo
        $stmt = $pdo->prepare("
            SELECT u.email, u.nombre
            FROM disponibilidades d
            JOIN users u ON d.podologo_id = u.id
            WHERE d.id = ?
        ");
        $stmt->execute([$disponibilidad_id]);
        $podologo = $stmt->fetch(PDO::FETCH_ASSOC);

        // Obtener nombre del paciente
        $stmt = $pdo->prepare("SELECT nombre FROM users WHERE id = :id");
        $stmt->execute(['id' => $paciente_id]);
        $paciente = $stmt->fetch(PDO::FETCH_ASSOC);

        // Obtener fecha y hora de la disponibilidad reservada
        $fecha_reserva = date("d-m-Y", strtotime($disponibilidad['fecha']));
        $hora_reserva = $disponibilidad['hora_inicio'];
        $nombre_paciente = $paciente['nombre'];


        if ($podologo) {
            $mail = new PHPMailer(true);

            try {
                // Configuración SMTP de Gmail
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'marisol.valladares.podologa@gmail.com';       // Cambia por tu correo
                $mail->Password   = 'xnjnwjnpwnlevyol';   // Usa clave de aplicación si tienes 2FA
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                // Destinatarios
                $mail->setFrom('marisol.valladares.podologa@gmail.com', 'Clínica Podológica');
                $mail->addAddress($podologo['email'], $podologo['nombre']);

                // Contenido
                $mail->isHTML(true);
                $mail->Subject = 'Nueva reserva asignada';
                $mail->Body    = "
                    <p>Hola Dr(a). {$podologo['nombre']},</p>
                    <p>Se ha registrado una nueva reserva en su agenda:</p>
                    <ul>
                        <li><strong>Paciente:</strong> $nombre_paciente</li>
                        <li><strong>Fecha:</strong> $fecha_reserva</li>
                        <li><strong>Hora:</strong> $hora_reserva</li>
                        <li><strong>Tratamiento:</strong> $tratamiento</li>
                    </ul>
                    <p>Por favor revise su panel para más detalles.</p>";

                $mail->send();

        } catch (Exception $e) {
            error_log("Error al enviar correo: {$mail->ErrorInfo}");
        }

        function enviarWhatsapp($telefono, $mensaje) {
            $apiKey = "4021055"; // API Key que te entrega CallMeBot
            $mensaje = urlencode($mensaje);

            $url = "https://api.callmebot.com/whatsapp.php?phone=$telefono&text=$mensaje&apikey=$apiKey";

            $response = file_get_contents($url);

            return $response;
        }

        // Ejemplo de uso después del envío de email
        $telefonoPodologo = "56931213535"; // sin +, pero con código país (Chile 56)
        $mensaje = "Hola Dr(a), tiene una nueva reserva en el sistema de podología, por favor revisar correo electrónico.";

        enviarWhatsapp($telefonoPodologo, $mensaje);

    }
        $_SESSION['success'] = "Hora reservada con éxito. Se notificó al podólogo.";
        header('Location: ../views/paciente/panel.php');
        exit;
    } else {
        $_SESSION['error'] = "La hora seleccionada ya no está disponible.";
        header('Location: ../views/paciente/panel.php');
        exit;
    }
}


// Guardar mensaje del podólogo
if (isset($_POST['guardar_mensaje_podologo'])) {
    $reserva_id = $_POST['reserva_id'] ?? null;
    $mensaje = $_POST['mensaje_podologo'] ?? '';

    if ($reserva_id) {
        $stmt = $pdo->prepare("UPDATE reservas SET mensaje_podologo = :mensaje WHERE id = :id");
        $stmt->execute([
            'mensaje' => $mensaje,
            'id' => $reserva_id
        ]);
    }

    $_SESSION['success'] = "Mensaje guardado correctamente.";
    header('Location: ../views/podologo/panel.php');
    exit;
}

// Marcar reserva como realizada (podólogo)
if (isset($_POST['accion']) && $_POST['accion'] === 'marcar_realizada') {
    $reserva_id = $_POST['reserva_id'] ?? null;

    if (!$reserva_id || $_SESSION['usuario']['tipo_usuario'] !== 'podologo') {
        $_SESSION['error'] = "Operación no autorizada.";
        header('Location: ../views/podologo/panel.php');
        exit;
    }

    $stmt = $pdo->prepare("UPDATE reservas SET estado = 'realizada', fecha_realizada = NOW() WHERE id = :id");
        echo "prueba de estar en Reserva controlle.php";
    $stmt->execute(['id' => $reserva_id]);

    $_SESSION['success'] = "Reserva marcada como realizada.";
    header('Location: ../views/podologo/panel.php');
    exit;
}
