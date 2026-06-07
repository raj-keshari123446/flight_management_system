<?php
session_start();
include("../config/db.php");

// ✅ Check login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// ✅ Validate flight ID
if (!isset($_GET['id'])) {
    header("Location: search-flights.php");
    exit();
}

$flight_id = (int) $_GET['id'];

// ✅ Fetch flight details
$stmt = $conn->prepare("SELECT * FROM flights WHERE id=?");
$stmt->bind_param("i", $flight_id);
$stmt->execute();
$result = $stmt->get_result();
$flight = $result->fetch_assoc();
if (!$flight) die("Flight not found.");

// ✅ Get logged-in user
$email = $_SESSION['user'];
$usr = $conn->prepare("SELECT id FROM users WHERE email=?");
$usr->bind_param("s", $email);
$usr->execute();
$user = $usr->get_result()->fetch_assoc();
$user_id = $user['id'];

// ✅ Fetch booked seats
$bookedSeats = [];
$seatQ = $conn->prepare("SELECT seat_number FROM bookings WHERE flight_id=?");
$seatQ->bind_param("i", $flight_id);
$seatQ->execute();
$seatRes = $seatQ->get_result();
while ($r = $seatRes->fetch_assoc()) $bookedSeats[] = $r['seat_number'];

// ✅ Handle booking + fake payment
$stage = "booking"; // stages: booking → payment → ticket
$payment_info = ""; // will hold displayable payment details (not stored in DB)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['proceed_payment'])) {
        // Step 1 → move to payment page
        $passenger_name = trim($_POST['passenger_name']);
        $passenger_age = (int) $_POST['passenger_age'];
        $passenger_gender = trim($_POST['passenger_gender']);
        $seat_number = trim($_POST['seat_number']);

        // server-side seat and age checks (same as before)
        if ($passenger_age < 1 || $passenger_age > 95) {
            $error = "Age must be between 1 and 95 years old.";
        } elseif (in_array($seat_number, $bookedSeats)) {
            $error = "This seat is already booked.";
        } else {
            $stage = "payment";
        }
    } elseif (isset($_POST['confirm_payment'])) {
        // Step 2 → confirm payment and save booking
        $passenger_name = trim($_POST['passenger_name']);
        $passenger_age = (int) $_POST['passenger_age'];
        $passenger_gender = trim($_POST['passenger_gender']);
        $seat_number = trim($_POST['seat_number']);
        $payment_method = trim($_POST['payment_method']);
        $pnr = strtoupper(substr(md5(time()), 0, 8));

        // Collect payment-specific fields for display only (not saved to DB)
        $payment_info = "";
        if ($payment_method === "UPI") {
            $upi_id = isset($_POST['upi_id']) ? trim($_POST['upi_id']) : '';
            // basic server-side validation
            if (empty($upi_id)) {
                $error = "Please enter UPI ID.";
                $stage = "payment";
            } else {
                $payment_info = "UPI ID: " . htmlspecialchars($upi_id);
            }
        } elseif ($payment_method === "Credit/Debit Card") {
            $card_number = isset($_POST['card_number']) ? preg_replace('/\s+/', '', $_POST['card_number']) : '';
            $card_name = isset($_POST['card_name']) ? trim($_POST['card_name']) : '';
            $card_expiry = isset($_POST['card_expiry']) ? trim($_POST['card_expiry']) : '';
            $card_cvv = isset($_POST['card_cvv']) ? trim($_POST['card_cvv']) : '';
            // basic server-side checks
            if (empty($card_number) || empty($card_name) || empty($card_expiry) || empty($card_cvv)) {
                $error = "Please fill all card details.";
                $stage = "payment";
            } else {
                // mask card number for display
                $masked = "**** **** **** " . substr($card_number, -4);
                $payment_info = "Card: {$masked}, Name: " . htmlspecialchars($card_name) . ", Exp: " . htmlspecialchars($card_expiry);
            }
        } elseif ($payment_method === "Net Banking") {
            $bank_name = isset($_POST['bank_name']) ? trim($_POST['bank_name']) : '';
            $txn_id = isset($_POST['bank_txn']) ? trim($_POST['bank_txn']) : '';
            if (empty($bank_name) || empty($txn_id)) {
                $error = "Please enter netbanking details.";
                $stage = "payment";
            } else {
                $payment_info = "Bank: " . htmlspecialchars($bank_name) . ", Txn: " . htmlspecialchars($txn_id);
            }
        } else {
            $error = "Invalid payment method.";
            $stage = "payment";
        }

        // If no server-side error so far, proceed to insert booking
        if (empty($error)) {
            $ins = $conn->prepare("INSERT INTO bookings (user_id, flight_id, passenger_name, passenger_age, passenger_gender, seat_number, payment_method, pnr) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            // keep same bind order/types as before
            $ins->bind_param("iisissss", $user_id, $flight_id, $passenger_name, $passenger_age, $passenger_gender, $seat_number, $payment_method, $pnr);
            if ($ins->execute()) {
                $stage = "ticket";
                // keep $payment_info (for display) and $pnr, etc.
            } else {
                $error = "Booking failed. Try again.";
                $stage = "payment";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book Flight & Payment</title>
<style>
/* --- General --- */
body{margin:0;font-family:"Segoe UI",sans-serif;background:#f4f6f9;}
header{background:#0048ff;color:#fff;padding:14px 36px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 6px rgba(0,0,0,0.12);}
header h1{margin:0;font-size:20px;}
nav a{color:#fff;text-decoration:none;margin-left:18px;font-weight:600;}
nav a:hover{color:#ffdd57;}
.container{max-width:860px;margin:28px auto;background:#fff;padding:26px;border-radius:10px;box-shadow:0 6px 20px rgba(0,0,0,0.08);}

/* --- Booking layout --- */
h2{text-align:center;color:#223;}
.flight-info p{margin:6px 0;color:#333;}
.seat-map{display:grid;grid-template-columns:repeat(4,64px);gap:10px;justify-content:center;margin:18px 0;}
.seat{background:#e0e6eb;border-radius:6px;height:48px;display:flex;align-items:center;justify-content:center;cursor:pointer;font-weight:700;}
.available:hover{background:#0048ff;color:white;}
.selected{background:#1e9b4a;color:white;}
.booked{background:#d9534f;color:white;cursor:not-allowed;}

/* inputs + buttons */
input,select{width:100%;padding:10px;margin:8px 0;border:1px solid #cfd6e2;border-radius:6px;font-size:15px;}
button{padding:12px;border:none;background:#0048ff;color:#fff;border-radius:8px;font-size:15px;cursor:pointer;}
button:hover{background:#0036c9;}
.back-btn{display:inline-block;margin-top:12px;text-decoration:none;background:#f1f5ff;color:#0048ff;padding:8px 14px;border-radius:8px;border:1px solid #dbe8ff;}
.success{background:#e8f7ea;padding:12px;border-radius:6px;color:#126e2a;margin-bottom:12px;}
.error{background:#ffecec;padding:12px;border-radius:6px;color:#b32d2d;margin-bottom:12px;}

/* payment details box */
.payment-box{max-width:520px;margin:18px auto;background:#fbfcff;padding:18px;border-radius:8px;border:1px solid #e6eefc;box-shadow:0 4px 12px rgba(0,0,0,0.04);}
.payment-row{display:flex;gap:10px;}
.payment-row .col{flex:1;}

/* small note */
.small {font-size:13px;color:#555;margin-top:6px;}
.ticket-box{max-width:720px;margin:20px auto;background:#f8fff8;padding:20px;border-radius:8px;border:2px dashed #25a25a;}
.ticket-box h3{color:#25a25a;text-align:center;margin-bottom:12px;}
.ticket-detail p{margin:6px 0;color:#222;}
@media(max-width:700px){
    .seat-map{grid-template-columns:repeat(4,56px);}
    .payment-row{flex-direction:column;}
}
</style>

<script>
function selectSeat(id){
    document.querySelectorAll(".seat.available").forEach(s=>s.classList.remove("selected"));
    const seat=document.getElementById(id);
    if(!seat.classList.contains("booked")){
        seat.classList.add("selected");
        document.getElementById("seat_number").value = id;
    }
}

/* Show/hide payment detail boxes based on selected method */
function onPaymentMethodChange(sel){
    const method = sel.value;
    document.getElementById('upi-box').style.display = (method === 'UPI') ? 'block' : 'none';
    document.getElementById('card-box').style.display = (method === 'Credit/Debit Card') ? 'block' : 'none';
    document.getElementById('bank-box').style.display = (method === 'Net Banking') ? 'block' : 'none';
}

/* Basic client-side validation before confirming payment */
function validatePaymentForm(e){
    const method = document.getElementById('payment_method').value;
    if(!method){ alert('Please select a payment method.'); e.preventDefault(); return false; }

    if(method === 'UPI'){
        const upi = document.getElementById('upi_id').value.trim();
        if(upi === ''){ alert('Please enter UPI ID.'); e.preventDefault(); return false; }
    } else if(method === 'Credit/Debit Card'){
        const cn = document.getElementById('card_number').value.replace(/\s+/g,'');
        const name = document.getElementById('card_name').value.trim();
        const exp = document.getElementById('card_expiry').value.trim();
        const cvv = document.getElementById('card_cvv').value.trim();
        if(cn.length < 12 || name==='' || exp==='' || cvv.length < 3){ alert('Please fill valid card details.'); e.preventDefault(); return false; }
    } else if(method === 'Net Banking'){
        const bank = document.getElementById('bank_name').value.trim();
        const txn = document.getElementById('bank_txn').value.trim();
        if(bank === '' || txn === ''){ alert('Please fill bank name and transaction id.'); e.preventDefault(); return false; }
    }
    return true;
}
</script>
</head>
<body>

<header>
    <h1>✈ Flight Booking System</h1>
    <nav>
        <a href="../index.php">Home</a>
        <a href="search-flights.php">Search Flights</a>
        <a href="my-bookings.php">My Bookings</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">
<?php if($stage==="booking"): ?>
    <h2>Book Flight</h2>

    <div class="flight-info">
        <p><strong>Flight:</strong> <?= htmlspecialchars($flight['flight_number']) ?></p>
        <p><strong>From:</strong> <?= htmlspecialchars($flight['source']) ?> → <strong>To:</strong> <?= htmlspecialchars($flight['destination']) ?></p>
        <p><strong>Departure:</strong> <?= htmlspecialchars($flight['departure_time']) ?></p>
        <p><strong>Arrival:</strong> <?= htmlspecialchars($flight['arrival_time']) ?></p>
        <p><strong>Price:</strong> ₹<?= htmlspecialchars($flight['price']) ?></p>
    </div>

    <?php if(!empty($error)) echo "<div class='error'>".htmlspecialchars($error)."</div>"; ?>
    <form method="POST" novalidate>
        <input type="text" name="passenger_name" placeholder="Passenger Name" required>
        <input type="number" name="passenger_age" placeholder="Age (1–95)" min="1" max="95" required>
        <select name="passenger_gender" required>
            <option value="">Select Gender</option>
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
        </select>

        <label><strong>Select Seat:</strong></label>
        <div class="seat-map">
            <?php
            foreach(range('A','F') as $r){
                foreach(range(1,4) as $c){
                    $seat = $r.$c;
                    $class = in_array($seat,$bookedSeats) ? 'booked' : 'available';
                    echo "<div id='$seat' class='seat $class' onclick=\"selectSeat('$seat')\">$seat</div>";
                }
            }
            ?>
        </div>

        <input type="hidden" name="seat_number" id="seat_number" required>
        <button type="submit" name="proceed_payment">Proceed to Payment</button>
    </form>

<?php elseif($stage==="payment"): ?>
    <h2>Payment</h2>

    <div class="payment-box">
        <?php if(!empty($error)) echo "<div class='error'>".htmlspecialchars($error)."</div>"; ?>
        <p><strong>Passenger:</strong> <?= htmlspecialchars($passenger_name) ?> (<?= htmlspecialchars($passenger_gender) ?>, <?= intval($passenger_age) ?> yrs)</p>
        <p><strong>Seat:</strong> <?= htmlspecialchars($seat_number) ?></p>
        <p><strong>Amount:</strong> ₹<?= htmlspecialchars($flight['price']) ?></p>

        <form method="POST" onsubmit="return validatePaymentForm(event);" novalidate>
            <!-- Hidden passenger fields forwarded -->
            <input type="hidden" name="passenger_name" value="<?= htmlspecialchars($passenger_name) ?>">
            <input type="hidden" name="passenger_age" value="<?= intval($passenger_age) ?>">
            <input type="hidden" name="passenger_gender" value="<?= htmlspecialchars($passenger_gender) ?>">
            <input type="hidden" name="seat_number" value="<?= htmlspecialchars($seat_number) ?>">

            <label for="payment_method">Select Payment Method</label>
            <select id="payment_method" name="payment_method" onchange="onPaymentMethodChange(this)" required>
                <option value="">Choose</option>
                <option>UPI</option>
                <option>Credit/Debit Card</option>
                <option>Net Banking</option>
            </select>

            <!-- UPI box -->
            <div id="upi-box" style="display:none;margin-top:12px;">
                <label>UPI ID (example: you@bank)</label>
                <input type="text" id="upi_id" name="upi_id" placeholder="yourupi@bank">
                <div class="small">You will be asked to pay from your UPI app (simulated).</div>
            </div>

            <!-- Card box -->
            <div id="card-box" style="display:none;margin-top:12px;">
                <div class="payment-row">
                    <div class="col"><label>Card Number</label><input type="text" id="card_number" name="card_number" placeholder="1234 5678 9012 3456"></div>
                </div>
                <div class="payment-row" style="margin-top:8px;">
                    <div class="col"><label>Name on Card</label><input type="text" id="card_name" name="card_name" placeholder="Cardholder Name"></div>
                    <div class="col"><label>Expiry (MM/YY)</label><input type="text" id="card_expiry" name="card_expiry" placeholder="MM/YY"></div>
                    <div class="col" style="flex:0.6"><label>CVV</label><input type="text" id="card_cvv" name="card_cvv" placeholder="123"></div>
                </div>
                <div class="small">This is a simulated card entry. No real transaction occurs.</div>
            </div>

            <!-- Netbanking box -->
            <div id="bank-box" style="display:none;margin-top:12px;">
                <label>Bank Name</label>
                <input type="text" id="bank_name" name="bank_name" placeholder="e.g., State Bank">
                <label>Transaction/Reference ID</label>
                <input type="text" id="bank_txn" name="bank_txn" placeholder="TXN123456">
                <div class="small">Enter a mock transaction id for demo purposes.</div>
            </div>

            <div style="margin-top:14px;">
                <button type="submit" name="confirm_payment">Pay ₹<?= htmlspecialchars($flight['price']) ?> & Confirm Booking</button>
            </div>
        </form>
    </div>

<?php elseif($stage==="ticket"): ?>
    <div class="ticket-box">
        <h3>🎫 Ticket Confirmed</h3>
        <div class="ticket-detail">
            <p><strong>PNR:</strong> <?= htmlspecialchars($pnr) ?></p>
            <p><strong>Flight:</strong> <?= htmlspecialchars($flight['flight_number']) ?></p>
            <p><strong>Route:</strong> <?= htmlspecialchars($flight['source']) ?> → <?= htmlspecialchars($flight['destination']) ?></p>
            <p><strong>Seat:</strong> <?= htmlspecialchars($seat_number) ?></p>
            <p><strong>Passenger:</strong> <?= htmlspecialchars($passenger_name) ?> (<?= htmlspecialchars($passenger_gender) ?>, <?= intval($passenger_age) ?> yrs)</p>
            <p><strong>Payment Method:</strong> <?= htmlspecialchars($payment_method) ?></p>
            <?php if(!empty($payment_info)): ?>
                <p><strong>Payment Details:</strong> <?= htmlspecialchars($payment_info) ?></p>
            <?php endif; ?>
            <p><strong>Amount Paid:</strong> ₹<?= htmlspecialchars($flight['price']) ?></p>
        </div>
        <center>
            <a href="my-bookings.php" class="back-btn">View My Bookings</a>
            <a href="search-flights.php" class="back-btn" style="margin-left:8px;background:#f8f9ff;color:#0048ff;border:1px solid #dbe8ff;">Book Another</a>
        </center>
    </div>
<?php endif; ?>
</div>
</body>
</html>
