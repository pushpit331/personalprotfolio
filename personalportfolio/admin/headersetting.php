<?php
session_start();

// 1. Check if the user is actually logged in.
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit();
}

// 2. Connect to the database
require_once '../db.php';

// 3. Handle database setup
$success_message = "";
$error_message = "";
$table_ready = false;

if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}

if (isset($_SESSION['error_message'])) {
    $error_message = $_SESSION['error_message'];
    unset($_SESSION['error_message']);
}

try {
    $create_table = "
        CREATE TABLE IF NOT EXISTS headersetting (
            id INT PRIMARY KEY,
            logo_image VARCHAR(255) NOT NULL DEFAULT '',
            text VARCHAR(255) NOT NULL DEFAULT 'Pushpit Portfolio'
        )
    ";

    if ($conn->query($create_table)) {
        // FIXED: Added 'IGNORE' so it doesn't crash on subsequent page loads due to duplicate ID 1
        $conn->query("INSERT IGNORE INTO headersetting (id, logo_image, text) VALUES (1, '', 'Pushpit Portfolio')");
        $table_ready = true;
    }
} catch (mysqli_sql_exception $e) {
    $error_message = "Header settings table could not be created. Check database permissions.";
}

// 4. Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_header'])) {
    $header_text = trim($_POST['header_text'] ?? '');

    if (!$table_ready) {
        $error_message = "Header settings are not ready. Please try again.";
    } elseif ($header_text === '') {
        $error_message = "Header text is required.";
    }

    // Default update query only updates text if no new image is uploaded.
    $query = "UPDATE headersetting SET text = ? WHERE id = 1";
    $types = "s";
    $params = [$header_text];

    // Handle file upload if a file was provided.
    if (empty($error_message) && isset($_FILES['header_image']) && $_FILES['header_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';

        if (!is_dir($upload_dir) && !mkdir($upload_dir, 0755, true)) {
            $error_message = "Failed to create upload directory. Check server permissions.";
        }

        if (empty($error_message)) {
            $file_info = pathinfo($_FILES['header_image']['name']);
            $file_extension = strtolower($file_info['extension'] ?? '');
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];

            if (in_array($file_extension, $allowed_types, true)) {
                $new_filename = "logo_" . time() . "." . $file_extension;
                $target_file = $upload_dir . $new_filename;

                if (move_uploaded_file($_FILES['header_image']['tmp_name'], $target_file)) {
                    $query = "UPDATE headersetting SET logo_image = ?, text = ? WHERE id = 1";
                    $types = "ss";
                    $params = [$target_file, $header_text];
                } else {
                    $error_message = "Failed to move uploaded file. Check folder permissions.";
                }
            } else {
                $error_message = "Invalid file type. Only JPG, PNG, GIF, WEBP, and SVG are allowed.";
            }
        }
    }

    if (empty($error_message)) {
        $stmt = $conn->prepare($query);

        if ($stmt) {
            if ($types === "ss") {
                $stmt->bind_param("ss", $params[0], $params[1]);
            } else {
                $stmt->bind_param("s", $params[0]);
            }

            if ($stmt->execute()) {
                $success_message = "Settings saved successfully!";
            } else {
                $error_message = "Database error: " . $stmt->error;
            }

            $stmt->close();
        } else {
            $error_message = "Failed to prepare database statement.";
        }
    }

    if (!empty($success_message)) {
        $_SESSION['success_message'] = $success_message;
    }

    if (!empty($error_message)) {
        $_SESSION['error_message'] = $error_message;
    }

    header("Location: headersetting.php");
    exit();
}

// 5. Fetch Current Settings
$current_text = "";
$current_logo = "";

if ($table_ready) {
    try {
        $result = $conn->query("SELECT logo_image, text FROM headersetting WHERE id = 1");

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $current_text = $row['text'];
            $current_logo = $row['logo_image'];
        }
    } catch (mysqli_sql_exception $e) {
        $error_message = "Header settings could not be loaded.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Header Settings - Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        /* --- DASHBOARD STYLING (Cupertino Ultra-Minimal) --- */
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #f5f5f7; /* Apple's signature light gray */
            color: #1d1d1f;
            margin: 0;
            padding: 0;
            -webkit-font-smoothing: antialiased;
        }

        .main-content {
            margin-left: 260px;
            padding: 80px 60px 60px 60px;
            max-width: 900px;
        }

        /* Clean Header */
        .page-header {
            margin-bottom: 40px;
        }
        
        .page-header h1 {
            color: #1d1d1f;
            margin: 0 0 6px 0;
            font-size: 34px;
            font-weight: 600;
            letter-spacing: -0.8px;
        }
        
        .page-header p {
            color: #86868b; /* Soft gray for secondary text */
            margin: 0;
            font-size: 16px;
            font-weight: 400;
            letter-spacing: -0.2px;
        }

        /* The Premium Card */
        .settings-card {
            background: #ffffff;
            padding: 45px;
            border-radius: 24px; /* Very soft, large corners */
            /* Extremely soft, diffuse shadow */
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.04), 0 1px 2px rgba(0, 0, 0, 0.02);
            border: 1px solid rgba(0, 0, 0, 0.02);
            max-width: 600px;
        }

        .form-group { 
            margin-bottom: 28px; 
        }
        
        .form-group label {
            display: block;
            font-weight: 500;
            margin-bottom: 10px;
            font-size: 14px;
            color: #1d1d1f;
        }

        /* Premium Inputs */
        .form-control {
            width: 100%;
            padding: 16px 18px;
            background-color: #f5f5f7; /* Gray inputs, white card */
            border: 2px solid transparent; /* Transparent border for smooth transitions */
            border-radius: 14px;
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            color: #1d1d1f;
            box-sizing: border-box;
            transition: all 0.25s ease;
        }

        .form-control:focus {
            outline: none;
            background-color: #ffffff;
            border-color: #0071e3; /* Crisp Apple Blue */
            box-shadow: 0 0 0 4px rgba(0, 113, 227, 0.15); /* Soft focus ring */
        }

        input[type="file"].form-control {
            padding: 13px 16px;
            cursor: pointer;
            color: #86868b;
        }

        /* Pill-Shaped Button */
        .btn-save {
            background-color: #0071e3; 
            color: #ffffff;
            border: none;
            padding: 14px 32px;
            border-radius: 30px; /* Fully rounded pill shape */
            font-size: 15px;
            font-weight: 500;
            letter-spacing: -0.2px;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: 'Inter', sans-serif;
            margin-top: 10px;
        }

        .btn-save:hover {
            background-color: #0077ed;
            transform: scale(1.02); /* Very subtle size bump instead of shadow */
        }
        
        .btn-save:active {
            transform: scale(0.98);
        }

        /* Clean Alerts */
        .alert {
            padding: 16px 20px;
            border-radius: 14px;
            margin-bottom: 30px;
            font-size: 14px;
            font-weight: 500;
            letter-spacing: -0.1px;
        }
        
        .alert-success { 
            background-color: #e5f6eb; 
            color: #0c6b37; 
        }
        
        .alert-error { 
            background-color: #fcebeb; 
            color: #bf2121; 
        }

        /* Logo Preview Styling */
        .current-logo-preview {
            margin-top: 16px;
            padding: 24px;
            border-radius: 14px;
            display: inline-block;
            background: #f5f5f7; 
            text-align: center;
        }
        
        .current-logo-preview span { 
            display: block; 
            margin: 0 0 12px 0; 
            font-size: 12px; 
            color: #86868b; 
            font-weight: 500; 
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .current-logo-preview img { 
            max-height: 70px; 
            display: block; 
            border-radius: 10px; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
            margin: 0 auto;
        }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="page-header">
            <h1>Header Settings</h1>
            <p>Update your website's logo and title text.</p>
        </div>

        <div class="settings-card">
            <?php if (!empty($success_message)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success_message, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <?php if (!empty($error_message)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <form action="headersetting.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="header_image">Logo Image</label>
                    <input type="file" id="header_image" name="header_image" class="form-control" accept="image/*">

                    <?php if (!empty($current_logo) && file_exists($current_logo)): ?>
                        <div class="current-logo-preview">
                            <span>Current Logo</span>
                            <img src="<?php echo htmlspecialchars($current_logo, ENT_QUOTES, 'UTF-8'); ?>" alt="Current Logo">
                        </div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="header_text">Header Title</label>
                    <input type="text" id="header_text" name="header_text" class="form-control" placeholder="e.g., My Portfolio" value="<?php echo htmlspecialchars($current_text, ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <button type="submit" name="save_header" class="btn-save">Save Settings</button>
            </form>
        </div>
    </div>

</body>
</html>