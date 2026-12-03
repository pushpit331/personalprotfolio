<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<style>
    .admin-sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 260px;
        height: 100vh;
        background-color: #1e293b; /* Dark slate */
        border-right: 1px solid #334155;
        padding-top: 90px; /* Pushes links down below header level */
        z-index: 1000;
        box-shadow: 4px 0 15px rgba(0, 0, 0, 0.05);
    }

    .sidebar-nav {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .nav-link {
        display: block;
        padding: 15px 35px;
        color: #94a3b8; /* Muted text */
        text-decoration: none;
        font-size: 15px;
        font-family: 'Poppins', sans-serif;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .nav-link:hover {
        background-color: #334155;
        color: #ffffff; /* White on hover */
        padding-left: 45px; /* Subtle slide effect */
    }
</style>

<aside class="admin-sidebar">
    <nav class="sidebar-nav">
        <a href="welcome.php" class="nav-link">Dashboard</a>
        <a href="setting.php" class="nav-link">Setting</a>
    </nav>
</aside>
