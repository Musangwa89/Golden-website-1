<?php
if (!isset($page_title)) {
    $page_title = "Golden Plate Restaurant";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?> | Golden Plate</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="site-header">
    <div class="container nav-container">
        <a href="index.php" class="logo">Golden <span>Plate</span></a>

        <button class="menu-toggle" id="menuToggle">☰</button>

        <nav id="mainNav">
            <a href="index.php">Home</a>
            <a href="menu.php">Our Menu</a>
            <a href="about.php">About Us</a>
            <a href="reservation.php">Reservation</a>
            <a href="contact.php">Contact</a>
        </nav>
    </div>
</header>

<main>