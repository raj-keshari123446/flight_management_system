<?php
include("../config/db.php");
session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] != "admin") {
    header("Location: ../user/login.php");
    exit();
}

$result = $conn->query("SELECT * FROM flights");

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM flights WHERE id=$id");
    header("Location: view-flights.php");
    exit();
}
?>

<?php include("../includes/header.php"); ?>
<div class="container">
    <h2>All Flights</h2>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Flight No.</th>
            <th>Source</th>
            <th>Destination</th>
            <th>Departure</th>
            <th>Arrival</th>
            <th>Price</th>
            <th>Action</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['flight_number']; ?></td>
            <td><?= $row['source']; ?></td>
            <td><?= $row['destination']; ?></td>
            <td><?= $row['departure_time']; ?></td>
            <td><?= $row['arrival_time']; ?></td>
            <td><?= $row['price']; ?></td>
            <td>
                <a href="view-flights.php?delete=<?= $row['id']; ?>" onclick="return confirm('Delete this flight?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
<?php include("../includes/footer.php"); ?>
