
<?php ;
$meta = [
    'title' => "Solar Services FAQs | Wisda Energy Questions & Answers",
    'description' => "Find answers to common solar questions including installation, pricing, subsidies, maintenance, warranties, and how Wisda Energy helps you save.",
    'keywords' => "solar faqs, solar questions, rooftop solar help, wisda faqs, solar subsidy faq, solar maintenance questions",
    'canonical' => "https://www.wisda.in/faqs"


];
include('includes/header.php')

    ?>
    

<main class="bg-[#FDF6E6] text-gray-800">
    <div class="font-sans mb-20">
        <div class="relative h-[300px] bg-cover bg-center flex items-center justify-center text-center" style="background-image: url('assets/CareerBanner.png');">
            <div class="absolute inset-0 bg-black opacity-50"></div>
            <div class="relative z-10 px-4">
                <h1 class="text-4xl md:text-5xl font-bold text-[#8EC643] md:mt-40 mt-10" style="font-family: 'Manrope', sans-serif;">FAQs</h1>
            </div>
        </div>
    </div>
    <?php
// FAQ Data Array (You can easily add the 'answer' text here)
$faqs = [
    ["q" => "What is a Rooftop Solar Project?", "a" => "A rooftop solar project involves installing solar panels on the roof of your home to generate electricity using sunlight. The power generated can be used for household consumption, and any surplus can be fed back to the grid through net metering."],
    ["q" => "What is the PM Surya Ghar: Muft Bijli Yojana?", "a" => "The PM Surya Ghar: Muft Bijli Yojana, launched by the Government of India, aims to provide free electricity up to 300 units per month for households that adopt rooftop solar. The scheme includes subsidies, financial support, and easy loan facilities to make solar energy affordable for domestic consumers."],
    ["q" => "Who can apply for the PM Surya Ghar scheme?", "a" => "Any residential household with a suitable rooftop can apply. The house must have a valid electricity connection in the name of the applicant. The rooftop must be technically feasible for installing solar panels (sufficient space, sunlight availability, and structural strength)."],
    ["q" => "What financial benefits are available under the PM Surya Ghar scheme?", "a" => "Central Government Subsidy: Up to ₹78,000 subsidy (depending on the system capacity). Zero upfront cost option: Consumers can apply for loans from banks/NBFCs where subsidies directly reduce the loan burden. Savings on electricity bills: Reduced or zero monthly power bills, plus income from selling excess power to the grid."],

    ["q" => "How much subsidy will I get for my rooftop solar system?", "a" => "The subsidy is linked to the capacity of the system: 1 kW – Rs. 30,000/- 2 kW - Rs. 60,000/- 3 kW or above - Rs. 78,000/- (Subsidy amounts may vary between States depending on additional incentives provided by State Governments, and are also subject to change in accordance with future directives from the Government of India.)"],

    ["q" => "How do I apply for rooftop solar under this scheme?", "a" => "Visit the National Portal for Rooftop Solar (www.pmsuryaghar.gov.in). Register with your electricity consumer number. Submit your application and choose a vendor registered with your state DISCOM. Install the system through the approved vendor. Claim your subsidy after installation and verification. Or just CALL WISDA Team for handling the work from survey to subsidy."],
    ["q" => "Are loans available for rooftop solar installations?", "a" => "Yes. Multiple financing options are available: Public Sector Banks (SBI, PNB, Canara Bank, etc.) offer priority sector loans at lower interest rates. Private Banks (HDFC, ICICI, Axis, etc.) provide flexible repayment options. NBFCs and Microfinance Institutions offer quick disbursement and customized loan products. Repayment periods generally range from 5–10 years."],

    ["q" => "What are the technical requirements for rooftop solar?", "a" => "Available roof space (approx. 100 sq. ft. per kW). Unshaded exposure to sunlight for most of the day. Net Metering facility approved by your DISCOM. Use of MNRE-approved panels and inverters. WE (WISDA Energy) ensures all installations meet statutory, technical, and safety guidelines."],
    ["q" => "What approvals are required?", "a" => "DISCOM approval for net metering. Compliance with MNRE standards. Registration on the National Rooftop Solar Portal. WE (WISDA Energy) assists customers at every step to simplify the documentation and approval process."],
    ["q" => "How will rooftop solar reduce my electricity bill?", "a" => "The system generates free power from sunlight. You use the solar energy first, reducing dependence on the grid. Surplus power is exported to the grid, and you receive credit via net metering. In many cases, bills drop to zero or stay at minimum fixed charges."],
    ["q" => "Why should I choose WISDA Energy for my rooftop solar system?", "a" => "WISDA Energy goes beyond standard installations by offering: 5-Year Warranty on every system. Real-time Monitoring of all installed systems through digital dashboards. Dedicated Support Team for regular checks, service, and performance optimization. Expertise in approvals, financing, and subsidy claims, ensuring a hassle-free experience as WE (Wisda Energy) handles “survey to subsidy” in a seamless manner. Wisda Energy uses premium solar panels from top brands like Tata, Premier, Mvee, and Waaree for high efficiency and reliability. Inverters, all wiring and cables are supplied by Polycab, ensuring compliance with international standards, including IEC certification for safety and quality. Earthing materials and Lightning Arrestors used are also IEC certified, ensuring robust safety for all installations. Every component is selected for durability, optimal performance, and long-term reliability."],




    ["q" => "How does WISDA monitor installed systems?", "a" => "Every rooftop solar system installed by WISDA is equipped with a monitoring device that tracks performance in real time. Our team regularly reviews the data to ensure optimal energy generation, detect and resolve issues proactively, and provide customers with transparent reports on savings and performance."],
    ["q" => "How long will it take to recover my investment?", "a" => "Typically, the payback period is between 3–5 years, depending on the system size, your electricity consumption, and financing options. With subsidies and WISDA’s support, returns on investment are faster."],
    ["q" => "What happens after the warranty period?", "a" => "Even after the 5-year WISDA warranty, the system continues to work efficiently for 20–25 years. Customers can opt for extended service contracts for regular maintenance."],

    ["q" => "How can I get started with WISDA?", "a" => "Contact WISDA through our website (www.wisda.in) or customer service helpline. Our team will conduct a site survey. We will provide a customized proposal covering subsidy, financing, and savings estimate. Once approved, WISDA handles the installation, monitoring, and documentation."],
    ["q" => "Can group housing societies apply under the PM Surya Ghar scheme?", "a" => "Yes. The PM Surya Ghar scheme specifically allows Group Housing Societies (GHS) and Resident Welfare Associations (RWAs/CGHS) to install common rooftop solar systems. These systems supply electricity to common facilities (lifts, lighting, water pumps, etc.)."],
    ["q" => "How are subsidies given for group housing solar projects?", "a" => "Subsidy is provided based on the solar capacity installed at ₹18,000 per kW. The scheme encourages collective adoption by offering financial incentives for shared infrastructure."],
    ["q" => "What safety measures does WISDA ensure in group housing?", "a" => "Group housing projects involve higher capacity systems and shared infrastructure. WISDA ensures: Structural Safety Certification – verifying the rooftop can bear the system load. Fire & Electrical Safety Compliance – earthing, protection devices, and fire-retardant cables. Centralized Inverter Rooms with ventilation and restricted access. Emergency Shut-down Protocols for quick isolation in case of faults. 24/7 Remote Monitoring for system health and preventive maintenance."],
    ["q" => "How does WISDA ensure compliance with PM Surya Ghar guidelines?", "a" => "WISDA strictly follows MNRE-approved vendors and components, DISCOM and State Nodal Agency approvals, PMSG guidelines ensuring that subsidy allocation, system size, and household benefit distribution are transparent, and proper documentation for each resident’s eligibility."],
    ["q" => "What unique benefits does WISDA offer group housing societies?", "a" => "End-to-end project management: From feasibility study to subsidy claim. Transparent allocation model: Ensuring fair distribution of savings and subsidy among residents. Regular safety audits and on-call maintenance support. 5-Year Warranty & Monitoring for peace of mind. Assistance with loan tie-ups for RWAs and societies, reducing upfront costs."],
    ["q" => "How does rooftop solar reduce electricity bills in apartments?", "a" => "Common utilities (lighting, lifts, pumps) are powered by solar, lowering shared electricity costs. Net metering ensures credit for excess energy, reducing bills further. Residents enjoy lower monthly maintenance charges."],
    ["q" => "What is the payback period for group housing solar projects?", "a" => "Typically 4–6 years, depending on system size, subsidy, and electricity tariff of the DISCOM. With WISDA’s monitoring and service, societies maximize savings."]
];
?>
<div class="min-h-screen bg-[#FDF6E6] py-12 px-6 md:px-24 lg:px-32">
    <div class="max-w-7xl mx-auto">
        
        <h2 class="text-sm uppercase tracking-[0.3em] text-[#00382F] mb-12 font-bold px-2">
            Frequently Asked Questions
        </h2>

        <div class="columns-1 md:columns-2 gap-x-12 lg:gap-x-24 space-y-2">
            
            <?php foreach ($faqs as $index => $faq): ?>
            <div class="break-inside-avoid border-b border-green-800 pb-2 mb-4">
                <button class="faq-toggle w-full flex justify-between items-center py-4 text-left group outline-none">
                    <h3 class="font-medium text-sm sm:text-base md:text-[17px] pr-6 text-[#00382F] leading-snug">
                        <?php echo ($index + 1) . '. ' . $faq['q']; ?>
                    </h3>
                    
                    <div class="icon-box bg-[#8EC643] rounded-full w-8 h-8 flex items-center justify-center text-white shrink-0 shadow-sm transition-all duration-300">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                            <line class="vert-line transition-opacity duration-300" x1="12" y1="5" x2="12" y2="19" stroke-linecap="round"></line>
                            <line x1="5" y1="12" x2="19" y2="12" stroke-linecap="round"></line>
                        </svg>
                    </div>
                </button>
                
                <div class="faq-answer max-h-0 overflow-hidden transition-all duration-500 ease-in-out">
                    <div class="py-4 pr-10 text-[#00382F]/80 text-[15px] leading-relaxed font-medium">
                        <?php echo $faq['a']; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

        </div>
    </div>
</div>

<!-- <div class="min-h-screen bg-[#FDF6E6] py-12 px-4 sm:px-10">
    <div class="max-w-7xl mx-auto">
        
        <div class="columns-1 md:columns-2 gap-16 space-y-2">
            
            <?php foreach ($faqs as $index => $faq): ?>
            <div class="break-inside-avoid border-b border-green-800 pb-4 mb-6">
                <button class="faq-toggle w-full flex justify-between items-center py-4 text-left group">
                    <h3 class="font-bold text-sm sm:text-base md:text-[17px] pr-6 text-[#00382F] leading-snug">
                        <?php echo ($index + 1) . '. ' . $faq['q']; ?>
                    </h3>
                    
                    <div class="icon-box bg-[#8EC643] rounded-full w-8 h-8 flex items-center justify-center text-white shrink-0 shadow-sm transition-transform duration-300">
                        <svg class="w-4 h-4 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                            <line class="vert-line" x1="12" y1="5" x2="12" y2="19" stroke-linecap="round"></line>
                            <line x1="5" y1="12" x2="19" y2="12" stroke-linecap="round"></line>
                        </svg>
                    </div>
                </button>
                
                <div class="faq-answer max-h-0 overflow-hidden transition-all duration-500 ease-in-out">
                    <div class="py-4 pr-10 text-[#00382F]/80 text-[15px] leading-relaxed font-medium">
                        <?php echo $faq['a']; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

        </div>
    </div>
</div> -->

<script>
document.querySelectorAll('.faq-toggle').forEach(button => {
    button.addEventListener('click', () => {
        const parent = button.parentElement;
        const answer = parent.querySelector('.faq-answer');
        const vertLine = button.querySelector('.vert-line');
        const iconBox = button.querySelector('.icon-box');

        // Toggle logic
        if (answer.style.maxHeight) {
            // Close
            answer.style.maxHeight = null;
            vertLine.style.opacity = "1"; // Show the vertical line to make it a "+"
            iconBox.style.transform = "rotate(0deg)";
        } else {
            // Open
            answer.style.maxHeight = answer.scrollHeight + "px";
            vertLine.style.opacity = "0"; // Hide the vertical line to make it a "-"
            iconBox.style.transform = "rotate(180deg)"; // Optional smooth spin
        }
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