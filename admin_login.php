<?php
session_start();
include "db_connect.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // compare password using md5 since we stored it as md5 in database
    $sql = "SELECT * FROM admin WHERE username = '$username' AND password = MD5('$password')";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - SKIT</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>SKIT Jaipur - Event Management</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="events.php">Events</a>
        <a href="admin_login.php">Admin Login</a>
    </nav>
</header>

<div class="container">
    <h2 style="text-align:center;">Admin Login</h2>

    <?php if ($error != "") { ?>
        <div class="error-msg"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" class="btn">Login</button>
    </form>

    <p style="text-align:center; font-size:13px; color:#666;">
        (Default login for testing -> username: admin , password: admin123)
    </p>
</div>

<footer>
    &copy; 2026 SKIT Jaipur | Event Management System | Mini Project
</footer>

</body>
</html>
