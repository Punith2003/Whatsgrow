<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Auto Chats | WhatsApp CRM</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="css/style.css">

  <style>
    body {
      background-color: #f4f6f9;
      font-family: 'Poppins', sans-serif;
    }

    .main-content {
      margin-left: 260px;
      padding: 20px;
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
    .btn-add:hover { background-color: #0056b3; }

    .btn-edit {
      background-color: #17a2b8;
      color: white;
      border-radius: 5px;
      padding: 5px 10px;
    }
    .btn-edit:hover { background-color: #138496; }

    .btn-delete {
      background-color: #dc3545;
      color: white;
      border-radius: 5px;
      padding: 5px 10px;
    }
    .btn-delete:hover { background-color: #b02a37; }
  </style>
</head>

<body>
  <?php include 'sidebar.php'; ?>

  <div class="main-content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <span>Auto Chats List</span>
          <a href="add-auto-chat.php" class="btn btn-add btn-sm"><i class="bi bi-plus-lg"></i> Add New Auto Chat</a>
        </div>

        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-bordered text-center align-middle">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Chat Name</th>
                  <th>Trigger Keyword</th>
                  <th>Response Message</th>
                  <th>Status</th>
                  <th>Created Date</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <!-- Example Data -->
                <tr>
                  <td>1</td>
                  <td>Welcome Chat</td>
                  <td>hello</td>
                  <td>Hello! How can I help you today?</td>
                  <td><span class="badge bg-success">Active</span></td>
                  <td>2025-10-22</td>
                  <td>
                    <a href="edit-auto-chat.php?id=1" class="btn btn-edit btn-sm"><i class="bi bi-pencil-square"></i></a>
                    <a href="delete-auto-chat.php?id=1" class="btn btn-delete btn-sm" onclick="return confirm('Are you sure?');"><i class="bi bi-trash"></i></a>
                  </td>
                </tr>
                <tr>
                  <td>2</td>
                  <td>Goodbye Chat</td>
                  <td>bye</td>
                  <td>Goodbye! Have a nice day!</td>
                  <td><span class="badge bg-danger">Inactive</span></td>
                  <td>2025-10-15</td>
                  <td>
                    <a href="edit-auto-chat.php?id=2" class="btn btn-edit btn-sm"><i class="bi bi-pencil-square"></i></a>
                    <a href="delete-auto-chat.php?id=2" class="btn btn-delete btn-sm" onclick="return confirm('Are you sure?');"><i class="bi bi-trash"></i></a>
                  </td>
                </tr>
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
