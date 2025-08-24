<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Admin Dashboard</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet">
  <!-- Material Icons -->
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="css/styles.css">

  <!-- Embedded Styles -->
  <style>
    .main-container {
      padding: 30px;
      flex-grow: 1;
      background: #f4f7f6;
    }

    .container1 {
      max-width: 1200px;
      margin: auto;
      text-align: center;
    }

    h1 {
      margin-bottom: 40px;
      font-size: 2.2rem;
      color: #0077b6;
    }

    .plans {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 30px;
    }

    .plan-card {
      background: white;
      padding: 25px;
      border-radius: 10px;
      width: 100%;
      max-width: 300px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
      transition: 0.3s ease;
    }

    .plan-card:hover {
      transform: scale(1.03);
      box-shadow: 0 0 20px rgba(0, 123, 255, 0.2);
    }

    .icon {
      font-size: 48px;
      margin-bottom: 15px;
    }

    .plan-card h2 {
      color: #0077b6;
      margin-bottom: 10px;
    }

    .plan-card p {
      font-size: 0.95rem;
      margin-bottom: 20px;
      color: #444;
    }

    .plan-card button {
      background: #0077b6;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    .plan-card button:hover {
      background: #005f87;
    }

    .confirmation {
      margin-top: 40px;
      font-size: 1.2rem;
      padding: 15px;
      border: 1px solid #28a745;
      background: #d4edda;
      color: #155724;
      border-radius: 8px;
      display: inline-block;
    }

    .hidden {
      display: none;
    }

    /* Responsive Styling */
    @media (max-width: 768px) {
      .plan-card {
        max-width: 100%;
        width: 90%;
      }

      h1 {
        font-size: 1.8rem;
      }

      .plans {
        gap: 20px;
      }
    }

    @media (max-width: 480px) {
      .plans {
        flex-direction: column;
        align-items: center;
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
        <!-- <li class="sidebar-list-item">
          <a href="contact.php" target="_blank">
            <span class="material-icons-outlined">groups</span> Contact
          </a>
        </li> -->
        <li class="sidebar-list-item">
          <a href="setting.php" target="_blank">
            <span class="material-icons-outlined">settings</span> Settings
          </a>
        </li>
      </ul>
    </aside>

    <!-- Main -->
    <main class="main-container">
      <div class="container1">
        <h1>Choose Your Travel Plan</h1>
        <div class="plans">
          <!-- Plan 1 -->
          <div class="plan-card">
            <div class="icon">🏖️</div>
            <h2>Beach Escape</h2>
            <p>Relax on golden sands in the Maldives with ocean breeze and sunshine.</p>
            <button onclick="selectPlan('Beach Escape')">Choose Plan</button>
          </div>

          <!-- Plan 2 -->
          <div class="plan-card">
            <div class="icon">⛰️</div>
            <h2>Mountain Adventure</h2>
            <p>Hike the majestic Alps and enjoy crisp air and scenic trails.</p>
            <button onclick="selectPlan('Mountain Adventure')">Choose Plan</button>
          </div>

          <!-- Plan 3 -->
          <div class="plan-card">
            <div class="icon">🌆</div>
            <h2>City Lights</h2>
            <p>Experience the vibrant life and culture of New York City.</p>
            <button onclick="selectPlan('City Lights')">Choose Plan</button>
          </div>


        <div class="plan-card">
    <div class="icon">🏜️</div>
    <h2>Desert Safari</h2>
    <p>Embark on a thrilling desert ride and experience the magic of Arabian nights.</p>
    <button onclick="selectPlan('Desert Safari')">Choose Plan</button>
  </div>
</div>
        </div>

        <div id="confirmation" class="confirmation hidden">
          <span id="message"></span>
        </div>
      </div>
    </main>
  </div>

  <!-- JavaScript -->
  <script>
    function selectPlan(planName) {
      const message = document.getElementById("message");
      const confirmation = document.getElementById("confirmation");

      message.textContent = `✅ You have successfully selected the "${planName}" plan!`;
      confirmation.classList.remove("hidden");
    }
  </script>

  <!-- External JS -->
  <script src="js/scripts.js"></script>
</body>
</html>
