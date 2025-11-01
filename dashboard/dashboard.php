<?php
// connecting to a database
require "../conn/conn.php";
session_start();

if(!isset($_SESSION['user_name'])){
  header("Location: login.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Admin Dashboard</title>

  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="css/styles.css">

  <style>
    body {
      font-family: 'Montserrat', sans-serif;
      background-color: #f4f6f9;
    }

    .main-container {
      padding: 40px;
    }

    .welcome-wrapper {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 85vh;
    }

    .welcome-box {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
      text-align: center;
      max-width: 600px;
      padding: 40px 30px;
      transition: all 0.3s ease;
    }

    .welcome-box:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    .avatar {
      width: 140px;
      height: 140px;
      border-radius: 50%;
      border: 4px solid #007bff;
      object-fit: cover;
      margin-bottom: 20px;
    }

    .welcome-box h1 {
      font-size: 26px;
      font-weight: 600;
      color: #333;
      margin-bottom: 15px;
    }

    .welcome-box p {
      color: #6c757d;
      font-size: 15px;
      line-height: 1.6;
    }

    .btn-dashboard {
      background: linear-gradient(90deg, #007bff, #0056d2);
      color: white;
      border: none;
      border-radius: 30px;
      padding: 10px 25px;
      margin-top: 20px;
      transition: all 0.3s ease;
    }

    .btn-dashboard:hover {
      background: linear-gradient(90deg, #0056d2, #0041a8);
      transform: translateY(-2px);
    }

    @media (max-width: 768px) {
      .welcome-box {
        padding: 30px 20px;
      }

      .avatar {
        width: 110px;
        height: 110px;
      }
    }
  </style>
</head>

<body>
  <div class="grid-container">
    <!-- Header -->
    <header class="header">
      <div class="menu-icon" onclick="openSidebar()">
        <span class="material-icons-outlined">menu</span>
      </div>
      <div class="header-left"></div>
      <div class="header-right">
        <span class="material-icons-outlined">notifications</span>
        <span class="material-icons-outlined">email</span>
        <span class="material-icons-outlined">account_circle</span>
      </div>
    </header>
    <!-- End Header -->

    <!-- Sidebar -->
    <aside id="sidebar">
      <div class="sidebar-title">
        <div class="sidebar-brand">
          <span class="material-icons-outlined">dashboard</span> Dashboard
        </div>
        <span class="material-icons-outlined" onclick="closeSidebar()">close</span>
      </div>

      <ul class="sidebar-list">
        <li class="sidebar-list-item">
          <a href="dashboard.php" target="_blank">
            <span class="material-icons-outlined">dashboard</span> Dashboard
          </a>
        </li>
        <li class="sidebar-list-item">
          <a href="reservation.php" target="_blank">
            <span class="material-icons-outlined">inventory_2</span> Reservation
          </a>
        </li>
        <li class="sidebar-list-item">
          <a href="plan.php" target="_blank">
            <span class="material-icons-outlined">category</span> Plan
          </a>
        </li>
        <li class="sidebar-list-item">
          <a href="setting.php" target="_blank">
            <span class="material-icons-outlined">settings</span> Settings
          </a>
        </li>
      </ul>
    </aside>
    <!-- End Sidebar -->

    <!-- Main Content -->
    <main class="main-container">
      <div class="welcome-wrapper">
        <div class="welcome-box">
         <img 
  src="https://api.dicebear.com/9.x/notionists/png" 
  alt="User Avatar" 
  class="avatar">

          <h1>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?> 👋</h1>
          <p>
            Glad to have you back! Your dashboard is ready with the latest updates and insights tailored just for you.
            Explore your tasks, track your progress, and stay on top of everything important. Let’s make today productive!
          </p>
          <!-- <a href="dashboard.php" class="btn btn-dashboard">Go to Dashboard</a> -->
        </div>
      </div>
    </main>
    <!-- End Main -->
  </div>

  <!-- Scripts -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.35.5/apexcharts.min.js"></script>
  <script src="js/scripts.js"></script>
</body>
</html>
