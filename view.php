<?php
require_once 'config/db.php';
session_start();

$id = $_GET['id'] ?? null;

// TODO (Commit 2): fetch single post by id
// $stmt = $pdo->prepare("SELECT blogPost.*, user.username FROM blogPost JOIN user ON blogPost.user_id = user.id WHERE blogPost.id = ?");
// $stmt->execute([$id]);
// $post = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Post</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav>
        <span class="brand">MyBlog</span>
        <div>
            <a href="index.php">Home</a>
            <a href="editor.php">New Post</a>
        </div>
    </nav>

    <div class="container">
        <div class="blog-card">
            <h2>Sample Blog Title</h2>
            <p class="blog-meta">By Author Name &middot; Jan 1, 2026</p>
            <p>Full blog content will render here once wired to the database.</p>
            <div class="blog-actions">
                <a href="editor.php?id=<?= htmlspecialchars($id ?? '') ?>">Edit</a>
                <a href="#">Delete</a>
            </div>
        </div>
    </div>
</body>
</html>
