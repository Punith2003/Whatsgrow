<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Auto Chat | WhatsApp CRM</title>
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
      margin-left: 260px;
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

  <div class="main-content">
    <div class="container-fluid">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="form-card">
            <h4 class="form-title text-center">Add New Auto Chat</h4>
            <form action="insert-auto-chat.php" method="POST">

              <div class="mb-3">
                <label class="form-label">Chat Name</label>
                <input type="text" class="form-control" name="chat_name" placeholder="Enter chat name" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Trigger Keyword</label>
                <input type="text" class="form-control" name="trigger_keyword" placeholder="Enter trigger keyword" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Response Message</label>
                <textarea class="form-control" name="response_message" rows="4" placeholder="Enter response message..." required></textarea>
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
                <button type="submit" class="btn btn-primary px-4">Add Auto Chat</button>
                <a href="view-auto-chat.php" class="btn btn-secondary px-4 ms-2">Cancel</a>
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
