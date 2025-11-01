<?php
//connecting to a database
require "../conn/conn.php";

// Use prepared statements to avoid SQL injection
$stmt = $conn->prepare("SELECT * FROM reservation");
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Montserrat Font -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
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

      /* Modern Table Design */
      table {
        width: 100%;
        border-collapse: collapse;
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      }

      thead {
        background: linear-gradient(90deg, #007BFF, #0056d2);
        color: white;
        text-transform: uppercase;
        letter-spacing: 0.5px;
      }

      th, td {
        padding: 14px 20px;
        text-align: center;
        vertical-align: middle;
      }

      tbody tr:nth-child(even) {
        background-color: #f8f9fa;
      }

      tbody tr:hover {
        background-color: #e9f3ff;
        transition: 0.3s;
      }

      .table-title {
        font-weight: 600;
        color: #007bff;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
      }

      .table-title .material-icons-outlined {
        margin-right: 8px;
        color: #007bff;
      }

      td .material-icons-outlined {
        color: #007bff;
        vertical-align: middle;
        margin-right: 5px;
      }

      .no-data {
        text-align: center;
        padding: 20px;
        font-style: italic;
        color: #6c757d;
      }

      .btn-delete {
        background-color: #dc3545;
        color: white;
        border: none;
        padding: 6px 12px;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 0.3s ease;
      }

      .btn-delete:hover {
        background-color: #b02a37;
      }

      .btn-delete .material-icons-outlined {
        font-size: 18px;
        vertical-align: middle;
      }

      /* Responsive */
      @media (max-width: 768px) {
        table {
          font-size: 14px;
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
        <div class="header-right">
          <span class="material-icons-outlined">notifications</span>
          <span class="material-icons-outlined">email</span>
          <span class="material-icons-outlined">account_circle</span>
        </div>
      </header>
      <!-- End Header -->

      <!-- Sidebar (Unchanged) -->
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

      <!-- Main -->
      <main class="main-container">
        <div class="table-title">
          <span class="material-icons-outlined">event_note</span>
          Reservation Records
        </div>

        <table class="table table-hover align-middle">
          <thead>
            <tr>
              <th><span class="material-icons-outlined">place</span> Place</th>
              <th><span class="material-icons-outlined">event</span> Date</th>
              <th><span class="material-icons-outlined">groups</span> Members</th>
              <th><span class="material-icons-outlined">delete</span> Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
              if($result->num_rows > 0){
                  while($row = $result->fetch_assoc()){
                      echo "<tr>";
                      echo "<td><span class='material-icons-outlined'>location_on</span>" . htmlspecialchars($row['place']) . "</td>";
                      echo "<td><span class='material-icons-outlined'>calendar_today</span>" . htmlspecialchars($row['date']) . "</td>";
                      echo "<td><span class='material-icons-outlined'>people</span>" . htmlspecialchars($row['members']) . "</td>";
                      echo "<td>
                              <button class='btn-delete'>
                                <span class='material-icons-outlined'>delete</span>
                              </button>
                            </td>";
                      echo "</tr>";
                  }
              } else {
                  echo "<tr><td colspan='4' class='no-data'>No data to display</td></tr>";
              }
            ?>
          </tbody>
        </table>
      </main>
      <!-- End Main -->
    </div>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.35.5/apexcharts.min.js"></script>
    <script src="js/scripts.js"></script>
  </body>
</html>
