<?php
require_once '../config/db.php';
session_start();

// TODO (Commit 2): handle POST - verify credentials, start session
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <nav>
        <span class="brand">MyBlog</span>
        <div>
            <a href="../index.php">Home</a>
        </div>
    </nav>

    <div class="container">
        <h1>Login</h1>
        <form method="POST" action="#">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>
