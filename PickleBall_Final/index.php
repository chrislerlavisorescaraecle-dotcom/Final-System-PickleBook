<?php
include '../database/connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pickle Now!</title>
    <!--<link rel="stylesheet" href="css/style.css"> -->
</head>
<body>

<!-- Header Section -->
<header>
    <h1 class="logo">
        <a href="index.php">PickleBook</a>
    </h1>
    <nav aria-label="Main Navigation">
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="courts.php">Courts</a></li>
            <li><a href="sign-in.php">Sign In</a></li>
            <li><a href="sign-up.php">Get Started</a></li>
        </ul>
    </nav>
</header>

<section class="hero">
    <h2>Reserve Your Pickleball Court Online</h2>
    <p> Book available courts, choose your preferred time slot, pay online, and receive a QR code for quick check-in.</p>
    <a href="courts.php" class="btn">Get Started</a>
</section>

</body>
</html>