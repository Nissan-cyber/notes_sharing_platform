<?php
// Start output buffering to prevent "Some data has already been output" error
ob_start();

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include("includes/db.php");
include("includes/auth.php");

// Include TCPDF
require_once(__DIR__ . '/includes/tcpdf/tcpdf.php');

// Get logged-in user
$user = refresh_session_user();
if (!$user) {
    header("Location: login.php");
    exit();
}

// Check note_id in URL
if (!isset($_GET['note_id'])) {
    die("No note specified.");
}

$note_id = intval($_GET['note_id']);

// Fetch note from database
$stmt = $conn->prepare("SELECT * FROM notes WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $note_id, $user['id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Note not found.");
}

$note = $result->fetch_assoc();

// Create PDF
$pdf = new TCPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor($user['username']);
$pdf->SetTitle($note['title']);
$pdf->AddPage();
$pdf->SetFont('helvetica', '', 14);

// Add note content
$pdf->Write(0, "Title: " . $note['title']);
$pdf->Ln(10);
$pdf->Write(0, "Tags: " . $note['tags']);
$pdf->Ln(10);
$pdf->Write(0, "Content:");
$pdf->Ln(5);
$pdf->Write(0, $note['content']);

// Output PDF to browser (force download)
$pdf->Output('note_' . $note['id'] . '.pdf', 'D');

ob_end_flush(); // Flush output buffer
exit();
?>
