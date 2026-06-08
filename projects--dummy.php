
<?php ;
$meta = [
    'title' => "Solar Project Portfolio | Wisda Energy Installations",
    'description' => "View real rooftop solar installations, residential setups, and commercial clean energy projects done by Wisda Energy across Hyderabad.",
    'keywords' => "solar projects Hyderabad, rooftop solar case studies, wisda energy projects, solar installation portfolio, solar success stories",
    'canonical' => "https://www.wisda.in/projects"


];
include('includes/header.php')

    ?>
<main class="bg-[#FDF6E6] text-gray-800">
    <div class="font-sans mb-20">
        <div class="relative h-[300px] bg-cover bg-center flex items-center justify-center text-center">
            <div class="absolute inset-0 bg-black opacity-50"></div>
            <div class="relative z-10 px-4">
                <h1 class="text-4xl md:text-5xl font-bold text-[#8EC643] md:mt-40 mt-10" style="font-family: 'Manrope', sans-serif;">Projects</h1>
            </div>
        </div>
    </div>

    <?php
// 1. Centralized Data (Easier to manage than repeating HTML)
$categories = [
    ['filter' => '*', 'name' => 'All Projects'],
    ['filter' => 'business', 'name' => 'Business'],
    ['filter' => 'energy', 'name' => 'Energy'],
    ['filter' => 'finance', 'name' => 'Finance'],
    ['filter' => 'supply-chain', 'name' => 'Supply Chain'],
];

$projects = [
    ['title' => 'Chain Finance Program',     'tags' => 'ECO, Supply Chain', 'category' => 'business finance', 'image' => 'assets/project1.png'],
    ['title' => 'Public Attitude Tracker',   'tags' => 'Digital Product',   'category' => 'energy supply-chain', 'image' => 'assets/project1.png'],
    ['title' => 'Smarter Energy Management', 'tags' => 'ECO, Business',      'category' => 'energy business', 'image' => 'assets/project1.png'],
    ['title' => 'Solar Task Management',     'tags' => 'Creative Work',     'category' => 'supply-chain business', 'image' => 'assets/project1.png'],
    ['title' => 'Wind Energy Initiative',    'tags' => 'ECO, Supply Chain', 'category' => 'energy finance', 'image' => 'assets/project1.png'],
    ['title' => 'Historical Energy Data',    'tags' => 'Finance, Supply',   'category' => 'finance supply-chain', 'image' => 'assets/project1.png'],
];
?>

<style>
    /* Ensure smooth fading for the filter effect */
    .project-item {
        transition: opacity 0.4s ease, transform 0.4s ease;
    }
</style>

<section class="py-16 bg-[#FDF6E6]">
    <div class="max-w-7xl mx-auto px-6">
        
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-[#166066]">Our Latest Projects</h2>
            <p class="text-gray-600 mt-4 max-w-2xl mx-auto">Explore how we are empowering India through sustainable energy solutions and innovative business practices.</p>
        </div>

        <!-- <div class="flex justify-center mb-12">
            <ul id="filter-menu" class="flex flex-wrap justify-center gap-3 bg-white p-2 rounded-full shadow-sm border border-[#EBFFD0]">
                <?php foreach ($categories as $index => $cat): ?>
                    <li class="filter-btn cursor-pointer px-6 py-2 rounded-full text-sm font-semibold transition-all duration-300 
                        <?= $index === 0 ? 'bg-[#8EC643] text-white shadow-md' : 'text-[#166066] hover:bg-[#EBFFD0]'; ?>"
                        data-filter="<?= $cat['filter']; ?>">
                        <?= $cat['name']; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div> -->

        <div id="project-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($projects as $project): ?>
                <div class="project-item group relative overflow-hidden rounded-xl bg-white shadow-sm hover:shadow-xl" 
                     data-category="<?= $project['category']; ?>">
                    
                    <div class="aspect-[4/3] overflow-hidden">
                        <img src="<?= $project['image']; ?>" alt="<?= $project['title']; ?>" 
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    </div>

                    <div class="p-6">
                        <span class="text-xs font-bold text-[#8EC643] uppercase tracking-wider">
                            <?= $project['tags']; ?>
                        </span>
                        <h4 class="text-xl font-bold text-[#166066] mt-1 group-hover:text-[#8EC643] transition-colors">
                            <a href="project-det.php"><?= $project['title']; ?></a>
                            
                        </h4>
                        
                        <div class="mt-4 flex items-center text-sm font-bold text-[#166066] opacity-0 translate-y-2 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
                            <a href="project-det.php">View Case Study</a>
                            
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const items = document.querySelectorAll('.project-item');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // 1. Update active button UI
            filterBtns.forEach(b => {
                b.classList.remove('bg-[#8EC643]', 'text-white', 'shadow-md');
                b.classList.add('text-[#166066]', 'hover:bg-[#EBFFD0]');
            });
            this.classList.add('bg-[#8EC643]', 'text-white', 'shadow-md');
            this.classList.remove('text-[#166066]', 'hover:bg-[#EBFFD0]');

            // 2. Filter Logic
            const filter = this.getAttribute('data-filter');

            items.forEach(item => {
                const categories = item.getAttribute('data-category').split(' ');
                
                if (filter === '*' || categories.includes(filter)) {
                    // Show item
                    item.style.display = 'block';
                    setTimeout(() => {
                        item.style.opacity = '1';
                        item.style.transform = 'scale(1)';
                    }, 10);
                } else {
                    // Hide item
                    item.style.opacity = '0';
                    item.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        item.style.display = 'none';
                    }, 400); // Matches the transition duration
                }
            });
        });
    });
});
</script>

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