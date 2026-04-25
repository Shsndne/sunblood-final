<!DOCTYPE html>
<?php
session_start();
$con = mysqli_connect("localhost", "root", "12345", "myhmsdb", 3307);

if (isset($_POST['docsub'])) {
    $name = $_POST['name'];
    $doctor = $_POST['doctor'];
    $dpassword = $_POST['dpassword'];
    $demail = $_POST['demail'];
    $spec = $_POST['special'];
    $docFees = $_POST['docFees'];
    $query = "insert into doctb(username,password,email,spec,docFees)values('$doctor','$dpassword','$demail','$spec','$docFees')";
    $result = mysqli_query($con, $query);
    if ($result) {
        echo "<script>alert('Dokter berhasil ditambahkan!');</script>";
    }
}

if (isset($_POST['docsub1'])) {
    $demail = $_POST['demail'];
    $query = "delete from doctb where email='$demail';";
    $result = mysqli_query($con, $query);
    if ($result) {
        echo "<script>alert('Dokter berhasil dihapus!');</script>";
    } else {
        echo "<script>alert('Gagal menghapus dokter!');</script>";
    }
}

// --- STOK DARAH: TAMBAH / UPDATE ---
if (isset($_POST['stok_update'])) {
    $id = intval($_POST['stok_id']);
    $jumlah = intval($_POST['jumlah']);
    $foto_query = "";

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $upload_dir = "uploads/stok/";
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $filename = "darah_" . $id . "_" . time() . "." . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], $upload_dir . $filename);
        $foto_query = ", foto='$filename'";
    }

    $q = "UPDATE stokdarah SET jumlah=$jumlah $foto_query WHERE id=$id";
    mysqli_query($con, $q);
    echo "<script>alert('Stok berhasil diperbarui!'); window.location.href='admin-panel1.php';</script>";
}

// --- STOK DARAH: HAPUS FOTO ---
if (isset($_POST['hapus_foto'])) {
    $id = intval($_POST['stok_id']);
    $row = mysqli_fetch_assoc(mysqli_query($con, "SELECT foto FROM stokdarah WHERE id=$id"));
    if ($row['foto'] && file_exists("uploads/stok/" . $row['foto'])) {
        unlink("uploads/stok/" . $row['foto']);
    }
    mysqli_query($con, "UPDATE stokdarah SET foto=NULL WHERE id=$id");
    echo "<script>alert('Foto berhasil dihapus!'); window.location.href='admin-panel1.php';</script>";
}

// Count stats
$total_dokter = mysqli_num_rows(mysqli_query($con, "SELECT * FROM doctb"));
$total_pasien = mysqli_num_rows(mysqli_query($con, "SELECT * FROM patreg"));
$res_stok = mysqli_query($con, "SELECT SUM(jumlah) as total FROM stokdarah");
$total_stok = mysqli_fetch_assoc($res_stok)['total'] ?? 0;
?>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - Sunblood</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg: #0f1117;
            --sidebar: #161b27;
            --card: #1c2133;
            --card2: #212840;
            --border: #2a3150;
            --accent: #e53e3e;
            --accent2: #ff6b6b;
            --blue: #3b82f6;
            --green: #10b981;
            --orange: #f59e0b;
            --text: #e2e8f0;
            --muted: #8892a4;
            --sidebar-w: 220px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--sidebar);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
        }

        .sidebar-logo {
            padding: 24px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-dot {
            width: 32px; height: 32px;
            background: var(--accent);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
        }

        .logo-text {
            font-family: 'Syne', sans-serif;
            font-size: 18px;
            font-weight: 800;
            color: #fff;
            letter-spacing: 0.5px;
        }

        .sidebar-nav {
            padding: 16px 12px;
            flex: 1;
        }

        .nav-label {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1.2px;
            color: var(--muted);
            text-transform: uppercase;
            padding: 0 8px;
            margin-bottom: 8px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 8px;
            cursor: pointer;
            color: var(--muted);
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 2px;
            transition: all 0.2s;
            text-decoration: none;
        }

        .nav-item:hover {
            background: var(--card);
            color: var(--text);
        }

        .nav-item.active {
            background: rgba(229, 62, 62, 0.15);
            color: var(--accent2);
        }

        .nav-item.active .nav-icon {
            color: var(--accent);
        }

        .nav-icon {
            width: 18px;
            text-align: center;
            font-size: 14px;
        }

        .sidebar-footer {
            padding: 16px 12px;
            border-top: 1px solid var(--border);
        }

        /* MAIN */
        .main {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: var(--sidebar);
            border-bottom: 1px solid var(--border);
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .page-title {
            font-family: 'Syne', sans-serif;
            font-size: 20px;
            font-weight: 800;
            color: #fff;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .admin-badge {
            background: var(--card);
            border: 1px solid var(--border);
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
        }

        .content {
            padding: 32px;
            flex: 1;
        }

        /* TAB PANES */
        .tab-pane { display: none; }
        .tab-pane.active { display: block; }

        /* STATS CARDS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 24px;
            position: relative;
            overflow: hidden;
            transition: transform 0.2s, border-color 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            border-color: var(--accent);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; right: 0;
            width: 100px; height: 100px;
            border-radius: 50%;
            opacity: 0.07;
        }

        .stat-card.red::before { background: var(--accent); }
        .stat-card.blue::before { background: var(--blue); }
        .stat-card.green::before { background: var(--green); }

        .stat-icon {
            width: 42px; height: 42px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
            margin-bottom: 16px;
        }

        .stat-card.red .stat-icon { background: rgba(229,62,62,0.15); color: var(--accent2); }
        .stat-card.blue .stat-icon { background: rgba(59,130,246,0.15); color: #60a5fa; }
        .stat-card.green .stat-icon { background: rgba(16,185,129,0.15); color: #34d399; }

        .stat-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 6px;
        }

        .stat-value {
            font-family: 'Syne', sans-serif;
            font-size: 32px;
            font-weight: 800;
            color: #fff;
            line-height: 1;
        }

        /* SECTION */
        .section-title {
            font-family: 'Syne', sans-serif;
            font-size: 16px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 16px;
        }

        /* TABLE */
        .table-wrap {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
        }

        .table-wrap table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .table-wrap thead tr {
            background: var(--card2);
            border-bottom: 1px solid var(--border);
        }

        .table-wrap th {
            padding: 12px 16px;
            text-align: left;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: var(--muted);
        }

        .table-wrap td {
            padding: 12px 16px;
            border-bottom: 1px solid var(--border);
            color: var(--text);
        }

        .table-wrap tr:last-child td { border-bottom: none; }
        .table-wrap tr:hover td { background: rgba(255,255,255,0.02); }

        /* SEARCH BAR */
        .search-bar {
            display: flex;
            gap: 10px;
            margin-bottom: 16px;
        }

        .search-bar input {
            flex: 1;
            background: var(--card2);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 10px 14px;
            color: var(--text);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px;
            outline: none;
            transition: border-color 0.2s;
        }

        .search-bar input:focus { border-color: var(--accent); }
        .search-bar input::placeholder { color: var(--muted); }

        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-primary {
            background: var(--accent);
            color: #fff;
        }

        .btn-primary:hover { background: #c53030; }

        .btn-danger {
            background: rgba(229,62,62,0.15);
            color: var(--accent2);
            border: 1px solid rgba(229,62,62,0.3);
        }

        /* FORM */
        .form-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 28px;
            max-width: 560px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 6px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            background: var(--card2);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 10px 14px;
            color: var(--text);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-group input:focus,
        .form-group select:focus { border-color: var(--accent); }

        .form-group select option { background: var(--card2); }

        .pw-match { font-size: 12px; margin-top: 4px; }

        /* LOGOUT */
        .logout-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 12px;
            border-radius: 8px;
            color: var(--muted);
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s;
        }

        .logout-btn:hover {
            background: rgba(229,62,62,0.1);
            color: var(--accent2);
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-dot">🩸</div>
        <span class="logo-text">Sunblood</span>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-label">Menu</div>
        <a class="nav-item active" onclick="showTab('dashboard')" href="#">
            <i class="nav-icon fas fa-th-large"></i> Dashboard
        </a>
        <a class="nav-item" onclick="showTab('dokter')" href="#">
            <i class="nav-icon fas fa-user-md"></i> Dokter
        </a>
        <a class="nav-item" onclick="showTab('stok')" href="#">
            <i class="nav-icon fas fa-tint"></i> Stok Darah
        </a>
        <a class="nav-item" onclick="showTab('darurat')" href="#">
            <i class="nav-icon fas fa-ambulance"></i> Permintaan Darurat
        </a>
        <a class="nav-item" onclick="showTab('kelola')" href="#">
            <i class="nav-icon fas fa-cog"></i> Kelola Stok
        </a>
        <a class="nav-item" onclick="showTab('feedback')" href="#">
            <i class="nav-icon fas fa-comment-dots"></i> Umpan Balik
        </a>
    </nav>
    <div class="sidebar-footer">
        <a class="logout-btn" href="logout1.php">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</aside>

<!-- MAIN -->
<div class="main">
    <div class="topbar">
        <div class="page-title" id="topbar-title">Dashboard</div>
        <div class="topbar-right">
            <span class="admin-badge"><i class="fas fa-shield-alt" style="color:var(--accent);margin-right:6px;"></i>Admin</span>
        </div>
    </div>

    <div class="content">

        <!-- DASHBOARD TAB -->
        <div class="tab-pane active" id="tab-dashboard">
            <div class="stats-grid">
                <div class="stat-card red">
                    <div class="stat-icon"><i class="fas fa-user-md"></i></div>
                    <div class="stat-label">Total Dokter</div>
                    <div class="stat-value"><?php echo $total_dokter; ?></div>
                </div>
                <div class="stat-card blue">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                    <div class="stat-label">Total Pasien</div>
                    <div class="stat-value"><?php echo $total_pasien; ?></div>
                </div>
                <div class="stat-card green">
                    <div class="stat-icon"><i class="fas fa-tint"></i></div>
                    <div class="stat-label">Total Stok Darah</div>
                    <div class="stat-value"><?php echo $total_stok; ?></div>
                </div>
            </div>

            <div class="section-title">Ringkasan Sistem</div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Informasi</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>Total Dokter Terdaftar</td><td><?php echo $total_dokter; ?></td></tr>
                        <tr><td>Total Pasien Terdaftar</td><td><?php echo $total_pasien; ?></td></tr>
                        <tr><td>Total Stok Darah (Kantong)</td><td><?php echo $total_stok; ?></td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- DOKTER TAB -->
        <div class="tab-pane" id="tab-dokter">
            <div class="section-title">Daftar Dokter</div>
            <div class="search-bar">
                <form method="post" action="doctorsearch.php" style="display:flex;gap:10px;width:100%">
                    <input type="text" name="doctor_contact" placeholder="Cari berdasarkan Email...">
                    <button type="submit" name="doctor_search_submit" class="btn btn-primary">Cari</button>
                </form>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Dokter</th>
                            <th>Spesialisasi</th>
                            <th>Email</th>
                            <th>Biaya</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q = mysqli_query($con, "SELECT * FROM doctb");
                        while ($row = mysqli_fetch_array($q)) {
                            echo "<tr>
                                <td>{$row['username']}</td>
                                <td>{$row['spec']}</td>
                                <td>{$row['email']}</td>
                                <td>Rp {$row['docFees']}</td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- STOK DARAH TAB -->
        <div class="tab-pane" id="tab-stok">
            <div class="section-title">Stok Darah</div>
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:20px;">
                <?php
                $stok_res = mysqli_query($con, "SELECT * FROM stokdarah ORDER BY id ASC");
                while ($s = mysqli_fetch_assoc($stok_res)):
                    $jumlah = $s['jumlah'];
                    $status_color = $jumlah == 0 ? '#fc8181' : ($jumlah < 10 ? '#f59e0b' : '#34d399');
                    $status_text  = $jumlah == 0 ? 'Habis' : ($jumlah < 10 ? 'Menipis' : 'Tersedia');
                    $foto_src = (!empty($s['foto']) && file_exists("uploads/stok/" . $s['foto']))
                        ? "uploads/stok/" . $s['foto'] : null;
                ?>
                <div style="background:var(--card);border:1px solid var(--border);border-radius:14px;overflow:hidden;">
                    <div style="height:130px;background:var(--card2);display:flex;align-items:center;justify-content:center;position:relative;">
                        <?php if ($foto_src): ?>
                            <img src="<?= $foto_src ?>" style="width:100%;height:100%;object-fit:cover;">
                            <form method="post" action="admin-panel1.php" style="position:absolute;top:8px;right:8px;margin:0;">
                                <input type="hidden" name="stok_id" value="<?= $s['id'] ?>">
                                <button type="submit" name="hapus_foto"
                                    onclick="return confirm('Hapus foto ini?')"
                                    style="background:rgba(0,0,0,0.6);border:none;color:#fc8181;width:28px;height:28px;border-radius:6px;cursor:pointer;font-size:12px;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        <?php else: ?>
                            <div style="text-align:center;color:var(--muted);">
                                <i class="fas fa-tint" style="font-size:32px;opacity:0.2;"></i>
                                <div style="font-size:11px;margin-top:6px;">Belum ada foto</div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div style="padding:16px;">
                        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
                            <span style="font-family:'Syne',sans-serif;font-size:22px;font-weight:800;color:#fff;"><?= $s['golongan'] ?></span>
                            <span style="font-size:11px;font-weight:600;padding:3px 10px;border-radius:20px;background:<?= $status_color ?>22;color:<?= $status_color ?>;"><?= $status_text ?></span>
                        </div>
                        <div style="font-size:13px;color:var(--muted);margin-bottom:14px;">
                            <i class="fas fa-flask" style="margin-right:4px;"></i>
                            <strong style="color:var(--text);"><?= $jumlah ?></strong> kantong
                        </div>
                        <form method="post" action="admin-panel1.php" enctype="multipart/form-data">
                            <input type="hidden" name="stok_id" value="<?= $s['id'] ?>">
                            <div style="display:flex;gap:8px;margin-bottom:8px;">
                                <input type="number" name="jumlah" value="<?= $jumlah ?>" min="0"
                                    style="flex:1;background:var(--card2);border:1px solid var(--border);border-radius:8px;padding:8px 10px;color:var(--text);font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;outline:none;">
                                <button type="submit" name="stok_update" class="btn btn-primary" style="padding:8px 14px;" title="Simpan">
                                    <i class="fas fa-save"></i>
                                </button>
                            </div>
                            <label style="display:flex;align-items:center;gap:8px;background:var(--card2);border:1px solid var(--border);border-radius:8px;padding:8px 10px;cursor:pointer;">
                                <i class="fas fa-camera" style="color:var(--muted);font-size:13px;"></i>
                                <span style="font-size:12px;color:var(--muted);flex:1;overflow:hidden;white-space:nowrap;text-overflow:ellipsis;" id="lbl-<?= $s['id'] ?>">Pilih foto...</span>
                                <input type="file" name="foto" accept="image/*" style="display:none;"
                                    onchange="document.getElementById('lbl-<?= $s['id'] ?>').textContent=this.files[0].name">
                            </label>
                        </form>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>

        <!-- PERMINTAAN DARURAT TAB -->
        <div class="tab-pane" id="tab-darurat">
            <div class="section-title">Permintaan Darurat</div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID Pasien</th>
                            <th>Nama</th>
                            <th>Golongan Darah</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:32px;">Belum ada permintaan darurat</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- KELOLA STOK TAB -->
        <div class="tab-pane" id="tab-kelola">
            <div class="section-title">Tambah Dokter</div>
            <div class="form-card">
                <form method="post" action="admin-panel1.php">
                    <div class="form-group">
                        <label>Nama Dokter</label>
                        <input type="text" name="doctor" placeholder="Masukkan nama dokter" required>
                    </div>
                    <div class="form-group">
                        <label>Spesialisasi</label>
                        <select name="special" required>
                            <option value="" disabled selected>Pilih Spesialisasi</option>
                            <option value="General">General</option>
                            <option value="Cardiologist">Cardiologist</option>
                            <option value="Neurologist">Neurologist</option>
                            <option value="Pediatrician">Pediatrician</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="demail" placeholder="email@contoh.com" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="dpassword" id="dpassword" onkeyup="checkPass()" placeholder="••••••••" required>
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi Password</label>
                        <input type="password" name="cdpassword" id="cdpassword" onkeyup="checkPass()" placeholder="••••••••" required>
                        <div class="pw-match" id="pw-msg"></div>
                    </div>
                    <div class="form-group">
                        <label>Biaya Konsultasi</label>
                        <input type="text" name="docFees" placeholder="Contoh: 150000" required>
                    </div>
                    <button type="submit" name="docsub" class="btn btn-primary">
                        <i class="fas fa-plus" style="margin-right:6px;"></i>Tambah Dokter
                    </button>
                </form>
            </div>

            <br>
            <div class="section-title">Hapus Dokter</div>
            <div class="form-card">
                <form method="post" action="admin-panel1.php">
                    <div class="form-group">
                        <label>Email Dokter</label>
                        <input type="email" name="demail" placeholder="email@dokter.com" required>
                    </div>
                    <button type="submit" name="docsub1" class="btn btn-danger"
                        onclick="return confirm('Yakin ingin menghapus dokter ini?')">
                        <i class="fas fa-trash" style="margin-right:6px;"></i>Hapus Dokter
                    </button>
                </form>
            </div>
        </div>

        <!-- UMPAN BALIK TAB -->
        <div class="tab-pane" id="tab-feedback">
            <div class="section-title">Umpan Balik</div>
            <div class="search-bar">
                <form method="post" action="messearch.php" style="display:flex;gap:10px;width:100%">
                    <input type="text" name="mes_contact" placeholder="Cari berdasarkan kontak...">
                    <button type="submit" name="mes_search_submit" class="btn btn-primary">Cari</button>
                </form>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Kontak</th>
                            <th>Pesan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q = mysqli_query($con, "SELECT * FROM contact");
                        $rows = mysqli_num_rows($q);
                        if ($rows > 0) {
                            while ($row = mysqli_fetch_array($q)) {
                                echo "<tr>
                                    <td>{$row['name']}</td>
                                    <td>{$row['email']}</td>
                                    <td>{$row['contact']}</td>
                                    <td>{$row['message']}</td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' style='text-align:center;color:var(--muted);padding:32px;'>Belum ada umpan balik</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div><!-- /content -->
</div><!-- /main -->

<script>
function showTab(name) {
    document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
    document.getElementById('tab-' + name).classList.add('active');
    event.currentTarget.classList.add('active');

    const titles = {
        dashboard: 'Dashboard',
        dokter: 'Dokter',
        stok: 'Stok Darah',
        darurat: 'Permintaan Darurat',
        kelola: 'Kelola Stok',
        feedback: 'Umpan Balik'
    };
    document.getElementById('topbar-title').textContent = titles[name] || 'Dashboard';
}

function checkPass() {
    const p1 = document.getElementById('dpassword').value;
    const p2 = document.getElementById('cdpassword').value;
    const msg = document.getElementById('pw-msg');
    if (!p2) { msg.textContent = ''; return; }
    if (p1 === p2) {
        msg.style.color = '#34d399';
        msg.textContent = '✓ Password cocok';
    } else {
        msg.style.color = '#fc8181';
        msg.textContent = '✗ Password tidak cocok';
    }
}
</script>
</body>
</html>