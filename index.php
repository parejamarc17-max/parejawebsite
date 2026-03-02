<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Home - Vons Studio</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<!-- navigation -->

<?php include ('includes/nav.php'); ?>

<!-- MAIN CONTENT -->
<main id="mainContent">

<section id="home">
  <div class="home-content">
    <section class="content">
      <h1>Welcome to Vons Technology <br> Profile Studio</h1>
      <h3>🎨 Dive into the world of clean, modern, and creative web experiences, <br> where your ideas meet our cutting-edge design.</h3>

      <button onclick="openContact()">Contact Me</button>
      <button onclick="openDesigner()">About My Designer</button>
    </section>
  </div>
</section>

</main>

<!-- CONTACT POPUP -->
<div class="popup" id="contactPopup">
  <div class="popup-box">
    <span class="close-btn" onclick="closeContact()">×</span>
    <h2>Contact Me</h2>
    <p>📍 <strong>Don Martin Marundan City of Mati</strong></p>
    <p>📞 <strong>09941281350</strong></p>
    <p>📧 <a href="mailto:parejamarc17@gmail.com">parejamarc17@gmail.com</a></p>
    <p>📘 <a href="https://www.facebook.com/marcvon.pareja.54" target="_blank">Facebook</a></p>
    <p>📸 <a href="https://www.instagram.com/parejamarc17/" target="_blank">Instagram</a></p>
  </div>
</div>

<!-- DESIGNER POPUP -->
<div class="popup" id="designerPopup">
  <div class="popup-box">
    <span class="close-btn" onclick="closeDesigner()">×</span>
    <h2>Designer</h2>
    <p>Designed & Developed by Marc Von Pareja</p>
    <img src="assets/images/pareja marc.jpg" alt="Designer">
  </div>
</div>

<script>
// POPUPS
function openContact(){
  document.getElementById("contactPopup").style.display="flex";
}
function closeContact(){
  document.getElementById("contactPopup").style.display="none";
}
function openDesigner(){
  document.getElementById("designerPopup").style.display="flex";
}
function closeDesigner(){
  document.getElementById("designerPopup").style.display="none";
}
</script>

<!-- Footer -->

 <?php include ('includes/footer.php'); ?>

</body>
</html>
