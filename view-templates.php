<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Templates | WhatsApp CRM</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">

  <style>
    body { background-color: #f4f6f9; font-family: 'Poppins', sans-serif; }
    .main-content { margin-left: 260px; padding: 30px; min-height: 100vh; }
    .card { border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.1); }
    .card-header { background: linear-gradient(to right, #007bff, #00b4d8); color: #fff; font-weight: 600; }
    .btn-sm { border-radius: 5px; padding: 5px 10px; }
    .btn-edit { background-color: #17a2b8; color: white; }
    .btn-edit:hover { background-color: #138496; }
    .btn-delete { background-color: #dc3545; color: white; }
    .btn-delete:hover { background-color: #b02a37; }
    .btn-add { background-color: #007bff; color: white; border-radius: 6px; }
    .btn-add:hover { background-color: #0056b3; }
    .table thead { background-color: #f1f1f1; }
    .table img { max-width: 80px; border-radius: 5px; }
  </style>
</head>
<body>
  <?php include 'sidebar.php'; ?>

  <div class="main-content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <span>WhatsApp Templates</span>
          <a href="add-template.php" class="btn btn-add btn-sm">
            <i class="fa fa-plus"></i> Add New Template
          </a>
        </div>

        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-bordered align-middle text-center">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Name</th>
                  <th>Category</th>
                  <th>Language</th>
                  <th>Header</th>
                  <th>Body</th>
                  <th>Buttons / Links</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <!-- Example Row -->
                <tr>
                  <td>1</td>
                  <td>OTP Verification</td>
                  <td>OTP</td>
                  <td>en_US</td>
                  <td>
                    Text: Your OTP is {{1}}
                  </td>
                  <td>Please use the above OTP to verify your account.</td>
                  <td>
                    <span class="badge bg-info">Verify</span>
                    <span class="badge bg-info">Help</span>
                  </td>
                  <td><span class="badge bg-success">Active</span></td>
                  <td>
                    <a href="edit-template.php?id=1" class="btn btn-edit btn-sm"><i class="fa fa-pencil"></i></a>
                    <a href="delete-template.php?id=1" class="btn btn-delete btn-sm" onclick="return confirm('Are you sure?');">
                      <i class="fa fa-trash"></i>
                    </a>
                  </td>
                </tr>

                <tr>
                  <td>2</td>
                  <td>Promo Offer</td>
                  <td>Marketing</td>
                  <td>en_US</td>
                  <td>
                    <img src="uploads/templates/promo.jpg" alt="Header Media">
                  </td>
                  <td>Check out our latest offers!</td>
                  <td>
                    <span class="badge bg-info">Shop Now</span>
                  </td>
                  <td><span class="badge bg-success">Active</span></td>
                  <td>
                    <a href="edit-template.php?id=2" class="btn btn-edit btn-sm"><i class="fa fa-pencil"></i></a>
                    <a href="delete-template.php?id=2" class="btn btn-delete btn-sm" onclick="return confirm('Are you sure?');">
                      <i class="fa fa-trash"></i>
                    </a>
                  </td>
                </tr>
                <!-- End Example Row -->
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
