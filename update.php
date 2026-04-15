<?php
include 'db.php';

$id = $_POST['id'];
$name = $_POST['name'];
$address = $_POST['address'];
$room = $_POST['room_no'];
$in = $_POST['check_in'];
$out = $_POST['check_out'];
$payment = $_POST['payment'];
$method = $_POST['method'];

$conn->query("UPDATE bookings SET 
name='$name',
address='$address',
room_no='$room',
check_in_date='$in',
check_out_date='$out',
payment_amount='$payment',
payment_method='$method'
WHERE booking_id=$id");

header("Location: dashboard.php");
exit();
?>