<?php
// Set the content type to XML
header("Content-Type: application/xml; charset=utf-8");

// Connect to your database
$conn = new mysqli('localhost', 'u785970985_wisdaenergy', 'Wisda@123#$', 'u785970985_wisdablogs');


echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

// --- SECTION A: STATIC PAGES ---
$static_pages = [
    '', // Home
    'about-us',
    'services',
    'projects',
    'faqs',
    'blogs',
    'career',
    'contact-us',
    'privacy-policy',
    'terms-and-conditions'
];

foreach ($static_pages as $page) {
    echo '<url>';
    echo '<loc>https://wisda.in/' . $page . '</loc>';
    echo '<changefreq>weekly</changefreq>';
    echo '<priority>0.8</priority>';
    echo '</url>';
}

// // --- SECTION B: DYNAMIC BLOGS ---
// $query = "SELECT slug, updated_at FROM blogs ORDER BY id DESC";
// $result = $conn->query($query);

// if ($result->num_rows > 0) {
//     while ($row = $result->fetch_assoc()) {
//         echo '<url>';
//         echo '<loc>https://www.stpetershighschool.edu.in/blog/' . $row['slug'] . '</loc>';
//         echo '<changefreq>monthly</changefreq>';
//         echo '<priority>0.6</priority>';
//         echo '</url>';
//     }
// }

// echo '</urlset>';
// $conn->close();


// Check if connection is successful before querying
if (!$conn->connect_error) {
    $query = "SELECT slug FROM posts where status='published' ORDER BY id DESC";
    $result = $conn->query($query);
// the table name is most important replace blogs with "posts".
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '<url>';
            echo '<loc>https://wisda.in/blog/' . htmlspecialchars($row['slug']) . '</loc>';
            echo '<changefreq>monthly</changefreq>';
            echo '<priority>0.6</priority>';
            echo '</url>';
        }
    }
    
}
$pconn = new mysqli('localhost', 'u785970985_projectsUser', 'W!$da1234', 'u785970985_projectsDb');
if (!$pconn->connect_error) {
$projectQuery = "SELECT slug FROM `projects-table` where status='published' ORDER BY id DESC";
    $res = $pconn->query($projectQuery);
    if ($res && $res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
            echo '<url>';
            echo '<loc>https://wisda.in/project/' . htmlspecialchars($row['slug']) . '</loc>';
            echo '<changefreq>monthly</changefreq>';
            echo '<priority>0.6</priority>';
            echo '</url>';
        }
    }
}
// ALWAYS echo the closing tag, even if the DB fails
echo '</urlset>';

if (!$conn->connect_error) {
    $conn->close();
}
?>