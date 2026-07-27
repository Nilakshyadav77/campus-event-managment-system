<?php
session_start();
include "db_connect.php";

// only logged in admin can see this page
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - SKIT</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body>

<header>
    <h1>SKIT Jaipur - Event Management</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="events.php">Events</a>
        <a href="add_event.php">Add Event</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?> (Admin)</h2>

    <h3 style="margin-top:25px;">All Events</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Event Name</th>
            <th>Date</th>
            <th>Venue</th>
            <th>Total Seats</th>
        </tr>
        <?php
        $sql = "SELECT * FROM events ORDER BY event_date ASC";
        $result = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['event_id'] . "</td>";
            echo "<td>" . htmlspecialchars($row['event_name']) . "</td>";
            echo "<td>" . $row['event_date'] . "</td>";
            echo "<td>" . htmlspecialchars($row['venue']) . "</td>";
            echo "<td>" . $row['total_seats'] . "</td>";
            echo "</tr>";
        }
        ?>
    </table>

    <h3 style="margin-top:35px;">All Student Registrations</h3>
    <table>
        <tr>
            <th>Reg ID</th>
            <th>Student Name</th>
            <th>Roll No</th>
            <th>Branch</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Event</th>
            <th>Registered On</th>
            <th>Action</th>
        </tr>
        <?php
        // join registrations with events to show event name
        $sql2 = "SELECT r.*, e.event_name FROM registrations r
                 JOIN events e ON r.event_id = e.event_id
                 ORDER BY r.registered_on DESC";
        $result2 = mysqli_query($conn, $sql2);

        if (mysqli_num_rows($result2) > 0) {
            while ($row = mysqli_fetch_assoc($result2)) {
                echo "<tr>";
                echo "<td>" . $row['reg_id'] . "</td>";
                echo "<td>" . htmlspecialchars($row['student_name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['roll_no']) . "</td>";
                echo "<td>" . htmlspecialchars($row['branch']) . "</td>";
                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
                echo "<td>" . htmlspecialchars($row['event_name']) . "</td>";
                echo "<td>" . $row['registered_on'] . "</td>";
                echo "<td><a href='delete_registration.php?id=" . $row['reg_id'] . "' onclick='return confirmDelete()'>Delete</a></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='9' style='text-align:center;'>No registrations yet</td></tr>";
        }
        ?>
    </table>

</div>

<footer>
    &copy; 2026 SKIT Jaipur | Event Management System | Mini Project
</footer>

</body>
</html>
