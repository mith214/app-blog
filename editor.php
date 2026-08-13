<?php
require_once 'config/db.php';
session_start();

$id = $_GET['id'] ?? null;
$isEdit = !empty($id);

// TODO (Commit 2): if editing, fetch existing post and check ownership
// TODO (Commit 2): handle POST submission to insert/update blogPost
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $isEdit ? 'Edit Post' : 'New Post' ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav>
        <span class="brand">MyBlog</span>
        <div>
            <a href="index.php">Home</a>
        </div>
    </nav>

    <div class="container">
        <h1><?= $isEdit ? 'Edit Post' : 'New Post' ?></h1>
        <form method="POST" action="#">
            <input type="text" name="title" placeholder="Blog title" required>
            <textarea name="content" placeholder="Write your blog in Markdown..." required></textarea>
            <button type="submit"><?= $isEdit ? 'Update' : 'Publish' ?></button>
        </form>
    </div>

    <script src="js/main.js"></script>
</body>
</html>
