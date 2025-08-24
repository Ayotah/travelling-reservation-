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
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/styles.css">
    <style>
        /* table */

.body{
   font-family: Arial, sans-serif;
      padding: 40px;
      width: 900px;
      flex: 1;
    /* background-color: #fff; */
}
 table {
      width: 100%;
      margin: 0 auto;
      border-collapse: collapse;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
     
    }
    th, td {
      padding: 12px 20px;
      border: 1px solid #0c0b0bff;
      text-align: center;
    }
    thead {
      background-color: #007BFF;
      color: white;
    }
    tbody tr:nth-child(even) {
      /* background-color: #0d0c0cff; */
    }
    /* tbody tr:hover {
      background-color: #e0e0e0;
    } */
    </style>
  </head>
  <body>
    <div class="grid-container">

      <!-- Header -->
      <header class="header">
        <div class="menu-icon" onclick="openSidebar()">
          <span class="material-icons-outlined">menu</span>
        </div>
        <div class="header-left">
          <!-- <span class="material-icons-outlined">search</span> -->
        </div>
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
             <span class="material-icons-outlined">dashboard</span>  Dashboard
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
          <!-- <li class="sidebar-list-item">
            <a href="contact.php" target="_blank">
              <span class="material-icons-outlined">groups</span> Contact
            </a>
          </li> -->
          <!-- <li class="sidebar-list-item">
            <a href="#" target="_blank">
              <span class="material-icons-outlined">fact_check</span> Inventory
            </a>
          </li>
          <li class="sidebar-list-item">
            <a href="#" target="_blank">
              <span class="material-icons-outlined">poll</span> Reports
            </a> -->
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
  <table>
    <thead>
      <tr>

        <th>Place</th>
        <th>Date</th>
        <th>Members</th>
      </tr>
    </thead>
    <tbody>
        <?php
            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    echo "<tr>";
                    echo "<td>" .$row["place"] . "</td>" ;
                    echo "<td>" . $row["date"] . "</td>" ;
                    echo "<td>" . $row["members"] . "</td>" ;
                    echo "</tr>";
                }
            }else{
                echo "no data to display";
            }
        ?>
    </tbody>
  </table>










      </main>
      <!-- End Main -->

    </div>

    <!-- Scripts -->
    <!-- ApexCharts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.35.5/apexcharts.min.js"></script>
    <!-- Custom JS -->
    <script src="js/scripts.js"></script>
  </body>
</html>