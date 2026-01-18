<?php
// Start session
session_start();
include_once("Testconnexion.php");

// Getting the Cin_Client from URL parameter
$Cin_Client = $_GET["Cin_Client"];

if ($Cin_Client === null) {
    // Handle case where Cin_Client is not provided
    die("Error: Cin_Client is missing from URL.");
}

// Prepare SQL query to fetch reservation information
$query = "SELECT reservation_id, numero_cin, date_reservation, nombre_chambres, type_chambre, commentaire FROM Reservations WHERE numero_cin = :Cin_Client";

// Prepare and execute SQL statement
$stmt = $connexion->prepare($query);
$stmt->execute(["Cin_Client" => $Cin_Client]);

// Fetch data
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Create PDF
require('fpdf/fpdf.php');

class PDF extends FPDF {
    function Header() {
        // Add image header
        $this->Image('logoo.png', 10, 5, 30, 20);
        // Set font for header
        $this->SetFont('Arial', 'B', 17);

        // Title
        $this->Cell(0, 10, 'Info Reservation', 0, 1, 'C');

        // Line break
        $this->Ln(10);
    }

    function Footer() {
        // Position at 1.5 cm from bottom
        $this->SetY(-15);

        // Arial italic 8
        $this->SetFont('Arial', 'I', 8);

        // Page number
        $this->Cell(0, 10, 'Page ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }

    function ReservationTable($header, $data) {
        // Column widths
        $w = array(20, 30, 40, 30, 50, 60);

        // Header
        $this->SetFont('Arial', 'B', 12);
        for($i=0; $i<count($header); $i++)
            $this->Cell($w[$i], 7, $header[$i], 1);
        $this->Ln();

        // Data
        $this->SetFont('Arial', '', 11);
        foreach($data as $row) {
            $this->Cell($w[0], 6, $row['reservation_id'], 1);
            $this->Cell($w[1], 6, $row['numero_cin'], 1);
            $this->Cell($w[2], 6, $row['date_reservation'], 1);
            $this->Cell($w[3], 6, $row['nombre_chambres'], 1);
            $this->Cell($w[4], 6, $row['type_chambre'], 1);
            $this->Cell($w[5], 6, $row['commentaire'], 1);
            $this->Ln();
        }

        // Line break
        $this->Ln(10);
    }
}

// Create PDF object
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();

// Set font for the main content
$pdf->SetFont('Arial', '', 11);

// Add client information
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Client Information:', 0, 1, 'L');
$pdf->SetFont('Arial', '', 11);

// Table header
$header = array('ID', 'CIN', 'Date', 'Chambres', 'Type', 'Commentaire');

// Add table
$pdf->ReservationTable($header, $data);

// Output PDF
$pdf->Output();
?>
