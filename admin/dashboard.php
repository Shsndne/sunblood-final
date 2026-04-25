<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../pages/regis.php');
    exit;
}
require_once '../includes/db.php';
$conn = getDB();

// Ambil data permintaan darurat
$requests = $conn->query("SELECT * FROM permintaan_darurat ORDER BY created_at DESC");

// Ambil data stok darah
$stok = $conn->query("SELECT rs.nama, sd.goldar, sd.jumlah, sd.id as stok_id, rs.id as rs_id FROM rumah_sakit rs JOIN stok_darah sd ON rs.id = sd.rs_id ORDER BY rs.id, sd.goldar");

// Ambil feedback
$feedbacks = $conn->query("SELECT * FROM feedback ORDER BY created_at DESC LIMIT 20");

// Handle update stok
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_stok'])) {
    $stok_id = (int)$_POST['stok_id'];
    $jumlah  = (int)$_POST['jumlah'];
    $conn->query("UPDATE stok_darah SET jumlah = $jumlah WHERE id = $stok_id");
    header('Location: dashboard.php?updated=1');
    exit;
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: ../pages/regis.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard Admin - SunBlood</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI',sans-serif; }
    body { background:#f8f9fa; }
    .topbar { background:#A0182E; color:white; padding:15px 30px; display:flex; justify-content:space-between; align-items:center; }
    .topbar h1 { font-size:1.4rem; }
    .topbar a { color:white; text-decoration:none; background:rgba(255,255,255,0.2); padding:8px 15px; border-radius:8px; }
    .topbar a:hover { background:rgba(255,255,255,0.3); }
    .container { max-width:1200px; margin:30px auto; padding:0 20px; }
    .tabs { display:flex; gap:10px; margin-bottom:25px; flex-wrap:wrap; }
    .tab-btn { padding:10px 20px; border:2px solid #A0182E; background:white; color:#A0182E; border-radius:8px; cursor:pointer; font-weight:600; transition:all 0.3s; }
    .tab-btn.active, .tab-btn:hover { background:#A0182E; color:white; }
    .tab-content { display:none; }
    .tab-content.active { display:block; }
    .card { background:white; border-radius:12px; padding:25px; box-shadow:0 2px 10px rgba(0,0,0,0.08); margin-bottom:20px; }
    .card h2 { color:#A0182E; margin-bottom:20px; font-size:1.2rem; }
    table { width:100%; border-collapse:collapse; }
    th, td { padding:12px 15px; text-align:left; border-bottom:1px solid #eee; font-size:0.9rem; }
    th { background:#f8f9fa; font-weight:600; color:#555; }
    tr:hover td { background:#fff5f5; }
    .badge { padding:4px 10px; border-radius:20px; font-size:0.75rem; font-weight:600; }
    .badge-darurat { background:#ffe5e5; color:#c1121f; }
    .badge-normal { background:#e3f2fd; color:#0d47a1; }
    .badge-terencana { background:#e8f5e9; color:#2e7d32; }
    .stok-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(300px,1fr)); gap:20px; }
    .stok-card { background:white; border-radius:12px; padding:20px; box-shadow:0 2px 10px rgba(0,0,0,0.08); border-left:4px solid #A0182E; }
    .stok-card h3 { color:#A0182E; margin-bottom:15px; font-size:1rem; }
    .stok-row { display:flex; align-items:center; justify-content:space-between; padding:8px 0; border-bottom:1px solid #eee; }
    .stok-row:last-child { border-bottom:none; }
    .goldar-label { font-weight:600; color:#333; width:40px; }
    .stok-form { display:flex; align-items:center; gap:8px; }
    .stok-form input { width:70px; padding:6px 10px; border:1px solid #ddd; border-radius:6px; text-align:center; }
    .stok-form button { padding:6px 12px; background:#A0182E; color:white; border:none; border-radius:6px; cursor:pointer; font-size:0.85rem; }
    .stok-form button:hover { background:#FF6F61; }
    .alert { padding:12px 20px; border-radius:8px; margin-bottom:20px; }
    .alert-success { background:#d4edda; color:#155724; border:1px solid #c3e6cb; }
    .feedback-item { padding:15px; background:#f9f9f9; border-radius:8px; margin-bottom:10px; border-left:3px solid #FF6F61; }
    .feedback-date { font-size:0.8rem; color:#999; margin-top:5px; }
    .stat-cards { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px; margin-bottom:25px; }
    .stat-card { background:white; padding:20px; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.08); text-align:center; border-top:4px solid #A0182E; }
    .stat-card .number { font-size:2rem; font-weight:700; color:#A0182E; }
    .stat-card .label { color:#666; font-size:0.9rem; margin-top:5px; }
    @media(max-width:768px) { .stok-grid { grid-template-columns:1fr; } table { font-size:0.8rem; } th,td { padding:8px; } }
  </style>
</head>
<body>
<div class="topbar">
  <h1><i class="fas fa-tint"></i> SunBlood Admin</h1>
  <div style="display:flex;align-items:center;gap:15px;">
    <span>Halo, <?= htmlspecialchars($_SESSION['admin_username']) ?>!</span>
    <a href="../index.php"><i class="fas fa-home"></i> Beranda</a>
    <a href="dashboard.php?logout=1"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>
</div>

<div class="container">
  <?php if (isset($_GET['updated'])): ?>
  <div class="alert alert-success"><i class="fas fa-check-circle"></i> Stok darah berhasil diperbarui!</div>
  <?php endif; ?>

  <!-- Statistik -->
  <?php
  $totalReq = $conn->query("SELECT COUNT(*) as c FROM permintaan_darurat")->fetch_assoc()['c'];
  $daruratReq = $conn->query("SELECT COUNT(*) as c FROM permintaan_darurat WHERE status='DARURAT'")->fetch_assoc()['c'];
  $totalFeedback = $conn->query("SELECT COUNT(*) as c FROM feedback")->fetch_assoc()['c'];
  ?>
  <div class="stat-cards">
    <div class="stat-card"><div class="number"><?= $totalReq ?></div><div class="label">Total Permintaan</div></div>
    <div class="stat-card"><div class="number" style="color:#c1121f"><?= $daruratReq ?></div><div class="label">Permintaan Darurat</div></div>
    <div class="stat-card"><div class="number"><?= $totalFeedback ?></div><div class="label">Feedback Masuk</div></div>
  </div>

  <!-- Tabs -->
  <div class="tabs">
    <button class="tab-btn active" onclick="showTab('permintaan')"><i class="fas fa-list"></i> Permintaan Darurat</button>
    <button class="tab-btn" onclick="showTab('stok')"><i class="fas fa-tint"></i> Update Stok Darah</button>
    <button class="tab-btn" onclick="showTab('feedback')"><i class="fas fa-comments"></i> Feedback</button>
  </div>

  <!-- Tab: Permintaan Darurat -->
  <div id="tab-permintaan" class="tab-content active">
    <div class="card">
      <h2><i class="fas fa-list"></i> Daftar Permintaan Darurat</h2>
      <div style="overflow-x:auto;">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Nama Pasien</th>
              <th>Gol. Darah</th>
              <th>Jumlah</th>
              <th>Status</th>
              <th>Rumah Sakit</th>
              <th>Kontak</th>
              <th>Tanggal</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($req = $requests->fetch_assoc()): ?>
            <tr>
              <td><?= $req['id'] ?></td>
              <td><strong><?= htmlspecialchars($req['nama_pasien']) ?></strong><br><small><?= $req['usia'] ?> th, <?= $req['gender'] ?></small></td>
              <td><strong style="color:#A0182E;font-size:1.1rem;"><?= $req['goldar'] ?></strong></td>
              <td><?= $req['jumlah'] ?> kantong</td>
              <td><span class="badge badge-<?= strtolower($req['status']) ?>"><?= $req['status'] ?></span></td>
              <td><?= htmlspecialchars($req['nama_rs']) ?></td>
              <td><?= htmlspecialchars($req['kontak']) ?></td>
              <td><?= date('d/m/Y H:i', strtotime($req['created_at'])) ?></td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Tab: Stok Darah -->
  <div id="tab-stok" class="tab-content">
    <div class="card">
      <h2><i class="fas fa-tint"></i> Update Stok Darah per Rumah Sakit</h2>
      <div class="stok-grid">
        <?php
        $stokData = [];
        while ($s = $stok->fetch_assoc()) {
            $stokData[$s['nama']][] = $s;
        }
        foreach ($stokData as $rsName => $items):
        ?>
        <div class="stok-card">
          <h3><?= htmlspecialchars($rsName) ?></h3>
          <?php foreach ($items as $item): ?>
          <div class="stok-row">
            <span class="goldar-label"><?= $item['goldar'] ?></span>
            <form method="POST" class="stok-form" action="dashboard.php">
              <input type="hidden" name="stok_id" value="<?= $item['stok_id'] ?>">
              <input type="hidden" name="update_stok" value="1">
              <input type="number" name="jumlah" value="<?= $item['jumlah'] ?>" min="0" max="999">
              <button type="submit"><i class="fas fa-save"></i></button>
            </form>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Tab: Feedback -->
  <div id="tab-feedback" class="tab-content">
    <div class="card">
      <h2><i class="fas fa-comments"></i> Feedback dari Pengguna</h2>
      <?php while ($fb = $feedbacks->fetch_assoc()): ?>
      <div class="feedback-item">
        <p><?= nl2br(htmlspecialchars($fb['pesan'])) ?></p>
        <div class="feedback-date"><i class="fas fa-clock"></i> <?= date('d F Y, H:i', strtotime($fb['created_at'])) ?></div>
      </div>
      <?php endwhile; ?>
    </div>
  </div>
</div>

<script>
function showTab(name) {
  document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  document.getElementById('tab-' + name).classList.add('active');
  event.target.classList.add('active');
}
</script>
</body>
</html>
<?php $conn->close(); ?>
