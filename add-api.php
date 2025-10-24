<?php
session_start();
include 'db.php'; // include DB connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $api_name = $_POST['api_name'];
    $provider_name = $_POST['provider_name'];
    $phone_number_id = $_POST['phone_number_id'];
    $waba_id = $_POST['waba_id'];
    $access_token = $_POST['access_token'];
    $webhook_url = $_POST['webhook_url'];
    $status = $_POST['status'];
    $created_date = $_POST['created_date'];
    $pid = $_SESSION['provider_id'];

    // SQL Insert Query
    $query = "INSERT INTO whatsapp_apis ( provider_id, api_name, provider_name, phone_number_id, waba_id, access_token, webhook_url, status, created_date) 
              VALUES ('$pid','$api_name', '$provider_name', '$phone_number_id', '$waba_id', '$access_token', '$webhook_url', '$status', '$created_date')";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('WhatsApp API added successfully!');
                window.location.href = 'view-api.php';
              </script>";
    } else {
        echo "<script>
                alert('Error: " . mysqli_error($conn) . "');
                window.history.back();
              </script>";
    }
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

  <style>
    body {
      background-color: #f4f6f9;
      font-family: 'Poppins', sans-serif;
    }

    /* Align main content next to sidebar */
    .main-content {
      margin-left: 260px; /* same as sidebar width */
      padding: 30px;
      min-height: 100vh;
    }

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

  <!-- Main Content Area -->
  <div class="main-content">
  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="form-card">
          <h4 class="form-title text-center">Add WhatsApp Cloud API</h4>
          <form action="" method="POST">

            <div class="mb-3">
              <label class="form-label">API Name</label>
              <input type="text" class="form-control" name="api_name" placeholder="Enter API name" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Provider Name</label>
              <input type="text" class="form-control" name="provider_name" placeholder="Enter provider name" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Phone Number ID</label>
              <input type="text" class="form-control" name="phone_number_id" placeholder="Enter Phone Number ID" required>
            </div>

            <div class="mb-3">
              <label class="form-label">WABA ID (WhatsApp Business Account ID)</label>
              <input type="text" class="form-control" name="waba_id" placeholder="Enter WABA ID" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Access Token</label>
              <input type="text" class="form-control" name="access_token" placeholder="Enter Access Token" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Webhook URL</label>
              <input type="url" class="form-control" name="webhook_url" placeholder="Enter Webhook URL">
            </div>

            <div class="row mb-3">
              <div class="col-md-6">
                <label class="form-label">Status</label>
                <select class="form-select" name="status" required>
                  <option value="Active">Active</option>
                  <option value="Inactive">Inactive</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Created Date</label>
                <input type="date" class="form-control" name="created_date" required>
              </div>
            </div>

            <div class="text-center mt-4">
              <button type="submit" class="btn btn-primary px-4">Add API</button>
              <a href="view-api.php" class="btn btn-secondary px-4 ms-2">Cancel</a>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>
</div>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
