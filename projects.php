
<?php
// Database connection for blog posts
$db_host = 'localhost';
$db_user = 'u785970985_projectsUser';
$db_pass = 'W!$da1234';
$db_name = 'u785970985_projectsDb'; 


//change this to wisda-projects

//   define('DB_HOST', 'localhost');
//     define('DB_USER', 'u785970985_wisdaenergy');
//     define('DB_PASS', 'Wisda@123#$');
//     define('DB_NAME', 'u785970985_wisdablogs');

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get tag filter if exists
$tag_filter = isset($_GET['tag']) ? $conn->real_escape_string(trim($_GET['tag'])) : '';

// Pagination settings
$posts_per_page = 6;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $posts_per_page;

// Build query with tag filter - IMPROVED EXACT MATCHING
$where_clause = "status = 'published'";
if (!empty($tag_filter)) {
    // Exact tag matching - checks for tag at start, middle, or end of comma-separated list
    $escaped_tag = $conn->real_escape_string($tag_filter);
    $where_clause .= " AND (
        tags = '$escaped_tag' OR 
        tags LIKE '$escaped_tag,%' OR 
        tags LIKE '%,$escaped_tag,%' OR 
        tags LIKE '%,$escaped_tag' OR
        tags LIKE '% $escaped_tag' OR
        tags LIKE '$escaped_tag %' OR
        tags LIKE '% $escaped_tag,%' OR
        tags LIKE '%,$escaped_tag %'
    )";
}

// Get total published posts count
$count_query = "SELECT COUNT(*) as total FROM `projects-table` WHERE $where_clause";
$count_result = $conn->query($count_query);
$total_posts = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_posts / $posts_per_page);

// Get published posts with pagination
$query = "SELECT * FROM `projects-table` WHERE $where_clause ORDER BY published_at DESC, created_at DESC LIMIT $posts_per_page OFFSET $offset";
$result = $conn->query($query);

// $meta = [
//     'title' => !empty($tag_filter) ? "Blog - " . htmlspecialchars($tag_filter) . " - Zenway Spaces" : "Blog - Zenway Spaces",
//     'description' => !empty($tag_filter) ? "Blog posts about " . htmlspecialchars($tag_filter) : "Read our latest blog posts and news about interior design",
//     'keywords' => "blog, interior design, home decor, news",
//     'canonical' => "https://www.wisdaenergy.com/blogs"
// ];

 include('includes/header.php'); ?>
<main class="bg-[#FDF6E6] text-gray-800">
    <div class="font-sans mb-20">
        <div class="relative h-[350px] bg-cover bg-center flex items-center justify-center text-center">
            <div class="absolute inset-0 bg-black opacity-50"></div>
            <div class="relative z-10 px-4">
                <h1 class="text-5xl md:text-6xl font-bold text-[#8EC643] mb-6" style="font-family: 'Manrope', sans-serif;">
            Projects
        </h1>

        <nav class="flex items-center space-x-3 text-lg md:text-xl text-[#8EC643]">
            <a href="index.php" class="hover:text-[#8EC643] transition-colors font-medium">Home</a>
            
            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>

            <span class="font-medium">Projects</span>
        </nav>
            </div>
        </div>
    </div>
    <!-- -------------------------------------------------- -->
  <!-- <div class="bg-[#e0f2f1] py-16 md:py-24 px-6 md:px-20 mb-12">
    <div class="max-w-7xl mx-auto">
        
    </div>
</div> -->

     <div class="max-w-7xl mx-auto px-6 py-12">
    <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-[#171717]">Our Latest Projects</h2>
            <!-- <p class="text-gray-600 mt-4 max-w-2xl mx-auto">Explore how we are empowering India through sustainable energy solutions and innovative business practices.</p> -->
        </div>


    <!-- the real code of each div is following -->

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($post = $result->fetch_assoc()): 
            // 1. Assign variables from the database row
            $title = htmlspecialchars($post['title']);
            $slug  = htmlspecialchars($post['slug']);
            
            // 2. Process Image Logic
            // Checking if the image exists in DB, otherwise use placeholder
            $image = !empty($post['featured_image']) 
                             ? $post['featured_image'] 
                             :'assets/dummy.jpg';
            //  $image ='assets/dummy.jpg';
            // 3. Process Date Logic
            $date = date('M d, Y', strtotime($post['published_at'] ?: $post['created_at']));

            // 4. Process Excerpt (Limit to 120 chars)
            $excerpt = substr(strip_tags($post['content']), 0, 120) . '...';
        ?>
        
        <div class="group bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-shadow duration-300 border border-gray-100 flex flex-col">
            <div class="relative overflow-hidden h-60">
                <img src="<?php echo $image; ?>" 
                     alt="<?php echo $title; ?>" 
                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                
                <!-- <div class="absolute top-4 left-4 bg-[#8EC643] text-white text-xs font-bold px-3 py-1 rounded uppercase">
                    WISDA
                </div> -->
            </div>

            <div class="p-6 flex flex-col flex-grow">
                <!-- <span class="text-xs text-gray-400 mb-2 uppercase tracking-widest font-bold"><?php echo $date; ?></span> -->
                <h4 class="text-xl font-medium text-[#00382f] leading-tight mb-3 transition-colors">
                    <a href="projects-single.php?slug=<?php echo $slug; ?>" 
                   class="inline-flex items-center font-semibold text-[#171717] hover:text-[#166066] transition-colors group/btn">
                    <?php echo $title; ?></a>
                </h4>
                
                <p class="text-gray-600 text-sm mb-6 flex-grow">
                    <?php echo htmlspecialchars($excerpt); ?>
                </p>

                <a href="projects-single.php?slug=<?php echo $slug; ?>" 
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

        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-span-full text-center py-20">
            <p class="text-gray-500 font-medium">No projects posts available at the moment.</p>
        </div>
    <?php endif; ?>
</div>
        <div class="mt-12 flex justify-center gap-3">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?page=<?php echo $i; ?>" 
                   class="px-5 py-2 rounded font-bold transition-all <?php echo ($page == $i) ? 'bg-[#8EC643] text-white' : 'bg-white text-[#00382f] border border-gray-200 hover:bg-gray-50'; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
        </div>  
      
    
</div>

<!-- this is abovefooter section.  -->

    <section class="bg-white px-6 py-10 md:px-16 md:py-20 flex flex-col md:flex-row items-center justify-between gap-10">
    <div class="flex-1 w-full">
        <img 
            src="assets/AboveFooter.webp" 
            alt="Solar Family" 
            class="rounded-md w-full h-[400px] object-cover"
        >
    </div>

    <div class="flex-1 text-center md:text-left">
        <h2 class="text-3xl md:text-5xl md:ml-5 font-medium text-[#00382F] mb-8 leading-relaxed md:leading-[1.25]">
            “Lighting the Way for Generations&nbsp;to&nbsp;Come”
        </h2>
        
        <a href="#" class="inline-block px-8 py-3 bg-[#166066] text-white rounded-md hover:bg-[#00382F] transition md:ml-5 font-medium shadow-md">
            Get free site visit
        </a>
    </div>
</section>
    </main>
<?php include('includes/footer.php'); ?>