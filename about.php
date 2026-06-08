<?php include 'includes/header.php'; ?>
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
<div class="bg-[#FDF6E6] overflow-x-hidden">
    <section class="relative h-[250px] md:h-[400px] bg-cover bg-center flex items-center justify-center text-center" style="background-image: url('assets/images/about-hero.jpg');">
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="relative z-10 px-4">
            <h1 class="text-3xl md:text-5xl font-bold text-[#8EC643]" style="font-family: 'Manrope', sans-serif;">About Us</h1>
        </div>
    </section>

    <section class="text-[#00382F] font-sans px-6 md:px-12 py-12">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
                <div class="order-2 md:order-1">
                    <h2 class="text-2xl md:text-3xl font-bold mb-4" style="font-family: 'Manrope', sans-serif;">Who Are We?</h2>
                    <p class="mb-4 text-base md:text-lg">WISDA Energy stands for <span class="font-bold">Wisdom + Sustainability + Action.</span> We are a purpose-driven enterprise building a sustainable energy future.</p>
                    <button class="bg-[#8EC643] text-black px-6 py-2.5 rounded-full shadow font-semibold hover:bg-[#7ab837]">Get a Quote</button>
                </div>
                <div class="order-1 md:order-2">
                    <img src="assets/right-image.webp" alt="Solar" class="rounded-xl shadow-lg w-full h-auto object-cover">
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-16">
                <div class="bg-white p-6 rounded-xl shadow-md">
                    <h3 class="text-xl font-bold mb-3 text-[#8EC643]">Our Vision</h3>
                    <p class="text-sm md:text-base">We envision a solar-powered India where every rooftop generates clean energy.</p>
                </div>
                <div class="hidden lg:block">
                    <img src="assets/middle-image.webp" class="rounded-xl h-full object-cover">
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md">
                    <h3 class="text-xl font-bold mb-3 text-[#8EC643]">Our Mission</h3>
                    <p class="text-sm md:text-base">Leveraging government programs like PM Surya Ghar to accelerate adoption.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="px-6 md:px-12 py-16">
        <div class="max-w-7xl mx-auto space-y-16 md:space-y-24">
            <h2 class="text-3xl font-bold text-center mb-10">Our Leadership</h2>
            <?php foreach ($leaders as $leader): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                <div class="<?php echo $leader['reverse'] ? 'md:order-2' : ''; ?> flex justify-center">
                    <img src="assets/<?php echo $leader['image']; ?>" class="w-full max-w-[320px] rounded-2xl shadow-lg">
                </div>
                <div class="<?php echo $leader['reverse'] ? 'md:order-1' : ''; ?>">
                    <h3 class="text-2xl font-bold mb-4"><?php echo $leader['name']; ?></h3>
                    <?php foreach ($leader['bio'] as $p): ?>
                        <p class="mb-3 text-gray-700 text-sm md:text-base"><?php echo $p; ?></p>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="py-12 px-4">
        <div class="max-w-6xl mx-auto">
            <div class="flex flex-col md:flex-row items-center">
                <div class="w-full md:w-2/3 h-64 md:h-[400px]">
                    <img src="assets/AboutTestimonial.webp" class="w-full h-full object-cover rounded-2xl shadow-lg scale-x-[-1]">
                </div>
                <div class="w-[90%] md:w-1/2 bg-white p-6 md:p-10 rounded-xl shadow-2xl -mt-10 md:mt-0 md:-ml-20 z-10 border-l-4 border-[#8EC643]">
                    <p class="text-lg italic text-[#00382F]">“The team was professional and explained every step. Switching to solar was the best decision.”</p>
                    <p class="font-bold mt-4">~ Ananya Sharma</p>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>