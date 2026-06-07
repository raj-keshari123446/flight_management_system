<?php
include("../config/db.php");
session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] != "admin") {
    header("Location: ../user/login.php");
    exit();
}

$query = "SELECT bookings.id, users.name, users.email, flights.flight_number, flights.source, flights.destination, bookings.booking_date 
          FROM bookings 
          JOIN users ON bookings.user_id = users.id 
          JOIN flights ON bookings.flight_id = flights.id";

$result = $conn->query($query);
?>

<?php include("../includes/header.php"); ?>
<div class="container">
    <h2>All Bookings</h2>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>Booking ID</th>
            <th>User</th>
            <th>Email</th>
            <th>Flight</th>
            <th>Source</th>
            <th>Destination</th>
            <th>Booking Date</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['name']; ?></td>
            <td><?= $row['email']; ?></td>
            <td><?= $row['flight_number']; ?></td>
            <td><?= $row['source']; ?></td>
            <td><?= $row['destination']; ?></td>
            <td><?= $row['booking_date']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
<?php include("../includes/footer.php"); ?>
