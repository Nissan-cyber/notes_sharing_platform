<?php
include("includes/db.php");
include("includes/auth.php");

// Check user session
$user = refresh_session_user();
if(!$user){ 
    header("Location: login.php"); 
    exit(); 
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
    <link rel="stylesheet" href="assets/css/style.css">
     <link rel="stylesheet" href="assets/css/pro.css">

</head>
<body>

<!-- Navbar -->
<!-- Navbar -->
<nav class="profile-navbar">
    <div class="navbar-right">
        <a href="index.php">Main Menu</a>
        <a href="upload.php">Upload</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>


<!-- Profile Section -->
<div class="profile-box">
    <h2>Welcome, <?php echo htmlspecialchars($user['username']); ?>!</h2>
    <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
    <a href="download.php?note_id=<?php echo $note['id'] ?>" download class="pdf-btn">Download PDF</a>

    <h3>Your Notes (Read-only)</h3>
    <?php
    $result = $conn->query("SELECT * FROM notes WHERE user_id=".$user['id']." ORDER BY created_at DESC");
    if($result->num_rows > 0){
        while($note = $result->fetch_assoc()){
            echo "<div class='note-card'>";
            echo "<h4>".htmlspecialchars($note['title'])."</h4>";
            echo "<p>".htmlspecialchars($note['content'])."</p>";
            echo "<p><small>Tags: ".htmlspecialchars($note['tags'])."</small></p>";
            echo "<p>Likes: ".$note['likes']."</p>"; 
            echo "</div>";
        }
    } else { 
        echo "<p>No notes uploaded yet.</p>"; 
    }
    ?>
</div>

</body>
</html>
