<?php
require_once 'config/db.php';
require_once 'markdown.php';
session_start();

$userId = isset($_GET['user']) ? (int)$_GET['user'] : null;
if (!$userId) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, username, created_at FROM user WHERE id = ?');
$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) die('User not found.');

$postsStmt = $pdo->prepare('SELECT * FROM blogPost WHERE user_id = ? ORDER BY created_at DESC');
$postsStmt->execute([$userId]);
$posts = $postsStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($user['username']) ?> - Travelogue</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav>
        <span class="brand">Travelogue</span>
        <div class="header-right">
            <a href="index.php">Home</a>
            <?php if (!empty($_SESSION['user_id'])): ?>
                <a href="editor.php">New Story</a>
                <span><?= htmlspecialchars($_SESSION['username']) ?></span>
                <a href="auth/logout.php">Logout</a>
            <?php else: ?>
                <a href="auth/login.php">Login</a>
                <a href="auth/register.php">Register</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="container">
        <h1><?= htmlspecialchars($user['username']) ?></h1>
        <p>Joined <?= date('M j, Y', strtotime($user['created_at'])) ?></p>

        <?php if ($posts): ?>
            <?php foreach ($posts as $p): ?>
                <div class="blog-card">
                    <h3><a href="view.php?id=<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['title']) ?></a></h3>
                    <p class="blog-meta"><?= date('M j, Y', strtotime($p['created_at'])) ?> · <?= htmlspecialchars($p['location'] ?? '') ?></p>
                    <p><?= htmlspecialchars(substr($p['content'],0,200)) ?>...</p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No posts yet.</p>
        <?php endif; ?>
    </div>
</body>
</html>