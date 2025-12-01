<?php
include("includes/auth.php");
$user = refresh_session_user();
$username = isset($user['username']) ? $user['username'] : 'Guest';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="navbar">
    <h2>Notes Sharing Platform</h2>

    <div class="navbar-right">  
        <a href="profile.php">Profile</a>
        <a href="upload.php">Upload</a> 
        <a href="notifications.php">Notifications</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <div class="welcome-box">
        <h2>Welcome <?php echo htmlspecialchars($username); ?>!</h2>
        <p>Ready to explore and share your notes?</p>
    </div>
</div>

</body>
</html>
