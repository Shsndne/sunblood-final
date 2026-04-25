<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>SunBlood</title>
  <link rel="stylesheet" href="assets/css/style.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
  <link rel="icon" href="assets/img/logo.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="SunBlood adalah platform edukasi donor darah untuk Semarang." />
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar">
    <div class="nav-content">
      <a href="index.php" class="logo">SunBlood</a>
      <div class="menu-toggle" id="menu-toggle">
        <i class="bi bi-list" id="menu-icon"></i>
      </div>
      <ul class="nav-links" id="nav-links">
        <li><a href="pages/consultation.php">Konsultasi</a></li>
        <li><a href="pages/availability.php">Ketersediaan Darah</a></li>
      </ul>
    </div>
  </nav>

  <main>
    <section id="home">
      <div class="container">
        <div class="left-porch">
          <h1>Sehat Bareng<br /><span>SunBlood!</span></h1>
          <p>SunBlood merupakan sebuah website edukasi donor darah yang bertujuan untuk memberikan informasi yang benar, jelas, dan mudah dipahami mengenai donor darah.</p>
          <div class="button-container">
            <a href="#about" class="btn btn-home">Cari Tahu <i class="bi bi-search"></i></a>
            <a href="pages/regis.php" class="btn btn-home">Update Data <i class="bi bi-arrow-clockwise"></i></a>
          </div>
        </div>
      </div>
    </section>

    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="#F7A9A2" fill-opacity="1" d="M0,128L18.5,122.7C36.9,117,74,107,111,133.3C147.7,160,185,224,222,261.3C258.5,299,295,309,332,272C369.2,235,406,149,443,128C480,107,517,149,554,144C590.8,139,628,85,665,96C701.5,107,738,181,775,218.7C812.3,256,849,256,886,218.7C923.1,181,960,107,997,64C1033.8,21,1071,11,1108,42.7C1144.6,75,1182,149,1218,170.7C1255.4,192,1292,160,1329,133.3C1366.2,107,1403,85,1422,74.7L1440,64L1440,320L1421.5,320C1403.1,320,1366,320,1329,320C1292.3,320,1255,320,1218,320C1181.5,320,1145,320,1108,320C1070.8,320,1034,320,997,320C960,320,923,320,886,320C849.2,320,812,320,775,320C738.5,320,702,320,665,320C627.7,320,591,320,554,320C516.9,320,480,320,443,320C406.2,320,369,320,332,320C295.4,320,258,320,222,320C184.6,320,148,320,111,320C73.8,320,37,320,18,320L0,320Z"></path></svg>

    <section id="about">
      <div class="container">
        <div class="grid-container">
          <div class="grid-column left">
            <div class="column-inner">
              <img src="assets/imgs/darah1.jpg" alt="Image 1" />
              <img src="assets/imgs/darah2.jpg" alt="Image 2" />
              <img src="assets/imgs/darah3.png" alt="Image 3" />
              <img src="assets/imgs/darah4.jpg" alt="Image 4" />
              <img src="assets/imgs/darah1.jpg" alt="Image 1" />
              <img src="assets/imgs/darah2.jpg" alt="Image 2" />
              <img src="assets/imgs/darah3.png" alt="Image 3" />
              <img src="assets/imgs/darah4.jpg" alt="Image 4" />
            </div>
          </div>
          <div class="grid-column right">
            <div class="column-inner">
              <img src="assets/imgs/darah5.jpeg" alt="Image 5" />
              <img src="assets/imgs/darah6.jpg" alt="Image 6" />
              <img src="assets/imgs/darah7.jpg" alt="Image 7" />
              <img src="assets/imgs/darah8.jpeg" alt="Image 8" />
              <img src="assets/imgs/darah5.jpeg" alt="Image 5" />
              <img src="assets/imgs/darah6.jpg" alt="Image 6" />
              <img src="assets/imgs/darah7.jpg" alt="Image 7" />
              <img src="assets/imgs/darah8.jpeg" alt="Image 8" />
            </div>
          </div>
          <div class="grid-text">
            <span>700+</span>
            <p>Orang Telah Berkonsultasi</p>
          </div>
        </div>
        <div class="text-content">
          <h2>Tentang</h2>
          <p>Donor darah adalah kegiatan memberikan darah secara sukarela oleh orang yang sehat untuk membantu pasien yang membutuhkan. Darah hasil donor digunakan untuk transfusi pada pasien kecelakaan, operasi, persalinan, atau penderita penyakit tertentu.</p>
          <p>Setiap donor darah dapat menyelamatkan lebih dari satu nyawa, karena darah bisa dipisahkan menjadi beberapa komponen seperti sel darah merah, plasma, dan trombosit.</p>
          <p>Mengapa Donor Darah Itu Penting?</p>
          <ul>
            <li>Donor darah adalah satu-satunya sumber darah</li>
            <li>Donor membantu menyelamatkan nyawa</li>
            <li>Membantu menjaga ketersediaan stok darah di rumah sakit</li>
          </ul>
        </div>
      </div>
    </section>

    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="#F7A9A2" fill-opacity="1" d="M0,192L10,208C20,224,40,256,60,229.3C80,203,100,117,120,117.3C140,117,160,203,180,229.3C200,256,220,224,240,218.7C260,213,280,235,300,213.3C320,192,340,128,360,122.7C380,117,400,171,420,176C440,181,460,139,480,106.7C500,75,520,53,540,69.3C560,85,580,139,600,170.7C620,203,640,213,660,208C680,203,700,181,720,144C740,107,760,53,780,58.7C800,64,820,128,840,144C860,160,880,128,900,101.3C920,75,940,53,960,42.7C980,32,1000,32,1020,64C1040,96,1060,160,1080,197.3C1100,235,1120,245,1140,229.3C1160,213,1180,171,1200,160C1220,149,1240,171,1260,170.7C1280,171,1300,149,1320,117.3C1340,85,1360,43,1380,21.3C1400,0,1420,0,1430,0L1440,0L1440,0L1430,0C1420,0,1400,0,1380,0C1360,0,1340,0,1320,0C1300,0,1280,0,1260,0C1240,0,1220,0,1200,0C1180,0,1160,0,1140,0C1120,0,1100,0,1080,0C1060,0,1040,0,1020,0C1000,0,980,0,960,0C940,0,920,0,900,0C880,0,860,0,840,0C820,0,800,0,780,0C760,0,740,0,720,0C700,0,680,0,660,0C640,0,620,0,600,0C580,0,560,0,540,0C520,0,500,0,480,0C460,0,440,0,420,0C400,0,380,0,360,0C340,0,320,0,300,0C280,0,260,0,240,0C220,0,200,0,180,0C160,0,140,0,120,0C100,0,80,0,60,0C40,0,20,0,10,0L0,0Z"></path></svg>

    <section id="consultation">
      <div class="container">
        <span class="tag">3 Langkah Darurat</span>
        <h2>Konsultasi</h2>
        <p>Cukup beberapa langkah cepat untuk membantu penanganan kebutuhan darah secara tepat dan efisien di SunBlood.</p>
        <div class="card-consultation">
          <div class="card">
            <div class="card-icon"><i class="bi bi-heart-pulse"></i></div>
            <p>Pilih Dokter Sesuai Kebutuhan</p>
          </div>
          <div class="card">
            <div class="card-icon"><i class="bi bi-chat-dots"></i></div>
            <p>Konsultasi Darurat Darah</p>
          </div>
          <div class="card">
            <div class="card-icon"><i class="bi bi-heart-fill"></i></div>
            <p>Wujudkan Hidup Sehat</p>
          </div>
        </div>
      </div>
    </section>

    <section id="faq" class="container">
      <div class="faq-header">
        <h2>Tanya Jawab</h2>
        <p>Temukan jawaban dari pertanyaan umum seputar penggunaan SunBlood</p>
      </div>
      <div class="faq-flex">
        <div class="faq-container">
          <div class="faq-item">
            <div class="faq-question"><span>Apa itu SunBlood?</span><i class="bi bi-plus"></i></div>
            <div class="faq-answer">SunBlood merupakan sebuah website edukasi donor darah yang bertujuan untuk memberikan informasi yang benar, jelas, dan mudah dipahami mengenai donor darah.</div>
          </div>
          <div class="faq-item">
            <div class="faq-question"><span>Seberapa akurat data ketersediaan darah di SunBlood?</span><i class="bi bi-plus"></i></div>
            <div class="faq-answer">Data ketersediaan darah diperbarui secara berkala, namun pengguna tetap disarankan untuk melakukan konfirmasi langsung ke rumah sakit atau PMI terkait.</div>
          </div>
          <div class="faq-item">
            <div class="faq-question"><span>Apakah SunBlood merupakan layanan rumah sakit atau PMI?</span><i class="bi bi-plus"></i></div>
            <div class="faq-answer">Tidak. SunBlood bukan rumah sakit atau PMI, melainkan platform informasi yang membantu mempercepat pengambilan keputusan terkait kebutuhan darah.</div>
          </div>
          <div class="faq-item">
            <div class="faq-question"><span>Apakah SunBlood bisa digunakan dalam kondisi darurat?</span><i class="bi bi-plus"></i></div>
            <div class="faq-answer">Ya. SunBlood dirancang untuk membantu situasi darurat dengan menampilkan informasi stok darah, kecocokan golongan darah, dan rekomendasi tindakan awal.</div>
          </div>
          <div class="faq-item">
            <div class="faq-question"><span>Bagaimana cara mengecek kecocokan golongan darah?</span><i class="bi bi-plus"></i></div>
            <div class="faq-answer">Pengguna dapat menggunakan fitur <b>Cek Kecocokan Darah</b> dengan memasukkan golongan darah dan rhesus pasien untuk mengetahui darah yang aman diterima.</div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer>
    <div class="cta-container">
      <h2 class="cta-title">Jaga Kesehatan, Mulai Sekarang!</h2>
      <p class="cta-text">Jangan tunggu sampai sakit untuk mulai peduli. Yuk, konsultasi dan kenali kebutuhan tubuh dan pikiranmu sejak dini.</p>
      <div class="cta-buttons">
        <a href="pages/feedback.php" class="btn">Hubungi Kami</a>
        <a href="pages/consultation.php" class="btn-outline">Konsultasi Sekarang <i class="bi bi-arrow-right-short"></i></a>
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
          <a href="pages/consultation.php">Konsultasi</a>
          <a href="pages/availability.php">Ketersediaan Darah</a>
        </div>
      </div>
    </div>
  </footer>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="assets/js/navbar.js"></script>
  <script src="assets/js/script.js"></script>
  <script src="assets/js/carousel.js"></script>
</body>
</html>
