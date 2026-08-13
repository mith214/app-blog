<?php
require_once 'config/db.php';
session_start();

// TODO (Commit 2): fetch real posts
// $stmt = $pdo->query("SELECT blogPost.*, user.username FROM blogPost JOIN user ON blogPost.user_id = user.id ORDER BY created_at DESC");
// $posts = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Blog App</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav>
        <span class="brand">MyBlog</span>
        <div>
            <a href="index.php">Home</a>
            <a href="editor.php">New Post</a>
            <a href="auth/login.php">Login</a>
            <a href="auth/register.php">Register</a>
        </div>
    </nav>

    <div class="container">
        <h1>Latest Posts</h1>

        <!-- Placeholder card - replace with dynamic loop in Commit 2 -->
        <div class="blog-card">
            <h2>Sample Blog Title</h2>
            <p class="blog-meta">By Author Name &middot; Jan 1, 2026</p>
            <p>This is a preview of the blog content...</p>
            <div class="blog-actions">
                <a href="view.php?id=1">Read More</a>
            </div>
        </div>
    </div>
</body>
</html>
