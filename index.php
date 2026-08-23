<?php
require_once 'config/db.php';
session_start();

// Build list with optional search, tag, category filters and pagination
$q = trim($_GET['q'] ?? '');
$tagFilter = trim($_GET['tag'] ?? '');
$categoryFilter = trim($_GET['category'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 6;
$offset = ($page - 1) * $perPage;

$where = [];
$params = [];
if ($q !== '') {
    $where[] = '(blogPost.title LIKE :q OR blogPost.content LIKE :q OR blogPost.tags LIKE :q)';
    $params[':q'] = "%$q%";
}
if ($tagFilter !== '') {
    $where[] = 'blogPost.tags LIKE :tag';
    $params[':tag'] = "%" . $tagFilter . "%";
}
if ($categoryFilter !== '') {
    $where[] = 'blogPost.category = :category';
    $params[':category'] = $categoryFilter;
}
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

try {
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM blogPost JOIN user ON blogPost.user_id = user.id $whereSql");
    $countStmt->execute($params);
    $total = (int)$countStmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT blogPost.*, user.username FROM blogPost JOIN user ON blogPost.user_id = user.id $whereSql ORDER BY blogPost.created_at DESC LIMIT :limit OFFSET :offset");
    foreach ($params as $k => $v) $stmt->bindValue($k, $v);
    $stmt->bindValue(':limit', (int)$perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    $stmt->execute();
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $posts = [];
    $total = 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Travel Journal</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="site-wrapper">
        <nav class="internal-nav">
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
        <!-- Hero similar to melody: large rounded card with left text and right image -->
        <header class="hero-card">
            <div class="hero-left">
                <h1>Journeys that inspire</h1>
                <p class="lead">Stories, tips and photo-essays from travelers around the world. Discover places to go, how to get there, and what to do.</p>
                <form class="hero-cta" method="GET" action="<?= !empty($_SESSION['user_id']) ? 'editor.php' : 'auth/login.php' ?>">
                    <button type="submit">Write a blog</button>
                </form>
            </div>
            <div class="hero-right">
                <!-- Place your hero image at assets/images/hero.jpg (create assets/images/ and upload a JPG/PNG named hero.jpg) -->
                <div class="hero-image" aria-hidden="true">&nbsp;</div>
            </div>
        </header>

        <main class="main-grid">
            <section class="featured">
                <h2>Featured Travel Stories</h2>
                <form method="GET" action="index.php" style="margin:8px 0 14px">
                    <input type="text" name="q" placeholder="Search stories, tags or locations" value="<?= htmlspecialchars($q) ?>" style="padding:0.6rem 0.8rem;width:65%;border-radius:8px;border:1px solid rgba(15,23,32,0.06)">
                    <input type="text" name="tag" placeholder="tag" value="<?= htmlspecialchars($tagFilter) ?>" style="padding:0.6rem 0.8rem;width:18%;border-radius:8px;border:1px solid rgba(15,23,32,0.06);margin-left:0.6rem">
                    <button type="submit" style="margin-left:0.6rem;padding:0.55rem 0.9rem;border-radius:8px">Search</button>
                </form>

                <div class="featured-grid">
                    <?php
                    $featured = array_slice($posts, 0, 3);
                    if (empty($featured)) {
                        // sample placeholders when no posts exist
                        $samples = [
                            ['title' => 'Hiking the Dolomites', 'excerpt' => 'A sunrise hike across dramatic peaks and alpine meadows...'],
                            ['title' => 'A Weekend in Kyoto', 'excerpt' => 'Temples, tea houses, and the magic of autumn colors.'],
                            ['title' => 'Road Trip: Pacific Coast', 'excerpt' => 'Coastal cliffs, seaside towns, and endless ocean views.'],
                            ['title' => 'Backpacking in Patagonia', 'excerpt' => 'Glaciers, windswept plains, and the thrill of remoteness.'],
                            ['title' => 'Culinary Tour of Marrakech', 'excerpt' => 'Spices, street food, and hidden riads to explore.'],
                            ['title' => 'Cycling the Loire Valley', 'excerpt' => 'Châteaux, vineyards, and leisurely riverside routes.'],
                            ['title' => 'Northern Lights in Tromsø', 'excerpt' => 'Chasing auroras and cozy stays under the Arctic sky.'],
                            ['title' => 'Island Hopping in the Philippines', 'excerpt' => 'Hidden beaches, diving spots, and friendly island towns.']
                        ];
                        foreach ($samples as $s) {
                            echo "<article class=\"feat-card\"><div class=\"feat-thumb\">&nbsp;</div><h3>".htmlspecialchars($s['title'])."</h3><p>".htmlspecialchars($s['excerpt'])."</p></article>";
                        }
                    } else {
                        foreach ($featured as $f) {
                            $imgHtml = '';
                            $postId = (int)$f['id'];
                            if (!empty($f['image'])) {
                                $imgHtml = '<div class="feat-thumb" style="background-image:url(uploads/'.htmlspecialchars($f['image']).');background-size:cover;background-position:center"></div>';
                                echo "<article class=\"feat-card\"><a href=\"view.php?id={$postId}\" style=\"text-decoration:none;color:inherit\">$imgHtml<h3>".htmlspecialchars($f['title'])."</h3><p>".htmlspecialchars(substr($f['content'],0,120))."</p></a></article>";
                            } else {
                                echo "<article class=\"feat-card\"><a href=\"view.php?id={$postId}\" style=\"text-decoration:none;color:inherit\"><div class=\"feat-thumb\">&nbsp;</div><h3>".htmlspecialchars($f['title'])."</h3><p>".htmlspecialchars(substr($f['content'],0,120))."</p></a></article>";
                            }
                        }
                    }
                    ?>
                </div>

                <section class="latest" style="margin-top:1.2rem">
                    <h3>Latest Stories</h3>
                    <?php if (!empty($posts)): ?>
                        <?php foreach ($posts as $p): ?>
                            <article class="feat-card" style="display:block">
                                <a href="view.php?id=<?= (int)$p['id'] ?>" style="display:flex;gap:12px;align-items:flex-start;text-decoration:none;color:inherit">
                                    <div style="width:140px;height:100px;border-radius:8px;overflow:hidden;background:#e9f6f3">
                                        <?php if (!empty($p['image'])): ?>
                                            <img src="uploads/<?= htmlspecialchars($p['image']) ?>" alt="thumb" style="width:100%;height:100%;object-fit:cover">
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <h4><?= htmlspecialchars($p['title']) ?></h4>
                                        <p style="color:#475569;font-size:0.95rem"><?= htmlspecialchars(substr($p['content'],0,160)) ?>...</p>
                                        <p class="blog-meta">By <a href="profile.php?user=<?= (int)$p['user_id'] ?>"><?= htmlspecialchars($p['username']) ?></a> · <?= date('M j, Y', strtotime($p['created_at'])) ?> · <?= htmlspecialchars($p['location'] ?? '') ?></p>
                                    </div>
                                </a>
                            </article>
                        <?php endforeach; ?>

                        <div style="margin-top:0.8rem">
                            <?php
                            $totalPages = max(1, ceil($total / $perPage));
                            if ($page > 1) echo '<a href="?page='.($page-1).'&q='.urlencode($q).'&tag='.urlencode($tagFilter).'">&laquo; Prev</a> ';
                            echo " Page $page of $totalPages ";
                            if ($page < $totalPages) echo ' <a href="?page='.($page+1).'&q='.urlencode($q).'&tag='.urlencode($tagFilter).'">Next &raquo;</a>';
                            ?>
                        </div>
                    <?php else: ?>
                        <p>No stories found.</p>
                    <?php endif; ?>
                </section>
            </section>

            <aside class="popular">
                <h3>Popular Stories</h3>
                <ol class="popular-list">
                    <?php
                    $popular = array_slice($posts, 0, 5);
                    if (empty($popular)) {
                        echo '<li class="empty-popular">No published stories yet.</li>';
                    } else {
                        foreach ($popular as $i => $p) {
                            $meta = trim((string)($p['location'] ?? '')) ?: 'Travel story';
                            $pid = (int)$p['id'];
                            echo '<li><a href="view.php?id='.$pid.'" style="display:flex;align-items:center;text-decoration:none;color:inherit"><span class="pos">'.($i+1).'</span> <span class="p-title">'.htmlspecialchars($p['title']).'</span><span class="plays">'.htmlspecialchars($meta).'</span></a></li>';
                        }
                    }
                    ?>
                </ol>
            </aside>
        </main>
    </div>

    <script src="js/main.js"></script>
</body>
</html>
