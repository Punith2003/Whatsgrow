<?php
session_start();
if (!isset($_SESSION['provider_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Provider Panel | WhatsApp CRM</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">

 
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <h4>Provider Panel</h4>
    <a href="index.php" class="active"><i class="fa-solid fa-gauge me-2"></i> Dashboard</a>

    <!-- Clients -->
    <a href="#" class="dropdown-btn"><i class="fa-solid fa-users me-2"></i> Clients <i class="fa-solid fa-chevron-down float-end"></i></a>
    <div class="submenu">
      <a href="add-client.php">Add New</a>
      <a href="view-clients.php">View</a>
    </div>

    <!-- Business -->
    <a href="#" class="dropdown-btn"><i class="fa-solid fa-briefcase me-2"></i> Business <i class="fa-solid fa-chevron-down float-end"></i></a>
    <div class="submenu">
      <a href="add-business.php">Add New</a>
      <a href="view-business.php">View</a>
    </div>

    <!-- API -->
    <a href="#" class="dropdown-btn"><i class="fa-solid fa-code me-2"></i> API <i class="fa-solid fa-chevron-down float-end"></i></a>
    <div class="submenu">
      <a href="add-api.php">Add New API</a>
      <a href="view-api.php">View APIs</a>
    </div>

    <!-- Auto Chat -->
    <a href="#" class="dropdown-btn"><i class="fa-solid fa-robot me-2"></i> Auto Chat <i class="fa-solid fa-chevron-down float-end"></i></a>
    <div class="submenu">
      <a href="add-auto-chat.php">Add Auto Chat</a>
      <a href="view-auto-chat.php">View Chat List</a>
    </div>

    <!-- Templates -->
    <a href="#" class="dropdown-btn"><i class="fa-solid fa-file-lines me-2"></i> Templates <i class="fa-solid fa-chevron-down float-end"></i></a>
    <div class="submenu">
      <a href="add-template.php">Add New</a>
      <a href="view-templates.php">View</a>
    </div>

    <!-- Earnings -->
    <a href="#"><i class="fa-solid fa-wallet me-2"></i> Earnings</a>

    <!-- Profile -->
    <a href="profile.php"><i class="fa-solid fa-user-circle me-2"></i> Profile</a>

    <!-- Logout -->
    <a href="logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a>
  </div>

  <!-- Toggle Button -->
  <button class="toggle-btn" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>

  <!-- Main Content -->
  <div class="main-content">
    <h3>Welcome to the Provider Dashboard</h3>
    <p class="text-muted">Manage your clients, businesses, templates, APIs, and earnings all in one place.</p>

    <div class="row g-3 mt-4">
      <div class="col-md-3">
        <?php
        include 'db.php'; // your database connection

        // Get total number of clients
        $query = "SELECT COUNT(*) AS total_clients FROM clients";
        $result = mysqli_query($conn, $query);
        $row = mysqli_fetch_assoc($result);
        $total_clients = $row['total_clients'];
        ?>

        <div class="col-md-3">
            <div class="card shadow-sm text-center p-3">
                <h6>Total Clients</h6>
                <h3><?php echo $total_clients; ?></h3>
            </div>
        </div>

      </div>
      <div class="col-md-3">
        <div class="card shadow-sm text-center p-3">
          <h6>Total Business</h6>
          <h3>10</h3>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card shadow-sm text-center p-3">
          <h6>Total APIs</h6>
          <h3>8</h3>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card shadow-sm text-center p-3">
          <h6>Total Earnings</h6>
          <h3>₹18,000</h3>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Sidebar dropdown logic
    const dropdowns = document.querySelectorAll('.dropdown-btn');
    dropdowns.forEach(btn => {
      btn.addEventListener('click', () => {
        btn.classList.toggle('active');
        btn.nextElementSibling.classList.toggle('show');
      });
    });

    // Sidebar toggle for mobile
    function toggleSidebar() {
      document.getElementById("sidebar").classList.toggle('active');
    }
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
