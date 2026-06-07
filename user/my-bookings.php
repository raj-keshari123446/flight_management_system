<?php
include("../config/db.php");
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['user'];

// Get user ID
$stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$userRes = $stmt->get_result();
$user = $userRes->fetch_assoc();
$user_id = $user['id'];

// Cancel booking
if (isset($_GET['cancel'])) {
    $booking_id = $_GET['cancel'];
    $del = $conn->prepare("DELETE FROM bookings WHERE id=? AND user_id=?");
    $del->bind_param("ii", $booking_id, $user_id);
    $del->execute();
    header("Location: my-bookings.php");
    exit();
}

// Fetch bookings
$query = "SELECT bookings.id, flights.flight_number, flights.source, flights.destination, 
                 flights.departure_time, flights.arrival_time, flights.price, 
                 bookings.passenger_name, bookings.passenger_age, bookings.passenger_gender, 
                 bookings.booking_date 
          FROM bookings 
          JOIN flights ON bookings.flight_id = flights.id 
          WHERE bookings.user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bookings</title>
    <style>
        body {background:#f5f6fa;font-family:"Segoe UI",sans-serif;margin:0;}
        .navbar {background:#007bff;padding:15px;display:flex;justify-content:space-between;align-items:center;}
        .navbar h2 {color:white;margin:0;}
        .navbar a {color:white;text-decoration:none;margin-left:15px;padding:8px 14px;border-radius:5px;background:#0056b3;}
        .navbar a:hover {background:#003f80;}
        
        .container {
            max-width:1200px;margin:30px auto;background:#fff;padding:30px;
            border-radius:12px;box-shadow:0 8px 30px rgba(0,0,0,0.1);
        }

        table {width:100%;border-collapse:collapse;margin-top:20px;}
        table thead {background:#ff9800;color:#fff;}
        table th, table td {padding:12px;border-bottom:1px solid #ddd;text-align:center;}
        table tr:hover {background:#f9f9f9;}

        a.cancel {background:#e74c3c;}
        a.cancel:hover {background:#c0392b;}
    </style>
</head>
<body>

<!-- ✅ NAVBAR -->
<div class="navbar">
    <h2>Flight Booking System</h2>
    <div>
        <a href="index.php">Home</a>
        <a href="search-flights.php">Search Flights</a>
        <a href="book-flight.php">Book Flight</a>
        <a href="my-bookings.php">My Bookings</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <h2>My Bookings</h2>
    <table>
        <thead>
        <tr>
            <th>Booking ID</th>
            <th>Flight No.</th>
            <th>Source</th>
            <th>Destination</th>
            <th>Departure</th>
            <th>Arrival</th>
            <th>Passenger</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Price</th>
            <th>Booking Date</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['flight_number']; ?></td>
            <td><?= $row['source']; ?></td>
            <td><?= $row['destination']; ?></td>
            <td><?= $row['departure_time']; ?></td>
            <td><?= $row['arrival_time']; ?></td>
            <td><?= $row['passenger_name']; ?></td>
            <td><?= $row['passenger_age']; ?></td>
            <td><?= $row['passenger_gender']; ?></td>
            <td><?= $row['price']; ?></td>
            <td><?= $row['booking_date']; ?></td>
            <td>
                <a class="cancel" href="my-bookings.php?cancel=<?= $row['id']; ?>" onclick="return confirm('Cancel this booking?')">Cancel</a>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>
