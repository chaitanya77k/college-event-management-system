<?php
ob_start();
session_start();
include("../config.php");
require('fpdf.php');

if(!isset($_SESSION['student_id'])){
    die("Login required");
}

$sid = $_SESSION['student_id'];
$eid = $_GET['event_id'];

// Fetch data
$s = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM students WHERE id='$sid'"));
$e = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM events WHERE id='$eid'"));

$pdf = new FPDF();
$pdf->AddPage();

// 🌈 FULL PAGE BACKGROUND (LIGHT COLOR)
$pdf->SetFillColor(255, 230, 230);
$pdf->Rect(0,0,210,297,'F');

// 🔵 HEADER BAR
$pdf->SetFillColor(0,102,204);
$pdf->Rect(0,0,210,25,'F');

$pdf->SetTextColor(255,255,255);
$pdf->SetFont('Arial','B',18);
$pdf->SetXY(0,7);
$pdf->Cell(210,10,'THE APOLLO UNIVERSITY',0,1,'C');

// 🎯 TITLE BAR
$pdf->SetFillColor(255,102,0);
$pdf->Rect(20,35,170,15,'F');

$pdf->SetTextColor(255,255,255);
$pdf->SetFont('Arial','B',16);
$pdf->SetXY(20,38);
$pdf->Cell(170,10,'ENTRY TICKET FOR EVENT',0,1,'C');

// 📦 DETAILS BOX (WHITE)
$pdf->SetFillColor(255,255,255);
$pdf->Rect(20,60,170,160,'F');

// TEXT COLOR
$pdf->SetTextColor(0,0,0);
$pdf->SetFont('Arial','B',13);

// 🧾 DETAILS CENTERED
$y = 75;

function row($pdf, $label, $value, &$y){
    $pdf->SetXY(30,$y);
    $pdf->SetTextColor(0,102,204);
    $pdf->Cell(60,10,$label,0,0,'L');

    $pdf->SetTextColor(0,0,0);
    $pdf->Cell(80,10,$value,0,1,'L');

    $y += 12;
}

row($pdf,"Event Name:",$e['event_name'],$y);
row($pdf,"Date:",$e['event_date'],$y);
row($pdf,"Student Name:",$s['name'],$y);
row($pdf,"Class:",$s['class'],$y);
row($pdf,"Section:",$s['section'],$y);
row($pdf,"Roll No:",$s['roll_no'],$y);
row($pdf,"Phone:",$s['phone'],$y);

// 🎉 FOOTER BAR
$pdf->SetFillColor(0,150,0);
$pdf->Rect(0,250,210,20,'F');

$pdf->SetTextColor(255,255,255);
$pdf->SetFont('Arial','B',12);
$pdf->SetXY(0,255);
$pdf->Cell(210,10,'SHOW THIS TICKET AT ENTRY GATE',0,1,'C');

// OUTPUT
$pdf->Output('D','Event_Ticket.pdf');
exit;
?>