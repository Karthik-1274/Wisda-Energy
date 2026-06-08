<?php 
include('includes/header.php'); 

// 1. Database Connection
$db_host = 'localhost';
$db_user = 'u785970985_projectsUser';
$db_pass = 'W!$da1234';
$db_name = 'u785970985_projectsDb'; 



//   define('DB_HOST', 'localhost');
//     define('DB_USER', 'u785970985_wisdaenergy');
//     define('DB_PASS', 'Wisda@123#$');
//     define('DB_NAME', 'u785970985_wisdablogs');
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Get Slug and Fetch Data
$slug = isset($_GET['slug']) ? mysqli_real_escape_string($conn, $_GET['slug']) : '';
$query = "SELECT * FROM `projects-table` WHERE slug = '$slug' LIMIT 1";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("SQL Error: " . mysqli_error($conn));
}

$project = mysqli_fetch_assoc($result);

if (!$project) {
    echo "<div class='h-screen flex items-center justify-center font-sans text-xl'>Project not found.</div>";
    include('includes/footer.php');
    exit;
}

// 3. Decode JSON Data
// 3. Process Features Text
$specs = [];
$raw_features = $project['features_text'];

if (!empty($raw_features)) {
    // 1. Split the string by commas to get individual items
    $pairs = explode(',', $raw_features);
    
    foreach ($pairs as $pair) {
        // 2. Split each pair by the colon to separate Label and Value
        $exploded_pair = explode(':', $pair, 2);
        
        if (count($exploded_pair) == 2) {
            $label = trim($exploded_pair[0]);
            $value = trim($exploded_pair[1]);
            $specs[$label] = $value;
        }
    }
}
// $related_projects = json_decode($project['related_json'], true) ?? [];
$galleryImages = json_decode($project['gallery_links'], true) ?? [];
// $challenges_list = json_decode($project['challenges_json'], true) ?? [];
// $solutions_list = json_decode($project['solutions_json'], true) ?? [];

$related_query = "SELECT title, slug, featured_image FROM `projects-table` WHERE slug != '$slug' ORDER BY RAND() LIMIT 3";
$related_result = mysqli_query($conn, $related_query);
?>

<main class="bg-[#FDF6E6] text-gray-800">
    <div class="font-sans mb-20">
        <div class="relative h-[300px] bg-cover bg-center flex items-center justify-center text-center" 
             >
            <div class="absolute inset-0 bg-black opacity-50"></div>
            <div class="relative z-10 px-4">
                <h1 class="text-4xl md:text-5xl font-bold text-[#8EC643] md:mt-40 mt-10" style="font-family: 'Manrope', sans-serif;">
                    <?= htmlspecialchars($project['title']) ?>
                </h1>
            </div>
        </div>
    </div>
<?php 
  // Define your default image path once at the top or inline
  $default_img = 'assets/solar-power-station.webp'; 
  
  // Check if main_img exists and isn't an empty string
  $display_img = (!empty($project['featured_image'])) ? $project['featured_image'] : $default_img;
?>
    <section class="py-12 bg-[#FDF6E6]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            
            <div class="relative w-full">
                <img src="<?= $display_img ?>" 
     onerror="this.onerror=null;this.src='<?= $default_img ?>';" class="w-full h-[535px] object-cover rounded-[1rem] shadow-lg" alt="<?= $project['title'] ?>">
                
                <div class="absolute -bottom-10 right-10 hidden lg:block max-w-lg bg-[#FDF6E6] p-8 rounded-[2rem] shadow-xl z-10 border border-[#EBFFD0]">
                    <h4 class="text-xl font-bold text-[#166066] mb-4">Project Features & Specifications</h4>
                    <div class="grid grid-cols-2 gap-y-2 text-sm">
                        <?php foreach($specs as $label => $value): ?>
                            <span class="font-bold text-[#166066]"><?= htmlspecialchars($label) ?> :</span>
                            <span class="text-gray-700"><?= htmlspecialchars($value) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="flex flex-col xl:flex-row gap-12 pt-10">
                <!-- <aside class="w-full xl:w-1/3 order-2 xl:order-1 flex flex-col md:flex-row xl:flex-col gap-6">
                    <div class="bg-[#166066] p-6 md:p-8 rounded-[1.5rem] shadow-sm w-full md:w-1/2 xl:w-full">
                        <h4 class="text-white text-xl font-bold mb-6">Related Projects</h4>
                        <div class="space-y-6">
                            <?php foreach($related_projects as $rel): ?>
                            <a href="projects-single.php?slug=<?= $rel['slug'] ?>" class="flex items-center gap-4 group cursor-pointer no-underline">
                                <img src="<?= $rel['img'] ?>" class="w-16 h-16 rounded-2xl object-cover transition-transform group-hover:scale-105">
                                <div>
                                    <p class="text-[#8EC643] text-[10px] font-bold uppercase"><?= $rel['category'] ?></p>
                                    <h5 class="text-white font-semibold text-sm leading-tight"><?= $rel['title'] ?></h5>
                                </div>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="relative overflow-hidden rounded-[1.5rem] w-full md:w-1/2 xl:w-full h-[400px] md:h-auto xl:h-[535px] flex items-end p-6 md:p-8 group">
                        <img src="assets/new-beginning.webp"  class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent"></div>
                        <div class="relative z-10 space-y-3">
                            <h3 class="text-white text-xl md:text-2xl font-bold leading-tight">Ready to Switch <br>to Solar?</h3>
                            <p class="text-gray-300 text-xs">Join the green revolution today.</p>
                            <a href="contact-us.php" class="inline-block bg-[#8EC643] text-white px-5 py-2 rounded-full font-bold hover:bg-white hover:text-[#166066] transition-all text-sm">Get a Free Quote</a>
                        </div>
                    </div>
                </aside> -->
                <aside class="w-full xl:w-1/3 order-2 xl:order-1 flex flex-col md:flex-row xl:flex-col gap-6">
    
    <div class="bg-[#166066] p-6 md:p-8 rounded-[1.5rem] shadow-sm w-full md:w-1/2 xl:w-full">
        <h4 class="text-white text-xl font-bold mb-6">Related Projects</h4>
        <div class="space-y-6">
            <?php 
            // This uses the $related_result query: 
            // "SELECT title, slug, main_img FROM projects WHERE slug != '$slug' ORDER BY RAND() LIMIT 3"
            if (mysqli_num_rows($related_result) > 0):
                while($rel = mysqli_fetch_assoc($related_result)): 
                    // Fallback image logic for thumbnails
                    $thumb_img = (!empty($rel['featured_image'])) ? $rel['featured_image'] : $default_img;
            ?>
            <a href="projects-single.php?slug=<?= $rel['slug'] ?>" class="flex items-center gap-4 group cursor-pointer no-underline">
                <div class="flex-shrink-0">
                    <img src="<?= $thumb_img ?>" 
                         onerror="this.onerror=null;this.src='<?= $default_img ?>';"
                         class="w-16 h-16 rounded-2xl object-cover transition-transform group-hover:scale-105"
                         alt="<?= htmlspecialchars($rel['title']) ?>">
                </div>
                <div>
                    <p class="text-[#8EC643] text-[10px] font-bold uppercase tracking-wider">
                        <?= isset($rel['category']) ? htmlspecialchars($rel['category']) : 'Solar Project' ?>
                    </p>
                    <h5 class="text-white font-semibold text-sm leading-tight group-hover:text-[#8EC643] transition-colors">
                        <?= htmlspecialchars($rel['title']) ?>
                    </h5>
                </div>
            </a>
            <?php 
                endwhile; 
            else:
                echo "<p class='text-white/50 text-xs italic font-light'>Exploring more projects...</p>";
            endif;
            ?>
        </div>
    </div>
    
    <div class="relative overflow-hidden rounded-[1.5rem] w-full md:w-1/2 xl:w-full h-[400px] md:h-auto xl:h-[535px] flex items-end p-6 md:p-8 group">
        <img src="assets/new-beginning.webp" 
             class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 ">
        
        <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/40 to-transparent"></div>
        
        <div class="relative z-10 space-y-3">
            <h3 class="text-white text-xl md:text-2xl font-bold leading-tight">
                Ready to Switch <br>to Solar?
            </h3>
            <p class="text-gray-300 text-xs font-light">Join the green revolution today.</p>
            <a href="contact-us.php" class="inline-block bg-[#8EC643] text-white px-6 py-2.5 rounded-full font-bold hover:bg-white hover:text-[#166066] transition-all text-sm shadow-lg">
                Get a Free Quote
            </a>
        </div>
    </div>
</aside>
                <div class="w-full xl:w-2/3 order-1 xl:order-2 space-y-10">
                    <div class="space-y-4">
                        <!-- <h2 class="text-3xl font-bold text-[#166066]">Project Overview</h2> -->
                        <div class="project-content">
                            <?= $project['content'] ?>
                        </div>
                    </div>

                    <!-- <div class="space-y-4">
                        <h2 class="text-3xl font-bold text-[#166066]">Challenges & Solutions</h2>
                        <div class="text-gray-600 mb-6">
                            <?= htmlspecialchars($project['challenges_intro']) ?>
                        </div>
                        <div class="grid md:grid-cols-2 gap-8">
                            <div class="space-y-3">
                                <h4 class="font-bold text-[#166066]">Challenges:</h4>
                                <ul class="space-y-2 text-sm text-gray-600">
                                    <?php foreach($challenges_list as $item): ?>
                                        <li class="flex items-center gap-2">
                                            <span class="w-2 h-2 bg-[#8EC643] rounded-full"></span> 
                                            <?= htmlspecialchars($item) ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <div class="space-y-3">
                                <h4 class="font-bold text-[#166066]">Solutions:</h4>
                                <ul class="space-y-2 text-sm text-gray-600">
                                    <?php foreach($solutions_list as $item): ?>
                                        <li class="flex items-center gap-2">
                                            <span class="w-2 h-2 bg-[#166066] rounded-full"></span> 
                                            <?= htmlspecialchars($item) ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div> -->

                    <div class="space-y-4">
                        <!-- <h2 class="text-3xl font-bold text-[#166066]">Results & Impact</h2>
                        <div class="text-gray-600 leading-relaxed">
                            <?= $project['results_content'] ?>
                        </div> -->
                        
                        <div class="py-10 relative w-full"> 
                            <div class="swiper project-photo-slider rounded-[1.5rem] overflow-hidden shadow-lg w-full aspect-[4/3] md:h-[535px]">
                                <div class="swiper-wrapper">
                                    <?php foreach ($galleryImages as $image): ?>
                                        <div class="swiper-slide h-full">
                                            <img src="<?= $image ?>" class="w-full h-full object-cover" data-fancybox="gallery">
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="swiper-pagination"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const swiper = new Swiper('.project-photo-slider', {
        slidesPerView: 1,
        loop: true,
        autoplay: { delay: 3000 },
        pagination: { el: '.swiper-pagination', clickable: true },
        speed: 800,
    });
});
</script>
<style>
    /* Scope everything to .project-content to avoid breaking your header/footer */
    .project-content h1 {
        font-size: 2.25rem;
        font-weight: 700;
        color: #166066;
        margin-top: 2.5rem;
        margin-bottom: 1.25rem;
    }
    .project-content h2 {
        font-size: 1.875rem;
        font-weight: 700;
        color: #166066;
        margin-top: 2rem;
        margin-bottom: 1rem;
    }
    .project-content p {
        margin-bottom: 1.5rem;
        line-height: 1.75;
        color: #4B5563; /* text-gray-600 */
    }
    .project-content ul {
        list-style-type: disc;
        margin-left: 1.5rem;
        margin-bottom: 1.5rem;
    }
    .project-content li {
        margin-bottom: 0.5rem;
    }
    /* Style the parent container to act as a flexbox for all content */
.project-content {
    display: flex;
    flex-direction: column;
}

/* Whenever two ULs are next to each other, put them in a row */
.project-content ul + ul {
    display: grid;
    grid-template-columns: 1fr 1fr; /* Creates 2 columns automatically */
    gap: 20px;
    width: 100%;
}

/* On mobile, stack them back to 1 column */
@media (max-width: 768px) {
    .project-content ul + ul {
        grid-template-columns: 1fr;
    }
}
</style>

<!-- <style>
    /* Scope everything to the container */
    .project-content {
        display: flex;
        flex-direction: column;
    }
                                     
    .project-content h2 {
        font-size: 1.875rem;
        font-weight: 700;
        color: #166066;
        margin-top: 2rem;
        margin-bottom: 1rem;
    }

    .project-content p {
        margin-bottom: 1.5rem;
        line-height: 1.75;
        color: #4B5563;
    }

    /* Target the Challenges and Solutions headings */
    .project-content h4 {
        color: #166066;
        font-weight: 700;
        margin-top: 1rem;
        margin-bottom: 0.5rem;
    }

    /* THE AUTO-GRID LOGIC: 
       When two ULs are near each other, we wrap them in a grid layout */
    .project-content {
        display: grid;
        grid-template-columns: 1fr;
    }

    /* Styling the lists to appear side-by-side */
    /* We target the h4 and ul pairs to align them */
    @media (min-width: 768px) {
        /* This logic assumes your Challenges/Solutions are the only 
           consecutive H4+UL blocks in the project */
        .project-content {
            display: block; /* Fallback */
        }
        
        /* Layout logic to force side-by-side without extra DIVs */
        .project-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            column-gap: 40px;
        }

        /* Span full width for everything EXCEPT the specific list parts */
        .project-content > *:not(h4):not(ul) {
            grid-column: 1 / span 2;
        }
    }

    /* CUSTOM COLORED BULLETS */
    .project-content ul {
        list-style: none !important;
        padding-left: 0 !important;
        margin-bottom: 1.5rem;
    }

    .project-content ul li {
        position: relative;
        padding-left: 1.5rem;
        margin-bottom: 0.5rem;
        color: #4B5563;
    }

    .project-content ul li::before {
        content: "";
        position: absolute;
        left: 0;
        top: 8px;
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }

    /* Color the first list's bullets Green (Challenges) */
    .project-content h4 + ul li::before {
        background-color: #8EC643;
    }

    /* Color the second list's bullets Teal (Solutions) */
    .project-content ul + h4 + ul li::before {
        background-color: #166066;
    }
</style> -->


<?php include('includes/footer.php'); ?>