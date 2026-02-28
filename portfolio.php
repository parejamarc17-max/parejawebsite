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

  <button class="portfolio-btn" onclick="togglePortfolio()">View Portfolio</button>

  <!-- MAIN BUTTONS -->
  <div class="design-buttons" id="designButtons">
    <button onclick="toggleDesign('websites1')">Websites 1</button>
    <button onclick="toggleDesign('websites2')">Website 2</button>
    <button onclick="toggleGraphicsMenu()">Graphics</button>
    <button onclick="toggleDesign('documents')">Documents</button>
    <button onclick="toggleDesign('presentations')">Presentations</button>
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

  <!-- PORTFOLIO ITEMS -->

  <div class="portfolio-scroll-container" id="websites1">
    <div class="item">
      <img src="images/unnamed.jpg" onclick="viewFullScreen(this.src)">
      <div class="item-title">Personal Website</div>
      <a class="web-link" href="https://parejamarc17-max.github.io/Vons_Technology/" target="_blank">Visit Website</a>
    </div>
  </div>

  <div class="portfolio-scroll-container" id="websites2">
    <div class="item">
      <img src="images/unnamed.jpg" onclick="viewFullScreen(this.src)">
      <div class="item-title">Second Website</div>
      <a class="web-link" href="https://parejamarc17-max.github.io/Vons_Burgers/" target="_blank">Visit Website</a>
    </div>
  </div>

  <div class="portfolio-scroll-container" id="logo">
    <div class="item"><img src="images/logo.jpg" onclick="viewFullScreen(this.src)"></div>
  </div>

  <div class="portfolio-scroll-container" id="posters">
    <div class="item"><img src="images/poster.jpg" onclick="viewFullScreen(this.src)"></div>
  </div>

  <div class="portfolio-scroll-container" id="flyers">
    <div class="item"><img src="images/flayers.jpg" onclick="viewFullScreen(this.src)"></div>
  </div>

  <div class="portfolio-scroll-container" id="magazines">
    <div class="item"><img src="images/magazine.jpg" onclick="viewFullScreen(this.src)"></div>
  </div>

  <div class="portfolio-scroll-container" id="infographics">
    <div class="item"><img src="images/infograpic.jpg" onclick="viewFullScreen(this.src)"></div>
  </div>

  <div class="portfolio-scroll-container" id="banners">
    <div class="item"><img src="images/banner (2).jpg" onclick="viewFullScreen(this.src)"></div>
  </div>

</section>

<script>
function togglePortfolio() {
  const menu = document.getElementById("designButtons");
  menu.style.display = menu.style.display === "block" ? "none" : "block";
}

function toggleDesign(id) {
  const sections = document.querySelectorAll(".portfolio-scroll-container");
  sections.forEach(sec => sec.style.display = "none");

  const target = document.getElementById(id);
  if (target) target.style.display = "block";
}

function toggleGraphicsMenu() {
  const menu = document.getElementById("graphicSubMenu");
  menu.style.display = menu.style.display === "block" ? "none" : "block";
}

function viewFullScreen(src) {
  window.open(src, "_blank");
}
</script>

<!-- Footer -->

 <?php include ('includes/footer.php'); ?>

</body>
</html>
