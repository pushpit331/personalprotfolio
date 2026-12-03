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



// 3. Handle Form Submission (Only updating Footer fields)

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_footer'])) {

   

    // Sanitize text inputs

    $address = trim($_POST['address'] ?? '');

    $copyright_text = trim($_POST['copyright_text'] ?? '');

    $map_embed_url = trim($_POST['map_embed_url'] ?? '');

    $bg_color = trim($_POST['bg_color'] ?? '');



    // Prepare Update Query for footersetting

    $query = "UPDATE footersetting SET

                address=?, copyright_text=?, map_embed_url=?, bg_color=?

              WHERE id=1";

             

    if ($stmt = $conn->prepare($query)) {

        $stmt->bind_param("ssss", $address, $copyright_text, $map_embed_url, $bg_color);

       

        if ($stmt->execute()) {

            $success_message = "Footer settings saved successfully!";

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



    header("Location: footersetting.php");

    exit();

}



// 4. Fetch Current Settings

// Fetch Footer Data (Editable)

$current_footer = [];

$result_footer = $conn->query("SELECT * FROM footersetting WHERE id = 1");

if ($result_footer && $result_footer->num_rows > 0) {

    $current_footer = $result_footer->fetch_assoc();

}



// Fetch About Data (Read-Only Social Links)

$current_about = [];

$result_about = $conn->query("SELECT social_facebook, social_instagram, social_linkedin, social_github FROM aboutsetting WHERE id = 1");

if ($result_about && $result_about->num_rows > 0) {

    $current_about = $result_about->fetch_assoc();

}

?>



<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Footer Settings - Admin Dashboard</title>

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



        /* Form Grid System */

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

       

        /* Styling for the read-only social inputs */

        .form-control:disabled {

            background-color: #e2e8f0;

            color: #94a3b8;

            cursor: not-allowed;

            border: 1px dashed #cbd5e1;

        }



        textarea.form-control { resize: vertical; min-height: 100px; }

        .form-control:not(:disabled):focus { border-color: var(--primary); background-color: #ffffff; outline: none; box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15); }

        input[type="color"].form-control { padding: 4px 8px; height: 46px; cursor: pointer; }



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

        .section-note { font-size: 13px; color: #64748b; font-weight: 400; margin-left: 10px; }

    </style>

</head>

<body>



    <?php include 'header.php'; ?>

    <?php include 'sidebar.php'; ?>



    <div class="main-content">

        <div class="page-header">

            <h1>Footer Settings</h1>

            <p>Update your address, map, and copyright information.</p>

        </div>



        <div class="settings-card">

            <?php if (!empty($success_message)): ?><div class="alert alert-success"><?php echo $success_message; ?></div><?php endif; ?>

            <?php if (!empty($error_message)): ?><div class="alert alert-error"><?php echo $error_message; ?></div><?php endif; ?>



            <form action="footersetting.php" method="POST">

               

                <h3 class="section-title" style="margin-top: 0;">Address Details</h3>

                <div class="form-grid">

                    <div class="form-group">

                        <label for="address">Address </label>

                        <input type="text" id="address" name="address" class="form-control" value="<?php echo htmlspecialchars($current_footer['address'] ?? '', ENT_QUOTES); ?>">

                    </div>

                   

                </div>



                <h3 class="section-title">Map & Styling</h3>

                <div class="form-group full-width">

                    <label for="map_embed_url">Google Map Embed URL</label>

                    <textarea id="map_embed_url" name="map_embed_url" class="form-control" placeholder="Paste your Google Maps iframe src URL here..."><?php echo htmlspecialchars($current_footer['map_embed_url'] ?? '', ENT_QUOTES); ?></textarea>

                </div>

               

                <div class="form-grid">

                    <div class="form-group">

                        <label for="bg_color">Background Color</label>

                        <input type="color" id="bg_color" name="bg_color" class="form-control" value="<?php echo htmlspecialchars($current_footer['bg_color'] ?? '#111827', ENT_QUOTES); ?>">

                    </div>

                    <div class="form-group">

                        <label for="copyright_text">Copyright Text</label>

                        <input type="text" id="copyright_text" name="copyright_text" class="form-control" value="<?php echo htmlspecialchars($current_footer['copyright_text'] ?? '', ENT_QUOTES); ?>">

                    </div>

                </div>



                <h3 class="section-title">Social Links <span class="section-note">(To edit these, go to About Settings)</span></h3>

                <div class="form-grid">

                    <div class="form-group">

                        <label>Facebook URL</label>

                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($current_about['social_facebook'] ?? 'Not set', ENT_QUOTES); ?>" disabled>

                    </div>

                    <div class="form-group">

                        <label>Instagram URL</label>

                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($current_about['social_instagram'] ?? 'Not set', ENT_QUOTES); ?>" disabled>

                    </div>

                    <div class="form-group">

                        <label>LinkedIn URL</label>

                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($current_about['social_linkedin'] ?? 'Not set', ENT_QUOTES); ?>" disabled>

                    </div>

                    <div class="form-group">

                        <label>GitHub URL</label>

                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($current_about['social_github'] ?? 'Not set', ENT_QUOTES); ?>" disabled>

                    </div>

                </div>



                <button type="submit" name="save_footer" class="btn-save">Save Settings</button>

               

            </form>

        </div>

    </div>



</body>

</html>