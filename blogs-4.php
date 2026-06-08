<?php
// 1. Simulation of Database Settings
$posts_per_page = 6;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$tag_filter = isset($_GET['tag']) ? htmlspecialchars($_GET['tag']) : '';

// 2. DUMMY DATA ARRAY (Simulating 8 posts to test pagination)
$dummy_posts = [];
for ($i = 1; $i <= 8; $i++) {
    $dummy_posts[] = [
        'title' => "WISDA Project Update #$i",
        'slug' => "wisda-update-$i",
        'featured_image' => ($i % 2 == 0) ? 'https://www.zenwayspaces.com/sample.jpg' : '', 
        'published_at' => "2026-03-" . (10 + $i),
        'created_at' => "2026-03-01",
        'content' => "Solar energy is a powerful, renewable resource captured from the sun's rays. In WISDA post #$i, we explore how photovoltaic cells convert sunlight directly into electricity.",
        'tags' => ($i % 2 == 0) ? 'PHP,Web' : 'Design,Tailwind'
    ];
}

// 3. Logic for Pagination on Dummy Data
$total_posts = count($dummy_posts);
$total_pages = ceil($total_posts / $posts_per_page);
$offset = ($page - 1) * $posts_per_page;

// Slice the array to show only 6 posts based on the current page
$display_posts = array_slice($dummy_posts, $offset, $posts_per_page);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>WISDA Blog Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
</head>
<body class="bg-gray-100 p-8 font-sans">

    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold mb-8 text-[#00382f]">WISDA Blog Posts</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php if (!empty($display_posts)): ?>
                <?php foreach ($display_posts as $post): 
                    // 1. Assign variables from the dummy array
                    $title = htmlspecialchars($post['title']);
                    $slug  = htmlspecialchars($post['slug']);
                    
                    // 2. Process Image Logic
                    $image = !empty($post['featured_image']) 
                             ? $post['featured_image'] 
                             : 'https://via.placeholder.com/473x373?text=WISDA+Preview';

                    // 3. Process Date Logic
                    $date = date('M d, Y', strtotime($post['published_at'] ?: $post['created_at']));

                    // 4. Process Excerpt (Limit to 120 chars)
                    $excerpt = substr(strip_tags($post['content']), 0, 120) . '...';
                ?>
                
                <div class="group bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-shadow duration-300 border border-gray-100 flex flex-col">
                    
                    <div class="relative overflow-hidden h-60">
                        <img src="<?php echo $image; ?>" 
                             alt="<?php echo $title; ?>" 
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        
                        <div class="absolute top-4 left-4 bg-[#8EC643] text-white text-xs font-bold px-3 py-1 rounded-full uppercase">
                            WISDA
                        </div>
                    </div>

                    <div class="p-6 flex flex-col flex-grow">
                        <span class="text-xs text-gray-400 mb-2 uppercase tracking-widest font-bold"><?php echo $date; ?></span>
                        <h4 class="text-xl font-medium text-[#00382f] leading-tight mb-3 transition-colors">
                            <?php echo $title; ?>
                        </h4>
                        
                        <p class="text-gray-600 text-sm mb-6 flex-grow">
                            <?php echo htmlspecialchars($excerpt); ?>
                        </p>

                        <a href="/blog/<?php echo $slug; ?>" 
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
            <?php else: ?>
                <div class="col-span-full text-center py-20">
                    <p class="text-gray-500 font-medium">No blog posts available at the moment.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="mt-12 flex justify-center gap-3">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?page=<?php echo $i; ?>" 
                   class="px-5 py-2 rounded-full font-bold transition-all <?php echo ($page == $i) ? 'bg-[#8EC643] text-white' : 'bg-white text-[#00382f] border border-gray-200 hover:bg-gray-50'; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
        </div>
    </div>

</body>
</html>