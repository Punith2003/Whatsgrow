<?php
session_start();
include 'db.php'; // Database connection file

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $business_name = $_POST['business_name'];
    $owner_name = $_POST['owner_name'];
    $contact_number = $_POST['contact_number'];
    $email = $_POST['email'];
    $category = $_POST['category'];
    $gst_number = $_POST['gst_number'];
    $address = $_POST['address'];
    $website = $_POST['website'];
    $status = $_POST['status'];
    $pid = $_SESSION['provider_id'];

    // Insert query
    $query = "INSERT INTO business (provider_id, business_name, owner_name, contact_number, email, category, gst_number, address, website, status)
              VALUES ('$pid', '$business_name', '$owner_name', '$contact_number', '$email', '$category', '$gst_number', '$address', '$website', '$status')";

    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>alert('✅ Business added successfully!'); window.location='view-business.php';</script>";
    } else {
        echo "<script>alert('❌ Error adding business: " . mysqli_error($conn) . "');</script>";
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
    <?php include 'sidebar.php' ?>


  


<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="form-card">
        <h4 class="form-title text-center">Add New Business</h4>
        <form action="" method="POST">
          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Business Name</label>
              <input type="text" class="form-control" name="business_name" placeholder="Enter business name" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Owner Name</label>
              <input type="text" class="form-control" name="owner_name" placeholder="Enter owner name" required>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Contact Number</label>
              <input type="tel" class="form-control" name="contact_number" placeholder="Enter contact number" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" name="email" placeholder="Enter email address" required>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Business Category</label>
              <select class="form-select" name="category" required>
                <option value="">Select Category</option>
                <option>Retail</option>
                <option>Education</option>
                <option>Healthcare</option>
                <option>Real Estate</option>
                <option>IT / Services</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">GST Number (Optional)</label>
              <input type="text" class="form-control" name="gst_number" placeholder="Enter GST number">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Business Address</label>
            <textarea class="form-control" name="address" rows="3" placeholder="Enter business address" required></textarea>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Website URL (Optional)</label>
              <input type="url" class="form-control" name="website" placeholder="https://example.com">
            </div>
            <div class="col-md-6">
              <label class="form-label">Status</label>
              <select class="form-select" name="status" required>
                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>
              </select>
            </div>
          </div>

          <div class="text-center mt-4">
            <button type="submit" class="btn btn-primary px-4">Add Business</button>
            <a href="view-business.php" class="btn btn-secondary px-4 ms-2">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>


   












    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>