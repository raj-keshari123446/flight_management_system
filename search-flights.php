<?php
include("../config/db.php");
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$flights = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $source = $_POST['source'];
    $destination = $_POST['destination'];

    $stmt = $conn->prepare("SELECT * FROM flights WHERE source=? AND destination=?");
    $stmt->bind_param("ss", $source, $destination);
    $stmt->execute();
    $result = $stmt->get_result();
    $flights = $result->fetch_all(MYSQLI_ASSOC);
}
?>

<?php include("../includes/header.php"); ?>
<div class="container">
    <h2>Search Flights</h2>
    <form method="POST">
        <label>Source</label><br>
        <input type="text" name="source" required><br><br>

        <label>Destination</label><br>
        <input type="text" name="destination" required><br><br>

        <button type="submit">Search</button>
    </form>

    <?php if (!empty($flights)): ?>
    <h3>Available Flights</h3>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>Flight No.</th>
            <th>Source</th>
            <th>Destination</th>
            <th>Departure</th>
            <th>Arrival</th>
            <th>Price</th>
            <th>Action</th>
        </tr>
        <?php foreach($flights as $flight): ?>
        <tr>
            <td><?= $flight['flight_number']; ?></td>
            <td><?= $flight['source']; ?></td>
            <td><?= $flight['destination']; ?></td>
            <td><?= $flight['departure_time']; ?></td>
            <td><?= $flight['arrival_time']; ?></td>
            <td><?= $flight['price']; ?></td>
            <td>
                <a href="book-flight.php?id=<?= $flight['id']; ?>">Book</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>
</div>
<?php include("../includes/footer.php"); ?>
