<?php
session_start();

// 1. Check if logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit();
}

// 2. Connect to database
require_once '../db.php'; 

$success_message = "";
$error_message = "";

if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}

if (isset($_SESSION['error_message'])) {
    $error_message = $_SESSION['error_message'];
    unset($_SESSION['error_message']);
}

// 3. Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_hero'])) {
    
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $main_title = mysqli_real_escape_string($conn, $_POST['main_title']);
    $user_name = mysqli_real_escape_string($conn, $_POST['user_name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $btn_text = mysqli_real_escape_string($conn, $_POST['btn_text']);
    
    $image_update_sql = "";
    $target_dir = "uploads/";
    
    // Create uploads folder if it doesn't exist
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Handle Profile Image Upload
    if (!empty($_FILES["profile_image"]["name"])) {
        $profile_filename = "profile_" . time() . "_" . basename($_FILES["profile_image"]["name"]);
        $profile_target = $target_dir . $profile_filename;
        if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $profile_target)) {
            $image_update_sql .= ", profile_image = '$profile_target'";
        }
    }

    // Handle Background Image Upload
    if (!empty($_FILES["bg_image"]["name"])) {
        $bg_filename = "bg_" . time() . "_" . basename($_FILES["bg_image"]["name"]);
        $bg_target = $target_dir . $bg_filename;
        if (move_uploaded_file($_FILES["bg_image"]["tmp_name"], $bg_target)) {
            $image_update_sql .= ", bg_image = '$bg_target'";
        }
    }
    
    // Update Database
    $sql = "UPDATE herosetting SET 
            main_title = '$main_title', 
            user_name = '$user_name', 
            description = '$description', 
            btn_text = '$btn_text' 
            $image_update_sql
            WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['success_message'] = "Hero section settings saved successfully!";
    } else {
        $_SESSION['error_message'] = "Error saving data: " . mysqli_error($conn);
    }

    header("Location: herosetting.php");
    exit();
}

// Fetch current data to display in inputs
$current_data = [];
$fetch_sql = "SELECT * FROM herosetting WHERE id = 1";
$result = mysqli_query($conn, $fetch_sql);
if ($result && mysqli_num_rows($result) > 0) {
    $current_data = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hero Settings - Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f7f6; margin: 0; padding: 0; }
        .main-content { margin-left: 260px; padding: 100px 40px 40px 40px; }
        .welcome-header { margin-bottom: 30px; }
        .welcome-header h1 { color: #183760; margin: 0 0 5px 0; font-size: 24px; }
        .welcome-header p { color: #666; margin: 0; font-size: 14px; }
        .form-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.04); border-top: 3px solid #4f46e5; max-width: 700px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 500; color: #183760; margin-bottom: 8px; font-size: 14px; }
        .form-group input[type="text"], .form-group input[type="file"], .form-group textarea { width: 100%; padding: 10px 15px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px; font-family: 'Poppins', sans-serif; box-sizing: border-box; transition: border-color 0.3s; }
        .form-group input[type="file"] { padding: 8px 10px; background-color: #f9f9f9; cursor: pointer; }
        .form-group textarea { resize: vertical; min-height: 100px; }
        .btn-save { background-color: #4f46e5; color: white; border: none; padding: 12px 25px; border-radius: 6px; font-size: 15px; font-weight: 500; cursor: pointer; transition: background-color 0.3s; width: 100%; }
        .btn-save:hover { background-color: #3b33d6; }
        .success-msg { background-color: #d4edda; color: #155724; padding: 10px 15px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; border-left: 4px solid #28a745; }
        .error-msg { background-color: #f8d7da; color: #721c24; padding: 10px 15px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; border-left: 4px solid #dc3545; }
        .form-row { display: flex; gap: 20px; }
        .form-row .form-group { flex: 1; }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="welcome-header">
            <h1>Hero Section Settings</h1>
            <p>Update the main banner of your portfolio.</p>
        </div>

        <div class="form-container">
            <?php if (!empty($success_message)): ?>
                <div class="success-msg"><?php echo $success_message; ?></div>
            <?php endif; ?>

            <?php if (!empty($error_message)): ?>
                <div class="error-msg"><?php echo $error_message; ?></div>
            <?php endif; ?>

            <form action="herosetting.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="1"> 

                <div class="form-row">
                    <div class="form-group">
                        <label for="profile_image">Profile Image</label>
                        <input type="file" id="profile_image" name="profile_image" accept="image/*">
                    </div>

                    <div class="form-group">
                        <label for="bg_image">Background Image</label>
                        <input type="file" id="bg_image" name="bg_image" accept="image/*">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="main_title">Main Title</label>
                        <input type="text" id="main_title" name="main_title" value="<?php echo htmlspecialchars($current_data['main_title'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="user_name">User Name</label>
                        <input type="text" id="user_name" name="user_name" value="<?php echo htmlspecialchars($current_data['user_name'] ?? ''); ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" required><?php echo htmlspecialchars($current_data['description'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="btn_text">Call to Action Button Text</label>
                    <input type="text" id="btn_text" name="btn_text" value="<?php echo htmlspecialchars($current_data['btn_text'] ?? ''); ?>" required>
                </div>

                <button type="submit" name="save_hero" class="btn-save">Save Hero Settings</button>
            </form>
        </div>
    </div>

</body>
</html>