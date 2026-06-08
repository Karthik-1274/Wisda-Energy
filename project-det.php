<?php include('includes/header.php'); ?>
<main class="bg-[#FDF6E6] text-gray-800">
    <div class="font-sans mb-20">
        <div class="relative h-[300px] bg-cover bg-center flex items-center justify-center text-center">
            <div class="absolute inset-0 bg-black opacity-50"></div>
            <div class="relative z-10 px-4">
                <h1 class="text-4xl md:text-5xl font-bold text-[#8EC643] md:mt-40 mt-10" style="font-family: 'Manrope', sans-serif;">Project Details</h1>
            </div>
        </div>
    </div>
    <?php
// Project Data (Dynamic content)
$project = [
    'main_img' => 'assets/solar-power-station.webp',
    'specs' => [
        'System type' => 'On-Grid Solar System',
        'Panel Capacity' => '10 kW',
        'Number of Panels' => '25',
        'Battery Storage' => 'No (Grid-Tied)',
        'Estimated Savings' => '30% Reduction in Electricity Bills',
        'Installation Time' => '2 Weeks',
    ],
    'related' => [
        ['title' => 'GreenTech Corporate Office', 'desc' => '50% Energy Cost Reduction', 'img' => 'assets/related-1.webp'],
        ['title' => 'SmartSolar Residences', 'desc' => 'Sustainable Living for Families', 'img' => 'assets/related-2.webp'],
        ['title' => 'Solar-Powered Retail Mall', 'desc' => 'Clean Energy for Business', 'img' => 'assets/related-3.webp'],
    ],
    'gallery' => [
        'images/project-photo-1.jpg',
        'images/project-photo-2.jpg',
        'images/project-photo-3.jpg'
    ]
];
?>

<section class="py-12 bg-[#FDF6E6]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        
        <div class="relative w-full">
            <img src="<?= $project['main_img'] ?>" class="w-full h-[535px] object-cover rounded-[1rem] shadow-lg" alt="Main Project Image">
            
            <div class="absolute -bottom-10 right-10 block lg:block max-w-lg bg-[#FDF6E6] p-8 rounded-[2rem] shadow-xl  z-10">
                <!-- <div class="static mt-6 lg:absolute lg:-bottom-10 lg:right-10 block max-w-lg bg-[#FDF6E6] p-6 md:p-8 rounded-[2rem] shadow-xl z-10 border border-[#EBFFD0] lg:border-none"> -->
                <h4 class="text-xl font-bold text-[#166066] mb-4">Project Features & Specifications</h4>
                <div class="grid grid-cols-2 gap-y-2 text-sm">
                    <?php foreach($project['specs'] as $label => $value): ?>
                        <span class="font-bold text-[#166066]"><?= $label ?> :</span>
                        <span class="text-gray-700"><?= $value ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="flex flex-col xl:flex-row gap-12 pt-10">
            
            <!-- <aside class="w-full xl:w-1/3 order-2 xl:order-1 space-y-8">
                <div class="bg-[#166066] p-8 rounded-[1.5rem] shadow-sm">
                    <h4 class="text-white text-xl font-bold mb-6">Related Projects</h4>
                    <div class="space-y-6">
                        <?php foreach($project['related'] as $rel): ?>
                        <div class="flex items-center gap-4 group cursor-pointer">
                            <img src="<?= $rel['img'] ?>" class="w-20 h-20 rounded-2xl object-cover transition-transform group-hover:scale-105" alt="">
                            <div>
                                <p class="text-[#8EC643] text-xs font-bold uppercase"><?= $rel['title'] ?></p>
                                <h5 class="text-white font-semibold text-sm leading-tight"><?= $rel['desc'] ?></h5>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="relative overflow-hidden rounded-[1.5rem] h-[400px] md:h-[535px] flex items-end p-8 group">
                    <img src="assets/new-beginning.webp" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                    <div class="relative z-10 space-y-4">
                        <h3 class="text-white text-2xl font-bold">Ready to Switch <br>to Solar ?</h3>
                        <p class="text-gray-200 text-sm">Take the first step towards a greener tomorrow. Contact us today for a free consultation and discover how Auron can transform your energy needs!</p>
                        <a href="contact.php" class="inline-block bg-[#8EC643] text-white px-6 py-2 rounded-full font-bold hover:bg-white hover:text-[#166066] transition-all">Get a Free Quote</a>
                    </div>
                </div>
            </aside> -->
            <aside class="w-full xl:w-1/3 order-2 xl:order-1 flex flex-col md:flex-row xl:flex-col gap-6 md:items-stretch">
    
    <div class="bg-[#166066] p-6 md:p-8 rounded-[1.5rem] shadow-sm w-full md:w-1/2 xl:w-full flex flex-col">
        <h4 class="text-white text-xl font-bold mb-6">Related Projects</h4>
        <div class="space-y-6 flex-grow">
            <?php foreach($project['related'] as $rel): ?>
            <div class="flex items-center gap-4 group cursor-pointer">
                <div class="flex-shrink-0">
                    <img src="<?= $rel['img'] ?>" class="w-16 h-16 rounded-2xl object-cover transition-transform group-hover:scale-105" alt="">
                </div>
                <div>
                    <p class="text-[#8EC643] text-[10px] md:text-xs font-bold uppercase"><?= $rel['title'] ?></p>
                    <h5 class="text-white font-semibold text-sm leading-tight"><?= $rel['desc'] ?></h5>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="relative overflow-hidden rounded-[1.5rem] w-full md:w-1/2 xl:w-full h-[400px] md:h-auto xl:h-[535px] flex items-end p-6 md:p-8 group">
        <img src="assets/new-beginning.webp" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="">
        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent"></div>
        
        <div class="relative z-10 space-y-3">
            <h3 class="text-white text-xl md:text-2xl font-bold leading-tight">Ready to Switch <br>to Solar?</h3>
            <p class="text-gray-200 text-xs md:text-sm line-clamp-2 xl:line-clamp-none">Take the first step towards a greener tomorrow. Contact us today!</p>
            <a href="contact-us.php" class="inline-block bg-[#8EC643] text-white px-5 py-2 rounded-full font-bold hover:bg-white hover:text-[#166066] transition-all text-sm">
                Get a Free Quote
            </a>
        </div>
    </div>
</aside>
            <main class="w-full xl:w-2/3 order-1 xl:order-2 space-y-10">
                <div class="space-y-4">
                    <h2 class="text-3xl font-bold text-[#166066]">Project Overview</h2>
                    <p class="text-gray-600 leading-relaxed">The Green Residences solar project was designed to provide clean, sustainable energy for a modern residential community. Our goal was to install an efficient On-Grid solar system that reduces electricity costs and promotes eco-friendly living.</p>
                </div>

                <div class="space-y-4">
                    <h2 class="text-3xl font-bold text-[#166066]">Challenges & Solutions</h2>
                    <p class="mb-0">
                Highlight the main challenges faced during the project and how they were overcome. Lorem ipsum dolor sit
                amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo.
              </p>
                    <div class="grid md:grid-cols-2 gap-8">
                        <div class="space-y-3">
                            <h4 class="font-bold text-[#166066]">Challenges:</h4>
                            <ul class="space-y-2 text-sm text-gray-600">
                                <li class="flex items-center gap-2"><span class="w-2 h-2 bg-[#8EC643] rounded-full"></span> Limited roof space</li>
                                <li class="flex items-center gap-2"><span class="w-2 h-2 bg-[#8EC643] rounded-full"></span> Optimal efficiency needs</li>
                            </ul>
                        </div>
                        <div class="space-y-3">
                            <h4 class="font-bold text-[#166066]">Solutions:</h4>
                            <ul class="space-y-2 text-sm text-gray-600">
                                <li class="flex items-center gap-2"><span class="w-2 h-2 bg-[#166066] rounded-full"></span> High-efficiency monocrystalline panels</li>
                                <li class="flex items-center gap-2"><span class="w-2 h-2 bg-[#166066] rounded-full"></span> Custom mounting structures</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <h2 class="text-3xl font-bold text-[#166066]">Results & Impact</h2>
                    <p class="mb-0">
                Since installation, Green Residences has seen a 30% reduction in electricity costs and a significant
                decrease in carbon emissions. This project has successfully demonstrated how solar energy can power
                sustainable communities. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus
                nec ullamcorper mattis, pulvinar dapibus leo.
              </p>
                    <!-- <div class="flex gap-4 overflow-x-auto pb-6 snap-x no-scrollbar">
                        <?php foreach($project['gallery'] as $img): ?>
                            <img src="<?= $img ?>" class="w-full md:w-[400px] h-64 flex-none object-cover rounded-3xl snap-center" alt="Gallery">
                        <?php endforeach; ?>
                    </div> -->
                    <?php
// Define your gallery images here
$galleryImages = [
    'assets/slider-1.webp',
    'assets/slider-2.webp',
    'assets/slider-3.webp'
    
];
?>

<div class="py-10 px-0 relative max-w-7xl mx-auto"> <div class="swiper project-photo-slider rounded-[1.5rem] overflow-hidden shadow-lg w-full aspect-[4/3] md:h-[535px]">
        <div class="swiper-wrapper">
            <?php foreach ($galleryImages as $image): ?>
                <div class="swiper-slide h-full">
                    <img src="<?= $image ?>" 
                         alt="Project Image" 
                         class="w-full h-full object-cover transition-transform duration-700 hover:scale-105 cursor-pointer"
                         data-fancybox="gallery">
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="swiper-pagination"></div>
    </div>
</div>

<style>
    /* Ensure the Swiper actually takes up space */
    .project-photo-slider {
        width: 100%;
    }
    
    /* Make arrows visible even if they overlap slightly */
    .swiper-button-next, .swiper-button-prev {
        z-index: 20;
        border: 1px solid #EBFFD0;
    }

    .swiper-pagination-bullet-active {
        background: #8EC643 !important;
    }
</style>

                </div>
            </main>
        </div>
    </div>
</section>

<style>
    /* Custom utility to hide scrollbar but allow scrolling */
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>
<script>
    const gallery = document.querySelector('.overflow-x-auto');
    let isDown = false;
    let startX;
    let scrollLeft;

    gallery.addEventListener('mousedown', (e) => {
        isDown = true;
        startX = e.pageX - gallery.offsetLeft;
        scrollLeft = gallery.scrollLeft;
    });
    gallery.addEventListener('mouseleave', () => isDown = false);
    gallery.addEventListener('mouseup', () => isDown = false);
    gallery.addEventListener('mousemove', (e) => {
        if(!isDown) return;
        e.preventDefault();
        const x = e.pageX - gallery.offsetLeft;
        const walk = (x - startX) * 2;
        gallery.scrollLeft = scrollLeft - walk;
    });
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const swiper = new Swiper('.project-photo-slider', {
        // Essential Settings for a Perfect Fit
        slidesPerView: 1,         // Show exactly 1 image
        spaceBetween: 0,          // No gaps between slides
        loop: true,               // Infinite loop
        centeredSlides: true,
        grabCursor: true,

        // Smooth Auto-sliding
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },

        // Effect: Fade or Slide? 
        // Use 'slide' for standard, or 'fade' for a premium look
        effect: 'slide', 
                speed: 800,
        // Pagination (The dots at the bottom)
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
    });
    setTimeout(() => {
            swiper.autoplay.start();
        }, 100);
});
</script>
</main>
<?php include('includes/footer.php'); ?>