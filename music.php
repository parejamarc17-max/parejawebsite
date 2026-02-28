<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Music - Vons Studio</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<!-- navigation -->

<?php include ('includes/nav.php'); ?>

<section class="music-ibox-section">
  <div class="ibox">
    <h2>🎬 My Music Collection</h2>

    <div class="music-grid">

      <!-- MUSIC 1 -->
      <div class="music-card">
        <video controls muted>
          <source src="assets/music/Download (1).mp4" type="video/mp4">
        </video>
        <div class="music-title">🎵 Musika </div>
      </div>

      <!-- MUSIC 2 -->
      <div class="music-card">
        <video controls muted>
          <source src="assets/music/Download (2).mp4" type="video/mp4">
        </video>
        <div class="music-title">🎵 Musika </div>
      </div>

      <!-- MUSIC 3 -->
      <div class="music-card">
        <video controls muted>
          <source src="assets/music/Download (3).mp4" type="video/mp4">
        </video>
        <div class="music-title">🎵 Musika </div>
      </div>

      <!-- MUSIC 4 -->
      <div class="music-card">
        <video controls muted>
          <source src="assets/music/Download (4).mp4" type="video/mp4">
        </video>
        <div class="music-title">🎵 Musika </div>
      </div>

      <!-- MUSIC 5 -->
      <div class="music-card">
        <video controls muted>
          <source src="assets/music/Download (5).mp4" type="video/mp4">
        </video>
        <div class="music-title">🎵 Musika </div>
      </div>

      <!-- MUSIC 6 -->
      <div class="music-card">
        <video controls muted>
          <source src="images/Download (5).mp4" type="video/mp4">
        </video>
        <div class="music-title">🎵 Musika </div>
      </div>

      <!-- MUSIC 7 -->
      <div class="music-card">
        <video controls muted>
          <source src="images/Download (5).mp4" type="video/mp4">
        </video>
        <div class="music-title">🎵 Musika </div>
      </div>

      <!-- MUSIC 8 -->
      <div class="music-card">
        <video controls muted>
          <source src="images/Download (5).mp4" type="video/mp4">
        </video>
        <div class="music-title">🎵 Musika </div>
      </div>

      <!-- MUSIC 9 -->
      <div class="music-card">
        <video controls muted>
          <source src="images/Download (5).mp4" type="video/mp4">
        </video>
        <div class="music-title">🎵 Musika </div>
      </div>

      <!-- MUSIC 10 -->
      <div class="music-card">
        <video controls muted>
          <source src="images/Download (5).mp4" type="video/mp4">
        </video>
        <div class="music-title">🎵 Musika </div>
      </div>

      
    </div>
  </div>
  
</section>

<script>
// Auto pause other videos
const vids = document.querySelectorAll(".music-card video");
vids.forEach(video => {
  video.addEventListener("play", () => {
    vids.forEach(v => { if(v !== video) v.pause(); });
  });
});
</script>

<!-- Footer -->

 <?php include ('includes/footer.php'); ?>


</body>
</html>
