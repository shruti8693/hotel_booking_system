

<?php
include 'db.php';

// Get form data directly
$name = $_POST['name'];
$address = $_POST['address'];
$room = $_POST['room_no'];
$checkin = $_POST['check_in'];
$checkout = $_POST['check_out'];
$payment = $_POST['payment'];
$method = $_POST['method'];

$sql = "INSERT INTO bookings 
(name, address, room_no, check_in_date, check_out_date, payment_amount, payment_method)
VALUES 
('$name', '$address', '$room', '$checkin', '$checkout', '$payment', '$method')";

if($conn->query($sql)){
    header("Location: dashboard.php");
    exit();
} else {
    echo "Error: " . $conn->error;
}
?>

    
