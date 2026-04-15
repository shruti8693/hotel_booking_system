<?php
include 'db.php';

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM bookings WHERE booking_id = $id");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Booking</title>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f4f6f9;
    margin: 0;
}

.container {
    width: 400px;
    margin: 60px auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

h2 {
    text-align: center;
    margin-bottom: 20px;
}

label {
    display: block;
    margin-top: 10px;
    font-weight: 600;
}

input, select {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

button {
    width: 100%;
    margin-top: 20px;
    padding: 12px;
    background: #2ecc71;
    border: none;
    color: white;
    font-size: 16px;
    border-radius: 6px;
    cursor: pointer;
}

button:hover {
    background: #27ae60;
}

.back {
    text-decoration: none;
    color: #3498db;
    display: block;
    margin-bottom: 10px;
}
</style>

</head>
<body>

<div class="container">

<a href="dashboard.php" class="back">← Back</a>

<h2>✏️ Edit Booking</h2>

<form method="POST" action="update.php">

<input type="hidden" name="id" value="<?php echo $row['booking_id']; ?>">

<label>Name</label>
<input type="text" name="name" value="<?php echo $row['name']; ?>" required>

<label>Address</label>
<input type="text" name="address" value="<?php echo $row['address']; ?>" required>

<label>Room No</label>
<input type="number" name="room_no" min="101" value="<?php echo $row['room_no']; ?>" required>

<label>Check In</label>
<input type="date" name="check_in" value="<?php echo $row['check_in_date']; ?>" required>

<label>Check Out</label>
<input type="date" name="check_out" value="<?php echo $row['check_out_date']; ?>" required>

<label>Payment</label>
<input type="number" name="payment" min="1000" value="<?php echo $row['payment_amount']; ?>" required>

<label>Payment Method</label>
<select name="method" required>
    <option value="UPI" <?php if($row['payment_method']=="UPI") echo "selected"; ?>>UPI</option>
    <option value="Card" <?php if($row['payment_method']=="Card") echo "selected"; ?>>Card</option>
    <option value="Cash" <?php if($row['payment_method']=="Cash") echo "selected"; ?>>Cash</option>
</select>

<button type="submit">Update Booking</button>

</form>

</div>

</body>
</html>