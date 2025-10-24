<?php
session_start();
include 'db.php';

// Check if provider is logged in
if (!isset($_SESSION['provider_id'])) {
    header("Location: login.php");
    exit;
}

$provider_id = $_SESSION['provider_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $template_name = mysqli_real_escape_string($conn, $_POST['template_name']);
    $template_category = $_POST['template_category'];
    $language = $_POST['language'];
    $header_type = $_POST['header_type'];
    $header_text = mysqli_real_escape_string($conn, $_POST['header_text']);
    $body_content = mysqli_real_escape_string($conn, $_POST['body_content']);
    $status = $_POST['status'];
    $created_date = $_POST['created_date'];

    // Handle header media file
    $header_media_path = NULL;
    if (isset($_FILES['header_media']) && $_FILES['header_media']['error'] == 0) {
        $upload_dir = 'uploads/templates/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $file_name = time() . '_' . basename($_FILES['header_media']['name']);
        $target_file = $upload_dir . $file_name;

        if (move_uploaded_file($_FILES['header_media']['tmp_name'], $target_file)) {
            $header_media_path = $target_file;
        }
    }

    // Insert into templates table
    $insert_template = "INSERT INTO templates 
        (provider_id, template_name, template_category, language, header_type, header_text, header_media, body_content, status, created_date)
        VALUES ('$provider_id', '$template_name', '$template_category', '$language', '$header_type', '$header_text', '$header_media_path', '$body_content', '$status', '$created_date')";

    if (mysqli_query($conn, $insert_template)) {
        $template_id = mysqli_insert_id($conn);

        // Insert dynamic buttons
        if (!empty($_POST['buttons'])) {
            foreach ($_POST['buttons'] as $button_text) {
                $btn = mysqli_real_escape_string($conn, $button_text);
                if (!empty($btn)) {
                    $insert_button = "INSERT INTO template_buttons (template_id, button_text) VALUES ('$template_id', '$btn')";
                    mysqli_query($conn, $insert_button);
                }
            }
        }

        echo "<script>alert('Template added successfully!'); window.location='view-templates.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error: ".mysqli_error($conn)."'); window.history.back();</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Template | WhatsApp CRM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Poppins', sans-serif;
        }

        .main-content {
            margin-left: 260px;
            padding: 30px;
            min-height: 100vh;
        }

        .form-card {
            background: #fff;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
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
                        <h4 class="form-title text-center">Add New Template</h4>

                        <!-- enctype needed for file upload -->
                        <form action="" method="POST" enctype="multipart/form-data">

                            <!-- Template Name -->
                            <div class="mb-3">
                                <label class="form-label">Template Name</label>
                                <input type="text" class="form-control" name="template_name"
                                    placeholder="Enter template name" required>
                            </div>



                            <!-- Template Type -->
                            <div class="mb-3">
                                <label class="form-label">Template Category</label>
                                <select class="form-select" name="template_category" required>
                                    <option value="">Select Category</option>
                                    <option value="Transactional">Transactional</option>
                                    <option value="Marketing">Marketing</option>
                                    <option value="OTP">OTP</option>
                                    <option value="Quick Reply">Quick Reply</option>
                                </select>
                            </div>

                            <!-- Language -->
                            <div class="mb-3">
                                <label class="form-label">Language</label>
                                <select class="form-select" name="language" required>
                                    <option value="">Select Language</option>
                                    <option value="en_US">English (US)</option>
                                    <option value="hi_IN">Hindi</option>
                                    <option value="es_ES">Spanish</option>
                                    <!-- Add more languages as needed -->
                                </select>
                            </div>

                            <!-- Header Type -->
                            <div class="mb-3">
                                <label class="form-label">Header Type</label>
                                <select class="form-select" name="header_type" required>
                                    <option value="">Select Header Type</option>
                                    <option value="Text">Text</option>
                                    <option value="Media">Media (Image/Video/Document)</option>
                                </select>
                            </div>

                            <!-- Header Content -->
                            <div class="mb-3">
                                <label class="form-label">Header Content</label>
                                <input type="text" class="form-control" name="header_text"
                                    placeholder="Enter header text" required>
                                <input type="file" class="form-control mt-2" name="header_media"
                                    accept="image/*,video/*,application/pdf">
                            </div>

                            <!-- Body / Message Content -->
                            <div class="mb-3">
                                <label class="form-label">Body Content</label>
                                <textarea class="form-control" name="body_content" rows="5"
                                    placeholder="Enter message body with placeholders if needed" required></textarea>
                            </div>

                            <!-- Buttons / Quick Replies (Dynamic) -->
                            <div class="mb-3">
                                <label class="form-label">Buttons / Quick Replies</label>
                                <div id="button-container">
                                    <div class="input-group mb-2">
                                        <input type="text" name="buttons[]" class="form-control"
                                            placeholder="Button text or link">
                                        <button class="btn btn-danger remove-btn" type="button">Remove</button>
                                    </div>
                                </div>
                                <button type="button" id="add-button" class="btn btn-secondary btn-sm">Add Another
                                    Button/Link</button>
                            </div>


                            <!-- Status & Date -->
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

                            <!-- Submit -->
                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-primary px-4">Add Template</button>
                                <a href="view-templates.php" class="btn btn-secondary px-4 ms-2">Cancel</a>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Dynamic add/remove button fields
        const addBtn = document.getElementById('add-button');
        const container = document.getElementById('button-container');

        addBtn.addEventListener('click', () => {
            const div = document.createElement('div');
            div.className = 'input-group mb-2';
            div.innerHTML = `
        <input type="text" name="buttons[]" class="form-control" placeholder="Button text or link">
        <button class="btn btn-danger remove-btn" type="button">Remove</button>
      `;
            container.appendChild(div);
        });

        container.addEventListener('click', e => {
            if (e.target.classList.contains('remove-btn')) {
                e.target.parentElement.remove();
            }
        });
    </script>
</body>

</html>