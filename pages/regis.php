<?php
session_start();
require_once '../includes/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = 'Username dan password harus diisi.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        $conn = getDB();
        $u = $conn->real_escape_string($username);
        $result = $conn->query("SELECT * FROM admin WHERE username = '$u' LIMIT 1");

        if ($result && $result->num_rows > 0) {
            $admin = $result->fetch_assoc();
            if (password_verify($password, $admin['password'])) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                header('Location: ../admin/dashboard.php');
                exit;
            } else {
                $error = 'Password salah.';
            }
        } else {
            $error = 'Username tidak ditemukan.';
        }
        $conn->close();
    }
}

// Redirect kalau sudah login
if (isset($_SESSION['admin_id'])) {
    header('Location: ../admin/dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Petugas - SunBlood</title>
  <link rel="stylesheet" href="../assets/css/regis.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <div class="container">
    <div class="login-card">
      <div class="logo">
        <i class="fas fa-user-circle"></i>
        <h2>Hanya untuk petugas yang berwenang!</h2>
      </div>

      <?php if ($error): ?>
      <div class="notification error" style="display:flex;margin-bottom:15px;">
        <span><?= htmlspecialchars($error) ?></span>
      </div>
      <?php endif; ?>

      <form id="loginForm" method="POST" action="regis.php">
        <div class="form-group">
          <div class="input-group">
            <i class="fas fa-user"></i>
            <input type="text" id="username" name="username" placeholder="Username" autocomplete="username" required value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" />
          </div>
        </div>
        <div class="form-group">
          <div class="input-group">
            <i class="fas fa-lock"></i>
            <input type="password" id="password" name="password" placeholder="Password" autocomplete="current-password" required />
            <span class="toggle-password" id="togglePassword"><i class="fas fa-eye"></i></span>
          </div>
        </div>
        <button type="submit" class="login-btn">
          <span class="btn-text">Login</span>
        </button>
      </form>

      <div class="footer-links" style="text-align:center;margin-top:15px;">
        <a href="../index.php" style="color:#999;font-size:14px;"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>
      </div>
    </div>
  </div>

  <script>
  document.getElementById('togglePassword')?.addEventListener('click', function() {
    const pw = document.getElementById('password');
    const icon = this.querySelector('i');
    if (pw.type === 'password') {
      pw.type = 'text';
      icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
      pw.type = 'password';
      icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
  });
  </script>
</body>
</html>
