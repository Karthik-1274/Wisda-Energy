<!-- GOOGLE FONTS (IMPORTANT) -->
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600&family=Open+Sans:wght@400;500&display=swap" rel="stylesheet">

<style>
body {
  margin: 0;
  font-family: 'Open Sans', sans-serif;
}

/* MAIN FOOTER */
.footer {
  background: #00382F;
  color: #8EC643;
  padding: 80px 20px 40px;
}

/* CONTAINER */
.footer-container {
  max-width: 1280px;
  margin: auto;
}

/* TOP SECTION */
.footer-top {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 80px;
  gap: 40px;
}

.footer-title {
  font-family: 'Manrope', sans-serif;
  font-size: 72px;
  font-weight: 500;
  line-height: 1.1;
}

/* BUTTON */
.footer-btn {
  display: inline-flex;
  align-items: center;
  background: #8EC643;
  border-radius: 999px;
  padding: 10px 16px 10px 24px;
  margin-top: 30px;
  text-decoration: none;
  gap: 10px;
}

.footer-btn span {
  color: white;
  font-size: 16px;
}

.footer-btn-icon {
  width: 40px;
  height: 40px;
  background: #00382F;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-size: 18px;
}

/* IMAGE */
.footer-img {
  width: 420px;
  height: 260px;
  border-radius: 12px;
  overflow: hidden;
}

.footer-img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

/* GRID */
.footer-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 120px;
}

/* TITLES */
.footer-heading {
  font-family: 'Manrope', sans-serif;
  color: #EEFF57;
  font-size: 20px;
  margin-bottom: 20px;
}

/* LINKS */
.footer-links a {
  display: block;
  text-decoration: none;
  color: #8EC643;
  margin-bottom: 10px;
  font-size: 16px;
}

/* ADDRESS */
.footer-links p {
  margin: 8px 0;
  font-size: 16px;
}

/* RESPONSIVE */
@media (max-width: 900px) {
  .footer-top {
    flex-direction: column;
    align-items: flex-start;
  }

  .footer-title {
    font-size: 40px;
  }

  .footer-grid {
    grid-template-columns: 1fr;
    gap: 40px;
  }

  .footer-img {
    width: 100%;
  }
}
</style>

<footer class="footer">
  <div class="footer-container">

    <!-- TOP SECTION -->
    <div class="footer-top">
      <div>
        <h2 class="footer-title">
          Ready to Power <br>Up with WISDA?
        </h2>

        <a href="#" class="footer-btn">
          <span>Let’s Talk</span>
          <div class="footer-btn-icon">→</div>
        </a>
      </div>

      <div class="footer-img">
        <img src="assets/AboveFooter.webp" alt="Solar Family">
      </div>
    </div>

    <!-- GRID -->
    <div class="footer-grid">

      <!-- QUICK LINKS -->
      <div>
        <h3 class="footer-heading">Quick Links-</h3>
        <div class="footer-links">
          <a href="#">Home</a>
          <a href="#">About Us</a>
          <a href="#">Projects</a>
          <a href="#">Blogs</a>
          <a href="#">FAQs</a>
          <a href="#">Contact</a>
        </div>
      </div>

      <!-- SERVICES -->
      <div>
        <h3 class="footer-heading">Service-</h3>
        <div class="footer-links">
          <a href="#">Rooftop Solar Solution</a>
          <a href="#">Ground Mounted Solar Solution</a>
          <a href="#">Annual Maintenance Contract (AMC)</a>
        </div>
      </div>

      <!-- ADDRESS -->
      <div>
        <h3 class="footer-heading">Registered Office-</h3>
        <div class="footer-links">
          <p>12-13-1145, Street Number 11, Tarnaka, Secunderabad, Telangana - 500017</p>
          <p>+91 9876543210</p>
          <p>wisdaenergy@gmail.com</p>
        </div>
      </div>

    </div>
  
</div>
</footer>
