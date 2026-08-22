<?php
require_once '../config/db.php';
require_once '../config/helpers.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request (CSRF token).';
    } else {
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$username || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$password) {
            $error = 'Please fill all fields with valid data.';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters.';
        } else {
            // check existing
            $stmt = $pdo->prepare('SELECT id FROM user WHERE email = ? OR username = ?');
            $stmt->execute([$email, $username]);
            if ($stmt->fetch()) {
                $error = 'Email or username already in use.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare('INSERT INTO user (username, email, password) VALUES (?, ?, ?)');
                $stmt->execute([$username, $email, $hash]);
                $userId = $pdo->lastInsertId();
                $_SESSION['user_id'] = $userId;
                $_SESSION['username'] = $username;
                header('Location: ../index.php');
                exit;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="auth-page">
    <nav class="auth-nav">
        <span class="brand">Travelogue</span>
        <div class="header-right">
            <a href="../index.php">Home</a>
            <?php if (!empty($_SESSION['user_id'])): ?>
                <a href="../editor.php">New Story</a>
                <span><?= htmlspecialchars($_SESSION['username']) ?></span>
                <a href="../auth/logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="container auth-container">
        <div class="auth-card">
            <h1>Register</h1>
            <?php if (!empty($error)): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
            <form method="POST" action="#">
                <?= csrf_field() ?>
                <input type="text" name="username" placeholder="Username" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Register</button>
            </form>
            <p class="auth-switch">Already have an account? <a href="login.php">Login</a></p>
        </div>
    </div>
</body>
</html>
