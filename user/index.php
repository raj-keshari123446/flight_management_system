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
        /* Global Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #92cee8ff, #92cee8ff);
            color: #fff;
            min-height: 50vh;
            display: flex;
            flex-direction: column;
            transition: background 0.5s ease;
        }

        header {
            background: rgba(201, 144, 171, 0.5);
            padding: 25px 20px;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 2px;
            border-bottom: 2px solid rgba(255,255,255,0.3);
            text-shadow: 2px 2px 6px rgba(0,0,0,0.7);
            animation: fadeInDown 1s ease forwards;
        }

        @keyframes fadeInDown {
            from {opacity: 0; transform: translateY(-20px);}
            to {opacity: 1; transform: translateY(0);}
        }

        .container {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 50px 20px;
            animation: fadeInUp 1.2s ease forwards;
        }

        @keyframes fadeInUp {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }

        .container h2 {
            font-size: 48px;
            margin-bottom: 20px;
            
            background: linear-gradient(to right, #ff9800, #ffc107);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .container p {
            font-size: 20px;
            margin-bottom: 35px;
            line-height: 1.5;
            max-width: 600px;
        }

        .btn {
            display: inline-block;
            background: linear-gradient(45deg, #ff9800, #ff5722);
            color: #fff;
            padding: 16px 32px;
            font-size: 18px;
            font-weight: bold;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(0,0,0,0.5);
        }

        .btn:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 25px rgba(153, 187, 229, 0.6);
        }

        footer {
            background: rgba(106, 140, 198, 0.6);
            padding: 20px;
            text-align: center;
            font-size: 15px;
            border-top: 2px solid rgba(255,255,255,0.3);
            text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
        }

        /* Decorative floating planes animation */
        .plane {
            position: absolute;
            width: 40px;
            height: 40px;
            background-image: url('https://cdn-icons-png.flaticon.com/512/616/616408.png');
            background-size: contain;
            background-repeat: no-repeat;
            animation: fly 10s linear infinite;
        }

        @keyframes fly {
            0% {transform: translate(-50px, 0) rotate(0deg);}
            50% {transform: translate(100vw, 50vh) rotate(180deg);}
            100% {transform: translate(-50px, 100vh) rotate(360deg);}
        }

    </style>
</head>
<body>

    <header>
        ✈️ 
    </header>

    <div class="container">
        <h2>Welcome to Flight Management System</h2>
        <p>Search and book your flights easily with our fast and reliable service.</p>
       <!-- <a href="search.php" class="btn">Search Flights</a> -->
    </div>

    <footer>
        &copy; <?php echo date("Y"); ?> Flight Management System. All rights reserved.
    </footer>

    <!-- Optional decorative planes -->
     <!--<div class="plane" style="top:20%; animation-delay:0s;"></div>
    <div class="plane" style="top:60%; animation-delay:5s;"></div>  -->

</body>
</html>
