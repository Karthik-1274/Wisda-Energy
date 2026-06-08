<?php ;
$meta = [
    'title' => "Contact Wisda Energy | Book Solar Consultation",
    'description' => "Get in touch with Wisda Energy for rooftop solar installation, pricing, project details, or a free expert consultation today.",
    'keywords' => "contact wisda energy, solar installers near me, book solar consultation, solar enquiry Hyderabad, rooftop solar quote",
    'canonical' => "https://www.wisda.in/contact-us"


];
include('includes/header.php')

    ?>
<main class="bg-[#FDF6E6] text-gray-800">
    <div class="font-sans mb-20">
        <div class="relative h-[300px] bg-cover bg-center flex items-center justify-center text-center">
            <div class="absolute inset-0 bg-black opacity-50"></div>
            <div class="relative z-10 px-4">
                <h1 class="text-4xl md:text-5xl font-bold text-[#8EC643] md:mt-40 mt-10" style="font-family: 'Manrope', sans-serif;">Contact Us</h1>
            </div>
        </div>
    </div>

<section class="w-full mx-auto px-4 py-24 md:py-36 grid md:grid-cols-2 gap-12 md:gap-16 bg-[#FFF6E8]">
    
    <div class="space-y-6 md:mt-20">
        <h2 class="text-4xl md:text-[56px] md:ml-20 md:mt-0 leading-tight font-bold text-[#00382F]" style="font-family: 'Manrope', sans-serif;">
            Let’s power up <br> 
            your future — talk <br> 
            to our solar <br> 
            specialists today!
        </h2>
    </div>

    <form id="contactForm" method="POST" class="space-y-6 md:mr-20">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">Full Name<span class="text-red-500 ml-1">*</span></label>
                <input name="full_name" placeholder="John Doe" class="w-full border border-gray-400 focus:border-[#8EC643] outline-none px-4 py-3 rounded-xl bg-transparent transition-all" required type="text"><span class="error" id="nameError"></span>
            </div>
            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">Email<span class="text-red-500 ml-1">*</span></label>
                <input name="email" placeholder="john@example.com" class="w-full border border-gray-400 focus:border-[#8EC643] outline-none px-4 py-3 rounded-xl bg-transparent transition-all" required type="email"><span class="error" id="emailError"></span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">Phone Number<span class="text-red-500 ml-1">*</span></label>
                <input name="phone" maxlength="10" pattern="[6-9]{1}[0-9]{9}" placeholder="+91 12345 67890" class="w-full border border-gray-400 focus:border-[#8EC643] outline-none px-4 py-3 rounded-xl bg-transparent transition-all" required type="tel"><span class="error" id="phoneError"></span>
            </div>
            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">Service Type<span class="text-red-500 ml-1">*</span></label>
                <div class="relative">
                    <select name="service_type" class="appearance-none w-full border border-gray-400 focus:border-[#8EC643] outline-none px-4 py-3 pr-10 rounded-xl bg-transparent cursor-pointer transition-all" required>
                        <option value="" disabled selected>Select</option>
                        <option value="Home">Home</option>
                        <option value="Commercial">Commercial</option>
                    </select>
                    <span class="error" id="serviceError"></span>
                    <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center">
                        <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">City<span class="text-red-500 ml-1">*</span></label>
                <input name="city" placeholder="Enter a City" class="w-full border border-gray-400 focus:border-[#8EC643] outline-none px-4 py-3 rounded-xl bg-transparent" required type="text"><span class="error" id="cityError"></span>
            </div>
            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">State<span class="text-red-500 ml-1">*</span></label>
                <input name="state" placeholder="Enter a State" class="w-full border border-gray-400 focus:border-[#8EC643] outline-none px-4 py-3 rounded-xl bg-transparent" required type="text"><span class="error" id="stateError"></span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">Pincode<span class="text-red-500 ml-1">*</span></label>
                <input name="pincode" maxlength="6" pattern="[1-9][0-9]{5}" placeholder="500033" class="w-full border border-gray-400 focus:border-[#8EC643] outline-none px-4 py-3 rounded-xl bg-transparent" required type="text"><span class="error" id="pincodeError"></span>
            </div>
            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">Monthly Electricity Bill<span class="text-red-500 ml-1">*</span></label>
                <div class="relative">
                    <select name="bill_range" class="appearance-none w-full border border-gray-400 focus:border-[#8EC643] outline-none px-4 py-3 pr-10 rounded-xl bg-transparent cursor-pointer transition-all" required>
                        <option value="" disabled selected>Select</option>
                        <option>₹0 - ₹2,000</option>
                        <option>₹2,000 - ₹5,000</option>
                        <option>₹5,000 - ₹10,000</option>
                        <option>₹10,000 and above</option>
                    </select>
                    <span class="error" id="billError"></span>
                    <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center">
                        <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="pt-4">
            <button type="submit" class="bg-[#8EC643] hover:bg-[#7ab837] text-[#00382F] px-10 py-4 rounded-full cursor-pointer transition-all transform hover:scale-105 w-full md:w-auto text-lg font-bold shadow-lg shadow-green-900/10">
                Power it up
            </button>
        </div>
        <!-- <br> -->
        <div id="successMessage" class="success-msg"></div>
    </form>
    
</section>
<?php
// Configuration - Update these values to change them across the site
$company_phone = "+91  9100047301";
// $company_email = "Supportwisda@gmail.com";
$company_email = "wisda.ramesh@gmail.com";
$company_address = "12-13-1145, Street Number 11, Tarnaka, Secunderabad, Telangana 500017";
$google_maps_link = "https://www.google.com/maps/search/?api=1&query=" . urlencode($company_address);
?>

<section class="bg-white text-black py-20 px-4" style="font-family: 'Inter', sans-serif;">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-12 text-center">
        
        <div class="flex flex-col items-center transition-transform duration-300 hover:scale-105 cursor-pointer group">
            <svg width="100" height="115" viewBox="0 0 109 115" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M77.6791 94.9292C77.3536 94.9292 77.0281 94.9292 76.7027 94.9292L75.7263 94.8207C59.5612 93.8443 44.3725 86.9009 32.8725 75.5094C21.264 63.7924 14.3206 48.1698 13.5612 31.6792C13.3442 27.2311 15.08 22.8915 18.1178 19.7452L23.6508 14.2122C24.5187 13.3443 25.8206 13.3443 26.6885 14.2122L44.264 31.7877C44.698 32.2217 44.9149 32.7641 44.9149 33.3066C44.9149 33.849 44.698 34.3915 44.264 34.8254L36.0187 43.0707C35.5847 43.5047 35.4763 44.0471 35.5847 44.5896L35.9102 45.6745C37.5376 51.9669 40.7923 57.6085 45.3489 62.1651C50.1225 66.9386 56.198 70.3018 62.8159 71.8207C63.3583 71.9292 63.9008 71.8207 64.2263 71.3868L72.58 63.033C73.448 62.1651 74.7498 62.1651 75.6178 63.033L94.1697 81.5849C94.6036 82.0188 94.8206 82.5613 94.8206 83.1037C94.8206 83.6462 94.6036 84.1886 94.1697 84.6226L88.7451 90.0471C85.9244 93.3018 81.9102 94.9292 77.6791 94.9292ZM25.2781 18.7688L21.264 22.783C18.9857 25.0613 17.7923 28.2075 17.9008 31.4622C18.6602 46.9764 25.0612 61.5141 36.0187 72.4717C46.7593 83.2122 60.9715 89.6132 76.0517 90.5896L77.0281 90.6981C80.2829 90.9151 83.5376 89.7217 85.8159 87.3349L89.7215 83.4292L74.2074 67.8066L67.3725 74.6415C65.9621 76.0519 63.9008 76.7028 61.948 76.1603C54.5706 74.4245 47.7357 70.7358 42.4197 65.3113C37.3206 60.2122 33.6319 53.8113 31.7876 46.8679L31.4621 45.783C30.9197 43.8302 31.5706 41.6603 32.981 40.1415L39.7074 33.4151L25.2781 18.7688Z" fill="#8EC643"></path>
            </svg>
            <h3 class="text-lg font-semibold mb-2 mt-8 group-hover:text-[#8EC643] transition-colors">Phone Number</h3>
            <a href="tel:<?php echo str_replace(' ', '', $company_phone); ?>" class="block">
                <p class="text-sm text-black w-[180px]"><?php echo $company_phone; ?></p>
            </a>
        </div>

        <div class="flex flex-col items-center transition-transform duration-300 hover:scale-105 cursor-pointer group">
            <svg width="100" height="110" viewBox="0 0 100 110" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M69.8996 13.3H56.0996V16.4H69.8996V13.3Z" fill="#8EC643"></path>
                <path d="M69.8996 25.5H30.0996V28.6H69.8996V25.5Z" fill="#8EC643"></path>
                <path d="M69.8996 37.8H30.0996V40.9001H69.8996V37.8Z" fill="#8EC643"></path>
                <path d="M83.7 33.4V1H16.3V33.4L1 39.8V99H99V39.8L83.7 33.4ZM94.2 41.1L83.7 47.7V36.7L94.2 41.1ZM80.6 4.1V49.6L50 68.8L19.4 49.6V4.1H80.6ZM16.3 47.6L5.8 41.1L16.3 36.7V47.6ZM4.1 95.9V43.6L50 72.4L95.9 43.6V96H4.1V95.9Z" fill="#8EC643"></path>
            </svg>
            <h3 class="text-lg font-semibold mb-2 mt-8 group-hover:text-[#8EC643] transition-colors">Gmail</h3>
            <a href="mailto:<?php echo $company_email; ?>" class="block">
                <p class="text-sm text-black w-[180px]"><?php echo $company_email; ?></p>
            </a>
        </div>

        <div class="flex flex-col items-center transition-transform duration-300 hover:scale-105 cursor-pointer group">
            <svg width="100" height="125" viewBox="0 0 100 125" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_249_70)">
                    <path d="M82.359 63.058H59.031L71.279 37.748L73.301 33.565C73.544 32.913 73.763 32.249 73.952 31.573C74.547 29.443 74.888 27.207 74.888 24.886C74.888 11.142 63.743 -0.000976562 49.998 -0.000976562C36.253 -0.000976562 25.109 11.142 25.109 24.886C25.109 27.206 25.451 29.442 26.046 31.573C26.234 32.249 26.453 32.913 26.696 33.565L28.719 37.747L40.964 63.058H17.638L0 99.999H99.999L82.359 63.058ZM49.999 15.982C54.916 15.982 58.906 19.97 58.906 24.886C58.906 29.806 54.917 33.791 49.999 33.791C45.081 33.791 41.094 29.804 41.094 24.886C41.094 19.97 45.081 15.982 49.999 15.982ZM35.871 72.19C40.057 72.759 42.515 75.68 45.526 79.307C50.311 85.068 56.266 92.24 72.155 92.24C81.872 92.24 87.822 90.475 89.881 87L94.404 96.471H35.871V72.19ZM83.94 74.557C77.752 74.572 70.854 74.515 67.468 71.137C66.304 69.973 65.655 68.461 65.452 66.584H80.137L83.94 74.557ZM49.999 81.726L57.326 66.585H63.694C63.92 68.94 64.741 70.905 66.223 72.387C69.955 76.112 76.808 76.322 83.116 76.322C83.527 76.322 83.934 76.322 84.339 76.322L84.784 76.32L88.845 84.824C88.788 85.135 88.705 85.444 88.565 85.745C87.572 87.905 83.919 90.477 72.158 90.477C57.098 90.477 51.672 83.945 46.887 78.18C43.822 74.492 40.888 71.024 35.875 70.431V66.586H42.676L49.999 81.726ZM19.862 66.585H34.108V70.314C26.408 70.375 22.93 72.997 20.135 75.116C18.295 76.509 16.781 77.644 14.443 77.938L19.862 66.585ZM13.57 79.762C17.018 79.662 19.058 78.141 21.199 76.522C23.917 74.462 27.011 72.141 34.108 72.084V96.471H5.593L13.57 79.762Z" fill="#8EC643"></path>
                </g>
                <defs>
                    <clipPath id="clip0_249_70">
                        <rect width="100" height="125" fill="white"></rect>
                    </clipPath>
                </defs>
            </svg>
            <h3 class="text-lg font-semibold mb-2 mt-4 group-hover:text-[#8EC643] transition-colors">Address</h3>
            <a href="<?php echo $google_maps_link; ?>" target="_blank" rel="noopener noreferrer" class="block">
                <p class="text-sm text-black w-[220px] mx-auto"><?php echo $company_address; ?></p>
            </a>
        </div>

    </div>
</section>
<?php
/**
 * Map Section
 * Replace the $map_url value with your actual Google Maps Embed link 
 * (Found under Share > Embed a map > src attribute)
 */
$map_url = "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3806.827223049187!2d78.5246733!3d17.4200!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTfCsDI1JzEyLjAiTiA3OMKwMzEnMjguOCJF!5e0!3m2!1sen!2sin!4v1710000000000";
?>

<section class="flex justify-center items-center px-4 py-16 bg-[#FDF6E6]">
    <div class="w-full max-w-[1200px] h-[350px] md:h-[450px] rounded-3xl overflow-hidden shadow-2xl border-4 border-white">
        <iframe 
            title="WISDA Energy Office Location" 
            src="<?php echo $map_url; ?>" 
            width="100%" 
            height="100%" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade"
            class="transition-all duration-700"
        ></iframe>
    </div>
</section>
    </main>
<!-- <script>
document.addEventListener("DOMContentLoaded", function () {

const form = document.getElementById("contactForm");

if (!form) return;

form.addEventListener("submit", function(e) {
    e.preventDefault();

    const btn = form.querySelector("button");
    const successBox = document.getElementById("successMessage");

    btn.disabled = true;
    btn.innerText = "Sending...";

    const formData = new FormData(form);

    fetch("submit.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(response => {

        let data;
        try {
            data = JSON.parse(response);
        } catch {
            successBox.innerText = "Server error. Try again.";
            return;
        }
        successBox.classList.remove("success", "error");
        btn.disabled = false;
        btn.innerText = "Power it up";

        if (data.status === "success") {
            successBox.innerText = "Form submitted successfully! Please check your email.";
            successBox.classList.add("success");
            form.reset();

            setTimeout(() => {
                successBox.innerText = "";
                successBox.classList.remove("success");
            }, 5000);
        } else {
            successBox.innerText = data.message;
        }
    })
    .catch(() => {
        btn.disabled = false;
        btn.innerText = "Power it up";
        successBox.innerText = "Something went wrong";
    });

});

});
</script> -->

<script>
document.addEventListener("DOMContentLoaded", function () {

const form = document.getElementById("contactForm");
if (!form) return;

form.addEventListener("submit", function(e) {
    e.preventDefault();

    const btn = form.querySelector("button");
    const successBox = document.getElementById("successMessage");

    // 🔥 GET VALUES
    const full_name = form.full_name.value.trim();
    const email = form.email.value.trim();
    const phone = form.phone.value.trim();
    const service = form.service_type.value;
    const city = form.city.value.trim();
    const state = form.state.value.trim();
    const pincode = form.pincode.value.trim();
    const bill = form.bill_range.value;

    // 🔥 CLEAR OLD ERRORS
    document.querySelectorAll(".error").forEach(el => el.innerText = "");

    let isValid = true;

    // ✅ NAME
    if (!full_name) {
        document.getElementById("nameError").innerText = "Full name required";
        isValid = false;
    }

    // ✅ EMAIL
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!email) {
        document.getElementById("emailError").innerText = "Email required";
        isValid = false;
    } else if (!emailPattern.test(email)) {
        document.getElementById("emailError").innerText = "Invalid email";
        isValid = false;
    }

    // ✅ PHONE
    const phonePattern = /^[6-9]\d{9}$/;
    const allSame = /^(\d)\1{9}$/;

    if (!phone) {
        document.getElementById("phoneError").innerText = "Phone required";
        isValid = false;
    } else if (!phonePattern.test(phone)) {
        document.getElementById("phoneError").innerText = "Invalid phone";
        isValid = false;
    } else if (allSame.test(phone)) {
        document.getElementById("phoneError").innerText = "Invalid phone";
        isValid = false;
    }

    // ✅ SERVICE
    if (!service) {
        document.getElementById("serviceError").innerText = "Select service";
        isValid = false;
    }

    // ✅ CITY
    if (!city) {
        document.getElementById("cityError").innerText = "City required";
        isValid = false;
    }

    // ✅ STATE
    if (!state) {
        document.getElementById("stateError").innerText = "State required";
        isValid = false;
    }

    // ✅ PINCODE
    const pinPattern = /^[1-9][0-9]{5}$/;
    if (!pincode) {
        document.getElementById("pincodeError").innerText = "Pincode required";
        isValid = false;
    } else if (!pinPattern.test(pincode)) {
        document.getElementById("pincodeError").innerText = "Invalid pincode";
        isValid = false;
    }

    // ✅ BILL
    if (!bill) {
        document.getElementById("billError").innerText = "Select bill range";
        isValid = false;
    }

    // ❌ STOP IF INVALID
    if (!isValid) return;

    // 🚀 CONTINUE FETCH
    btn.disabled = true;
    btn.innerText = "Sending...";

    const formData = new FormData(form);

    fetch("/submit", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(response => {

        let data;
        try {
            data = JSON.parse(response);
        } catch {
            successBox.innerText = "Server error. Try again.";
            successBox.classList.add("error");
            return;
        }

        successBox.classList.remove("success", "error");

        btn.disabled = false;
        btn.innerText = "Power it up";

        if (data.status === "success") {
            successBox.innerText = "Form submitted successfully! Please check your email.";
            successBox.classList.add("success");

            form.reset();

            setTimeout(() => {
                successBox.innerText = "";
                successBox.classList.remove("success");
            }, 5000);
        } else {
            successBox.innerText = data.message;
            successBox.classList.add("error");
        }
    })
    .catch(() => {
        btn.disabled = false;
        btn.innerText = "Power it up";
        successBox.innerText = "Something went wrong";
        successBox.classList.add("error");
    });

});

});
</script>
<style>
    /* .success-msg {
  font-size: 14px;
  margin-top: 10px;
  text-align: center;
} */
.error {
  color: red;
  font-size: 12px;
  margin-top: 4px;
  margin-bottom: 12px;
  display: block;
}

input.error-input, select.error-input {
  border: 1px solid red !important;
}
/* success */
.success-msg.success {
  color: green;
}

/* error */
.success-msg.error {
  color: red;
}
</style>
<script>
document.querySelector("input[name='phone']").addEventListener("input", function() {
    this.value = this.value.replace(/\D/g, '').slice(0,10);
});

document.querySelector("input[name='pincode']").addEventListener("input", function() {
    this.value = this.value.replace(/\D/g, '').slice(0,6);
});
</script>
<?php include('includes/footer.php'); ?>