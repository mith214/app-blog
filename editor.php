<?php
require_once 'config/db.php';
require_once 'config/helpers.php';
session_start();

if (empty($_SESSION['user_id'])) {
    header('Location: auth/login.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$isEdit = !empty($id);

// If editing, fetch the existing post first so we can preserve its image when no new upload is provided
$post = null;
if ($isEdit) {
    $stmt = $pdo->prepare('SELECT * FROM blogPost WHERE id = ? AND user_id = ?');
    $stmt->execute([$id, $_SESSION['user_id']]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$post) {
        die('Post not found or you do not have permission to edit it.');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request (CSRF token).';
    } else {
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $tags = trim($_POST['tags'] ?? '');

        // handle image upload with validation
        $imageToSave = $post['image'] ?? null;
        if (!empty($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploads_dir = __DIR__ . '/uploads';
            if (!is_dir($uploads_dir)) {
                mkdir($uploads_dir, 0755, true);
            }
            $tmp = $_FILES['image']['tmp_name'];
            $orig = basename($_FILES['image']['name']);
            $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));

            // size limit 3MB
            if ($_FILES['image']['size'] > 3 * 1024 * 1024) {
                $error = 'Image too large (max 3MB).';
            } else {
                $info = @getimagesize($tmp);
                $allowed = ['image/jpeg', 'image/png', 'image/gif'];
                if ($info === false || !in_array($info['mime'], $allowed)) {
                    $error = 'Uploaded file is not a valid image (jpg, png, gif).';
                } else {
                    $filename = time() . '_' . uniqid() . '.' . $ext;
                    $dest = $uploads_dir . '/' . $filename;
                    if (move_uploaded_file($tmp, $dest)) {
                        $imageToSave = $filename;
                    } else {
                        $error = 'Could not move uploaded file.';
                    }
                }
            }
        }

        if (empty($error)) {
            try {
                if ($isEdit) {
                    $stmt = $pdo->prepare('UPDATE blogPost SET title = ?, content = ?, category = ?, location = ?, tags = ?, image = ? WHERE id = ? AND user_id = ?');
                    $stmt->execute([$title, $content, $category, $location, $tags, $imageToSave, $id, $_SESSION['user_id']]);
                    header('Location: view.php?id=' . $id);
                    exit;
                } else {
                    $stmt = $pdo->prepare('INSERT INTO blogPost (user_id, title, content, category, location, tags, image) VALUES (?, ?, ?, ?, ?, ?, ?)');
                    $stmt->execute([$_SESSION['user_id'], $title, $content, $category, $location, $tags, $imageToSave]);
                    $newId = $pdo->lastInsertId();
                    header('Location: view.php?id=' . $newId);
                    exit;
                }
            } catch (Exception $e) {
                $error = 'Could not save the post: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $isEdit ? 'Edit Story' : 'New Story' ?></title>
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
        <h1><?= $isEdit ? 'Edit Story' : 'New Story' ?></h1>
        <?php if (!empty($error)): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
        <form method="POST" action="#" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <label>Title</label>
            <input type="text" name="title" placeholder="Story title" required value="<?= isset($post['title']) ? htmlspecialchars($post['title']) : '' ?>">

            <label>Category</label>
            <input type="text" name="category" placeholder="e.g. Hiking, City Guide" value="<?= isset($post['category']) ? htmlspecialchars($post['category']) : '' ?>">

            <label>Location</label>
            <input type="text" name="location" placeholder="City, Country" value="<?= isset($post['location']) ? htmlspecialchars($post['location']) : '' ?>">

            <label>Tags (comma separated)</label>
            <input type="text" name="tags" placeholder="beach, mountains, food" value="<?= isset($post['tags']) ? htmlspecialchars($post['tags']) : '' ?>">

            <label>Cover Image</label>
            <?php if (!empty($post['image'])): ?>
                <div><img src="uploads/<?= htmlspecialchars($post['image']) ?>" alt="cover" style="max-width:240px;border-radius:8px"></div>
            <?php endif; ?>
            <input type="file" name="image" accept="image/*">

            <label>Content (Markdown supported)</label>
            <textarea id="content" name="content" placeholder="Write your travel story in Markdown..." required><?= isset($post['content']) ? htmlspecialchars($post['content']) : '' ?></textarea>

            <div style="margin-top:0.6rem">
                <button type="submit"><?= $isEdit ? 'Update' : 'Publish' ?></button>
                <a href="index.php" style="margin-left:0.8rem">Cancel</a>
            </div>
        </form>

        <section style="margin-top:1rem">
            <h3>Live Preview</h3>
            <div id="preview" class="blog-card">Preview will appear here as you type.</div>
        </section>
    </div>

    <script src="js/main.js"></script>
</body>
</html>
