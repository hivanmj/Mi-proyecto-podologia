<?php
if (ob_get_length()) ob_end_clean();
ob_start();

require_once '../../vendor/autoload.php';
require_once '../../config/database.php';

session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'paciente') {
    exit('Acceso denegado');
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    exit('ID de reserva no proporcionado o inválido');
}

$reserva_id = intval($_GET['id']);
$paciente_id = $_SESSION['usuario']['id'];

// Validar que la reserva pertenezca al paciente
$stmt = $pdo->prepare("
    SELECT r.*, u.nombre, u.apellido, u.rut, d.fecha, d.hora_inicio
    FROM reservas r
    INNER JOIN users u ON r.paciente_id = u.id
    INNER JOIN disponibilidades d ON r.disponibilidad_id = d.id
    WHERE r.id = :reserva_id AND r.paciente_id = :paciente_id
");
$stmt->execute(['reserva_id' => $reserva_id, 'paciente_id' => $paciente_id]);
$reserva = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$reserva) {
    exit('Reserva no encontrada o no pertenece al paciente');
}

// Obtener recomendaciones
$stmt = $pdo->prepare("SELECT recomendacion FROM recomendaciones_postatencion WHERE reserva_id = ?");
$stmt->execute([$reserva_id]);
$recomendaciones = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Crear PDF
$pdf = new \TCPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Sistema Podología');
$pdf->SetTitle('Detalle de Atención');
$pdf->SetMargins(15, 20, 15);
$pdf->AddPage();

$pdf->SetFont('helvetica', 'B', 14);
$pdf->Cell(0, 10, 'Detalle de Atención Clínica', 0, 1, 'C');
$pdf->Ln(5);

$pdf->SetFont('helvetica', '', 11);
$html = "
<b>Paciente:</b> " . htmlspecialchars($reserva['nombre'] . ' ' . $reserva['apellido']) . "<br>
<b>RUT:</b> " . htmlspecialchars($reserva['rut']) . "<br>
<b>Fecha:</b> " . htmlspecialchars($reserva['fecha']) . "<br>
<b>Hora:</b> " . htmlspecialchars(substr($reserva['hora_inicio'], 0, 5)) . "<br>
<b>Tratamiento:</b> " . nl2br(htmlspecialchars($reserva['tratamiento'])) . "<br>
<b>Observaciones:</b> " . nl2br(htmlspecialchars($reserva['observaciones'])) . "<br><br>
";

if (!empty($recomendaciones)) {
    $html .= "<b>Recomendaciones Post-Atención:</b><ul>";
    foreach ($recomendaciones as $rec) {
        $html .= "<li>" . htmlspecialchars($rec) . "</li>";
    }
    $html .= "</ul>";
}

$pdf->writeHTML($html, true, false, true, false, '');
ob_end_clean();
$pdf->Output('detalle_atencion.pdf', 'I');
exit;
