<?php
require_once '../config/db.php';
require_once '../config/helpers.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request (CSRF token).';
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !$password) {
            $error = 'Invalid credentials.';
        } else {
            $stmt = $pdo->prepare('SELECT * FROM user WHERE email = ?');
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                header('Location: ../index.php');
                exit;
            } else {
                $error = 'Invalid email or password.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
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
            <h1>Login</h1>
            <?php if (!empty($error)): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
            <form method="POST" action="#">
                <?= csrf_field() ?>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Login</button>
            </form>
            <p class="auth-switch">Need an account? <a href="register.php">Register</a></p>
        </div>
    </div>
</body>
</html>
