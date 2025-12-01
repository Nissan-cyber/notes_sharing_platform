<?php
session_start();
require 'includes/auth.php';
require 'includes/db.php';
require_login();
refresh_session_user();
$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM notes WHERE id=? LIMIT 1'); $stmt->bind_param('i',$id); $stmt->execute(); $note = $stmt->get_result()->fetch_assoc();
if(!$note){ echo 'Not found'; exit; }
if(get_user()['id'] != $note['user_id'] && get_user()['role']!='admin'){ echo 'Forbidden'; exit; }
$errors = [];
if($_SERVER['REQUEST_METHOD']==='POST'){
    $title = trim($_POST['title'] ?? ''); $desc = trim($_POST['description'] ?? ''); $tags = trim($_POST['tags'] ?? '');
    if(!$title) $errors[]='Title required';
    $filePath = $note['file_path'];
    if(!empty($_FILES['note_file']['name'])){
        $f = $_FILES['note_file'];
        $allowed = ['application/pdf','image/png','image/jpeg','application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        if($f['error']===0 && in_array($f['type'],$allowed)){
            $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
            $destDir = __DIR__ . '/uploads/notes_files';
            if(!is_dir($destDir)) mkdir($destDir,0777,true);
            $newName = time().'_'.bin2hex(random_bytes(6)).'.'.$ext;
            $destPath = $destDir.'/'.$newName;
            if(move_uploaded_file($f['tmp_name'],$destPath)){
                if($note['file_path'] && file_exists(__DIR__ . '/' . $note['file_path'])) unlink(__DIR__ . '/' . $note['file_path']);
                $filePath = 'uploads/notes_files/'.$newName;
            } else $errors[]='Upload failed';
        } else $errors[]='Invalid file type';
    }
    if(!$errors){
        $u = $conn->prepare('UPDATE notes SET title=?, description=?, file_path=?, tags=? WHERE id=?');
        $u->bind_param('ssssi',$title,$desc,$filePath,$tags,$id);
        if($u->execute()) header('Location: view.php?id='.$id); else $errors[]='Update failed';
    }
}
?>
<!doctype html>
<html><head><meta charset='utf-8'><title>Edit</title><link rel='stylesheet' href='assets/css/style.css'></head><body>
<main class='form'>
<h2>Edit Note</h2>
<?php foreach($errors as $e) echo '<p class="error">'.htmlspecialchars($e).'</p>'; ?>
<form method='post' enctype='multipart/form-data'>
  <input name='title' value='<?=htmlspecialchars($note['title'])?>' required>
  <textarea name='description'><?=htmlspecialchars($note['description'])?></textarea>
  <input name='tags' value='<?=htmlspecialchars($note['tags'])?>'>
  <input type='file' name='note_file'>
  <button>Save</button>
</form>
</main>
</body></html>
