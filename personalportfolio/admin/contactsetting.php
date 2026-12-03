<?php
session_start();

// 1. Check if the user is actually logged in.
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
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_contact'])) {
    
    // Sanitize text inputs
    $section_title = trim($_POST['section_title'] ?? '');
    $subtitle = trim($_POST['subtitle'] ?? '');
    $email_address = trim($_POST['email_address'] ?? '');
    $phone_number = trim($_POST['phone_number'] ?? '');
    $address_text = trim($_POST['address_text'] ?? '');

    // Prepare Update Query
    $query = "UPDATE contactsetting SET 
                section_title=?, subtitle=?, email_address=?, phone_number=?, 
                address_text=?
              WHERE id=1";
              
    if ($stmt = $conn->prepare($query)) {
        $stmt->bind_param("sssss", $section_title, $subtitle, $email_address, $phone_number, $address_text);
        
        if ($stmt->execute()) {
            $success_message = "Contact settings saved successfully!";
        } else {
            $error_message = "Database error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $error_message = "Failed to prepare database statement.";
    }

    if (!empty($success_message)) {
        $_SESSION['success_message'] = $success_message;
    }

    if (!empty($error_message)) {
        $_SESSION['error_message'] = $error_message;
    }

    header("Location: contactsetting.php");
    exit();
}

// 4. Fetch Current Settings to pre-fill the form
$current = [];
$result = $conn->query("SELECT * FROM contactsetting WHERE id = 1");
if ($result && $result->num_rows > 0) {
    $current = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Settings - Admin Dashboard</title>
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

        /* Form Grid System for clean layout */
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
        textarea.form-control { resize: vertical; min-height: 80px; }
        .form-control:focus { border-color: var(--primary); background-color: #ffffff; outline: none; box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15); }

        .btn-save { 
            background-color: var(--primary); color: white; border: none; padding: 12px 28px; 
            border-radius: 8px; font-size: 14px; font-weight: 500; cursor: pointer; 
            transition: all 0.2s ease; font-family: 'Poppins', sans-serif; margin-top: 10px; 
        }
        .btn-save:hover { background-color: var(--primary-hover); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2); }
        
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 24px; font-size: 14px; font-weight: 500; }
        .alert-success { background-color: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error { background-color: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
        
        .section-title { font-size: 18px; font-weight: 600; margin: 30px 0 15px 0; color: var(--primary); border-bottom: 1px solid var(--border-color); padding-bottom: 10px;}
    </style>
</head>
<body>

    <?php include 'header.php'; ?>
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="page-header">
            <h1>Contact Settings</h1>
            <p>Update your contact information and form details.</p>
        </div>

        <div class="settings-card">
            <?php if (!empty($success_message)): ?><div class="alert alert-success"><?php echo $success_message; ?></div><?php endif; ?>
            <?php if (!empty($error_message)): ?><div class="alert alert-error"><?php echo $error_message; ?></div><?php endif; ?>

            <form action="contactsetting.php" method="POST">
                
                <h3 class="section-title" style="margin-top: 0;">Section Headers</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="section_title">Main Title</label>
                        <input type="text" id="section_title" name="section_title" class="form-control" value="<?php echo htmlspecialchars($current['section_title'] ?? '', ENT_QUOTES); ?>">
                    </div>
                    <div class="form-group">
                        <label for="subtitle">Subtitle</label>
                        <input type="text" id="subtitle" name="subtitle" class="form-control" value="<?php echo htmlspecialchars($current['subtitle'] ?? '', ENT_QUOTES); ?>">
                    </div>
                </div>

                <h3 class="section-title">Contact Details</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="email_address">Email Address</label>
                        <input type="email" id="email_address" name="email_address" class="form-control" value="<?php echo htmlspecialchars($current['email_address'] ?? '', ENT_QUOTES); ?>">
                    </div>
                    <div class="form-group">
                        <label for="phone_number">Phone Number</label>
                        <input type="text" id="phone_number" name="phone_number" class="form-control" value="<?php echo htmlspecialchars($current['phone_number'] ?? '', ENT_QUOTES); ?>">
                    </div>
                    <div class="form-group full-width">
                        <label for="address_text">Physical Address</label>
                        <textarea id="address_text" name="address_text" class="form-control"><?php echo htmlspecialchars($current['address_text'] ?? '', ENT_QUOTES); ?></textarea>
                    </div>
                </div>

                

                <button type="submit" name="save_contact" class="btn-save">Save Settings</button>
                
            </form>
        </div>
    </div>

</body>
</html>
