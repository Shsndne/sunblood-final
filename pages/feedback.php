<?php
session_start();

// ── Koneksi ke DB admin ──────────────────────────────────────
$con = mysqli_connect("localhost", "root", "12345", "myhmsdb", 3307);
if (!$con) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$success = false;
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pesan = trim($_POST['feedbackText'] ?? '');
    if (strlen($pesan) < 5) {
        $error = 'Pesan terlalu pendek, minimal 5 karakter.';
    } else {
        $pesan_esc = mysqli_real_escape_string($con, $pesan);
        if (mysqli_query($con, "INSERT INTO feedback (pesan) VALUES ('$pesan_esc')")) {
            $success = true;
        } else {
            $error = 'Gagal menyimpan feedback: ' . mysqli_error($con);
        }
    }
}
?>
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Feedback - SunBlood</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/config.css">
  <link rel="stylesheet" href="../assets/css/feedback.css" />
</head>
<body>
<div class="container">
  <header>
    <div class="back-button-container">
      <a href="../index.php" class="back-button"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>
    </div>
    <h1>Feedback Pelanggan</h1>
    <p class="subtitle">Kami menghargai pendapat Anda dan berusaha untuk meningkatkan layanan berdasarkan pengalaman Anda</p>
  </header>

  <?php if ($success): ?>
  <div style="background:#d4edda;border:2px solid #28a745;color:#155724;padding:20px;border-radius:12px;text-align:center;margin-bottom:20px;">
    <i class="fas fa-check-circle" style="font-size:2rem;color:#28a745;"></i>
    <h3 style="margin:10px 0;">Terima kasih atas feedback Anda!</h3>
    <p>Kami akan terus meningkatkan layanan SunBlood.</p>
    <a href="feedback.php" style="display:inline-block;margin-top:15px;padding:10px 25px;background:#28a745;color:white;border-radius:8px;text-decoration:none;">Kirim Lagi</a>
  </div>
  <?php else: ?>

  <?php if ($error): ?>
  <div style="background:#f8d7da;border:2px solid #dc3545;color:#721c24;padding:15px;border-radius:8px;margin-bottom:15px;">
    <i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?>
  </div>
  <?php endif; ?>

  <form method="POST" action="feedback.php">
    <div class="section">
      <h3><i class="fas fa-edit"></i> Umpan Balik Terperinci Anda</h3>
      <p class="section-description">Berikan detail spesifik tentang apa yang Anda sukai atau apa yang bisa ditingkatkan</p>
      <div class="textarea-container">
        <textarea id="feedbackText" name="feedbackText" maxlength="500"
          placeholder="Bagikan pemikiran Anda di sini... Apa yang paling Anda sukai? Apa yang bisa ditingkatkan?"><?= htmlspecialchars($_POST['feedbackText'] ?? '') ?></textarea>
        <div class="textarea-footer">
          <span id="charCount">0/500 karakter</span>
          <span class="hint">(Minimal 20 karakter direkomendasikan)</span>
        </div>
      </div>
    </div>

    <div class="submit-section">
      <button type="button" class="clear-btn" id="clearBtn"><i class="fas fa-eraser"></i> Hapus Formulir</button>
      <button type="submit" class="submit-btn"><i class="fas fa-paper-plane"></i> Kirim Umpan Balik</button>
    </div>
  </form>
  <?php endif; ?>

  <footer>
    <p>© 2026 SunBlood. All Rights Reserved.</p>
    <p class="footer-links">
      <a href="#"><i class="fas fa-shield-alt"></i> Kebijakan Privasi</a> |
      <a href="#"><i class="fas fa-file-alt"></i> Syarat Layanan</a>
    </p>
  </footer>
</div>

<script>
const textarea = document.getElementById('feedbackText');
const charCount = document.getElementById('charCount');
if (textarea) {
  textarea.addEventListener('input', function() {
    charCount.textContent = this.value.length + '/500 karakter';
  });
}
document.getElementById('clearBtn')?.addEventListener('click', function() {
  if (textarea) { textarea.value = ''; charCount.textContent = '0/500 karakter'; }
});
</script>
</body>
</html>
