<?php
include 'db.php';

$id = $_GET['id'];

$conn->query("DELETE FROM bookings WHERE booking_id=$id");

header("Location: dashboard.php");
exit();
?>