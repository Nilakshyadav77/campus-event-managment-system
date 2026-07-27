<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "DELETE FROM registrations WHERE reg_id = $id";
    mysqli_query($conn, $sql);
}

header("Location: admin_dashboard.php");
exit();
?>
