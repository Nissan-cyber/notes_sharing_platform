<?php
// Start session safely
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include("includes/db.php");
include("includes/auth.php");

// Get current logged-in user
$user = refresh_session_user();
if(!$user){
    header("Location: login.php");
    exit();
}

// Mark notifications as read if needed
if(isset($_POST['mark_read'])){
    $notif_id = intval($_POST['notif_id']);
    $stmt = $conn->prepare("UPDATE notifications SET is_read=1 WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $notif_id, $user['id']);
    $stmt->execute();
}

// Fetch notifications
$notifications = $conn->query("SELECT * FROM notifications WHERE user_id=".$user['id']." ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Notifications</title>
    <link rel="stylesheet" href="assets/css/pro.css">
</head>
<body>

<!-- Navbar -->
<nav class="profile-navbar">
    <div class="navbar-right">
        <a href="index.php">Main Menu</a>
        <a href="profile.php">Profile</a>
        <a href="upload.php">Upload</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<div class="profile-box">
    <h2>Notifications</h2>

    <?php
    if($notifications->num_rows > 0){
        while($n = $notifications->fetch_assoc()){
            $read_class = $n['is_read'] ? 'notif-read' : 'notif-unread';
            echo "<div class='note-card $read_class'>";
            echo "<p>".$n['message']."</p>";
            if(!$n['is_read']){
                echo "<form method='POST'>
                        <input type='hidden' name='notif_id' value='".$n['id']."'>
                        <button type='submit' name='mark_read'>Mark as read</button>
                      </form>";
            }
            echo "</div>";
        }
    } else {
        echo "<p>No notifications found.</p>";
    }
    ?>
</div>

</body>
</html>
