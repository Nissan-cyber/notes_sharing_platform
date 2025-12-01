<?php
session_start();
require 'includes/auth.php';
require 'includes/db.php';
require_login();
$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM notes WHERE id=? LIMIT 1'); $stmt->bind_param('i',$id); $stmt->execute(); $note = $stmt->get_result()->fetch_assoc();
if(!$note){ header('Location: index.php'); exit; }
if(get_user()['id'] != $note['user_id'] && get_user()['role']!='admin'){ echo 'Forbidden'; exit; }
if($note['file_path'] && file_exists(__DIR__ . '/' . $note['file_path'])) unlink(__DIR__ . '/' . $note['file_path']);
$del = $conn->prepare('DELETE FROM notes WHERE id=?'); $del->bind_param('i',$id); $del->execute();
header('Location: profile.php'); exit;
?>
