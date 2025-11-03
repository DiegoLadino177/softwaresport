<?php
session_start();
if (!isset($_SESSION['idUsuario']) || $_SESSION['rol'] != 1) {
    header("Location: ../VISTA/login.php");
    exit();
}

include "../MODELO/connection.php";
require("../fpdf/fpdf.php"); // Ruta a la librería FPDF

// Crear clase PDF
class PDF extends FPDF {
    function Header() {
        $this->SetFont('Arial','B',14);
        $this->Cell(0,10,'Reporte de Usuarios Registrados',0,1,'C');
        $this->SetFont('Arial','',10);
        $this->Cell(0,10,'Generado el: '.date('d/m/Y H:i:s'),0,1,'C');
        $this->Ln(5);

        // Encabezados de tabla
        $this->SetFont('Arial','B',10);
        $this->SetFillColor(30,58,138); // azul
        $this->SetTextColor(255,255,255);
        $this->Cell(20,10,'ID',1,0,'C',true);
        $this->Cell(50,10,'Nombre',1,0,'C',true);
        $this->Cell(50,10,'Apellido',1,0,'C',true);
        $this->Cell(70,10,'Correo',1,1,'C',true);
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Pagina '.$this->PageNo().'/{nb}',0,0,'C');
    }
}

// Consultar usuarios
$sql = "SELECT idUsuario, nombreUsuario, apellidoUsuario, correoUsuario 
        FROM Usuario ORDER BY idUsuario ASC";
$result = $conn->query($sql);

// Crear PDF
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','',10);
$pdf->SetTextColor(0,0,0);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $pdf->Cell(20,10,$row['idUsuario'],1,0,'C');
        $pdf->Cell(50,10,utf8_decode($row['nombreUsuario']),1,0,'L');
        $pdf->Cell(50,10,utf8_decode($row['apellidoUsuario']),1,0,'L');
        $pdf->Cell(70,10,$row['correoUsuario'],1,1,'L');
    }
} else {
    $pdf->Cell(0,10,'No hay usuarios registrados.',1,1,'C');
}

$conn->close();

// Descargar PDF
$pdf->Output('D','reporte_usuarios_'.date('Y-m-d_H-i-s').'.pdf');
?>
