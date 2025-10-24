<?php
session_start();
include 'db.php'; // include connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $client_name = $_POST['client_name'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $business_name = $_POST['business_name'];
    $business_type = $_POST['business_type'];
    $country = $_POST['country'];
    $address = $_POST['address'];
    $whatsapp = $_POST['whatsapp'];
    $status = $_POST['status'];
    $pid = $_SESSION['provider_id'];
    // Check if client already exists by email or contact
    $check = "SELECT * FROM clients WHERE email='$email' OR contact='$contact'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('Client already exists with this email or contact number!'); window.history.back();</script>";
    } else {
        $query = "INSERT INTO clients (provider_id, client_name, email, contact, business_name, business_type, country, address, whatsapp, status)
                  VALUES ('$pid','$client_name', '$email', '$contact', '$business_name', '$business_type', '$country', '$address', '$whatsapp', '$status')";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Client added successfully!'); window.location='view-clients.php';</script>";
        } else {
            echo "<script>alert('Error saving client: " . mysqli_error($conn) . "');</script>";
        }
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

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            background-color: #0d6efd;
            color: #fff;
            transition: all 0.3s;
            overflow-y: auto;
        }

        .sidebar h4 {
            padding: 20px;
            text-align: center;
            background: #0b5ed7;
            margin: 0;
        }

        .sidebar a {
            color: #fff;
            display: block;
            padding: 12px 20px;
            text-decoration: none;
            transition: background 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #0b5ed7;
        }

        .sidebar .submenu a {
            padding-left: 40px;
            background: #0b5ed7;
            display: none;
        }

        .sidebar .submenu.show a {
            display: block;
        }

        .main-content {
            margin-left: 250px;
            padding: 25px;
            transition: all 0.3s;
        }

        @media (max-width: 992px) {
            .sidebar {
                left: -250px;
            }

            .sidebar.active {
                left: 0;
            }

            .main-content {
                margin-left: 0;
            }

            .toggle-btn {
                display: block;
            }
        }

        .toggle-btn {
            position: fixed;
            top: 10px;
            left: 10px;
            font-size: 22px;
            color: #0d6efd;
            background: #fff;
            border-radius: 6px;
            border: none;
            z-index: 1000;
            display: none;
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <?php include 'sidebar.php'; ?>

    <!-- Toggle Button -->
    <button class="toggle-btn" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>

    <!-- Main Content -->
    <div class="main-content">
        <h3 class="mb-4"><i class="fa-solid fa-user-plus text-primary"></i> Add New Client</h3>

        <div class="form-container">
            <form action="" method="POST">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Client Name</label>
                        <input type="text" name="client_name" class="form-control" placeholder="Enter client name"
                            required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter email address"
                            required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Contact Number</label>
                        <input type="text" name="contact" class="form-control" placeholder="Enter contact number"
                            required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Business Name</label>
                        <input type="text" name="business_name" class="form-control" placeholder="Enter business name"
                            required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Business Type</label>
                        <select name="business_type" class="form-select" required>
                            <option value="">Select type</option>
                            <option value="Retail">Retail</option>
                            <option value="Service">Service</option>
                            <option value="E-commerce">E-commerce</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Country</label>
                        <input type="text" name="country" class="form-control" placeholder="Enter country" required>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="3" placeholder="Enter address"
                            required></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">WhatsApp Number</label>
                        <input type="text" name="whatsapp" class="form-control" placeholder="Enter WhatsApp number"
                            required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>

                    <div class="col-12 text-center mt-4">
                        <button type="submit" class="btn btn-primary px-5"><i class="fa-solid fa-floppy-disk me-2"></i>
                            Save Client</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById("sidebar").classList.toggle('active');
        }
    </script>














    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>