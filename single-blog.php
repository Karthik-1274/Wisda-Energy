<?php
// 1. Database Connection
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'wisda-blogs';

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// 2. Get slug from URL
$slug = isset($_GET['slug']) ? $conn->real_escape_string($_GET['slug']) : '';
if (empty($slug)) { header("Location: blogs-main.php"); exit; }

// 3. FETCH PRIMARY POST
$query = "SELECT * FROM posts WHERE slug = '$slug' AND status = 'published' LIMIT 1";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    $post = $result->fetch_assoc();
} else {
    header("Location: blogs-main.php"); exit;
}

// 4. FETCH PREVIOUS AND NEXT POSTS (Fixes the "Undefined $prev_post" error)
$prev_query = "SELECT slug, title FROM posts WHERE status = 'published' AND id < {$post['id']} ORDER BY id DESC LIMIT 1";
$next_query = "SELECT slug, title FROM posts WHERE status = 'published' AND id > {$post['id']} ORDER BY id ASC LIMIT 1";
$prev_result = $conn->query($prev_query);
$next_result = $conn->query($next_query);
$prev_post = ($prev_result && $prev_result->num_rows > 0) ? $prev_result->fetch_assoc() : null;
$next_post = ($next_result && $next_result->num_rows > 0) ? $next_result->fetch_assoc() : null;

// 5. FETCH RECENT STORIES (Fixes the "Undefined $popular_result" error)
$popular_query = "SELECT * FROM posts WHERE status = 'published' AND slug != '$slug' ORDER BY created_at DESC LIMIT 4";
$popular_result = $conn->query($popular_query);

// 6. Meta and Asset Preparation
$current_url = "http://localhost/wisda-php/single-blog.php?slug=" . htmlspecialchars($slug);
$share_title = htmlspecialchars($post['title']);
$image = !empty($post['featured_image']) ? $post['featured_image'] : 'https://via.placeholder.com/880x438';
// $image = 'assets/dummy.jpg';

$date = date('M d, Y', strtotime($post['published_at'] ?: $post['created_at']));

include('includes/header.php');
?>

<section class="bg-gray-50 py-8 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-6">
        <nav class="flex text-sm text-gray-500 font-medium">
            <a href="index.php" class="hover:text-[#8EC643]">Home</a>
            <span class="mx-2">/</span>
            <a href="blogs-main.php" class="hover:text-[#8EC643]">Blog</a>
            <span class="mx-2">/</span>
            <span class="text-gray-400 truncate"><?php echo htmlspecialchars($post['title']); ?></span>
        </nav>
    </div>
</section>

<section class="py-16 bg-[#FDFCF6] font-sans">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-12">
            
            <div class="lg:w-2/3">
                <article class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100">
                    <div class="w-full h-[300px] md:h-[450px] overflow-hidden">
                        <img src="<?php echo htmlspecialchars($image); ?>" alt="Blog Image" class="w-full h-full object-cover">
                    </div>

                    <div class="p-8 md:p-14">
                        <div class="flex items-center gap-4 text-gray-400 text-xs font-bold uppercase tracking-[2px] mb-6">
                            <span><i class="far fa-calendar text-[#8EC643] mr-1"></i> <?php echo $date; ?></span>
                            <span class="text-gray-200">|</span>
                            <span>BY ADMIN</span>
                        </div>

                        <h1 class="text-3xl md:text-5xl font-bold text-[#00382f] leading-tight mb-8">
                            <?php echo htmlspecialchars($post['title']); ?>
                        </h1>

                        <div class="prose prose-lg max-w-none text-gray-600 leading-relaxed space-y-6">
                            <?php echo $post['content']; ?>
                        </div>

                        <div class="mt-16 pt-8 border-t border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-6">
                            <h4 class="text-[#00382f] font-bold text-lg">Share this insight:</h4>
                            <div class="flex gap-3">
                                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($current_url); ?>" target="_blank" class="w-12 h-12 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-[#3b5998] hover:text-white transition-all shadow-sm">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="https://api.whatsapp.com/send?text=<?php echo urlencode($share_title . ' ' . $current_url); ?>" target="_blank" class="w-12 h-12 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-[#25D366] hover:text-white transition-all shadow-sm">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>

                <div class="mt-10 flex justify-between items-center px-4">
                    <?php if ($prev_post): ?>
                        <a href="single-blog.php?slug=<?php echo $prev_post['slug']; ?>" class="text-[#00382f] font-bold flex items-center gap-2 group">
                            <span class="w-10 h-10 rounded-full border border-gray-200 flex items-center justify-center group-hover:bg-[#8EC643] group-hover:text-white transition-all"><i class="fa fa-angle-left"></i></span> Previous
                        </a>
                    <?php else: ?><div></div><?php endif; ?>
                    
                    <a href="blogs-main.php" class="px-8 py-3 bg-[#00382f] text-white rounded-full font-bold hover:bg-[#8EC643] transition-all">All Blogs</a>

                    <?php if ($next_post): ?>
                        <a href="single-blog.php?slug=<?php echo $next_post['slug']; ?>" class="text-[#00382f] font-bold flex items-center gap-2 group">
                             Next <span class="w-10 h-10 rounded-full border border-gray-200 flex items-center justify-center group-hover:bg-[#8EC643] group-hover:text-white transition-all"><i class="fa fa-angle-right"></i></span>
                        </a>
                    <?php else: ?><div></div><?php endif; ?>
                </div>
            </div>
            <div class="lg:w-1/3 space-y-10">
    
    <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-50">
        <h3 class="text-xl font-bold text-[#00382f] mb-8 flex items-center gap-2">
            <span class="w-2 h-8 bg-[#8EC643] rounded-full"></span> Recent Stories
        </h3>
        <div class="space-y-6">
            <?php 
            // Reset pointer just in case
            if ($popular_result) { $popular_result->data_seek(0); }
            
            if ($popular_result && $popular_result->num_rows > 0): 
                while ($pop = $popular_result->fetch_assoc()): ?>
                <div class="flex items-center gap-4 group">
                    <div class="w-20 h-20 rounded-2xl overflow-hidden flex-shrink-0 bg-gray-100">
                        <img src="<?php echo !empty($pop['featured_image']) ? $pop['featured_image'] : 'https://via.placeholder.com/80'; ?>" 
                             class="w-full h-full object-cover group-hover:scale-110 transition-all duration-500">
                    </div>
                    <div>
                        <h4 class="font-bold text-[#00382f] leading-tight group-hover:text-[#8EC643] transition-colors">
                            <a href="single-blog.php?slug=<?php echo $pop['slug']; ?>">
                                <?php echo htmlspecialchars($pop['title']); ?>
                            </a>
                        </h4>
                        <span class="text-xs text-gray-400 mt-1 block font-bold">
                            <?php echo date('M d, Y', strtotime($pop['created_at'])); ?>
                        </span>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-gray-400 italic text-sm text-center">No other stories found.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-50">
        <h3 class="text-xl font-bold text-[#00382f] mb-6 flex items-center gap-2">
            <span class="w-2 h-8 bg-[#8EC643] rounded-full"></span> Explore Tags
        </h3>
        <div class="flex flex-wrap gap-2">
            <?php 
            // Logic to handle tags from the database string
            $tags_input = !empty($post['custom_tags']) ? $post['custom_tags'] : '';
            if (!empty($tags_input)) {
                // Remove spaces and split by comma
                $tags_array = array_filter(array_map('trim', explode(',', $tags_input)));
                foreach ($tags_array as $tag): ?>
                    <a href="blogs-main.php?tag=<?php echo urlencode($tag); ?>" 
                       class="px-4 py-2 bg-gray-50 text-gray-500 rounded-full text-xs font-bold hover:bg-[#8EC643] hover:text-white transition-all uppercase tracking-wider shadow-sm border border-gray-100">
                        #<?php echo htmlspecialchars($tag); ?>
                    </a>
                <?php endforeach;
            } else {
                echo '<p class="text-gray-400 italic text-sm px-2">No tags associated with this post.</p>';
            } ?>
        </div>
    </div>

</div>
            <!-- <div class="lg:w-1/3 space-y-10">
                <div class="bg-white p-8 rounded-[30px] shadow-sm border border-gray-50">
                    <h3 class="text-xl font-bold text-[#00382f] mb-8 flex items-center gap-2">
                        <span class="w-2 h-8 bg-[#8EC643] rounded-full"></span> Recent Stories
                    </h3>
                    <div class="space-y-6">
                        <?php if ($popular_result && $popular_result->num_rows > 0): ?>
                            <?php while ($pop = $popular_result->fetch_assoc()): ?>
                            <div class="flex items-center gap-4 group">
                                <div class="w-20 h-20 rounded-2xl overflow-hidden flex-shrink-0 bg-gray-100">
                                    <img src="<?php echo $pop['featured_image'] ?: 'https://via.placeholder.com/80'; ?>" class="w-full h-full object-cover group-hover:scale-110 transition-all">
                                </div>
                                <div>
                                    <h4 class="font-bold text-[#00382f] leading-tight group-hover:text-[#8EC643]">
                                        <a href="single-blog.php?slug=<?php echo $pop['slug']; ?>"><?php echo htmlspecialchars($pop['title']); ?></a>
                                    </h4>
                                    <span class="text-xs text-gray-400 mt-1 block font-bold"><?php echo date('M d, Y', strtotime($pop['created_at'])); ?></span>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p class="text-gray-400">No other stories found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>  -->
            <!-- <div class="lg:w-1/3 space-y-10">
    
    <div class="bg-white p-8 rounded-[30px] shadow-sm border border-gray-50">
        <h3 class="text-xl font-bold text-[#00382f] mb-8 flex items-center gap-2">
            <span class="w-2 h-8 bg-[#8EC643] rounded-full"></span> Recent Stories
        </h3>
        <div class="space-y-6">
            <?php if ($popular_result && $popular_result->num_rows > 0): ?>
                <?php while ($pop = $popular_result->fetch_assoc()): ?>
                <div class="flex items-center gap-4 group">
                    <div class="w-20 h-20 rounded-2xl overflow-hidden flex-shrink-0 bg-gray-100">
                        <img src="<?php echo !empty($pop['featured_image']) ? $pop['featured_image'] : 'https://via.placeholder.com/80'; ?>" 
                             class="w-full h-full object-cover group-hover:scale-110 transition-all duration-500">
                    </div>
                    <div>
                        <h4 class="font-bold text-[#00382f] leading-tight group-hover:text-[#8EC643] transition-colors">
                            <a href="single-blog.php?slug=<?php echo $pop['slug']; ?>">
                                <?php echo htmlspecialchars($pop['title']); ?>
                            </a>
                        </h4>
                        <span class="text-xs text-gray-400 mt-1 block font-bold">
                            <?php echo date('M d, Y', strtotime($pop['created_at'])); ?>
                        </span>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-gray-400 italic text-sm text-center">No other stories found.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="bg-white p-8 rounded-[30px] shadow-sm border border-gray-50">
        <h3 class="text-xl font-bold text-[#00382f] mb-6 flex items-center gap-2">
            <span class="w-2 h-8 bg-[#8EC643] rounded-full"></span> Explore Tags
        </h3>
        <div class="flex flex-wrap gap-2">
            <?php 
            // Fetching tags from the current post
            $tags_input = !empty($post['tags']) ? $post['tags'] : '';
            if (!empty($tags_input)) {
                // Split string by comma, trim whitespace, and remove empty values
                $tags_array = array_filter(array_map('trim', explode(',', $tags_input)));
                foreach ($tags_array as $tag): ?>
                    <a href="blogs-main.php?tag=<?php echo urlencode($tag); ?>" 
                       class="px-4 py-2 bg-gray-50 text-gray-500 rounded-full text-xs font-bold hover:bg-[#8EC643] hover:text-white transition-all uppercase tracking-wider shadow-sm border border-gray-100">
                        #<?php echo htmlspecialchars($tag); ?>
                    </a>
                <?php endforeach;
            } else {
                echo '<p class="text-gray-400 italic text-sm px-2">No tags associated with this post.</p>';
            } ?>
        </div>
    </div>
</div> -->
        </div>
    </div>
</section>

<?php 
$conn->close();
include('includes/footer.php'); 
?>