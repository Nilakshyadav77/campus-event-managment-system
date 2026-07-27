<?php
session_start();
include "db_connect.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upcoming Events - SKIT</title>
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
    <h2>Upcoming Events</h2>
    <br>

    <?php
    // get all events from database, latest date first
    $sql = "SELECT * FROM events ORDER BY event_date ASC";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<div class="event-card">';
            echo '<h3>' . htmlspecialchars($row['event_name']) . '</h3>';
            echo '<p><strong>Date:</strong> ' . $row['event_date'] . '</p>';
            echo '<p><strong>Time:</strong> ' . $row['event_time'] . '</p>';
            echo '<p><strong>Venue:</strong> ' . htmlspecialchars($row['venue']) . '</p>';
            echo '<p>' . htmlspecialchars($row['description']) . '</p>';
            echo '<a class="btn" href="register.php?event_id=' . $row['event_id'] . '">Register Now</a>';
            echo '</div>';
        }
    } else {
        echo '<p>No events available right now. Please check back later.</p>';
    }
    ?>

</div>

<footer>
    &copy; 2026 SKIT Jaipur | Event Management System | Mini Project
</footer>

</body>
</html>
