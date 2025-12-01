<?php
include("includes/db.php");
session_start();

if(isset($_POST['login'])){
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($check) == 1){
        $row = mysqli_fetch_assoc($check);
        if(password_verify($password, $row['password'])){
            $_SESSION['email'] = $row['email'];
            $_SESSION['role']  = isset($row['role']) ? $row['role'] : 'user';
            header("Location: index.php");
            exit();
        } else {
            $error = "Wrong Password!";
        }
    } else {
        $error = "User Not Found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="auth-box">
    <h2 class="title">Login</h2>
    <?php if(isset($error)){ echo "<p style='color:red; text-align:center;'>$error</p>"; } ?>
    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
        <p style="text-align:center; margin-top:10px;">
            Don't have an account? <a href="register.php">Register</a>
        </p>
    </form>
</div>
</body>
</html>
