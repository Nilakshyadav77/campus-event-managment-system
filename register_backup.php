<?php
session_start();
include "db_connect.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// get event id from url
$event_id = isset($_GET['event_id']) ? intval($_GET['event_id']) : 0;

// fetch event details to show on top of the form
$event = null;
$sql = "SELECT * FROM events WHERE event_id = $event_id";
$result = mysqli_query($conn, $sql);
if ($result && mysqli_num_rows($result) > 0) {
    $event = mysqli_fetch_assoc($result);
}

$message = "";

// when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_name = mysqli_real_escape_string($conn, $_POST['student_name']);
    $roll_no      = mysqli_real_escape_string($conn, $_POST['roll_no']);
    $branch       = mysqli_real_escape_string($conn, $_POST['branch']);
    $email        = mysqli_real_escape_string($conn, $_POST['email']);
    $phone        = mysqli_real_escape_string($conn, $_POST['phone']);
    $event_id_post = intval($_POST['event_id']);

    $insert_sql = "INSERT INTO registrations (event_id, student_name, roll_no, branch, email, phone)
                    VALUES ('$event_id_post', '$student_name', '$roll_no', '$branch', '$email', '$phone')";

    if (mysqli_query($conn, $insert_sql)) {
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
    <title>Register for Event - SKIT</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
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

    <?php if ($message == "success") { ?>
        <div class="success-msg">You have successfully registered for the event!</div>
        <p style="text-align:center;"><a href="events.php">Back to Events</a></p>
    <?php } elseif ($message == "error") { ?>
        <div class="error-msg">Something went wrong. Please try again.</div>
    <?php } elseif ($event) { ?>

        <h2>Register for: <?php echo htmlspecialchars($event['event_name']); ?></h2>
        <p style="text-align:center; margin-top:5px;">
            Date: <?php echo $event['event_date']; ?> | Venue: <?php echo htmlspecialchars($event['venue']); ?>
        </p>

        <form name="regForm" method="POST" onsubmit="return validateForm()">
            <input type="hidden" name="event_id" value="<?php echo $event['event_id']; ?>">

            <label>Full Name</label>
            <input type="text" name="student_name" required>

            <label>Roll Number</label>
            <input type="text" name="roll_no" required>

            <label>Branch</label>
            <select name="branch" required>
                <option value="">-- Select Branch --</option>
                <option value="CSE">CSE</option>
                <option value="IT">IT</option>
                <option value="ECE">ECE</option>
                <option value="EE">EE</option>
                <option value="Mechanical">Mechanical</option>
                <option value="Civil">Civil</option>
            </select>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Phone Number</label>
            <input type="text" name="phone" maxlength="10" required>

            <button type="submit" class="btn">Submit Registration</button>
        </form>

    <?php } else { ?>
        <p style="text-align:center; margin-top:30px;">Event not found. <a href="events.php">Go back</a></p>
    <?php } ?>

</div>

<footer>
    &copy; 2026 SKIT Jaipur | Event Management System | Mini Project
</footer>

</body>
</html>
