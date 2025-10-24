<?php
session_start();
include 'db.php';

// Check if provider is logged in
if (!isset($_SESSION['provider_id'])) {
    header("Location: login.php");
    exit;
}

$provider_id = $_SESSION['provider_id'];

// Fetch provider details
$query = "SELECT * FROM providers WHERE id='$provider_id'";
$result = mysqli_query($conn, $query);
$provider = mysqli_fetch_assoc($result);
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

    <style>
    .profile-card { max-width: 600px; margin: 60px auto; background: #fff; border-radius: 10px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
    .profile-header { text-align: center; margin-bottom: 25px; }
    .profile-header h2 { font-size: 26px; font-weight: 600; color: #333; }
    .profile-info { margin-top: 20px; }
    .profile-info div { margin-bottom: 15px; }
    .profile-info label { font-weight: 600; color: #555; }
    .badge-status { padding: 5px 10px; font-size: 0.9rem; }
    
    .form-card {
      background: #fff;
      border-radius: 10px;
      padding: 30px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .form-title {
      font-size: 22px;
      font-weight: 600;
      margin-bottom: 20px;
      color: #333;
    }
    .btn-primary {
      background-color: #007bff;
      border: none;
      border-radius: 6px;
    }
    .btn-primary:hover {
      background-color: #0056b3;
    }
  </style>

</head>

<body>
    <?php include 'sidebar.php'; ?>

<div class="profile-card">
    <div class="profile-header">
        <h2>Provider Profile</h2>
        <p class="text-muted">Your account details</p>
    </div>

    <div class="profile-info">
        <div>
            <label>Full Name:</label>
            <p><?= htmlspecialchars($provider['full_name']) ?></p>
        </div>
        <div>
            <label>Email:</label>
            <p><?= htmlspecialchars($provider['email']) ?></p>
        </div>
        <div>
            <label>Phone Number:</label>
            <p><?= htmlspecialchars($provider['phone']) ?></p>
        </div>
        <div>
            <label>Status:</label>
            <span class="badge <?= $provider['status'] == 'Active' ? 'bg-success' : 'bg-danger' ?> badge-status">
                <?= htmlspecialchars($provider['status']) ?>
            </span>
        </div>
        <div class="mt-4 text-center">
            <a href="index.php" class="btn btn-primary">Back to Dashboard</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
