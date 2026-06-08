

<?php ;
$meta = [
    'title' => "Wisda Energy | Leading Solar Power and Clean Energy Experts ",
    'description' => "Discover Wisda Energy, a trusted provider of rooftop solar, smart energy solutions and clean power systems for homes in Hyderabad.",
    'keywords' => "wisda energy, about wisda energy, solar company Hyderabad, clean energy experts, renewable energy company, rooftop solar installers",
    'canonical' => "https://www.wisda.in/about-us"


];
include('includes/header.php')

    ?>
<?php
// Leadership Data Array
$leaders = [
    [
        'name' => "Venkatesh Parasuram",
        'image' => "member-1.webp",
        'bio' => [
            "Venkat, a management postgraduate with 25+ years of experience, has worked across IT, telecom, and the NGO sector. As Chairman of CSI Hyderabad, he introduced initiatives to support young IT aspirants and later managed telecom projects worth Rs. 15 million. He played a key role in APFAMGS (FAO-UN) and the Safe Water Network by Paul Newman Foundation & PepsiCo, establishing 100+ community water plants in Andhra Pradesh and Telangana.",
            "At NTR Trust, he led the NTR Sujala Program, raising INR 90 million in CSR support and delivering safe water solutions to 66 lakh people. Currently, as Principal Consultant at Wisda Ventures, he continues his mission, supporting water treatment plants with a cumulative capacity of 2,34,000 LPH."
        ],
        'reverse' => false
    ],
    [
        'name' => "Narender Soma",
        'image' => "member-2.webp",
        'bio' => [
            "Narender, a management postgraduate with over a decade of experience in social development, has specialized in safe drinking water projects. He began his career with MARI Foundation, working at the grassroots level with Safe Water Network India.",
            "Later, at TATA Projects Community Development Trust, he managed water projects under the TATA Water Mission across five states. He then joined NTR Trust, where he oversaw operations of the NTR Sujala units, providing safe water to nearly 4 lakh people daily. Currently, as a consultant with Wisda, he continues to drive impactful water solutions for communities."
        ],
        'reverse' => true // Image on right for desktop
    ],
    [
        'name' => "Kishore P A",
        'image' => "member-3.webp",
        'bio' => [
            "Kishore, a management postgraduate with 22 years of experience, has worked across IT and FMCG sectors. He played a key role in building Bibo Water into a successful brand, managing sales, distribution, and production while implementing ISO 9001 and ISO 22000 standards.",
            "In addition to his FMCG expertise, he has experience in IT, particularly in Geographical Information Systems. Skilled in feasibility studies, data analysis, and business analytics, Kishore brings a multi-dimensional approach to developing effective solutions and products at Wisda."
        ],
        'reverse' => false
    ],
    [
        'name' => "Ramesh Bandi",
        'image' => "member-4.webp",
        'bio' => [
            "Ramesh Bandi epitomizes operational mastery in business, his distinguished tenure within the FMCG domain spanning over thirty years—a testament to his resolute dedication. An alumnus of IPE (Osmania University), complemented by certification in digital marketing from ISB, he wields grassroots sales and marketing expertise with the craftsmanship of a seasoned sculptor molding raw material into artistry.",
            "His adeptness in implementing Quality Management Systems ensures every initiative performs in concert with established protocols."
        ],
        'reverse' => true // Image on right for desktop
    ]
];
?>

<div class="bg-[#FDF6E6]">
    <div class="font-sans mb-20">
        <div class="relative h-[300px] bg-cover bg-center flex items-center justify-center text-center" style="background-image: url('assets/images/about-hero.jpg');">
            <div class="absolute inset-0 bg-black opacity-50"></div>
            <div class="relative z-10 px-4">
                <h1 class="text-4xl md:text-5xl font-bold text-[#8EC643] md:mt-40 mt-20" style="font-family: 'Manrope', sans-serif;"><b>About Us</b></h1>
            </div>
        </div>
    </div>

    <section class="text-[#00382F] font-sans px-4 md:px-12 py-16">
        <div class="max-w-7xl mx-auto">
            <div class="grid md:grid-cols-2 gap-10 items-center md:mb-20">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-bold" style="font-family: 'Manrope', sans-serif;">Who Are We?</h2>
                    <p class="mb-4 mt-5 text-base sm:text-lg">WISDA Energy stands for <em>Wisdom + Sustainability + Action.</em> We are a purpose-driven socio-commercial enterprise committed to building a clean, inclusive, and sustainable energy future for India.</p>
                    <p class="mb-6 mt-5 text-base sm:text-lg">Inspired by the motto <em>“Together for Future,”</em> we work hand-in-hand with citizens, communities, corporates, and government bodies to make solar energy accessible and affordable.</p>
                    <a href="contact-us" class="bg-[#8EC643] transition-colors text-black px-6 py-2.5 rounded-full shadow hover:bg-[#7ab837] font-semibold">Get a Quote</a>
                </div>
                <div class="hidden md:flex justify-center items-center">
    <img 
            src="assets/right-image.webp" 
        alt="Solar Panel" 
        class="rounded-xl shadow-xl object-cover w-full max-w-[90%] lg:max-w-[500px] h-auto transition-transform hover:scale-[1.02]"
    >
</div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-xl shadow-md">
                    <h3 class="text-xl sm:text-[22px] font-bold mb-4 text-[#8EC643]" style="font-family: 'Manrope', sans-serif;">Our Vision</h3>
                    <p class="text-base leading-relaxed text-gray-700">We envision a solar-powered India where every rooftop generates clean energy, every village is energy-resilient, and every citizen actively participates in building a sustainable future. By turning homes into power hubs and empowering rural communities, we aim to create a collective movement toward cleaner, greener living—one rooftop, one village, one citizen at a time.</p>
                </div>
                
                <div class="flex justify-center items-center">
                    <img src="assets/middle-image.webp" alt="Solar Installation" class="rounded-lg shadow-lg object-cover w-full h-full max-h-[400px]">
                </div>

                <div class="bg-white p-8 rounded-xl shadow-md">
                    <h3 class="text-xl sm:text-[22px] font-bold mb-4 text-[#8EC643]" style="font-family: 'Manrope', sans-serif;">Our Mission</h3>
                    <p class="text-base leading-relaxed text-gray-700">Leverage flagship government programs like PM Surya Ghar, PM Kusum, and State Solar Policies to accelerate adoption of clean energy. Empower communities and local entrepreneurs to drive decentralized solar projects. Collaborate with Government, NGOs, and CSR foundations to scale sustainable infrastructure. Promote energy independence while ensuring environmental equity.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="font-sans px-4 md:px-12 py-16">
        <div class="max-w-7xl mx-auto space-y-24">
            <h2 class="text-3xl font-bold text-center md:text-left mb-16" style="font-family: 'Manrope', sans-serif;">Our Leadership</h2>
            
            <?php foreach ($leaders as $leader): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div class="flex justify-center <?php echo $leader['reverse'] ? 'md:order-2' : ''; ?>">
                    <img src="assets/<?php echo $leader['image']; ?>" alt="<?php echo $leader['name']; ?>" class="w-full max-w-[350px] h-auto object-cover rounded-2xl shadow-lg border-4 border-white">
                </div>
                
                <div class="<?php echo $leader['reverse'] ? 'md:order-1' : ''; ?>">
                    <h3 class="text-2xl sm:text-3xl font-bold mb-6 text-[#00382F]" style="font-family: 'Manrope', sans-serif;"><?php echo $leader['name']; ?></h3>
                    <?php foreach ($leader['bio'] as $paragraph): ?>
                        <p class="text-base mb-4 leading-relaxed text-gray-800"><?php echo $paragraph; ?></p>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- <section class="font-sans py-20 bg-white">
        <div class="max-w-7xl mx-auto grid md:grid-cols-2 items-center gap-0">
            <div class="relative h-[400px] overflow-hidden rounded-l-2xl hidden md:block">
                <img src="assets/AboutTestimonial.webp" alt="Solar Worker" class="object-cover w-full h-full scale-x-[-1]">
            </div>
            <div class="bg-[#8EC643]/10 p-10 md:p-16 md:-ml-12 z-10 rounded-2xl shadow-xl backdrop-blur-sm">
                <p class="text-xl md:text-2xl italic text-[#00382F] leading-relaxed mb-6">“The team was professional and explained every step. Switching to solar was the best decision for our home.”</p>
                <p class="font-bold text-[#00382F]">~ Ananya Sharma</p>
            </div>
        </div>
    </section> -->
    <?php
// Testimonial Data
$testimonials = [
    [
        'text' => '“WISDA made going solar effortless. From the first visit to installation, everything was smooth, and now our bills are almost half!”',
        'author' => '~ Vishwesh Thakur',
    ],
    [
        'text' => '“The team was professional and explained every step. Switching to solar was the best decision for our home.”',
        'author' => '~ Ananya Sharma',
    ],
    [
        'text' => '“Great service and excellent support even after installation. Highly recommend WISDA to anyone considering solar.”',
        'author' => '~ Rohan Mehta',
    ],
];
?>

<!-- <section class="font-sans md:mt-20 md:mb-0 -mb-34 overflow-hidden bg-[#FDF6E6]">
    <div class="grid md:grid-cols-2">
        <div class="relative w-screen h-[400px] overflow-hidden">
            <img 
                src="assets/AboutTestimonial.webp" 
                alt="Solar Worker" 
                class="absolute inset-0 w-full h-full object-cover object-bottom scale-x-[-1]"
            >
        </div>

        <div class="flex items-center justify-center px-4 py-16">
            <div id="testimonial-card" class="-mt-120 bg-white max-w-xl rounded-lg p-8 md:mt-0 md:p-10 md:-ml-[600px] z-40 md:w-[700px] opacity-80 transition-all duration-500 shadow-xl border border-white/20">
                <p id="testimonial-text" class="text-lg md:text-xl leading-relaxed mb-4 transition-opacity duration-300">
                    <?php echo $testimonials[0]['text']; ?>
                </p>
                <p id="testimonial-author" class="mt-2 text-sm text-gray-600">
                    <?php echo $testimonials[0]['author']; ?>
                </p>
            </div>
        </div>
    </div>
</section> -->
<section class="font-sans md:mt-20 overflow-hidden bg-[#FDF6E6]">
    <div class="relative flex flex-col md:grid md:grid-cols-2">
        
        <div class="relative w-screen h-[450px] md:h-[400px] overflow-hidden">
            <img 
                src="assets/AboutTestimonial.webp" 
                alt="Solar Worker" 
                class="absolute inset-0 w-full h-full object-cover object-bottom scale-x-[-1]"
            >
            <div class="absolute inset-0 bg-black/10 md:hidden"></div>
        </div>

        <div class="absolute inset-0 flex items-center justify-center px-6 md:static md:flex md:px-0">
            <div id="testimonial-card" class="relative bg-white/90 md:bg-white rounded-xl p-6 md:p-10 z-40 w-full max-w-[350px] md:max-w-none md:w-[700px] opacity-80 md:-ml-[600px] shadow-2xl border border-white/20 transition-all duration-500">
                <p id="testimonial-text" class="text-base md:text-xl leading-relaxed mb-4 text-gray-800">
                    <?php echo $testimonials[0]['text']; ?>
                </p>
                <p id="testimonial-author" class="mt-2 text-sm text-gray-600 font-semibold">
                    <?php echo $testimonials[0]['author']; ?>
                </p>
            </div>
        </div>
        
    </div>
</section>
<script>
    const testimonials = <?php echo json_encode($testimonials); ?>;
    let currentIndex = 0;
    const textEl = document.getElementById('testimonial-text');
    const authorEl = document.getElementById('testimonial-author');

    function updateTestimonial() {
        // Smooth transition effect
        textEl.classList.add('opacity-0');
        authorEl.classList.add('opacity-0');

        setTimeout(() => {
            currentIndex = (currentIndex + 1) % testimonials.length;
            
            textEl.innerText = testimonials[currentIndex].text;
            authorEl.innerText = testimonials[currentIndex].author;

            textEl.classList.remove('opacity-0');
            authorEl.classList.remove('opacity-0');
        }, 400);
    }

    // Slide every 5 seconds
    setInterval(updateTestimonial, 5000);
</script>
   <!-- <section class="font-sans md:mt-20 md:mb-0 -mb-34">
    <div class="grid md:grid-cols-2">
        <div class="relative w-screen h-[400px] overflow-hidden">
            <img 
                src="assets/AboutTestimonial.webp" 
                alt="Solar Worker" 
                class="object-cover object-bottom scale-x-[-1]" 
                style="position:absolute; height:100%; width:100%; left:0; top:0; right:0; bottom:0;"
            >
        </div>

        <div class="flex items-center justify-center px-4 py-16">
            <div class="bg-white max-w-xl rounded-lg p-8 md:mt-0 md:p-10 md:-ml-[600px] z-40 md:w-[700px] opacity-90 transition-all duration-500 shadow-2xl">
                <p class="text-lg md:text-xl leading-relaxed mb-4 text-[#00382F]">
                    “The team was professional and explained every step. Switching to solar was the best decision for our home.”
                </p>
                
                <div class="flex items-center gap-2 mt-2">
                    <span class="w-4 h-[1px] bg-[#8EC643]"></span>
                    <p class="text-sm font-bold uppercase tracking-wider text-gray-600">
                        ~ Ananya Sharma
                    </p>
                </div>
            </div>
        </div>
    </div>
</section> -->
</div>
<?php include 'includes/footer.php'; ?>