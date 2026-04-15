<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Hotel Dashboard</title>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f4f6f9;
    margin: 0;
}

.container {
    width: 85%;
    margin: 40px auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

h2 {
    text-align: center;
}

.add-btn {
    background: #27ae60;
    color: white;
    padding: 10px 18px;
    border-radius: 6px;
    text-decoration: none;
}

table {
    width: 100%;
    margin-top: 20px;
    border-collapse: collapse;
}

th {
    background: #2c3e50;
    color: white;
    padding: 12px;
}

td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

.btn {
    padding: 6px 12px;
    border-radius: 5px;
    color: white;
    text-decoration: none;
}

.edit { background: #2ecc71; }
.delete { background: #e74c3c; }
</style>

</head>
<body>

<div class="container">

<h2>🏨 Hotel Booking Dashboard</h2>

<a class="add-btn" href="insert_form.php">+ Add New Booking</a>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Address</th>
<th>Room</th>
<th>Check In</th>
<th>Check Out</th>
<th>Payment</th>
<th>Method</th>
<th>Action</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM bookings ORDER BY booking_id DESC");

while($row = $result->fetch_assoc()){
?>

<tr>
<td><?= $row['booking_id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['address'] ?></td>
<td><?= $row['room_no'] ?></td>
<td><?= $row['check_in_date'] ?></td>
<td><?= $row['check_out_date'] ?></td>
<td><?= $row['payment_amount'] ?></td>
<td><?= $row['payment_method'] ?></td>

<td>
<a class="btn edit" href="edit.php?id=<?= $row['booking_id'] ?>">Edit</a>
<a class="btn delete" href="delete.php?id=<?= $row['booking_id'] ?>" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>

<?php } ?>

</table>

</div>
</body>
</html>