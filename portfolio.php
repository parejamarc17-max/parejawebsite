<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Portfolio - Vons Studio</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<!-- navigation -->
<?php include ('includes/nav.php'); ?>

<section class="content">
  <h1>My Portfolio</h1>

  <!-- VIEW PORTFOLIO BUTTON -->
  <button class="portfolio-btn" onclick="togglePortfolio()">
    View Portfolio
  </button>

  <!-- MAIN BUTTONS -->
  <div class="design-buttons" id="designButtons">
    <button onclick="toggleDesign('tiktok')">Tiktok</button>
    <button onclick="toggleDesign('facebook')">Facebook</button>
    <button onclick="toggleGraphicsMenu()">Graphics</button>
  </div>

  <!-- GRAPHICS SUB MENU -->
  <div class="graphic-sub-buttons" id="graphicSubMenu">
    <button onclick="toggleDesign('logo')">Logo</button>
    <button onclick="toggleDesign('posters')">Posters</button>
    <button onclick="toggleDesign('flyers')">Flyers</button>
    <button onclick="toggleDesign('magazines')">Magazines</button>
    <button onclick="toggleDesign('infographics')">Infographics</button>
    <button onclick="toggleDesign('banners')">Banners</button>
  </div>

  <!-- ================= SOCIAL ================= -->

  <div class="portfolio-scroll-container" id="tiktok">
    <div class="item">
      <img src="assets/images/tiktok.jpg" alt="TikTok preview"
           onclick="viewFullScreen(this.src)">
      <div class="item-title">TikTok</div>
      <a href="https://www.tiktok.com/@pareja.marc"
         target="_blank" rel="noopener noreferrer">
         Visit TikTok
      </a>
    </div>
  </div>

  <div class="portfolio-scroll-container" id="facebook">
    <div class="item">
      <img src="assets/images/facebook.jpg" alt="Facebook preview"
           onclick="viewFullScreen(this.src)">
      <div class="item-title">Facebook</div>
      <a href="https://www.facebook.com/marcvon.pareja.54"
         target="_blank" rel="noopener noreferrer">
         Visit Facebook
      </a>
    </div>
  </div>

  <!-- ================= GRAPHICS ================= -->

  <div class="portfolio-scroll-container" id="logo">
    <div class="item">
      <img src="images/logo.jpg" onclick="viewFullScreen(this.src)">
    </div>
  </div>

  <div class="portfolio-scroll-container" id="posters">
    <div class="item">
      <img src="images/poster.jpg" onclick="viewFullScreen(this.src)">
    </div>
  </div>

  <div class="portfolio-scroll-container" id="flyers">
    <div class="item">
      <img src="images/flayers.jpg" onclick="viewFullScreen(this.src)">
    </div>
  </div>

  <div class="portfolio-scroll-container" id="magazines">
    <div class="item">
      <img src="images/magazine.jpg" onclick="viewFullScreen(this.src)">
    </div>
  </div>

  <div class="portfolio-scroll-container" id="infographics">
    <div class="item">
      <img src="images/infograpic.jpg" onclick="viewFullScreen(this.src)">
    </div>
  </div>

  <div class="portfolio-scroll-container" id="banners">
    <div class="item">
      <img src="images/banner (2).jpg" onclick="viewFullScreen(this.src)">
    </div>
  </div>

</section>

<!-- ================= BOOTSTRAP ACTIVITIES ================= -->
<div class="container activities-section" id="bootstrap">
  <section class="portfolio">
    <h2>My Bootstrap Activities</h2>
    <ul class="activity-grid">
      <li><a href="pareja_bootstrap_activiteis/activity1.html">Activity 1</a></li>
      <li><a href="pareja_bootstrap_activiteis/activity2.html">Activity 2</a></li>
      <li><a href="pareja_bootstrap_activiteis/activity3.html">Activity 3</a></li>
      <li><a href="pareja_bootstrap_activiteis/activity4.html">Activity 4</a></li>
      <li><a href="pareja_bootstrap_activiteis/activity5.html">Activity 5</a></li>
    </ul>
  </section>
</div>

<!-- ================= JAVASCRIPT ACTIVITIES ================= -->
<div class="container activities-section" id="javascript">
  <section class="portfolio">
    <h2>My JavaScript Activities</h2>
    <ul class="activity-grid">
      <li><a href="pareja_js_activities/activity1.html">Activity 1</a></li>
      <li><a href="pareja_js_activities/activity2.html">Activity 2</a></li>
      <li><a href="pareja_js_activities/activity3.html">Activity 3</a></li>
      <li><a href="pareja_js_activities/activity4.html">Activity 4</a></li>
      <li><a href="pareja_js_activities/activity5.html">Activity 5</a></li>
      <li><a href="pareja_js_activities/activity6.html">Activity 6</a></li>
      <li><a href="pareja_js_activities/activity7.html">Activity 7</a></li>
      <li><a href="pareja_js_activities/activity8.html">Activity 8</a></li>
      <li><a href="pareja_js_activities/pareja_mini_project.html">Mini Project</a></li>
    </ul>
  </section>
</div>

<!-- Footer -->
<?php include ('includes/footer.php'); ?>

<!-- ================= JAVASCRIPT ================= -->
<script>
document.addEventListener("DOMContentLoaded", function () {
  // hide graphics submenu initially
  document.getElementById("graphicSubMenu").style.display = "none";
});

/* ===== toggle main portfolio buttons ===== */
function togglePortfolio() {
  const menu = document.getElementById("designButtons");
  menu.style.display = menu.style.display === "block" ? "none" : "block";
}

/* ===== toggle specific section ===== */
function toggleDesign(id) {
  // hide all sections
  document.querySelectorAll(".portfolio-scroll-container")
    .forEach(sec => sec.style.display = "none");

  // show selected
  const target = document.getElementById(id);
  if (target) target.style.display = "block";
}

/* ===== toggle graphics submenu ===== */
function toggleGraphicsMenu() {
  const menu = document.getElementById("graphicSubMenu");
  menu.style.display = menu.style.display === "block" ? "none" : "block";
}

/* ===== open image ===== */
function viewFullScreen(src) {
  window.open(src, "_blank");
}
</script>

</body>
</html>