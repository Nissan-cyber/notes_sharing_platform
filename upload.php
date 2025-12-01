<?php
include("includes/db.php");
include("includes/auth.php");

$user = refresh_session_user();
if(!$user){ header("Location: login.php"); exit(); }

$message = "";

// Handle Upload
if(isset($_POST['upload'])){
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $tags = trim($_POST['tags']);
    if($title != "" && $content != ""){
        $stmt = $conn->prepare("INSERT INTO notes(user_id,title,content,tags) VALUES(?,?,?,?)");
        $stmt->bind_param("isss",$user['id'],$title,$content,$tags);
        if($stmt->execute()){ $message = "Note uploaded successfully!"; }
        else { $message = "Upload failed: ".$stmt->error; }
    } else { $message = "Title and Content are required!"; }
}

// Handle Like
if(isset($_POST['like'])){
    $note_id = intval($_POST['note_id']);
    $conn->query("UPDATE notes SET likes = likes + 1 WHERE id = $note_id");

    // Add notification to note owner
    $note_user = $conn->query("SELECT user_id FROM notes WHERE id=$note_id")->fetch_assoc();
    if($note_user['user_id'] != $user['id']){
        $msg = $user['username'] . " liked your note!";
        $stmt = $conn->prepare("INSERT INTO notifications(user_id,message) VALUES(?,?)");
        $stmt->bind_param("is",$note_user['user_id'],$msg);
        $stmt->execute();
    }

    header("Location: upload.php");
    exit();
}

// Handle Comment
if(isset($_POST['add_comment'])){
    $note_id = intval($_POST['note_id']);
    $comment = trim($_POST['comment']);
    if($comment != ""){
        $stmt = $conn->prepare("INSERT INTO comments(note_id,user_id,comment) VALUES(?,?,?)");
        $stmt->bind_param("iis",$note_id,$user['id'],$comment);
        $stmt->execute();

        // Add notification to note owner
        $note_user = $conn->query("SELECT user_id FROM notes WHERE id=$note_id")->fetch_assoc();
        if($note_user['user_id'] != $user['id']){
            $msg = $user['username'] . " commented on your note!";
            $stmt2 = $conn->prepare("INSERT INTO notifications(user_id,message) VALUES(?,?)");
            $stmt2->bind_param("is",$note_user['user_id'],$msg);
            $stmt2->execute();
        }
    }
}

// Handle Search
$search = isset($_GET['search']) ? $_GET['search'] : "";

// Pagination
$limit = 5;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page-1)*$limit;

// Notes Query
$sql = "SELECT * FROM notes WHERE user_id=".$user['id'];
if($search != ""){
    $sql .= " AND (title LIKE '%$search%' OR content LIKE '%$search%' OR tags LIKE '%$search%')";
}
$sql .= " ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);

// Total notes for pagination
$sql_total = "SELECT COUNT(*) as total FROM notes WHERE user_id=".$user['id'];
if($search != ""){
    $sql_total .= " AND (title LIKE '%$search%' OR content LIKE '%$search%' OR tags LIKE '%$search%')";
}
$total_notes = $conn->query($sql_total)->fetch_assoc()['total'];
$total_pages = ceil($total_notes/$limit);

// Unread notifications count
$notif_count = $conn->query("SELECT COUNT(*) as total FROM notifications WHERE user_id=".$user['id']." AND is_read=0")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Notes</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Navbar -->
<nav class="profile-navbar">
    <div class="navbar-right">
        <a href="index.php">Main Menu</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<div class="profile-box">
    <h2>Upload New Note</h2>
    <?php if($message != "") echo "<p style='color:green;'>$message</p>"; ?>
    
    <!-- Upload Form -->
    <form method="POST">
        <input type="text" name="title" placeholder="Note Title" required>
        <textarea name="content" placeholder="Write your note here..." required></textarea>
        <input type="text" name="tags" placeholder="Tags (comma separated)">
        <button type="submit" name="upload">Upload Note</button>
    </form>

    <!-- Search Notes -->
    <h3>Search Notes</h3>
    <form method="GET">
        <input type="text" name="search" placeholder="Search by title, content or tag" value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit">Search</button>
    </form>

    <!-- Display Notes -->
    <h3>Your Notes</h3>
    <?php
    if($result->num_rows > 0){
        while($note = $result->fetch_assoc()){
            echo "<div class='note-card'>";
            echo "<h4>".htmlspecialchars($note['title'])."</h4>";
            echo "<p>".htmlspecialchars($note['content'])."</p>";
            echo "<p><small>Tags: ".htmlspecialchars($note['tags'])."</small></p>";
            echo "<p>Likes: ".$note['likes']."</p>";

            // Like Button
            echo "<form method='POST'>
                    <input type='hidden' name='note_id' value='".$note['id']."'>
                    <button type='submit' name='like'>⭐ Like</button>
                  </form>";

        
            // Comments
            $comments = $conn->query("SELECT c.*, u.username FROM comments c JOIN users u ON c.user_id=u.id WHERE note_id=".$note['id']." ORDER BY created_at ASC");
            echo "<div class='comments-box'>";
            while($c = $comments->fetch_assoc()){
                echo "<p><strong>".$c['username'].":</strong> ".$c['comment']."</p>";
            }
            // Comment Form
            echo "<form method='POST'>
                    <input type='hidden' name='note_id' value='".$note['id']."'>
                    <input type='text' name='comment' placeholder='Write a comment...' required>
                    <button type='submit' name='add_comment'>Comment</button>
                  </form>";
            echo "</div>";

            echo "</div>";
        }
    } else { echo "<p>No notes uploaded yet.</p>"; }
    ?>

    <!-- Pagination -->
    <div class="pagination">
    <?php
    for($i=1; $i<=$total_pages; $i++){
        $active = ($i==$page) ? "style='font-weight:bold;'" : "";
        echo "<a href='upload.php?page=$i&search=".htmlspecialchars($search)."' $active>$i</a> ";
    }
    ?>
    </div>
</div>

</body>
</html>
