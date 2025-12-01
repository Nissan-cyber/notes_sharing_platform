<?php
include("includes/auth.php");
$user = refresh_session_user();
if(!$user){ header("Location: login.php"); exit(); }

$result = $conn->query("SELECT * FROM notes ORDER BY created_at DESC");

while($note = $result->fetch_assoc()){
    echo "<div class='note-card'>";
    echo "<h3>".htmlspecialchars($note['title'])."</h3>";
    echo "<p>".htmlspecialchars($note['content'])."</p>";
    echo "<p><small>Tags: ".htmlspecialchars($note['tags'])."</small></p>";
    echo "<p>Likes: ".$note['likes']."</p>";

    // Like button
    echo "<form method='POST' action='like_note.php'>
            <input type='hidden' name='note_id' value='".$note['id']."'>
            <button type='submit'>⭐ Like</button>
          </form>";

    echo "</div>";
}
