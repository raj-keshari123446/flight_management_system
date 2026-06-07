<?php
include("../config/db.php");
session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] != "admin") {
    header("Location: ../user/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $flight_number = $_POST['flight_number'];
    $source = $_POST['source'];
    $destination = $_POST['destination'];
    $departure = $_POST['departure_time'];
    $arrival = $_POST['arrival_time'];
    $price = $_POST['price'];

    $stmt = $conn->prepare("INSERT INTO flights (flight_number, source, destination, departure_time, arrival_time, price) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("sssssd", $flight_number, $source, $destination, $departure, $arrival, $price);

    if ($stmt->execute()) {
        $success = "Flight added successfully!";
    } else {
        $error = "Failed to add flight.";
    }
}
?>

<?php include("../includes/header.php"); ?>
<div class="container">
    <h2>Add New Flight</h2>
    <?php if(isset($success)) echo "<p style='color:green;'>$success</p>"; ?>
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST">
        <label>Flight Number</label><br>
        <input type="text" name="flight_number" required><br><br>

        <label>Source</label><br>
        <input type="text" name="source" required><br><br>

        <label>Destination</label><br>
        <input type="text" name="destination" required><br><br>

        <label>Departure Time</label><br>
        <input type="datetime-local" name="departure_time" required><br><br>

        <label>Arrival Time</label><br>
        <input type="datetime-local" name="arrival_time" required><br><br>

        <label>Price</label><br>
        <input type="number" step="0.01" name="price" required><br><br>

        <button type="submit">Add Flight</button>
    </form>
</div>
<?php include("../includes/footer.php"); ?>
