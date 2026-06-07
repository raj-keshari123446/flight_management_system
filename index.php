<?php include("includes/header.php"); ?>
<?php
// flight-home.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Flight Management System</title>
    <style>
        /* ===== Global Reset ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        /* ===== Body Styling ===== */
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: url('flight2.jpg') 
                        no-repeat center center fixed;
            background-size: cover;
            color: #ffffff;
            overflow-x: hidden;
        }

        /* ===== Overlay Layer ===== */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            z-index: 0;
        }

        /* ===== Header (Navbar) ===== */
        header {
            position: relative;
            z-index: 2;
            width: 100%;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid rgba(255,255,255,0.3);
            text-align: center;
            padding: 20px 0;
            font-size: 26px;
            font-weight: bold;
            letter-spacing: 1px;
            color: #fff;
            text-shadow: 0 2px 4px rgba(0,0,0,0.4);
            animation: fadeInDown 1s ease forwards;
        }

        @keyframes fadeInDown {
            from {opacity: 0; transform: translateY(-20px);}
            to {opacity: 1; transform: translateY(0);}
        }

        /* ===== Main Container ===== */
        .container {
            position: relative;
            z-index: 2;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 80px 20px;
            animation: fadeInUp 1.2s ease forwards;
        }

        @keyframes fadeInUp {
            from {opacity: 0; transform: translateY(30px);}
            to {opacity: 1; transform: translateY(0);}
        }

        /* ===== Content Card ===== */
        .card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            padding: 60px 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            max-width: 650px;
            text-align: center;
            border: 1px solid rgba(255,255,255,0.3);
        }

        .card h2 {
            font-size: 48px;
            margin-bottom: 20px;
            background: linear-gradient(to right, #00c6ff, #0072ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .card p {
            font-size: 20px;
            color: #f0f0f0;
            margin-bottom: 40px;
            line-height: 1.6;
        }

        .btn {
            background: linear-gradient(45deg, #00c6ff, #0072ff);
            color: #fff;
            padding: 14px 36px;
            font-size: 18px;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            box-shadow: 0 5px 20px rgba(0,0,0,0.4);
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: scale(1.08);
            background: linear-gradient(45deg, #0072ff, #00c6ff);
            box-shadow: 0 8px 30px rgba(0,0,0,0.6);
        }

        /* ===== Footer ===== */
        footer {
            position: relative;
            z-index: 2;
            background: rgba(0, 0, 0, 0.45);
            text-align: center;
            padding: 18px 0;
            color: #eee;
            font-size: 15px;
            letter-spacing: 0.5px;
            border-top: 1px solid rgba(255,255,255,0.3);
        }

        /* ===== Floating Plane Animation ===== */
        .plane {
            position: fixed;
            width: 50px;
            height: 50px;
            
            background-size: contain;
            background-repeat: no-repeat;
            animation: flyAcross 12s linear infinite;
            opacity: 0.9;
        }

        @keyframes flyAcross {
            0% {top: 20%; left: -60px; transform: rotate(15deg);}
            50% {top: 40%; left: 100vw; transform: rotate(15deg);}
            100% {top: 20%; left: -60px; transform: rotate(15deg);}
        }
    </style>
</head>
<body>

    <header>✈️ Flight Management System</header>

    <div class="container">
        <div class="card">
            <h2>Welcome to Flight Management System</h2>
            <p>Book your flight tickets instantly with real-time availability and seamless experience.</p>
            <!-- <a href="search.php" class="btn">Search Flights</a> -->
        </div>
    </div>

    <footer>
        &copy; <?php echo date("Y"); ?> Flight Management System. All rights reserved.
    </footer>

    <div class="plane"></div>

</body>
</html>
