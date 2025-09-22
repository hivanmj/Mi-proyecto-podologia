<?php
require_once '../../config/database.php';
require_once '../../vendor/autoload.php'; // Asegúrate que esta ruta sea correcta

// use TCPDF;

// Validar que se pasó un ID válido
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID de reserva no válido.");
}

$reserva_id = $_GET['id'];

// Consultar la información de la reserva
$stmt = $pdo->prepare("
    SELECT r.id, r.tratamiento, r.observaciones, r.estado, 
           d.fecha, d.hora_inicio,
           u.nombre AS paciente_nombre, u.apellido AS paciente_apellido
    FROM reservas r
    JOIN disponibilidades d ON r.disponibilidad_id = d.id
    JOIN users u ON r.paciente_id = u.id
    WHERE r.id = ?
");
$stmt->execute([$reserva_id]);
$reserva = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$reserva) {
    die("Reserva no encontrada.");
}

// Crear nuevo PDF
$pdf = new TCPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Sistema de Podología');
$pdf->SetTitle('Informe Clínico');
$pdf->SetMargins(20, 20, 20);
$pdf->AddPage();

// Título
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'Informe Clínico de Podología', 0, 1, 'C');

$pdf->Ln(10);
$pdf->SetFont('helvetica', '', 12);

// Contenido
$html = '
<h4>Datos del Paciente</h4>
<strong>Nombre:</strong> ' . htmlspecialchars($reserva['paciente_nombre'] . ' ' . $reserva['paciente_apellido']) . '<br>
<strong>Fecha de Atención:</strong> ' . htmlspecialchars($reserva['fecha']) . '<br>
<strong>Hora:</strong> ' . htmlspecialchars(substr($reserva['hora_inicio'], 0, 5)) . '<br><br>

<h4>Tratamiento</h4>
<p>' . nl2br(htmlspecialchars($reserva['tratamiento'])) . '</p>

<h4>Observaciones</h4>
<p>' . nl2br(htmlspecialchars($reserva['observaciones'] ?? 'Sin observaciones.')) . '</p>
';

$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Ln(10);

// Descargar PDF
$pdf->Output('informe_reserva_' . $reserva_id . '.pdf', 'I');
?>
