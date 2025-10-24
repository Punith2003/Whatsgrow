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
    .card {
      border: none;
      border-radius: 10px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }
    .card-header {
      background: linear-gradient(to right, #007bff, #00b4d8);
      color: #fff;
      font-size: 18px;
      font-weight: 600;
      border-radius: 10px 10px 0 0;
    }
    .btn-add {
      background-color: #007bff;
      color: white;
      border-radius: 6px;
    }
    .btn-edit {
      background-color: #17a2b8;
      color: white;
      border-radius: 5px;
      padding: 5px 10px;
    }
    .btn-delete {
      background-color: #dc3545;
      color: white;
      border-radius: 5px;
      padding: 5px 10px;
    }
    .btn-add:hover { background-color: #0056b3; }
    .btn-edit:hover { background-color: #138496; }
    .btn-delete:hover { background-color: #b02a37; }
    .main-content {
      margin-left: 260px;
      padding: 20px;
    }
  </style>

</head>

<body>
    <?php include 'sidebar.php' ?>

   <div class="main-content">
    <div class="container py-4">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <span>API List</span>
          <div class="d-flex align-items-center">
            <input type="text" class="form-control me-2" placeholder="Search API..." style="width:250px;">
            <a href="add-api.php" class="btn btn-add btn-sm"><i class="bi bi-plus-lg"></i> Add New API</a>
          </div>
        </div>

        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-bordered text-center align-middle">
              <thead>
                <tr>
                  <th>#</th>
                  <th>API Name</th>
                  <th>Provider</th>
                  <th>webhook URL</th>
                  <th>Status</th>
                  <th>Created Date</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php
                include 'db.php';
                $query = "SELECT * FROM whatsapp_apis ORDER BY id DESC";
                $result = mysqli_query($conn, $query);

                if (mysqli_num_rows($result) > 0) {
                    $i = 1;
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                                <td>{$i}</td>
                                <td>{$row['api_name']}</td>
                                <td>{$row['provider_name']}</td>
                                <td>{$row['webhook_url']}</td>
                                <td><span class='badge " . 
                                    ($row['status'] == 'Active' ? 'bg-success' : 'bg-danger') . 
                                "'>{$row['status']}</span></td>
                                <td>{$row['created_date']}</td>
                                <td>
                                    <a href='edit-api.php?id={$row['id']}' class='btn btn-edit btn-sm'>
                                        <i class='fa fa-edit'></i>
                                    </a>
                                    <a href='delete-api.php?id={$row['id']}' class='btn btn-delete btn-sm' 
                                      onclick=\"return confirm('Are you sure you want to delete this API?');\">
                                        <i class='fa fa-trash'></i>
                                    </a>
                                </td>
                              </tr>";
                        $i++;
                    }
                } else {
                    echo "<tr><td colspan='7' class='text-center text-muted'>No APIs found</td></tr>";
                }
                ?>
                </tbody>

            </table>
          </div>
        </div>
      </div>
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