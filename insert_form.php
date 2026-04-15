<?php
include("db.php");
?>

<!DOCTYPE html>
<html>
<head>
<title>Hotel Booking</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

/* BACKGROUND IMAGE */
body {
    height: 100vh;
    background: url('https://images.unsplash.com/photo-1566073771259-6a8506099945') no-repeat center/cover;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* GLASS CARD */
.container {
    width: 350px;
    padding: 25px;
    border-radius: 15px;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.3);
    color: white;
}

/* TITLE */
h2 {
    text-align: center;
    margin-bottom: 20px;
}

/* LABEL */
label {
    font-size: 13px;
}

/* INPUT */
input, select {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    margin-bottom: 12px;
    border-radius: 8px;
    border: none;
    outline: none;
}

/* BUTTON */
button {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 8px;
    background: linear-gradient(45deg, #ff7e5f, #feb47b);
    color: white;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
}

/* HOVER */
button:hover {
    opacity: 0.9;
}
</style>
</head>

<body>

<div class="container">
<h2>🏨 Hotel Booking</h2>

<form method="POST" action="insert.php">

<label>Name</label>
<input type="text" name="name" placeholder="Enter your name" required>

<label>Address</label>
<input type="text" name="address" placeholder="Enter address" required>

<label>Room Number</label>
<input type="number" name="room_no" placeholder="Enter room number" min="101" required>

<label>Check In</label>
<input type="date" name="check_in" required>

<label>Check Out</label>
<input type="date" name="check_out" required>

<label>Payment Amount</label>
<input type="number" name="payment" placeholder="Enter amount" min="1000" step="100" required>

<label>Payment Method</label>
<select name="method" required>
    <option value="">Select Method</option>
    <option>Cash</option>
    <option>UPI</option>
    <option>Card</option>
</select>

<button type="submit" name="submit">Book Now</button>

</form>
</div>

</body>
</html>