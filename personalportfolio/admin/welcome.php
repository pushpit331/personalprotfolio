<?php
session_start();

// 1. Check if the user is actually logged in.
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit();
}

// 2. Connect to the database
require_once '../db.php';

// 3. Fetch some quick stats for the dashboard
$message_count = 0;

try {
    $messages_table = $conn->query("SHOW TABLES LIKE 'messages'");

    if ($messages_table && $messages_table->num_rows > 0) {
        $result = $conn->query("SELECT COUNT(*) AS total FROM messages");
        if ($result) {
            $row = $result->fetch_assoc();
            $message_count = (int) $row['total'];
        }
    }
} catch (mysqli_sql_exception $e) {
    $message_count = 0;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* --- DASHBOARD STYLING (Clean Light SaaS) --- */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #ceecf6; /* Restored your original light background */
            margin: 0;
            padding: 0;
            color: #333;
        }

        .main-content {
            margin-left: 260px;
            padding: 100px 50px 50px 50px;
            max-width: 1200px;
        }

        /* Header Styling */
        .welcome-header {
            margin-bottom: 40px;
            border-bottom: 1px solid #e2e8f0; /* Soft light divider */
            padding-bottom: 25px;
        }

        .welcome-header h1 {
            color: #183760; /* Restored your original navy color */
            margin: 0 0 8px 0;
            font-size: 30px;
            font-weight: 600;
            letter-spacing: -0.5px;
        }

        .welcome-header p {
            color: #64748b;
            margin: 0;
            font-size: 15px;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px;
        }

        /* Sleek Light Card Styling */
        .stat-card {
            background-color: #251b40; /* Clean white card */
            padding: 30px;
            border-radius: 12px;
            border: 1px solid #e2e8f0; /* Thin, sharp border */
            position: relative;
            transition: all 0.25s ease-in-out;
            display: flex;
            flex-direction: column;
            justify-content: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02); /* Very subtle base shadow */
        }

        /* Modern Hover Effect */
        .stat-card:hover {
            border-color: #00d2ff; /* Border lights up on hover */
            box-shadow: 0 10px 25px rgba(0, 210, 255, 0.15); /* Soft cyan shadow */
            transform: translateY(-4px);
        }

        /* Glowing Status Dot adapted for light mode */
        .stat-card.cyan-accent::after {
            content: '';
            position: absolute;
            top: 25px;
            right: 25px;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background-color: #00d2ff;
            box-shadow: 0 0 10px rgba(0, 210, 255, 0.6); /* Soft glow visible on white */
        }

        .stat-card h3 {
            color: #b2becf;
            font-size: 13px;
            font-weight: 600;
            margin: 0 0 12px 0;
            text-transform: uppercase;
            letter-spacing: 1.2px;
        }

        .stat-card .number {
            font-size: 46px;
            font-weight: 700;
            color: #9fafc4; /* Deep navy text for the number */
            margin: 0;
            line-height: 1;
        }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>
    <?php include 'sidebar.php'; ?>

    <main class="main-content">
        <div class="welcome-header">
            <h1>Welcome to Admin Dashboard</h1>
            <p>Manage your portfolio content from one simple place.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card cyan-accent">
                <h3>Total Messages</h3>
                <p class="number"><?php echo $message_count; ?></p>
            </div>
        </div>
    </main>

</body>
</html>