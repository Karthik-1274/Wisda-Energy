<?php
require_once('config.php');

// ── 1. Get slug ──────────────────────────────────────────
$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';

if (empty($slug)) {
    header("Location: blogs.php");
    exit;
}

// ── 2. Get post ──────────────────────────────────────────
$conn    = getDBConnection();
$post_id = 0;

// Fetch post with prepared statement
$stmt = $conn->prepare("
    SELECT p.*, u.username as author_name, u.email as author_email
    FROM posts p
    LEFT JOIN users u ON p.author_id = u.id
    WHERE p.slug = ? AND p.status = 'published'
    LIMIT 1
");

if (!$stmt) {
    die("DB Error: " . $conn->error);
}

$stmt->bind_param("s", $slug);
$stmt->execute();
$result = $stmt->get_result();
$post   = $result->fetch_assoc();
$stmt->close();

if (!$post) {
    // Show friendly not found instead of redirect loop
    include('includes/header.php');
    echo '
    <div style="text-align:center; padding:80px 20px; font-family:sans-serif;">
        <h2 style="color:#00382f;">Post Not Found</h2>
        <p style="color:#666;">The post you are looking for does not exist or is not published.</p>
        <a href="' . ROOT_PATH . '/blogs.php" style="display:inline-block;margin-top:20px;padding:12px 30px;background:#166066;color:#fff;border-radius:8px;text-decoration:none;">
            ← Back to Blogs
        </a>
    </div>';
    include('includes/footer.php');
    exit;
}

$post_id = (int)$post['id'];

// ── 3. Image, date, share vars ───────────────────────────
// Fix localhost image URLs automatically
$featured = $post['featured_image'] ?? '';
$featured = str_replace(
    ['http://localhost/blogsadminpanel/', 'http://localhost/'],
    'https://www.wisda.in/blogsadminpanel/',
    $featured
);

if (!empty($featured) && filter_var($featured, FILTER_VALIDATE_URL)) {
    $image = $featured;
} elseif (!empty($featured)) {
    $image = 'https://www.wisda.in/blogsadminpanel/uploads/media/' . basename($featured);
} else {
    $image = 'assets/dummy.jpg';
}

$date        = formatDate($post['published_at'] ?? $post['created_at'], 'M d, Y');
// $current_url = "https://www.wisda.in/blog-single.php?slug=" . rawurlencode($slug);
$current_url = "https://www.wisda.in/" . rawurlencode($slug);
$share_title = $post['title'];

// ── 4. Prev / Next / Popular ─────────────────────────────
$prev_result    = $conn->query("SELECT slug, title FROM posts WHERE status='published' AND id < $post_id ORDER BY id DESC LIMIT 1");
$next_result    = $conn->query("SELECT slug, title FROM posts WHERE status='published' AND id > $post_id ORDER BY id ASC LIMIT 1");
$popular_result = $conn->query("SELECT * FROM posts WHERE status='published' AND id != $post_id ORDER BY published_at DESC, created_at DESC LIMIT 4");

$prev_post = ($prev_result && $prev_result->num_rows > 0) ? $prev_result->fetch_assoc() : null;
$next_post = ($next_result && $next_result->num_rows > 0) ? $next_result->fetch_assoc() : null;

// ── 5. Custom script from post ───────────────────────────
$custom_script = $post['custom_script'] ?? '';

include('includes/header.php');
?>

<style>
/* ===== PAGE ===== */
.blog-page-wrap {
    background: #FDF6E6;
    min-height: 100vh;
    padding: 40px 0 60px;
    font-family: 'Manrope', sans-serif;
}

/* ===== BREADCRUMB ===== */
.blog-breadcrumb {
    max-width: 1200px;
    margin: 0 auto 30px;
    padding: 0 20px;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    color: #666;
    flex-wrap: wrap;
}
.blog-breadcrumb a { color: #166066; text-decoration: none; }
.blog-breadcrumb a:hover { text-decoration: underline; }
.blog-breadcrumb span { color: #999; }

/* ===== LAYOUT ===== */
.blog-layout {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
    display: grid;
    grid-template-columns: 1fr 340px;
    gap: 40px;
    align-items: start;
}
@media (max-width: 900px) {
    .blog-layout { grid-template-columns: 1fr; }
}

/* ===== MAIN POST ===== */
.blog-main {
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 4px 24px rgba(0,0,0,0.08);
}
.blog-featured-img {
    width: 100%;
    height: 420px;
    object-fit: cover;
    display: block;
}
@media (max-width: 600px) {
    .blog-featured-img { height: 220px; }
}
.blog-body { padding: 36px; }
@media (max-width: 600px) {
    .blog-body { padding: 20px; }
}

/* ===== META ===== */
.blog-meta {
    display: flex;
    align-items: center;
    gap: 16px;
    font-size: 13px;
    color: #888;
    margin-bottom: 16px;
    flex-wrap: wrap;
}
.blog-meta i { margin-right: 5px; color: #8EC643; }
.blog-meta .sep { color: #ddd; }

/* ===== TITLE ===== */
.blog-title-main {
    font-size: 30px;
    font-weight: 700;
    color: #00382f;
    line-height: 1.35;
    margin: 0 0 24px;
}
@media (max-width: 600px) {
    .blog-title-main { font-size: 22px; }
}

/* ===== CONTENT ===== */
.blog-content {
    font-size: 16px;
    line-height: 1.9;
    color: #444;
}
.blog-content p { margin-bottom: 18px; }
.blog-content h2, .blog-content h3, .blog-content h4 {
    color: #00382f;
    margin: 28px 0 12px;
    font-weight: 700;
}
.blog-content h2 { font-size: 22px; }
.blog-content h3 { font-size: 19px; }
.blog-content img {
    max-width: 100%;
    border-radius: 10px;
    margin: 16px 0;
}
.blog-content ul, .blog-content ol {
    padding-left: 24px;
    margin-bottom: 18px;
}
.blog-content li { margin-bottom: 8px; }
.blog-content a { color: #166066; }
.blog-content blockquote {
    border-left: 4px solid #8EC643;
    margin: 24px 0;
    padding: 16px 20px;
    background: #f8fdf4;
    border-radius: 0 8px 8px 0;
    font-style: italic;
    color: #555;
}

/* ===== TAGS IN POST ===== */
.post-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin: 24px 0 0;
    padding-top: 20px;
    border-top: 1px solid #f0f0f0;
}
.post-tags a {
    display: inline-block;
    padding: 5px 14px;
    background: #f0fce4;
    color: #166066;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 500;
    text-decoration: none;
    border: 1px solid #c8f0a0;
    transition: all 0.2s;
}
.post-tags a:hover { background: #8EC643; color: #fff; border-color: #8EC643; }

/* ===== SHARE ===== */
.share-section {
    margin: 28px 0 0;
    padding: 20px 24px;
    background: #f8fdf4;
    border-radius: 12px;
    border-left: 4px solid #8EC643;
}
.share-section h4 {
    font-size: 15px;
    font-weight: 600;
    color: #333;
    margin: 0 0 14px;
}
.share-links {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    list-style: none;
    padding: 0;
    margin: 0;
}
.share-links li a {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    background: #fff;
    border-radius: 50%;
    color: #555;
    font-size: 17px;
    text-decoration: none;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    transition: all 0.3s;
}
.share-links li a:hover { transform: translateY(-3px); box-shadow: 0 4px 14px rgba(0,0,0,0.15); }
.share-links li:nth-child(1) a:hover { background: #3b5998; color: #fff; }
.share-links li:nth-child(2) a:hover { background: #1DA1F2; color: #fff; }
.share-links li:nth-child(3) a:hover { background: #0077b5; color: #fff; }
.share-links li:nth-child(4) a:hover { background: #25D366; color: #fff; }

/* ===== PREV / NEXT ===== */
.post-nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 32px;
    padding-top: 24px;
    border-top: 1px solid #eee;
    gap: 12px;
    flex-wrap: wrap;
}
.post-nav a {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    background: #f4f4f4;
    border-radius: 8px;
    color: #333;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s;
    white-space: nowrap;
}
.post-nav a:hover { background: #166066; color: #fff; }
.post-nav .all-posts { background: #00382f; color: #fff; }
.post-nav .all-posts:hover { background: #166066; }

/* ===== SIDEBAR ===== */
.blog-sidebar {
    position: sticky;
    top: 100px;
    display: flex;
    flex-direction: column;
    gap: 24px;
}
.widget-box {
    background: #fff;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 2px 16px rgba(0,0,0,0.06);
}
.widget-title {
    font-size: 18px;
    font-weight: 700;
    color: #00382f;
    margin: 0 0 16px;
    padding-bottom: 12px;
    border-bottom: 2px solid #8EC643;
}

/* Tags widget */
.tags-list {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    list-style: none;
    padding: 0;
    margin: 0;
}
.tags-list li a {
    display: inline-block;
    padding: 5px 14px;
    background: #f0fce4;
    color: #166066;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 500;
    text-decoration: none;
    border: 1px solid #c8f0a0;
    transition: all 0.2s;
}
.tags-list li a:hover { background: #8EC643; color: #fff; border-color: #8EC643; }
.no-data { color: #aaa; font-size: 13px; font-style: italic; }

/* Popular posts */
.popular-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 16px;
}
.popular-item {
    display: flex;
    gap: 12px;
    align-items: flex-start;
    text-decoration: none;
}
.popular-thumb {
    width: 72px;
    height: 60px;
    border-radius: 8px;
    object-fit: cover;
    flex-shrink: 0;
}
.popular-info h4 {
    font-size: 13px;
    font-weight: 600;
    color: #00382f;
    margin: 0 0 4px;
    line-height: 1.4;
    transition: color 0.2s;
}
.popular-item:hover .popular-info h4 { color: #8EC643; }
.popular-info span { font-size: 11px; color: #aaa; }
.view-all-btn {
    display: block;
    text-align: center;
    margin-top: 18px;
    padding: 11px;
    background: #166066;
    color: #fff;
    border-radius: 8px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    transition: background 0.2s;
}
.view-all-btn:hover { background: #00382f; color: #fff; }
</style>
<style>
    /* Targeting the specific UL from CodeIgniter */
ul[xss="removed"] {
    list-style-type: disc; /* Ensures the shape is a solid circle */
    padding-left: 25px;    /* Adds space for the bullets */
}

/* Applying the specific color to the bullet points */
ul[xss="removed"] li::marker {
    color: #166066;        /* Your requested color */
    font-size: 1.1em;      /* Optional: makes the disc slightly more prominent */
}

/* Cleaning up the inner paragraph spacing */
ul[xss="removed"] p[role="presentation"] {
    margin: 0;
    display: inline;       /* Prevents extra line breaks inside the LI */
}

/* Optional: Styling the text color to match or complement */
ul[xss="removed"] li {
    margin-bottom: 8px;
    color: #333333;
}
p[xss="removed"] {
    text-align: justify;
    text-justify: inter-word;
}
</style>

<div class="blog-page-wrap">

    <!-- Breadcrumb -->
    <div class="blog-breadcrumb">
        <a href="index.php">Home</a>
        <span>›</span>
        <a href="blogs.php">Blog</a>
        <span>›</span>
        <span><?php echo htmlspecialchars($post['title']); ?></span>
    </div>

    <!-- Layout -->
    <div class="blog-layout">

        <!-- ═══ LEFT: Main Post ═══ -->
        <article class="blog-main">

            <!-- Featured Image -->
            <img
                src="<?php echo htmlspecialchars($image); ?>"
                alt="<?php echo htmlspecialchars($post['title']); ?>"
                class="blog-featured-img"
                onerror="this.src='/assets/dummy.jpg'"
            >

            <div class="blog-body">

                <!-- Meta -->
                <div class="blog-meta">
                    <span><i class="far fa-calendar"></i><?php echo $date; ?></span>
                    <span class="sep">|</span>
                    <span>
                        <i class="far fa-user"></i>
                        <?php echo !empty($post['author_name']) ? htmlspecialchars($post['author_name']) : 'Admin'; ?>
                    </span>
                </div>

                <!-- Title -->
                <h1 class="blog-title-main"><?php echo htmlspecialchars($post['title']); ?></h1>

                <!-- Content -->
                <div class="blog-content">
                    <?php echo $post['content']; ?>
                </div>

                <!-- Post Tags -->
                <?php if (!empty($post['custom_tags'])):
                    $tag_items = array_filter(array_map('trim', explode(',', $post['custom_tags'])));
                    if (count($tag_items) > 0): ?>
                <div class="post-tags">
                    <?php foreach ($tag_items as $t): ?>
                    <a href="<?= ROOT_PATH ?>/blogs?tag=<?php echo urlencode($t); ?>">
                        #<?php echo htmlspecialchars($t); ?>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; endif; ?>

                <!-- Share -->
                <div class="share-section">
                    <h4>🔗 Share this article:</h4>
                    <ul class="share-links">
                        <li>
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($current_url); ?>"
                               target="_blank"
                               onclick="window.open(this.href,'fb','width=580,height=296');return false;"
                               title="Share on Facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        </li>
                        <li>
                            <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode($current_url); ?>&text=<?php echo urlencode($share_title); ?>"
                               target="_blank"
                               onclick="window.open(this.href,'tw','width=580,height=296');return false;"
                               title="Share on Twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                        </li>
                        <li>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode($current_url); ?>"
                               target="_blank"
                               onclick="window.open(this.href,'li','width=580,height=296');return false;"
                               title="Share on LinkedIn">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                        </li>
                        <li>
                            <a href="https://api.whatsapp.com/send?text=<?php echo urlencode($share_title . ' - ' . $current_url); ?>"
                               target="_blank"
                               title="Share on WhatsApp">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Prev / Next -->
                <div class="post-nav">
                    <?php if ($prev_post): ?>
                    <a href="blog-single.php?slug=<?php echo htmlspecialchars($prev_post['slug']); ?>">
                        ← Previous
                    </a>
                    <?php else: ?>
                    <span></span>
                    <?php endif; ?>

                    <a href="blogs.php" class="all-posts">All Posts</a>

                    <?php if ($next_post): ?>
                    <a href="blog-single.php?slug=<?php echo htmlspecialchars($next_post['slug']); ?>">
                        Next →
                    </a>
                    <?php endif; ?>
                </div>

            </div>
        </article>

        <!-- ═══ RIGHT: Sidebar ═══ -->
        <aside class="blog-sidebar">

            <!-- Tags Widget -->
            <div class="widget-box">
                <h3 class="widget-title">Tags</h3>
                <?php
                if (!empty($post['custom_tags'])) {
                    $tags_array = array_filter(array_map('trim', explode(',', $post['custom_tags'])));
                    if (count($tags_array) > 0): ?>
                    <ul class="tags-list">
                        <?php foreach ($tags_array as $t): ?>
                        <li>
                            <a href="<?= ROOT_PATH ?>/blogs?tag=<?php echo urlencode($t); ?>">
                                <?php echo htmlspecialchars($t); ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="no-data">No tags available</p>
                <?php endif;
                } else { ?>
                    <p class="no-data">No tags available</p>
                <?php } ?>
            </div>

            <!-- Popular Posts Widget -->
            <div class="widget-box">
                <h3 class="widget-title">Popular Posts</h3>
                <?php if ($popular_result && $popular_result->num_rows > 0): ?>
                <ul class="popular-list">
                    <?php while ($pop = $popular_result->fetch_assoc()):
                        // Fix localhost URLs in popular post images too
                        $pop_featured = $pop['featured_image'] ?? '';
                        $pop_featured = str_replace(
                            ['http://localhost/blogsadminpanel/', 'http://localhost/'],
                            'https://www.wisda.in/blogsadminpanel/',
                            $pop_featured
                        );
                        if (!empty($pop_featured) && filter_var($pop_featured, FILTER_VALIDATE_URL)) {
                            $pop_image = $pop_featured;
                        } elseif (!empty($pop_featured)) {
                            $pop_image = 'https://www.wisda.in/blogsadminpanel/uploads/media/' . basename($pop_featured);
                        } else {
                            $pop_image = 'assets/dummy.jpg';
                        }
                        $pop_date = formatDate($pop['published_at'] ?? $pop['created_at'], 'M d, Y');
                    ?>
                    <a href="blog-single.php?slug=<?php echo htmlspecialchars($pop['slug']); ?>"
                       class="popular-item">
                        <img
                            src="<?php echo htmlspecialchars($pop_image); ?>"
                            alt="<?php echo htmlspecialchars($pop['title']); ?>"
                            class="popular-thumb"
                            onerror="this.src='assets/dummy.jpg'"
                        >
                        <div class="popular-info">
                            <h4><?php echo htmlspecialchars($pop['title']); ?></h4>
                            <span><?php echo $pop_date; ?></span>
                        </div>
                    </a>
                    <?php endwhile; ?>
                </ul>
                <?php else: ?>
                    <p class="no-data">No other posts available</p>
                <?php endif; ?>
                <a href="<?= ROOT_PATH ?>/blogs.php" class="view-all-btn">View All Blogs</a>
            </div>

        </aside>

    </div>
</div>
<style>
    /* All tables inside content area */
.blog-content table {
    width: 100% !important;
    border-collapse: collapse;
    margin: 25px 0;
    background: #fff;
    box-shadow: 0 5px 20px rgba(0,0,0,.08);
}

.blog-content table td,
.blog-content table th {
    padding: 14px 18px;
    border: 1px solid #ddd;
    /*text-align: center;*/
}

/* Header Row */
.blog-content table tr:first-child td {
    /*background: #b58b54;*/
    background: #166066;
    color: #fff;
    font-weight: 700;
    font-size: 18px;
}

/* First Column Except Header */
.blog-content table tr:not(:first-child) td:first-child {
    text-align: left;
    font-weight: 600;
    background: #f8f8f8;
}

/* Zebra Rows */
.blog-content table tr:nth-child(even) {
    background: #fafafa;
}

/* Hover Effect */
.blog-content table tr:hover {
    background: #f5f5f5;
}

/* Remove unwanted paragraph spacing from editor */
.blog-content table p {
    /*text-align: center;*/
    margin: 0;
}
@media (max-width: 768px) {

    .blog-content {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .blog-content table {
        min-width: 650px;
    }

    .blog-content table td,
    .blog-content table th {
        padding: 10px;
        font-size: 14px;
    }

}
</style>
<?php if (!empty($custom_script)): ?>
    <?php echo $custom_script; ?>
<?php endif; ?>

<?php
$conn->close();
include('includes/footer.php');
?>