<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<style>
    .admin-header {
        position: fixed;
        top: 0;
        left: 260px;
        right: 0;
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 35px;
        background: #1e293b; /* Dark slate */
        border-bottom: 1px solid #334155;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        z-index: 950;
    }

    .admin-header h2 {
        color: #f8fafc; /* Off-white */
        font-size: 20px;
        font-weight: 600;
        margin: 0;
        letter-spacing: 0.5px;
    }

    .logout-form {
        margin: 0;
    }

    .logout-btn {
        background-color: #c87c7c; /* Red button */
        color: white;
        padding: 8px 16px;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        font-family: 'Poppins', sans-serif;
        cursor: pointer;
        transition: background-color 0.2s ease;
    }

    .logout-btn:hover {
        background-color: #c29a9a;
    }
</style>
<header class="admin-header">
    <h2>Admin Panel</h2>
    <form class="logout-form" action="logout.php" method="POST">
        <button class="logout-btn" type="submit">Logout</button>
    </form>
</header>
