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
      <h3><i class="fa-solid fa-users text-primary"></i> Business List</h3>
      <a href="add-business.php" class="btn btn-primary"><i class="fa-solid fa-plus me-2"></i> Add New Business</a>
    </div>

    <div class="table-container">
      <table class="table table-bordered table-hover align-middle">
        <thead class="table-primary text-center">
          <tr>
            <th>#</th>
            <th>Business Name</th>
            <th>Owner</th>
            <th>Contact</th>
            <th>Email</th>
            <th>Category</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          include 'db.php'; // your DB connection file

          $query = "SELECT * FROM business ORDER BY id DESC";
          $result = mysqli_query($conn, $query);
          $counter = 1;

          if (mysqli_num_rows($result) > 0) {
              while ($row = mysqli_fetch_assoc($result)) {
                  $statusBadge = $row['status'] == 'Active' 
                      ? '<span class="badge bg-success">Active</span>' 
                      : '<span class="badge bg-danger">Inactive</span>';
                  echo "<tr>
                      <td>{$counter}</td>
                      <td>{$row['business_name']}</td>
                      <td>{$row['owner_name']}</td>
                      <td>{$row['contact_number']}</td>
                      <td>{$row['email']}</td>
                      <td>{$row['category']}</td>
                      <td>{$statusBadge}</td>
                      <td>
                          <a href='edit-business.php?id={$row['id']}' class='btn btn-sm btn-warning'><i class='fa fa-edit'></i></a>
                          <a href='delete-business.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick=\"return confirm('Are you sure you want to delete this business?');\"><i class='fa fa-trash'></i></a>
                      </td>
                  </tr>";
                  $counter++;
              }
          } else {
              echo "<tr><td colspan='8' class='text-center text-muted'>No clients found</td></tr>";
          }
          ?>
        </tbody>

      </table>
    </div>
  </div>












  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>