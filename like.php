<?php
include("includes/auth.php");
$user = refresh_session_user();
if(!$user) exit();

$note_id = $_POST['note_id'];
$conn->query("UPDATE notes SET likes = likes + 1 WHERE id = $note_id");
header("Location: index.php");
?>
