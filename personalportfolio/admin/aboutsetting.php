<?php
session_start();

// 1. Check if the user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit();
}

// 2. Connect to the database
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
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_about'])) {
    
    // Sanitize text inputs
    $greeting = mysqli_real_escape_string($conn, $_POST['greeting']);
    $p1 = mysqli_real_escape_string($conn, $_POST['paragraph_1']);
    $p2 = mysqli_real_escape_string($conn, $_POST['paragraph_2']);
    $p3 = mysqli_real_escape_string($conn, $_POST['paragraph_3']);
    $fb = mysqli_real_escape_string($conn, $_POST['social_facebook']);
    $ig = mysqli_real_escape_string($conn, $_POST['social_instagram']);
    $li = mysqli_real_escape_string($conn, $_POST['social_linkedin']);
    $gh = mysqli_real_escape_string($conn, $_POST['social_github']);

    $image_update_sql = "";
    $target_dir = "uploads/";
    
    // Create uploads folder if it doesn't exist
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Handle Background Image Upload
    if (!empty($_FILES["bg_image"]["name"])) {
        $bg_filename = "about_bg_" . time() . "_" . basename($_FILES["bg_image"]["name"]);
        $bg_target = $target_dir . $bg_filename;
        if (move_uploaded_file($_FILES["bg_image"]["tmp_name"], $bg_target)) {
            $image_update_sql .= ", bg_image = '$bg_target'";
        }
    }

    // Handle Side Image Upload
    if (!empty($_FILES["side_image"]["name"])) {
        $side_filename = "about_side_" . time() . "_" . basename($_FILES["side_image"]["name"]);
        $side_target = $target_dir . $side_filename;
        if (move_uploaded_file($_FILES["side_image"]["tmp_name"], $side_target)) {
            $image_update_sql .= ", side_image = '$side_target'";
        }
    }

    // Execute Update
    $sql = "UPDATE aboutsetting SET 
            greeting = '$greeting', 
            paragraph_1 = '$p1', 
            paragraph_2 = '$p2', 
            paragraph_3 = '$p3', 
            social_facebook = '$fb', 
            social_instagram = '$ig', 
            social_linkedin = '$li', 
            social_github = '$gh' 
            $image_update_sql
            WHERE id = 1";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['success_message'] = "About Me settings saved successfully!";
    } else {
        $_SESSION['error_message'] = "Error saving data: " . mysqli_error($conn);
    }

    header("Location: aboutsetting.php");
    exit();
}

// 4. Fetch Current Settings to pre-fill the form
$current = [];
$result = $conn->query("SELECT * FROM aboutsetting WHERE id = 1");
if ($result && $result->num_rows > 0) {
    $current = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Settings - Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --bg-color: #f8fafc;
            --card-bg: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --input-bg: #f1f5f9;
        }

        body { font-family: 'Poppins', sans-serif; background-color: var(--bg-color); color: var(--text-main); margin: 0; padding: 0; }
        .main-content { margin-left: 260px; padding: 90px 40px 40px 40px; }
        .page-header { margin-bottom: 35px; }
        .page-header h1 { margin: 0 0 8px 0; font-size: 26px; font-weight: 600; }
        .page-header p { color: var(--text-muted); margin: 0; font-size: 14px; }

        .settings-card { 
            background: var(--card-bg); padding: 35px; border-radius: 16px; 
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); border: 1px solid var(--border-color);
            max-width: 900px; 
        }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
        .full-width { grid-column: span 2; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 500; margin-bottom: 8px; font-size: 14px; color: var(--text-main); }

        .form-control { 
            width: 100%; padding: 12px 16px; background-color: var(--input-bg);
            border: 1px solid transparent; border-radius: 8px; font-size: 14px; 
            font-family: 'Poppins', sans-serif; color: var(--text-main);
            box-sizing: border-box; transition: all 0.2s ease; 
        }
        textarea.form-control { resize: vertical; min-height: 100px; }
        .form-control:focus { border-color: var(--primary); background-color: #ffffff; outline: none; box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15); }
        input[type="file"].form-control { padding: 9px 16px; cursor: pointer; color: var(--text-muted); }

        .btn-save { 
            background-color: var(--primary); color: white; border: none; padding: 12px 28px; 
            border-radius: 8px; font-size: 14px; font-weight: 500; cursor: pointer; 
            transition: all 0.2s ease; font-family: 'Poppins', sans-serif; margin-top: 10px; 
        }
        .btn-save:hover { background-color: var(--primary-hover); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2); }
        
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 24px; font-size: 14px; font-weight: 500; }
        .alert-success { background-color: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error { background-color: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

        .image-preview { margin-top: 12px; padding: 10px; border: 1px dashed #cbd5e1; border-radius: 8px; display: inline-block; background: #f8fafc; }
        .image-preview img { max-height: 60px; display: block; border-radius: 4px; }
        
        .section-title { font-size: 18px; font-weight: 600; margin: 30px 0 15px 0; color: var(--primary); border-bottom: 1px solid var(--border-color); padding-bottom: 10px;}
    </style>
</head>
<body>

    <?php include 'header.php'; ?>
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="page-header">
            <h1>About Settings</h1>
            <p>Update your personal information, descriptions, and social links.</p>
        </div>

        <div class="settings-card">
            <?php if (!empty($success_message)): ?><div class="alert alert-success"><?php echo $success_message; ?></div><?php endif; ?>
            <?php if (!empty($error_message)): ?><div class="alert alert-error"><?php echo $error_message; ?></div><?php endif; ?>

            <form action="aboutsetting.php" method="POST" enctype="multipart/form-data">
                
                <h3 class="section-title" style="margin-top: 0;">Text & Content</h3>
                <div class="form-group full-width">
                    <label for="greeting">Greeting / Main Heading</label>
                    <input type="text" id="greeting" name="greeting" class="form-control" value="<?php echo htmlspecialchars($current['greeting'] ?? '', ENT_QUOTES); ?>">
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="paragraph_1">Paragraph 1 (Intro/Education)</label>
                        <textarea id="paragraph_1" name="paragraph_1" class="form-control"><?php echo htmlspecialchars($current['paragraph_1'] ?? ''); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="paragraph_2">Paragraph 2 (Skills/Hobbies)</label>
                        <textarea id="paragraph_2" name="paragraph_2" class="form-control"><?php echo htmlspecialchars($current['paragraph_2'] ?? ''); ?></textarea>
                    </div>
                </div>

                <div class="form-group full-width">
                    <label for="paragraph_3">Paragraph 3 (Goals)</label>
                    <textarea id="paragraph_3" name="paragraph_3" class="form-control" style="min-height: 70px;"><?php echo htmlspecialchars($current['paragraph_3'] ?? ''); ?></textarea>
                </div>

                <h3 class="section-title">Images</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="bg_image">Background Image</label>
                        <input type="file" id="bg_image" name="bg_image" class="form-control" accept="image/*">
                        <?php if (!empty($current['bg_image']) && file_exists($current['bg_image'])): ?>
                            <div class="image-preview"><img src="<?php echo htmlspecialchars($current['bg_image']); ?>"></div>
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="side_image">Side Profile/Tech Image</label>
                        <input type="file" id="side_image" name="side_image" class="form-control" accept="image/*">
                        <?php if (!empty($current['side_image']) && file_exists($current['side_image'])): ?>
                            <div class="image-preview"><img src="<?php echo htmlspecialchars($current['side_image']); ?>"></div>
                        <?php endif; ?>
                    </div>
                </div>

                <h3 class="section-title">Social Links</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="social_facebook">Facebook URL</label>
                        <input type="url" id="social_facebook" name="social_facebook" class="form-control" value="<?php echo htmlspecialchars($current['social_facebook'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="social_instagram">Instagram URL</label>
                        <input type="url" id="social_instagram" name="social_instagram" class="form-control" value="<?php echo htmlspecialchars($current['social_instagram'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="social_linkedin">LinkedIn URL</label>
                        <input type="url" id="social_linkedin" name="social_linkedin" class="form-control" value="<?php echo htmlspecialchars($current['social_linkedin'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="social_github">GitHub URL</label>
                        <input type="url" id="social_github" name="social_github" class="form-control" value="<?php echo htmlspecialchars($current['social_github'] ?? ''); ?>">
                    </div>
                </div>

                <button type="submit" name="save_about" class="btn-save">Save Settings</button>
                
            </form>
        </div>
    </div>

</body>
</html>