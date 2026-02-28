<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Swipe Image Gallery</title>
<link rel="stylesheet" href="style.css">
</head>

<!-- navigation -->

<?php include ('includes/nav.php'); ?>

<body>

<div class="gallery-container">
  <button class="arrow arrow-left">&#10094;</button>
  <div class="gallery-track">
    <img src="https://picsum.photos/id/1015/800/400" alt="Image 1">
    <img src="https://picsum.photos/id/1016/800/400" alt="Image 2">
    <img src="https://picsum.photos/id/1018/800/400" alt="Image 3">
    <img src="https://picsum.photos/id/1020/800/400" alt="Image 4">
  </div>
  <button class="arrow arrow-right">&#10095;</button>
</div>

<script>
const track = document.querySelector('.gallery-track');
const slides = Array.from(track.children);
const nextBtn = document.querySelector('.arrow-right');
const prevBtn = document.querySelector('.arrow-left');

let currentIndex = 0;

function updateSlide() {
  const slideWidth = slides[0].getBoundingClientRect().width;
  track.style.transform = `translateX(-${currentIndex * slideWidth}px)`;
}

nextBtn.addEventListener('click', () => {
  currentIndex = (currentIndex + 1) % slides.length;
  updateSlide();
});

prevBtn.addEventListener('click', () => {
  currentIndex = (currentIndex - 1 + slides.length) % slides.length;
  updateSlide();
});

// Swipe for touch devices
let startX = 0;
track.addEventListener('touchstart', e => { startX = e.touches[0].clientX; });
track.addEventListener('touchend', e => {
  let endX = e.changedTouches[0].clientX;
  if (endX < startX - 50) currentIndex = (currentIndex + 1) % slides.length;
  else if (endX > startX + 50) currentIndex = (currentIndex - 1 + slides.length) % slides.length;
  updateSlide();
});
</script>

<!-- Footer -->

 <?php include ('includes/footer.php'); ?>
 
</body>
</html>