<?php
require_once 'vendor/autoload.php';
ob_clean();
ob_start();

$pdf = new \TCPDF();
$pdf->AddPage();
$pdf->SetFont('helvetica', '', 14);
$pdf->Write(0, '¡Hola! Esto es una prueba de PDF.');
ob_end_clean();
$pdf->Output('prueba.pdf', 'I');
