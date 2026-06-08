<?php include 'includes/header.php'; ?>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
}

/* SECTION */
.hero {
  background: #FDF6E6;
  padding: 120px 0 80px;
}

/* CONTAINER */
.container {
  max-width: 1280px;
  margin: auto;
  padding: 0 24px;
  display: grid;
  grid-template-columns: 1.1fr 1fr;
  gap: 60px;
  align-items: center;
}

/* TITLE */
.hero h1 {
  font-size: 52px;
  font-weight: 700;
  color: #023020;
  line-height: 1.2;
  margin: 0;
}

.hero h1 span {
  display: block;
}

.green {
  color: #8EC643;
  font-style: italic;
}

/* DESCRIPTION */
.hero p {
  margin-top: 18px;
  font-size: 16px;
  color: #5a5a5a;
  line-height: 1.7;
  max-width: 520px;
}

/* BUTTON */
.hero-btn {
  margin-top: 25px;
  display: inline-flex;
  align-items: center;
  gap: 12px;
  background: #8EC643;
  color: white;
  padding: 12px 22px;
  border-radius: 30px;
  font-size: 15px;
  font-weight: 500;
  border: none;
  cursor: pointer;
}

.hero-btn .circle {
  background: #166066;
  width: 34px;
  height: 34px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
}

/* STATS */
.stats {
  margin-top: 35px;
  background: #E6F2C8;
  padding: 18px;
  border-radius: 10px;
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  text-align: center;
}

.stats h3 {
  margin: 0;
  font-size: 22px;
  color: #166066;
}

.stats p {
  font-size: 13px;
  margin-top: 6px;
}

/* IMAGE SIDE */
.hero-img {
  position: relative;
}

.hero-img img.main {
  width: 100%;
  border-radius: 12px;
}

/* FLOAT CARD */
.card {
  position: absolute;
  bottom: -40px;
  left: -60px;
  background: white;
  border-radius: 10px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
  width: 230px;
  overflow: hidden;
}

.card img {
  width: 100%;
}

.card p {
  font-size: 12px;
  padding: 10px;
  margin: 0;
}

/* CHAT BUTTON */
.chat {
  position: fixed;
  right: 35px;
  bottom: 25px;
}

/* RESPONSIVE */
@media (max-width: 1024px) {
  .container {
    grid-template-columns: 1fr;
  }

  .hero h1 {
    font-size: 38px;
  }

  .card {
    display: none;
  }
}
</style>

<section class="hero">
  <div class="container">

    <!-- LEFT -->
    <div>
      <h1>
        Together for Future:
        <span>Empowering India</span>
        <span>Through <span class="green">Green Energy</span></span>
      </h1>

      <p>
        WISDA Energy is a next-gen green energy company accelerating India’s shift to solar.
        We deliver rooftop and ground-mount solar solutions, empowering individuals and communities through government support and local partnerships.
      </p>

      <button class="hero-btn">
        Get free site visit
        <div class="circle">↗</div>
      </button>

      <div class="stats">
        <div>
          <h3>5M</h3>
          <p>Units of solar power & counting</p>
        </div>
        <div>
          <h3>50K +</h3>
          <p>Tons of CO₂ Offset</p>
        </div>
        <div>
          <h3>1k +</h3>
          <p>happy customers</p>
        </div>
      </div>
    </div>

    <!-- RIGHT -->
    <div class="hero-img">
      <!-- IMPORTANT: USE CORRECT IMAGE -->
      <img src="AboveFooter.png" class="main" alt="Solar Home">

      <div class="card">
        <img src="HeroImageBanner.jpg" alt="Solar">
        <p>Unlock the power of solar energy and enjoy long term</p>
      </div>
    </div>

  </div>

  <!-- CHAT BUTTON -->
  <div class="chat">
    <svg width="54" height="54" viewBox="0 0 54 54">
      <circle cx="27" cy="27" r="27" fill="#8EC643"/>
    </svg>
  </div>
</section>