<?php
include("../config/db.php");
session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] != "admin") {
    header("Location: ../user/login.php");
    exit();
}
?>

<?php include("../includes/header.php"); ?>
<div class="container">
    <h2>Admin Dashboard</h2>
    <ul>
        <li><a href="add-flight.php">Add New Flight</a></li>
        <li><a href="view-flights.php">View All Flights</a></li>
        <li><a href="bookings.php">View All Bookings</a></li>
    </ul>
</div>
<?php include("../includes/footer.php"); ?>
