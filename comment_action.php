<?php
session_start();
require 'includes/db.php';
require 'includes/auth.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if(!is_logged_in()){ echo json_encode(['ok'=>false,'msg'=>'login']); exit; }
$uid = get_user()['id'];
$nid = intval($_POST['note_id'] ?? 0);
$comment = trim($_POST['comment'] ?? '');
if(!$nid || !$comment){ echo json_encode(['ok'=>false]); exit; }
$ins = $conn->prepare('INSERT INTO comments (user_id,note_id,comment) VALUES (?,?,?)');
$ins->bind_param('iis',$uid,$nid,$comment); $ins->execute();
$cid = $conn->insert_id;
$noteq = $conn->prepare('SELECT user_id FROM notes WHERE id=?'); $noteq->bind_param('i',$nid); $noteq->execute(); $owner = $noteq->get_result()->fetch_assoc()['user_id'];
if($owner && $owner != $uid){
    $n = $conn->prepare('INSERT INTO notifications (user_id,type,note_id,from_user_id) VALUES (?,?,?,?)');
    $t='comment'; $n->bind_param('ssii',$owner,$t,$nid,$uid); $n->execute();
}
echo json_encode(['ok'=>true,'id'=>$cid]);
?>
