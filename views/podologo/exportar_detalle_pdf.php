<?php
// 🔄 LIMPIEZA DE BUFFER ANTES DE CUALQUIER SALIDA
if (ob_get_length()) ob_end_clean();
ob_start();

require_once '../../vendor/autoload.php';
require_once '../../config/database.php';

session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'podologo') {
    exit('Acceso denegado');
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    exit('ID de reserva no proporcionado o inválido');
}

$reserva_id = intval($_GET['id']);

// 🧠 CONSULTA DE DETALLE DE RESERVA
$stmt = $pdo->prepare("
    SELECT r.*, u.nombre, u.apellido, u.rut, d.fecha, d.hora_inicio
    FROM reservas r
    INNER JOIN users u ON r.paciente_id = u.id
    INNER JOIN disponibilidades d ON r.disponibilidad_id = d.id
    WHERE r.id = :reserva_id
");
$stmt->execute(['reserva_id' => $reserva_id]);
$reserva = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$reserva) {
    exit('Reserva no encontrada');
}

// 🔍 CONSULTAR RECOMENDACIONES POST-ATENCIÓN
$stmt = $pdo->prepare("
    SELECT recomendacion
    FROM recomendaciones_postatencion
    WHERE reserva_id = :reserva_id
");
$stmt->execute(['reserva_id' => $reserva_id]);
$recomendaciones = $stmt->fetchAll(PDO::FETCH_COLUMN);

// 🧾 CREACIÓN DEL PDF
$pdf = new \TCPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Sistema Podología');
$pdf->SetTitle('Detalle de Atención');
$pdf->SetMargins(15, 20, 15);
$pdf->AddPage();

// 📌 TÍTULO
$pdf->SetFont('helvetica', 'B', 14);
$pdf->Cell(0, 10, 'Detalle de Atención Clínica', 0, 1, 'C');
$pdf->Ln(5);

// 📝 CONTENIDO PRINCIPAL
$pdf->SetFont('helvetica', '', 11);
$html = "
<b>Paciente:</b> " . htmlspecialchars($reserva['nombre'] . ' ' . $reserva['apellido']) . "<br>
<b>RUT:</b> " . htmlspecialchars($reserva['rut']) . "<br>
<b>Fecha:</b> " . htmlspecialchars($reserva['fecha']) . "<br>
<b>Hora:</b> " . htmlspecialchars(substr($reserva['hora_inicio'], 0, 5)) . "<br>
<b>Tratamiento:</b> " . nl2br(htmlspecialchars($reserva['tratamiento'])) . "<br>
<b>Observaciones:</b> " . nl2br(htmlspecialchars($reserva['observaciones'])) . "<br>
";

// ➕ AGREGAR RECOMENDACIONES, si existen
if ($recomendaciones && count($recomendaciones) > 0) {
    $html .= "<br><b>Recomendaciones Post-Atención:</b><ul>";
    foreach ($recomendaciones as $rec) {
        $html .= "<li>" . htmlspecialchars($rec) . "</li>";
    }
    $html .= "</ul>";
} else {
    $html .= "<br><b>Recomendaciones Post-Atención:</b> No registradas.<br>";
}

$pdf->writeHTML($html, true, false, true, false, '');

// ✅ FINALIZAR EL PDF
ob_end_clean();
$pdf->Output('detalle_atencion.pdf', 'I');
exit;
