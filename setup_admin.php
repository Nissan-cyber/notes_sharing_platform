<?php
session_start();
require 'includes/db.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $pw = $_POST['password'] ?? '';
    if(strlen($pw) < 6){ $err='Password must be 6+ chars'; }
    else{
        $hash = password_hash($pw, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("UPDATE users SET password=? WHERE email='admin@example.com' LIMIT 1");
        $stmt->bind_param('s',$hash);
        if($stmt->execute()){ echo 'Admin password set. Delete this file after use.'; exit; }
        else echo 'Failed to set password.';
    }
}
?>
<!doctype html><meta charset="utf-8"><title>Setup Admin</title>
<h2>Setup Admin Password</h2>
<?php if(isset($err)) echo '<p style="color:red">'.htmlspecialchars($err).'</p>'; ?>
<form method="post">
<input type="password" name="password" placeholder="New admin password"><br><br>
<button type="submit">Set Password</button>
</form>
