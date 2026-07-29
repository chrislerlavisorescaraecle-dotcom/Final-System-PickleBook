<?php
include '../database/connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<header>
    <h1 class="logo">
        <a href="index.php">PickleBook</a>
    </h1>
</header>

<section class="hero">
    <h2>Sign In</h2>
    <form action="sign-in.php" method="post">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required><br><br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br><br>
        <input type="submit" value="Sign In">
    </form>
    <p>New to PickleHub? <a href="sign-up.php">Create an account</a></p>
</section>

</body>
</html>