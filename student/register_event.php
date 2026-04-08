<?php
ob_start();
session_start();
include("../config.php");
require('fpdf.php');
require('phpqrcode/qrlib.php');

if(!isset($_SESSION['student_id'])){
    die("Login required");
}

$sid = $_SESSION['student_id'];
$eid = $_GET['event_id'];

// Student
$s = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM students WHERE id='$sid'"));

// Event
$e = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM events WHERE id='$eid'"));

// Registration
$r = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM registrations 
WHERE student_id='$sid' AND event_id='$eid'
"));

$ticket_id = $r['ticket_id'];

// QR content
$qr_text = "Ticket ID: $ticket_id\nName: ".$s['name']."\nEvent: ".$e['event_name'];

// QR file
$qr_file = "qr_".$ticket_id.".png";
QRcode::png($qr_text, $qr_file);

// PDF
$pdf = new FPDF();
$pdf->AddPage();

// 🌈 Background
$pdf->SetFillColor(255,230,230);
$pdf->Rect(0,0,210,297,'F');

// 🔵 Header
$pdf->SetFillColor(0,102,204);
$pdf->Rect(0,0,210,25,'F');

$pdf->SetTextColor(255,255,255);
$pdf->SetFont('Arial','B',18);
$pdf->SetXY(0,7);
$pdf->Cell(210,10,'THE APOLLO UNIVERSITY',0,1,'C');

// 🎯 Title
$pdf->SetFillColor(255,102,0);
$pdf->Rect(20,35,170,15,'F');

$pdf->SetFont('Arial','B',16);
$pdf->SetXY(20,38);
$pdf->Cell(170,10,'ENTRY TICKET FOR EVENT',0,1,'C');

// 🎟 Ticket ID
$pdf->SetTextColor(0,0,0);
$pdf->SetFont('Arial','B',14);
$pdf->SetXY(20,60);
$pdf->Cell(170,10,"Ticket ID: ".$ticket_id,0,1,'C');

// Details
$pdf->SetFont('Arial','',12);
$y = 80;

function row($pdf,$label,$value,&$y){
    $pdf->SetXY(30,$y);
    $pdf->Cell(60,10,$label,0,0);
    $pdf->Cell(80,10,$value,0,1);
    $y += 10;
}

row($pdf,"Event:",$e['event_name'],$y);
row($pdf,"Date:",$e['event_date'],$y);
row($pdf,"Name:",$s['name'],$y);
row($pdf,"Class:",$s['class'],$y);
row($pdf,"Section:",$s['section'],$y);
row($pdf,"Roll No:",$s['roll_no'],$y);
row($pdf,"Phone:",$s['phone'],$y);

// 📲 QR
$pdf->Image($qr_file,80,170,50,50);

// Footer
$pdf->SetXY(0,250);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(210,10,'SCAN QR AT ENTRY',0,1,'C');

// Output
$pdf->Output('D','Ticket_'.$ticket_id.'.pdf');

// Delete QR
unlink($qr_file);

exit;
?>