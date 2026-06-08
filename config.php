<?php
/**
 * Database Configuration File
 * wisda.in
 */

$isProduction = (isset($_SERVER['HTTP_HOST']) && strpos($_SERVER['HTTP_HOST'], 'wisda.in') !== false);

if ($isProduction) {
    define('DB_HOST', 'localhost');
    define('DB_USER', 'u785970985_wisdaenergy');
    define('DB_PASS', 'Wisda@123#$');
    define('DB_NAME', 'u785970985_wisdablogs');
} else {
    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'blog_admin');
}

if ($isProduction) {
    define('BASE_URL', 'https://www.wisda.in/');
} else {
    define('BASE_URL', 'http://localhost/');
}

define('UPLOADS_URL', BASE_URL . 'uploads/media/');
define('POSTS_PER_PAGE', 6);

function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $conn->set_charset("utf8");
    return $conn;
}

function getPosts($page = 1, $perPage = POSTS_PER_PAGE, $status = 'published') {
    $conn = getDBConnection();
    $offset = ($page - 1) * $perPage;
    $sql = "SELECT p.*, u.username as author_name 
            FROM posts p 
            LEFT JOIN users u ON p.author_id = u.id 
            WHERE p.status = ? 
            ORDER BY p.published_at DESC, p.created_at DESC 
            LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) die("Prepare failed: " . $conn->error);
    $stmt->bind_param("sii", $status, $perPage, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
    $posts = [];
    while ($row = $result->fetch_assoc()) $posts[] = $row;
    $stmt->close();
    $conn->close();
    return $posts;
}

function getTotalPosts($status = 'published') {
    $conn = getDBConnection();
    $sql = "SELECT COUNT(*) as total FROM posts WHERE status = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) die("Prepare failed: " . $conn->error);
    $stmt->bind_param("s", $status);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return (int)$row['total'];
}

function getPost($identifier, $bySlug = false) {
    $conn = getDBConnection();
    if ($bySlug) {
        $sql = "SELECT p.*, u.username as author_name, u.email as author_email 
                FROM posts p 
                LEFT JOIN users u ON p.author_id = u.id 
                WHERE p.slug = ? AND p.status = 'published'";
    } else {
        $sql = "SELECT p.*, u.username as author_name, u.email as author_email 
                FROM posts p 
                LEFT JOIN users u ON p.author_id = u.id 
                WHERE p.id = ? AND p.status = 'published'";
    }
    $stmt = $conn->prepare($sql);
    if (!$stmt) die("Prepare failed: " . $conn->error);
    $stmt->bind_param("s", $identifier);
    $stmt->execute();
    $result = $stmt->get_result();
    $post = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $post ? $post : null;
}

function getRelatedPosts($currentPostId, $limit = 3) {
    $conn = getDBConnection();
    $sql = "SELECT p.*, u.username as author_name 
            FROM posts p 
            LEFT JOIN users u ON p.author_id = u.id 
            WHERE p.id != ? AND p.status = 'published' 
            ORDER BY p.published_at DESC, p.created_at DESC 
            LIMIT ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) die("Prepare failed: " . $conn->error);
    $stmt->bind_param("ii", $currentPostId, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $posts = [];
    while ($row = $result->fetch_assoc()) $posts[] = $row;
    $stmt->close();
    $conn->close();
    return $posts;
}

function getRecentPosts($limit = 5, $excludeId = null) {
    $conn = getDBConnection();
    if ($excludeId) {
        $sql = "SELECT p.*, u.username as author_name 
                FROM posts p 
                LEFT JOIN users u ON p.author_id = u.id 
                WHERE p.id != ? AND p.status = 'published' 
                ORDER BY p.published_at DESC, p.created_at DESC 
                LIMIT ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) die("Prepare failed: " . $conn->error);
        $stmt->bind_param("ii", $excludeId, $limit);
    } else {
        $sql = "SELECT p.*, u.username as author_name 
                FROM posts p 
                LEFT JOIN users u ON p.author_id = u.id 
                WHERE p.status = 'published' 
                ORDER BY p.published_at DESC, p.created_at DESC 
                LIMIT ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) die("Prepare failed: " . $conn->error);
        $stmt->bind_param("i", $limit);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $posts = [];
    while ($row = $result->fetch_assoc()) $posts[] = $row;
    $stmt->close();
    $conn->close();
    return $posts;
}

function formatDate($date, $format = 'd M Y') {
    if (empty($date)) return date($format);
    $timestamp = strtotime($date);
    if ($timestamp === false) return date($format);
    return date($format, $timestamp);
}

function getExcerpt($content, $length = 150) {
    $content = strip_tags($content);
    $content = trim($content);
    if (strlen($content) > $length) {
        $content = substr($content, 0, $length);
        $lastSpace = strrpos($content, ' ');
        if ($lastSpace !== false) $content = substr($content, 0, $lastSpace);
        $content .= '...';
    }
    return $content;
}

function getPostImage($post) {
    if (!empty($post['featured_image'])) {
        if (filter_var($post['featured_image'], FILTER_VALIDATE_URL)) {
            return $post['featured_image'];
        }
        return UPLOADS_URL . basename($post['featured_image']);
    }
    return BASE_URL . 'assets/dummy.jpg';
}

function getPostUrl($post) {
    if (!empty($post['slug'])) {
        // return 'blog-single.php?slug=' . rawurlencode($post['slug']);
        return 'blog/' . rawurlencode($post['slug']);
    }
    return 'blog-single.php?id=' . (int)$post['id'];
}

function generatePagination($currentPage, $totalPages, $baseUrl = 'blogs.php') {
    if ($totalPages <= 1) return '';
    $html = '<div class="pagination-wrapper"><ul class="pagination">';
    if ($currentPage > 1) {
        $html .= '<li><a href="' . htmlspecialchars($baseUrl) . '?page=' . ($currentPage - 1) . '"><i class="fi flaticon-left-arrow"></i></a></li>';
    } else {
        $html .= '<li class="disabled"><span><i class="fi flaticon-left-arrow"></i></span></li>';
    }
    $startPage = max(1, $currentPage - 2);
    $endPage   = min($totalPages, $currentPage + 2);
    if ($startPage > 1) {
        $html .= '<li><a href="' . htmlspecialchars($baseUrl) . '?page=1">1</a></li>';
        if ($startPage > 2) $html .= '<li class="disabled"><span>...</span></li>';
    }
    for ($i = $startPage; $i <= $endPage; $i++) {
        if ($i == $currentPage) {
            $html .= '<li class="active"><span>' . $i . '</span></li>';
        } else {
            $html .= '<li><a href="' . htmlspecialchars($baseUrl) . '?page=' . $i . '">' . $i . '</a></li>';
        }
    }
    if ($endPage < $totalPages) {
        if ($endPage < $totalPages - 1) $html .= '<li class="disabled"><span>...</span></li>';
        $html .= '<li><a href="' . htmlspecialchars($baseUrl) . '?page=' . $totalPages . '">' . $totalPages . '</a></li>';
    }
    if ($currentPage < $totalPages) {
        $html .= '<li><a href="' . htmlspecialchars($baseUrl) . '?page=' . ($currentPage + 1) . '"><i class="fi flaticon-right-arrow"></i></a></li>';
    } else {
        $html .= '<li class="disabled"><span><i class="fi flaticon-right-arrow"></i></span></li>';
    }
    $html .= '</ul></div>';
    return $html;
}

// Test DB - visit config.php?test_db=1 (remove in production)
if (isset($_GET['test_db']) && $_GET['test_db'] == '1') {
    try {
        $conn = getDBConnection();
        echo "✅ Database connection successful!<br>";
        echo "Database: " . DB_NAME . "<br>";
        echo "Host: " . DB_HOST . "<br>";
        echo "User: " . DB_USER . "<br>";
        $result = $conn->query("SELECT COUNT(*) as total FROM posts WHERE status = 'published'");
        if ($result) {
            $row = $result->fetch_assoc();
            echo "Published Posts: " . $row['total'] . "<br>";
        }
        $conn->close();
        echo "<br>✅ All tests passed!";
    } catch (Exception $e) {
        echo "❌ Error: " . $e->getMessage();
    }
    exit;
}
?>