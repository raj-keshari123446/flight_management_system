<?php
include("../config/db.php");
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$flights = [];
$searched = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $searched = true;
    $source = $_POST['source'];
    $destination = $_POST['destination'];

    $stmt = $conn->prepare("SELECT * FROM flights WHERE source=? AND destination=?");
    $stmt->bind_param("ss", $source, $destination);
    $stmt->execute();
    $result = $stmt->get_result();
    $flights = $result->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Flights</title>
    <style>
        * {margin:0; padding:0; box-sizing:border-box; font-family:"Segoe UI",sans-serif;}
        body {background:#f5f6fa; min-height:100vh; padding:30px 20px;}
        .container {max-width:1000px; margin:auto; background:#fff; padding:40px 30px; border-radius:12px; box-shadow:0 8px 30px rgba(0,0,0,0.1);}
        h2 {text-align:center; font-size:32px; margin-bottom:30px; color:#2c3e50;}
        form {display:flex; gap:20px; justify-content:center; margin-bottom:40px; flex-wrap:wrap;}
        form input[type="text"] {padding:12px 15px; border-radius:6px; border:1px solid #ccc; width:200px; font-size:15px;}
        form input:focus {border-color:#007bff; box-shadow:0 0 6px rgba(0,123,255,0.4);}
        form button {padding:12px 25px; border:none; background:#007bff; color:#fff; border-radius:6px; cursor:pointer; transition:.3s;}
        form button:hover {background:#0056b3;}
        table {width:100%; border-collapse:collapse; margin-top:20px;}
        table thead {background:#007bff; color:#fff;}
        table th, table td {padding:12px 15px; border-bottom:1px solid #ddd; text-align:center;}
        table tr:hover {background:#f1f1f1;}
        .no-flight {text-align:center; background:#ffecec; color:#e60000; padding:12px; border-radius:6px; margin-top:20px; font-weight:bold;}
    </style>
</head>
<body>
<div class="container">
    <h2>Search Flights</h2>

    <form method="POST">
        <input type="text" name="source" placeholder="Source" required>
        <input type="text" name="destination" placeholder="Destination" required>
        <button type="submit">Search</button>
    </form>

    <?php if (!empty($flights)): ?>
        <table>
            <thead>
            <tr>
                <th>Flight No.</th>
                <th>Source</th>
                <th>Destination</th>
                <th>Departure</th>
                <th>Arrival</th>
                <th>Price</th>
                <th>Action</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach($flights as $flight): ?>
                <tr>
                    <td><?= $flight['flight_number']; ?></td>
                    <td><?= $flight['source']; ?></td>
                    <td><?= $flight['destination']; ?></td>
                    <td><?= $flight['departure_time']; ?></td>
                    <td><?= $flight['arrival_time']; ?></td>
                    <td><?= $flight['price']; ?></td>
                    <td><a href="book-flight.php?id=<?= $flight['id']; ?>">Book</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

    <?php elseif($searched): ?>
        <div class="no-flight">❌ No flights found for selected route.</div>
    <?php endif; ?>
</div>
</body>
</html>
