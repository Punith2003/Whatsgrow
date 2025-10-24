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
    <?php include 'sidebar.php' ?>

    <!-- Main Content -->
    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3><i class="fa-solid fa-users text-primary"></i> Client List</h3>
            <a href="add-client.php" class="btn btn-primary"><i class="fa-solid fa-plus me-2"></i> Add New Client</a>
        </div>

        <div class="table-container">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-primary text-center">
                    <tr>
                        <th>#</th>
                        <th>Client Name</th>
                        <th>Email</th>
                        <th>Contact</th>
                        <th>Business</th>
                        <th>Type</th>
                        <th>Country</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include 'db.php'; // contains your DB connection: $conn

                    $query = "SELECT * FROM clients ORDER BY id DESC";
                    $result = mysqli_query($conn, $query);

                    if (mysqli_num_rows($result) > 0) {
                        $i = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                            $statusBadge = $row['status'] == 'Active'
                                ? '<span class="badge bg-success">Active</span>'
                                : '<span class="badge bg-danger">Inactive</span>';

                            echo "
                            <tr>
                                <td>{$i}</td>
                                <td>{$row['client_name']}</td>
                                <td>{$row['email']}</td>
                                <td>{$row['contact']}</td>
                                <td>{$row['business_name']}</td>
                                <td>{$row['business_type']}</td>
                                <td>{$row['country']}</td>
                                <td>$statusBadge</td>
                                <td class='text-center action-btns'>
                                    <a href='view-client-details.php?id={$row['id']}' class='btn btn-sm btn-info text-white'><i class='fa-solid fa-eye'></i></a>
                                    <a href='edit-client.php?id={$row['id']}' class='btn btn-sm btn-warning text-white'><i class='fa-solid fa-pen'></i></a>
                                    <a href='delete-client.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'><i class='fa-solid fa-trash'></i></a>
                                </td>
                            </tr>";
                            $i++;
                        }
                    } else {
                        echo "<tr><td colspan='9' class='text-center text-muted'>No clients found.</td></tr>";
                    }
                    ?>
                </tbody>

            </table>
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