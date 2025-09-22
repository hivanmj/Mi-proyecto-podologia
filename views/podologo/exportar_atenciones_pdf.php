<?php
// Limpiar cualquier salida previa
ob_clean();
ob_start();

require_once '../../vendor/autoload.php';
require_once '../../config/database.php';

session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'podologo') {
    die('Acceso denegado');
}

$podologo_id = $_SESSION['usuario']['id'];

// Consultar atenciones realizadas
$stmt = $pdo->prepare("
    SELECT r.id, u.nombre, u.apellido, d.fecha, d.hora_inicio AS hora, r.tratamiento
    FROM reservas r
    INNER JOIN users u ON r.paciente_id = u.id
    INNER JOIN disponibilidades d ON r.disponibilidad_id = d.id
    WHERE d.podologo_id = :podologo_id AND r.estado = 'realizada'
    ORDER BY d.fecha DESC, d.hora_inicio DESC
");
$stmt->execute(['podologo_id' => $podologo_id]);
$atenciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Crear PDF
$pdf = new \TCPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Sistema Podología');
$pdf->SetTitle('Atenciones Realizadas');
$pdf->SetMargins(15, 20, 15);
$pdf->AddPage();

// Título
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'Listado de Atenciones Realizadas', 0, 1, 'C');
$pdf->Ln(5);

// Tabla
$pdf->SetFont('helvetica', '', 10);
$html = '<table border="1" cellpadding="5">
            <thead>
                <tr style="background-color:#f2f2f2;">
                    <th><b>Paciente</b></th>
                    <th><b>Fecha</b></th>
                    <th><b>Hora</b></th>
                    <th><b>Tratamiento</b></th>
                </tr>
            </thead>
            <tbody>';

foreach ($atenciones as $a) {
    $html .= '<tr>
                <td>' . htmlspecialchars($a['nombre'] . ' ' . $a['apellido']) . '</td>
                <td>' . htmlspecialchars($a['fecha']) . '</td>
                <td>' . htmlspecialchars(substr($a['hora'], 0, 5)) . '</td>
                <td>' . htmlspecialchars($a['tratamiento']) . '</td>
              </tr>';
}

$html .= '</tbody></table>';

$pdf->writeHTML($html, true, false, true, false, '');

// Finalizar salida limpia del buffer
ob_end_clean();

// Mostrar el PDF
$pdf->Output('atenciones_realizadas.pdf', 'I');
exit;
