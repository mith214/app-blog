<?php
require_once 'config/db.php';
require_once 'markdown.php';
session_start();
require_once 'config/helpers.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
if (!$id) {
    header('Location: index.php');
    exit;
}

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    if (empty($_SESSION['user_id'])) {
        header('Location: auth/login.php');
        exit;
    }
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        die('Invalid CSRF token.');
    }
    $stmt = $pdo->prepare('DELETE FROM blogPost WHERE id = ? AND user_id = ?');
    $stmt->execute([$id, $_SESSION['user_id']]);
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT blogPost.*, user.username FROM blogPost JOIN user ON blogPost.user_id = user.id WHERE blogPost.id = ?');
$stmt->execute([$id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$post) {
    die('Post not found.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($post['title']) ?> - Travelogue</title>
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
        <div class="blog-card">
            <h2><?= htmlspecialchars($post['title']) ?></h2>
            <p class="blog-meta">By <a href="profile.php?user=<?= (int)$post['user_id'] ?>"><?= htmlspecialchars($post['username']) ?></a> &middot; <?= date('M j, Y', strtotime($post['created_at'])) ?></p>
            <?php if (!empty($post['image'])): ?>
                <div style="margin:0.8rem 0"><img src="uploads/<?= htmlspecialchars($post['image']) ?>" alt="cover" style="max-width:100%;border-radius:8px"></div>
            <?php endif; ?>
            <?php if (!empty($post['location'])): ?><p class="blog-meta">Location: <?= htmlspecialchars($post['location']) ?></p><?php endif; ?>
            <?php if (!empty($post['category'])): ?><p class="blog-meta">Category: <?= htmlspecialchars($post['category']) ?></p><?php endif; ?>
            <?php if (!empty($post['tags'])): ?>
                <p class="blog-meta">Tags:
                    <?php foreach (explode(',', $post['tags']) as $t): ?>
                        <a href="index.php?tag=<?= urlencode(trim($t)) ?>">#<?= htmlspecialchars(trim($t)) ?></a>
                    <?php endforeach; ?>
                </p>
            <?php endif; ?>

            <div class="blog-content"><?= render_markdown($post['content']) ?></div>
            <div class="blog-actions">
                <?php if (!empty($_SESSION['user_id']) && $_SESSION['user_id'] == $post['user_id']): ?>
                    <a href="editor.php?id=<?= (int)$post['id'] ?>">Edit</a>
                    <form method="POST" action="#" onsubmit="return confirm('Delete this post?');" style="display:inline">
                        <input type="hidden" name="action" value="delete">
                        <?= csrf_field() ?>
                        <button type="submit" class="link-like">Delete</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
