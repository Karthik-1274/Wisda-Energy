<?php ;
$meta = [
    'title' => "Solar and Clean Energy Blogs | Wisda Energy Insights",
    'description' => "Read expert articles on solar power, energy savings, clean technology, and smart renewable trends from Wisda Energy.",
    'keywords' => "solar blog Hyderabad, renewable energy blog, clean energy articles, wisda energy blog, solar trends, energy savings tips",
    'canonical' => "https://www.wisda.in/blogs"


];
include('includes/header.php')

    ?>
    
<?php
require_once('config.php');

// Tag filter
$tag         = isset($_GET['tag']) ? trim($_GET['tag']) : '';
$currentPage = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

// Get posts — with or without tag filter
if (!empty($tag)) {
    // Tag-filtered query
    $conn   = getDBConnection();
    $offset = ($currentPage - 1) * POSTS_PER_PAGE;
    $limit  = POSTS_PER_PAGE;
    $tagLike = '%' . $conn->real_escape_string($tag) . '%';

    $count_result = $conn->query("SELECT COUNT(*) as total FROM posts WHERE status='published' AND custom_tags LIKE '$tagLike'");
    $count_row    = $count_result->fetch_assoc();
    $totalPosts   = (int)$count_row['total'];
    $totalPages   = ceil($totalPosts / POSTS_PER_PAGE);

    $result = $conn->query("
        SELECT p.*, u.username as author_name 
        FROM posts p 
        LEFT JOIN users u ON p.author_id = u.id 
        WHERE p.status = 'published' AND p.custom_tags LIKE '$tagLike'
        ORDER BY p.published_at DESC, p.created_at DESC
        LIMIT $limit OFFSET $offset
    ");

    $posts = [];
    while ($row = $result->fetch_assoc()) $posts[] = $row;
    $conn->close();

} else {
    $totalPosts = getTotalPosts('published');
    $totalPages = ceil($totalPosts / POSTS_PER_PAGE);
    $posts      = getPosts($currentPage, POSTS_PER_PAGE, 'published');
}

// Pagination base URL
$baseUrl = !empty($tag) ? 'blogs.php?tag=' . urlencode($tag) . '&' : 'blogs.php?';


?>

<main class="bg-[#FDF6E6] text-gray-800">

    <!-- Hero Banner -->
    <div class="font-sans mb-20">
        <div class="relative h-[300px] bg-cover bg-center flex items-center justify-center text-center">
            <div class="absolute inset-0 bg-black opacity-50"></div>
            <div class="relative z-10 px-4">
                <h1 class="text-4xl md:text-5xl font-bold text-[#8EC643] md:mt-40 mt-10"
                    style="font-family: 'Manrope', sans-serif;">Blogs</h1>
            </div>
        </div>
    </div>

    <!-- Blog Grid -->
    <div class="max-w-7xl mx-auto px-6 py-12">

        <!-- Heading + Active Tag Badge -->
        <div class="mb-10 text-center lg:text-left">
            <h2 class="text-3xl md:text-4xl font-medium text-[#00382f] mt-2">Insights & Blog Posts</h2>
            <?php if (!empty($tag)): ?>
            <div class="mt-4 flex items-center gap-3 flex-wrap justify-center lg:justify-start">
                <span class="text-sm text-gray-500">Filtering by tag:</span>
                <span class="inline-flex items-center gap-2 bg-[#8EC643] text-white text-sm font-semibold px-4 py-1.5 rounded-full">
                    <?php echo htmlspecialchars($tag); ?>
                    <a href="blogs.php" class="hover:text-[#00382f] transition-colors text-white font-bold text-base leading-none">✕</a>
                </span>
                <span class="text-sm text-gray-400">(<?php echo $totalPosts; ?> post<?php echo $totalPosts != 1 ? 's' : ''; ?> found)</span>
            </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($posts)): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($posts as $post): ?>
            <div class="group bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-shadow duration-300 border border-gray-100 flex flex-col">

                <!-- Image -->
                <div class="relative overflow-hidden h-60">
                    <img
                        src="<?php echo htmlspecialchars(getPostImage($post)); ?>"
                        alt="<?php echo htmlspecialchars($post['title']); ?>"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                        onerror="this.src='assets/dummy.jpg'"
                    >
                </div>

                <!-- Content -->
                <div class="p-6 flex flex-col flex-grow">

                    <!-- Date & Author -->
                    <div class="flex items-center gap-3 text-xs text-gray-400 mb-3">
                        <span><?php echo formatDate($post['published_at'] ?? $post['created_at']); ?></span>
                        <?php if (!empty($post['author_name'])): ?>
                            <span>•</span>
                            <span><?php echo htmlspecialchars($post['author_name']); ?></span>
                        <?php endif; ?>
                    </div>

                    <!-- Tags Pills -->
                    <?php if (!empty($post['tags'])): 
                        $tag_items = array_filter(array_map('trim', explode(',', $post['tags'])));
                        if (count($tag_items) > 0): ?>
                        <div class="flex flex-wrap gap-1 mb-3">
                            <?php foreach (array_slice($tag_items, 0, 3) as $t): ?>
                            <a href="blogs.php?tag=<?php echo urlencode($t); ?>"
                              class="text-xs bg-[#f0fce4] text-[#166066] border border-[#c8f0a0] px-2 py-0.5 rounded-full hover:bg-[#8EC643] hover:text-white hover:border-[#8EC643] transition-all">
                                #<?php echo htmlspecialchars($t); ?>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; endif; ?>

                    <!-- Title -->
                    <h4 class="text-xl font-medium text-[#00382f] leading-tight mb-3">
                        <?php echo htmlspecialchars($post['title']); ?>
                    </h4>

                    <!-- Excerpt -->
                    <p class="text-gray-600 text-sm mb-6 flex-grow">
                        <?php echo htmlspecialchars(getExcerpt($post['excerpt'] ?? $post['content'] ?? '', 150)); ?>
                    </p>

                    <!-- Read More -->
                    <a href="<?php echo htmlspecialchars(getPostUrl($post)); ?>"
                      class="inline-flex items-center font-semibold text-[#171717] hover:text-[#166066] transition-colors group/btn">
                        Read More
                        <span class="ml-2 w-8 h-8 bg-[#EBFFD0] rounded-full flex items-center justify-center group-hover/btn:bg-[#8EC643] group-hover/btn:text-white transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </span>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="mt-12">
            <?php echo generatePagination($currentPage, $totalPages, rtrim($baseUrl, '?&')); ?>
        </div>
        <?php endif; ?>

        <?php else: ?>
        <!-- Empty State -->
        <div class="text-center py-20">
            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l6 6v10a2 2 0 01-2 2z"></path>
            </svg>
            <?php if (!empty($tag)): ?>
                <h3 class="text-xl font-medium text-gray-400">No posts found for tag "<?php echo htmlspecialchars($tag); ?>"</h3>
                <a href="blogs.php" class="mt-4 inline-block text-[#166066] font-semibold hover:underline">← View all posts</a>
            <?php else: ?>
                <h3 class="text-xl font-medium text-gray-400">No blog posts found</h3>
                <p class="text-gray-400 text-sm mt-2">Check back soon for new content!</p>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Above Footer Section -->
    <section class="bg-white px-6 py-10 md:px-16 md:py-20 flex flex-col md:flex-row items-center justify-between gap-10">
        <div class="flex-1 w-full">
            <img src="assets/AboveFooter.webp" alt="Solar Family"
                 class="rounded-md w-full h-[400px] object-cover">
        </div>
        <div class="flex-1 text-center md:text-left">
            <h2 class="text-3xl md:text-5xl md:ml-5 font-medium text-[#00382F] mb-8 leading-relaxed md:leading-[1.25]">
                "Lighting the Way for Generations&nbsp;to&nbsp;Come"
            </h2>
            <a href="#" class="inline-block px-8 py-3 bg-[#166066] text-white rounded-md hover:bg-[#00382F] transition md:ml-5 font-medium shadow-md">
                Get free site visit
            </a>
        </div>
    </section>

</main>

<?php include('includes/footer.php'); ?>