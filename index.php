<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SKIT Event Management System</title>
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

<div class="banner">
    <h2>Welcome to SKIT Campus Event Portal</h2>
    <p>Register for upcoming college events in just a few clicks!</p>
</div>

<div class="container">
    <h2>About This Portal</h2>
    <p style="margin-top:10px; line-height:1.6;">
        This website is made for Swami Keshvanand Institute of Technology (SKIT), Jaipur students
        to easily view upcoming campus events and register for them online.
        Admin can manage all events and see the list of students who registered.
    </p>

    <br>
    <a href="events.php" class="btn">View Upcoming Events</a>
</div>

<footer>
    &copy; 2026 SKIT Jaipur | Event Management System | Mini Project
</footer>

</body>
</html>
