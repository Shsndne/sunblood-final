<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>SunBlood - Ketersediaan Darah</title>
  <link rel="stylesheet" href="../assets/css/availability.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
  <link rel="icon" href="../assets/img/logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
</head>
<body>
  <nav class="navbar">
    <div class="nav-content">
      <a href="../index.php" class="logo">SunBlood</a>
      <div class="menu-toggle" id="menu-toggle">
        <i class="bi bi-list" id="menu-icon"></i>
      </div>
      <ul class="nav-links" id="nav-links">
        <li><a href="consultation.php">Konsultasi</a></li>
        <li><a href="availability.php" class="active">Ketersediaan Darah</a></li>
        <li><a href="emergency.php" class="btn">Darurat</a></li>
      </ul>
    </div>
  </nav>

  <main>
    <section id="availability">
      <div class="container">
        <div id="slides-container"></div>
        <div class="last-update" id="lastUpdate"></div>
        <div class="note">Data stok darah ini bersifat informatif dan dapat berubah sewaktu-waktu</div>
        <div class="nav-controls">
          <button class="carousel-btn" onclick="prevSlide()"><i class="bi bi-chevron-left"></i></button>
          <button class="carousel-btn" onclick="nextSlide()"><i class="bi bi-chevron-right"></i></button>
        </div>
      </div>
    </section>
  </main>

  <footer>
    <div class="cta-container">
      <h2 class="cta-title">Butuh Konsultasi? Kami Siap Membantu</h2>
      <p class="cta-text">Jangan tunda masalah kesehatan. Konsultasikan keluhanmu dengan tenaga medis berpengalaman dari SunBlood.</p>
      <div class="cta-buttons">
        <a href="feedback.php" class="btn">Hubungi Kami</a>
        <a href="consultation.php" class="btn-outline">Konsultasi Sekarang <i class="bi bi-arrow-right-short"></i></a>
      </div>
    </div>
    <div class="footer-nav container">
      <div class="footer-flex">
        <div class="footer-copyright">
          <h2 class="brand-title">SunBlood</h2>
          <p class="brand-desc">Untuk Semarang yang Lebih Sehat.</p>
          <p class="brand-copy">©2026 SunBlood. All Rights Reserved.</p>
        </div>
        <div class="footer-links">
          <a href="consultation.php">Konsultasi</a>
          <a href="availability.php">Ketersediaan Darah</a>
          <a href="emergency.php">Emergency Request</a>
        </div>
      </div>
    </div>
  </footer>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="../assets/js/navbar.js"></script>
  <script src="../assets/js/availability.js"></script>
</body>
</html>
