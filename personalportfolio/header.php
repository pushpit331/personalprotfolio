<?php
// 1. Include your database connection (adjust the path if needed)
require_once 'db.php';

// 2. Set default fallbacks in case the database is empty
$logo_path = "image\logo..png"; 
$header_text = "Pushpit Portfolio";
$has_dynamic_image = false;

// 3. Fetch the data from your headersetting table
$query = "SELECT logo_image, text FROM headersetting WHERE id = 1";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    
    // Update variables if the database has actual values
    if (!empty($row['logo_image'])) {
        // ADD 'admin/' right here so the frontend knows where to look!
        $logo_path = 'admin/' . htmlspecialchars($row['logo_image'], ENT_QUOTES, 'UTF-8');
        $has_dynamic_image = true;
    }
    
    if (!empty($row['text'])) {
        $header_text = htmlspecialchars($row['text'], ENT_QUOTES, 'UTF-8');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $header_text; ?></title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

    <header class="header">

        <div class="logo">
            <?php if ($has_dynamic_image): ?>
                <img src="<?php echo $logo_path; ?>" alt="<?php echo $header_text; ?> Logo">
            <?php else: ?>
                <h2 style="margin: 0; color: #333;"><?php echo $header_text; ?></h2>
            <?php endif; ?>
        </div>
        <div class="search-box">
            <input type="text" placeholder="Search...">
            <button><i class="fa-solid fa-magnifying-glass"></i></button>
        </div>

        <nav class="navbar">
            <a href="#hero">Home</a>
            <a href="#about">About</a>
            <a href="#contact">Contact Us</a>
        </nav>

        <button class="signin-btn">Sign In</button>

    </header>
    
</body>
</html>