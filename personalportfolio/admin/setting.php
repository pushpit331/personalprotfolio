<?php
session_start();

// 1. Check if the user is actually logged in.
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit();
}

// 2. Connect to the database (Uncomment if you need DB access on this page)
// require_once '../db.php'; 

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        /* --- DASHBOARD STYLING --- */
       body {
            font-family: 'Poppins', sans-serif;
            background-color: #ceecf6;
            margin: 0;
            padding: 0;
        }

        .main-content {
            margin-left: 260px; 
            padding: 100px 40px 40px 40px; 
        }

        .welcome-header {
            margin-bottom: 30px;
        }

        .welcome-header h1 {
            color: #183760;
            margin: 0 0 5px 0;
            font-size: 24px;
        }

        .welcome-header p {
            color: #666;
            margin: 0;
            font-size: 14px;
        }

        /* --- FIXED WIDTH GRID --- */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, 200px); 
            gap: 20px; 
            margin-bottom: 40px;
        }

        .card-link {
            text-decoration: none;
            display: block;
        }

        /* --- COMPACT STAT CARD --- */
        .stat-card {
            background: white;
            padding: 15px 15px; 
            border-radius: 10px; 
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.04); 
            border-top: 3px solid #4f46e5; 
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            text-align: center;
            height: 100%; 
            box-sizing: border-box;
        }

        .stat-card:hover {
            transform: translateY(-3px); 
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
        }

        .stat-card h3 {
            color: #183760;
            font-size: 15px; 
            font-weight: 600;
            margin: 0;
            letter-spacing: 0.5px;
        }

        .stat-card p {
            color: #888;
            font-size: 11px; 
            margin: 6px 0 0 0;
            line-height: 1.4;
        }
        
        /* Cyan accent for specific cards */
        .stat-card.cyan-accent {
            border-top: 3px solid #00ffff;
        }
        
    </style>
</head>
<body>

    <?php include 'header.php'; ?>
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        
        <div class="stats-grid">
            
            <a href="headersetting.php" class="card-link">
                <div class="stat-card cyan-accent">
                    <h3>Header Setting</h3>
                    <p>Click here to modify your header navigation and logo.</p>
                </div>
            </a>

            <a href="herosetting.php" class="card-link">
                <div class="stat-card cyan-accent">
                    <h3>Hero Setting</h3>
                    <p>Update your main banner, title, and profile image.</p>
                </div>
            </a>

            <a href="aboutsetting.php" class="card-link">
                <div class="stat-card cyan-accent">
                    <h3>About Setting</h3>
                    <p>Update your personal info, biography, and social links.</p>
                </div>
            </a>

            <a href="contactsetting.php" class="card-link">
                <div class="stat-card cyan-accent">
                    <h3>Contact Setting</h3>
                    <p>Update your email, phone, address, and contact form.</p>
                </div>
            </a>


            
            <a href="footersetting.php" class="card-link">
                <div class="stat-card cyan-accent">
                    <h3>Footer Setting</h3>
                    <p>Update your map location, address, and copyright data.</p>
                </div>
            </a>

        </div>
        
    </div>

</body>
</html>