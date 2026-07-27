<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $event_name = mysqli_real_escape_string($conn, $_POST['event_name']);
    $event_date = mysqli_real_escape_string($conn, $_POST['event_date']);
    $event_time = mysqli_real_escape_string($conn, $_POST['event_time']);
    $venue      = mysqli_real_escape_string($conn, $_POST['venue']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $total_seats = intval($_POST['total_seats']);

    $sql = "INSERT INTO events (event_name, event_date, event_time, venue, description, total_seats)
            VALUES ('$event_name', '$event_date', '$event_time', '$venue', '$description', '$total_seats')";

    if (mysqli_query($conn, $sql)) {
        $message = "success";
    } else {
        $message = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Event - SKIT Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>SKIT Jaipur - Event Management</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <h2 style="text-align:center;">Add New Event</h2>

    <?php if ($message == "success") { ?>
        <div class="success-msg">Event added successfully!</div>
    <?php } elseif ($message == "error") { ?>
        <div class="error-msg">Something went wrong. Try again.</div>
    <?php } ?>

    <form method="POST">
        <label>Event Name</label>
        <input type="text" name="event_name" required>

        <label>Date</label>
        <input type="date" name="event_date" required>

        <label>Time</label>
        <input type="time" name="event_time" required>

        <label>Venue</label>
        <input type="text" name="venue" required>

        <label>Description</label>
        <textarea name="description" rows="4"></textarea>

        <label>Total Seats</label>
        <input type="number" name="total_seats" value="50" required>

        <button type="submit" class="btn">Add Event</button>
    </form>
</div>

<footer>
    &copy; 2026 SKIT Jaipur | Event Management System | Mini Project
</footer>

</body>
</html>
