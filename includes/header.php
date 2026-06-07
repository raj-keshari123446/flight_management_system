<?php session_start(); ?>
<header class="main-header">
  <div class="logo">
    ✈ <span>Flight Management System</span>
  </div>
  <nav class="navbar">
    <ul>
      <li><a href="/flight-management-system/index.php">Home</a></li>
      <?php if(isset($_SESSION['user'])): ?>
        <li><a href="/flight-management-system/user/search-flights.php">Search Flights</a></li>
        <li><a href="/flight-management-system/user/my-bookings.php">My Bookings</a></li>
        <li><a href="/flight-management-system/user/logout.php" class="btn-logout">Logout</a></li>
      <?php else: ?>
        <li><a href="/flight-management-system/user/register.php">Register</a></li>
        <li><a href="/flight-management-system/user/login.php">Login</a></li>
        <!--
        <li><a href="/flight-management-system/user/dashboard.php">Admin</a></li>
      -->
      <?php endif; ?>
    </ul>
  </nav>
</header>

<style>
/* -------------------- HEADER STYLING -------------------- */
.main-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: #ffffff;
  padding: 18px 60px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.08);
  position: sticky;
  top: 0;
  z-index: 999;
  transition: all 0.3s ease;
}

/* -------------------- LOGO -------------------- */
.main-header .logo {
  font-size: 24px;
  font-weight: 700;
  color: #1565c0;
  display: flex;
  align-items: center;
  gap: 8px;
  letter-spacing: 0.5px;
}

.main-header .logo span {
  color: #0d47a1;
}

/* -------------------- NAVIGATION -------------------- */
.navbar ul {
  list-style: none;
  display: flex;
  gap: 25px;
}

.navbar ul li a {
  text-decoration: none;
  color: #333;
  font-size: 16px;
  font-weight: 500;
  position: relative;
  transition: 0.3s ease;
  padding: 6px 10px;
}

.navbar ul li a:hover {
  color: #1976d2;
}

.navbar ul li a::after {
  content: "";
  position: absolute;
  left: 0;
  bottom: -4px;
  width: 0%;
  height: 2px;
  background: #1976d2;
  transition: width 0.3s ease;
}

.navbar ul li a:hover::after {
  width: 100%;
}

/* -------------------- LOGOUT BUTTON -------------------- */
.btn-logout {
  background: linear-gradient(45deg, #1976d2, #2196f3);
  color: #fff !important;
  padding: 8px 18px;
  border-radius: 25px;
  transition: all 0.3s ease;
  box-shadow: 0 4px 12px rgba(33,150,243,0.3);
}

.btn-logout:hover {
  background: linear-gradient(45deg, #1565c0, #1976d2);
  transform: translateY(-2px);
  box-shadow: 0 6px 18px rgba(25,118,210,0.4);
}

/* -------------------- RESPONSIVE -------------------- */
@media (max-width: 768px) {
  .main-header {
    flex-direction: column;
    align-items: flex-start;
    padding: 15px 25px;
  }

  .navbar ul {
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 10px;
  }

  .navbar ul li a {
    font-size: 15px;
  }
}
</style>
