<!DOCTYPE html>
<?php
session_start();
$con = mysqli_connect("localhost", "root", "12345", "myhmsdb", 3307);

// ===================== RUMAH SAKIT =====================

// Tambah RS
if (isset($_POST['rs_tambah'])) {
    $nama    = mysqli_real_escape_string($con, $_POST['rs_nama']);
    $alamat  = mysqli_real_escape_string($con, $_POST['rs_alamat']);
    $telepon = mysqli_real_escape_string($con, $_POST['rs_telepon']);
    $foto_val = "NULL";
    if (isset($_FILES['rs_foto']) && $_FILES['rs_foto']['error'] === 0) {
        $dir = "uploads/rs/";
        if (!is_dir($dir)) mkdir($dir, 0777, true);
        $ext = pathinfo($_FILES['rs_foto']['name'], PATHINFO_EXTENSION);
        $fn  = "rs_" . time() . "." . $ext;
        move_uploaded_file($_FILES['rs_foto']['tmp_name'], $dir . $fn);
        $foto_val = "'$fn'";
    }
    mysqli_query($con, "INSERT INTO rumahsakit(nama,alamat,telepon,foto) VALUES('$nama','$alamat','$telepon',$foto_val)");
    $rs_id = mysqli_insert_id($con);
    // Insert 8 golongan darah default
    $gol = ['A+','A-','B+','B-','O+','O-','AB+','AB-'];
    foreach ($gol as $g) {
        mysqli_query($con, "INSERT INTO stokdarah(rs_id,golongan,jumlah) VALUES($rs_id,'$g',0)");
    }
    echo "<script>alert('Rumah sakit berhasil ditambahkan!'); window.location.href='admin-panel1.php?tab=stok';</script>";
    exit;
}

// Edit RS
if (isset($_POST['rs_edit'])) {
    $id      = intval($_POST['rs_id']);
    $nama    = mysqli_real_escape_string($con, $_POST['rs_nama']);
    $alamat  = mysqli_real_escape_string($con, $_POST['rs_alamat']);
    $telepon = mysqli_real_escape_string($con, $_POST['rs_telepon']);
    $foto_set = "";
    if (isset($_FILES['rs_foto']) && $_FILES['rs_foto']['error'] === 0) {
        $dir = "uploads/rs/";
        if (!is_dir($dir)) mkdir($dir, 0777, true);
        $ext = pathinfo($_FILES['rs_foto']['name'], PATHINFO_EXTENSION);
        $fn  = "rs_" . $id . "_" . time() . "." . $ext;
        move_uploaded_file($_FILES['rs_foto']['tmp_name'], $dir . $fn);
        $foto_set = ", foto='$fn'";
    }
    mysqli_query($con, "UPDATE rumahsakit SET nama='$nama', alamat='$alamat', telepon='$telepon' $foto_set WHERE id=$id");
    echo "<script>alert('Rumah sakit berhasil diperbarui!'); window.location.href='admin-panel1.php?tab=stok';</script>";
    exit;
}

// Hapus RS
if (isset($_POST['rs_hapus'])) {
    $id = intval($_POST['rs_id']);
    mysqli_query($con, "DELETE FROM rumahsakit WHERE id=$id");
    echo "<script>alert('Rumah sakit berhasil dihapus!'); window.location.href='admin-panel1.php?tab=stok';</script>";
    exit;
}

// Hapus foto RS
if (isset($_POST['rs_hapus_foto'])) {
    $id  = intval($_POST['rs_id']);
    $row = mysqli_fetch_assoc(mysqli_query($con, "SELECT foto FROM rumahsakit WHERE id=$id"));
    if ($row['foto'] && file_exists("uploads/rs/" . $row['foto'])) unlink("uploads/rs/" . $row['foto']);
    mysqli_query($con, "UPDATE rumahsakit SET foto=NULL WHERE id=$id");
    echo "<script>alert('Foto dihapus!'); window.location.href='admin-panel1.php?tab=stok&rs=$id';</script>";
    exit;
}

// Update stok darah
if (isset($_POST['stok_update'])) {
    $rs_id = intval($_POST['rs_id']);
    $gol   = ['A+','A-','B+','B-','O+','O-','AB+','AB-'];
    foreach ($gol as $g) {
        $key = 'jml_' . str_replace(['+','-'], ['p','m'], $g);
        if (isset($_POST[$key])) {
            $jml = intval($_POST[$key]);
            mysqli_query($con, "UPDATE stokdarah SET jumlah=$jml WHERE rs_id=$rs_id AND golongan='$g'");
        }
    }
    echo "<script>alert('Stok darah berhasil diperbarui!'); window.location.href='admin-panel1.php?tab=stok&rs=$rs_id';</script>";
    exit;
}

// ===================== DOKTER =====================
if (isset($_POST['docsub'])) {
    $doctor   = mysqli_real_escape_string($con, $_POST['doctor']);
    $dpassword= mysqli_real_escape_string($con, $_POST['dpassword']);
    $demail   = mysqli_real_escape_string($con, $_POST['demail']);
    $spec     = mysqli_real_escape_string($con, $_POST['special']);
    $docFees  = mysqli_real_escape_string($con, $_POST['docFees']);
    mysqli_query($con, "INSERT INTO doctb(username,password,email,spec,docFees) VALUES('$doctor','$dpassword','$demail','$spec','$docFees')");
    echo "<script>alert('Dokter berhasil ditambahkan!');</script>";
}

if (isset($_POST['docsub1'])) {
    $demail = mysqli_real_escape_string($con, $_POST['demail']);
    $result = mysqli_query($con, "DELETE FROM doctb WHERE email='$demail'");
    echo $result
        ? "<script>alert('Dokter berhasil dihapus!');</script>"
        : "<script>alert('Gagal menghapus dokter!');</script>";
}

// ===================== STATS =====================
$total_dokter = mysqli_num_rows(mysqli_query($con, "SELECT * FROM doctb"));
$total_pasien = mysqli_num_rows(mysqli_query($con, "SELECT * FROM patreg"));
$total_rs     = mysqli_num_rows(mysqli_query($con, "SELECT * FROM rumahsakit"));
$res_stok     = mysqli_query($con, "SELECT SUM(jumlah) as total FROM stokdarah");
$total_stok   = mysqli_fetch_assoc($res_stok)['total'] ?? 0;

// Active tab & selected RS
$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'dashboard';
$selected_rs = isset($_GET['rs']) ? intval($_GET['rs']) : 0;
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
            --bg:#0f1117; --sidebar:#161b27; --card:#1c2133; --card2:#212840;
            --border:#2a3150; --accent:#e53e3e; --accent2:#ff6b6b;
            --blue:#3b82f6; --green:#10b981; --orange:#f59e0b;
            --text:#e2e8f0; --muted:#8892a4; --sidebar-w:220px;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Plus Jakarta Sans',sans-serif; background:var(--bg); color:var(--text); display:flex; min-height:100vh; }

        /* SIDEBAR */
        .sidebar { width:var(--sidebar-w); background:var(--sidebar); border-right:1px solid var(--border); display:flex; flex-direction:column; position:fixed; top:0; left:0; bottom:0; z-index:100; }
        .sidebar-logo { padding:24px 20px; border-bottom:1px solid var(--border); display:flex; align-items:center; gap:10px; }
        .logo-dot { width:32px; height:32px; background:var(--accent); border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:16px; }
        .logo-text { font-family:'Syne',sans-serif; font-size:18px; font-weight:800; color:#fff; }
        .sidebar-nav { padding:16px 12px; flex:1; }
        .nav-label { font-size:10px; font-weight:600; letter-spacing:1.2px; color:var(--muted); text-transform:uppercase; padding:0 8px; margin-bottom:8px; }
        .nav-item { display:flex; align-items:center; gap:10px; padding:10px 12px; border-radius:8px; cursor:pointer; color:var(--muted); font-size:14px; font-weight:500; margin-bottom:2px; transition:all .2s; text-decoration:none; }
        .nav-item:hover { background:var(--card); color:var(--text); }
        .nav-item.active { background:rgba(229,62,62,.15); color:var(--accent2); }
        .nav-icon { width:18px; text-align:center; font-size:14px; }
        .sidebar-footer { padding:16px 12px; border-top:1px solid var(--border); }
        .logout-btn { display:flex; align-items:center; gap:8px; padding:10px 12px; border-radius:8px; color:var(--muted); font-size:14px; font-weight:500; text-decoration:none; transition:all .2s; }
        .logout-btn:hover { background:rgba(229,62,62,.1); color:var(--accent2); }

        /* MAIN */
        .main { margin-left:var(--sidebar-w); flex:1; display:flex; flex-direction:column; }
        .topbar { background:var(--sidebar); border-bottom:1px solid var(--border); padding:16px 32px; display:flex; align-items:center; justify-content:space-between; }
        .page-title { font-family:'Syne',sans-serif; font-size:20px; font-weight:800; color:#fff; }
        .admin-badge { background:var(--card); border:1px solid var(--border); padding:6px 14px; border-radius:20px; font-size:13px; font-weight:600; }
        .content { padding:32px; flex:1; }

        /* TAB */
        .tab-pane { display:none; }
        .tab-pane.active { display:block; }

        /* STATS */
        .stats-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:20px; margin-bottom:32px; }
        .stat-card { background:var(--card); border:1px solid var(--border); border-radius:14px; padding:24px; position:relative; overflow:hidden; transition:transform .2s,border-color .2s; }
        .stat-card:hover { transform:translateY(-2px); border-color:var(--accent); }
        .stat-icon { width:42px; height:42px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:18px; margin-bottom:16px; }
        .stat-card.red .stat-icon  { background:rgba(229,62,62,.15); color:var(--accent2); }
        .stat-card.blue .stat-icon { background:rgba(59,130,246,.15); color:#60a5fa; }
        .stat-card.green .stat-icon{ background:rgba(16,185,129,.15); color:#34d399; }
        .stat-card.orange .stat-icon{ background:rgba(245,158,11,.15); color:#fbbf24; }
        .stat-label { font-size:12px; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:.8px; margin-bottom:6px; }
        .stat-value { font-family:'Syne',sans-serif; font-size:32px; font-weight:800; color:#fff; line-height:1; }

        /* SECTION TITLE */
        .section-title { font-family:'Syne',sans-serif; font-size:16px; font-weight:700; color:#fff; margin-bottom:16px; }

        /* TABLE */
        .table-wrap { background:var(--card); border:1px solid var(--border); border-radius:14px; overflow:hidden; }
        .table-wrap table { width:100%; border-collapse:collapse; font-size:13px; }
        .table-wrap thead tr { background:var(--card2); border-bottom:1px solid var(--border); }
        .table-wrap th { padding:12px 16px; text-align:left; font-size:11px; font-weight:700; letter-spacing:.8px; text-transform:uppercase; color:var(--muted); }
        .table-wrap td { padding:12px 16px; border-bottom:1px solid var(--border); color:var(--text); }
        .table-wrap tr:last-child td { border-bottom:none; }
        .table-wrap tr:hover td { background:rgba(255,255,255,.02); }

        /* BTN */
        .btn { padding:10px 20px; border-radius:8px; border:none; cursor:pointer; font-family:'Plus Jakarta Sans',sans-serif; font-size:13px; font-weight:600; transition:all .2s; }
        .btn-primary { background:var(--accent); color:#fff; }
        .btn-primary:hover { background:#c53030; }
        .btn-danger { background:rgba(229,62,62,.15); color:var(--accent2); border:1px solid rgba(229,62,62,.3); }
        .btn-sm { padding:6px 12px; font-size:12px; }
        .btn-blue { background:rgba(59,130,246,.15); color:#60a5fa; border:1px solid rgba(59,130,246,.3); }

        /* FORM */
        .form-card { background:var(--card); border:1px solid var(--border); border-radius:14px; padding:28px; max-width:560px; }
        .form-group { margin-bottom:18px; }
        .form-group label { display:block; font-size:12px; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:.6px; margin-bottom:6px; }
        .form-group input, .form-group select, .form-group textarea {
            width:100%; background:var(--card2); border:1px solid var(--border); border-radius:8px;
            padding:10px 14px; color:var(--text); font-family:'Plus Jakarta Sans',sans-serif; font-size:13px; outline:none; transition:border-color .2s;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { border-color:var(--accent); }
        .form-group select option { background:var(--card2); }

        /* RS CARD */
        .rs-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(280px,1fr)); gap:20px; margin-bottom:24px; }
        .rs-card { background:var(--card); border:1px solid var(--border); border-radius:14px; overflow:hidden; cursor:pointer; transition:border-color .2s,transform .2s; }
        .rs-card:hover { border-color:var(--accent); transform:translateY(-2px); }
        .rs-card.selected { border-color:var(--accent); }
        .rs-foto { height:150px; background:var(--card2); display:flex; align-items:center; justify-content:center; overflow:hidden; }
        .rs-foto img { width:100%; height:100%; object-fit:cover; }
        .rs-body { padding:16px; }
        .rs-nama { font-family:'Syne',sans-serif; font-size:15px; font-weight:700; color:#fff; margin-bottom:4px; }
        .rs-info { font-size:12px; color:var(--muted); margin-bottom:3px; }

        /* STOK GRID */
        .stok-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:12px; margin-bottom:16px; }
        .stok-item { background:var(--card2); border:1px solid var(--border); border-radius:10px; padding:12px; text-align:center; }
        .stok-gol { font-family:'Syne',sans-serif; font-size:18px; font-weight:800; color:#fff; margin-bottom:6px; }
        .stok-input { width:100%; background:var(--card); border:1px solid var(--border); border-radius:6px; padding:6px 8px; color:var(--text); font-family:'Plus Jakarta Sans',sans-serif; font-size:13px; text-align:center; outline:none; }

        /* MODAL */
        .modal-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.7); z-index:200; align-items:center; justify-content:center; }
        .modal-overlay.open { display:flex; }
        .modal-box { background:var(--card); border:1px solid var(--border); border-radius:16px; padding:28px; width:100%; max-width:500px; max-height:90vh; overflow-y:auto; }
        .modal-title { font-family:'Syne',sans-serif; font-size:18px; font-weight:700; color:#fff; margin-bottom:20px; display:flex; justify-content:space-between; align-items:center; }
        .modal-close { background:none; border:none; color:var(--muted); font-size:18px; cursor:pointer; }
        .modal-close:hover { color:#fff; }

        /* SEARCH BAR */
        .search-bar { display:flex; gap:10px; margin-bottom:16px; }
        .search-bar input { flex:1; background:var(--card2); border:1px solid var(--border); border-radius:8px; padding:10px 14px; color:var(--text); font-family:'Plus Jakarta Sans',sans-serif; font-size:13px; outline:none; }
        .search-bar input:focus { border-color:var(--accent); }
        .search-bar input::placeholder { color:var(--muted); }

        .pw-match { font-size:12px; margin-top:4px; }

        /* BREADCRUMB */
        .breadcrumb { display:flex; align-items:center; gap:8px; font-size:13px; color:var(--muted); margin-bottom:20px; }
        .breadcrumb a { color:var(--accent2); text-decoration:none; }
        .breadcrumb span { color:var(--muted); }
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
        <a class="nav-item <?= $active_tab=='dashboard'?'active':'' ?>" href="admin-panel1.php?tab=dashboard">
            <i class="nav-icon fas fa-th-large"></i> Dashboard
        </a>
        <a class="nav-item <?= $active_tab=='dokter'?'active':'' ?>" href="admin-panel1.php?tab=dokter">
            <i class="nav-icon fas fa-user-md"></i> Dokter
        </a>
        <a class="nav-item <?= $active_tab=='stok'?'active':'' ?>" href="admin-panel1.php?tab=stok">
            <i class="nav-icon fas fa-tint"></i> Stok Darah
        </a>
        <a class="nav-item <?= $active_tab=='darurat'?'active':'' ?>" href="admin-panel1.php?tab=darurat">
            <i class="nav-icon fas fa-ambulance"></i> Permintaan Darurat
        </a>
        <a class="nav-item <?= $active_tab=='kelola'?'active':'' ?>" href="admin-panel1.php?tab=kelola">
            <i class="nav-icon fas fa-cog"></i> Kelola Stok
        </a>
        <a class="nav-item <?= $active_tab=='feedback'?'active':'' ?>" href="admin-panel1.php?tab=feedback">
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
        <div class="page-title">
            <?php
            $titles = ['dashboard'=>'Dashboard','dokter'=>'Dokter','stok'=>'Stok Darah','darurat'=>'Permintaan Darurat','kelola'=>'Kelola Stok','feedback'=>'Umpan Balik'];
            echo $titles[$active_tab] ?? 'Dashboard';
            ?>
        </div>
        <div class="topbar-right">
            <span class="admin-badge"><i class="fas fa-shield-alt" style="color:var(--accent);margin-right:6px;"></i>Admin</span>
        </div>
    </div>

    <div class="content">

        <!-- ========== DASHBOARD ========== -->
        <div class="tab-pane <?= $active_tab=='dashboard'?'active':'' ?>" id="tab-dashboard">
            <div class="stats-grid">
                <div class="stat-card red">
                    <div class="stat-icon"><i class="fas fa-hospital"></i></div>
                    <div class="stat-label">Total Rumah Sakit</div>
                    <div class="stat-value"><?= $total_rs ?></div>
                </div>
                <div class="stat-card blue">
                    <div class="stat-icon"><i class="fas fa-user-md"></i></div>
                    <div class="stat-label">Total Dokter</div>
                    <div class="stat-value"><?= $total_dokter ?></div>
                </div>
                <div class="stat-card green">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                    <div class="stat-label">Total Pasien</div>
                    <div class="stat-value"><?= $total_pasien ?></div>
                </div>
                <div class="stat-card orange">
                    <div class="stat-icon"><i class="fas fa-tint"></i></div>
                    <div class="stat-label">Total Stok Darah</div>
                    <div class="stat-value"><?= $total_stok ?></div>
                </div>
            </div>
            <div class="section-title">Ringkasan Sistem</div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Informasi</th><th>Jumlah</th></tr></thead>
                    <tbody>
                        <tr><td>Total Rumah Sakit</td><td><?= $total_rs ?></td></tr>
                        <tr><td>Total Dokter Terdaftar</td><td><?= $total_dokter ?></td></tr>
                        <tr><td>Total Pasien Terdaftar</td><td><?= $total_pasien ?></td></tr>
                        <tr><td>Total Stok Darah (Kantong)</td><td><?= $total_stok ?></td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ========== DOKTER ========== -->
        <div class="tab-pane <?= $active_tab=='dokter'?'active':'' ?>" id="tab-dokter">
            <div class="section-title">Daftar Dokter</div>
            <div class="search-bar">
                <form method="post" action="doctorsearch.php" style="display:flex;gap:10px;width:100%">
                    <input type="text" name="doctor_contact" placeholder="Cari berdasarkan Email...">
                    <button type="submit" name="doctor_search_submit" class="btn btn-primary">Cari</button>
                </form>
            </div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Nama Dokter</th><th>Spesialisasi</th><th>Email</th><th>Biaya</th></tr></thead>
                    <tbody>
                        <?php
                        $q = mysqli_query($con, "SELECT * FROM doctb");
                        while ($row = mysqli_fetch_array($q)) {
                            echo "<tr><td>{$row['username']}</td><td>{$row['spec']}</td><td>{$row['email']}</td><td>Rp {$row['docFees']}</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ========== STOK DARAH ========== -->
        <div class="tab-pane <?= $active_tab=='stok'?'active':'' ?>" id="tab-stok">

            <?php if ($selected_rs > 0):
                $rs = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM rumahsakit WHERE id=$selected_rs"));
                if ($rs):
                    $foto_rs = (!empty($rs['foto']) && file_exists("uploads/rs/".$rs['foto'])) ? "uploads/rs/".$rs['foto'] : null;
            ?>
            <!-- DETAIL RS -->
            <div class="breadcrumb">
                <a href="admin-panel1.php?tab=stok"><i class="fas fa-chevron-left" style="font-size:11px;"></i> Kembali</a>
                <span>/</span>
                <span><?= htmlspecialchars($rs['nama']) ?></span>
            </div>

            <!-- Info RS -->
            <div style="display:flex;gap:20px;margin-bottom:28px;background:var(--card);border:1px solid var(--border);border-radius:14px;overflow:hidden;">
                <div style="width:200px;min-height:150px;background:var(--card2);flex-shrink:0;display:flex;align-items:center;justify-content:center;position:relative;">
                    <?php if ($foto_rs): ?>
                        <img src="<?= $foto_rs ?>" style="width:100%;height:150px;object-fit:cover;">
                    <?php else: ?>
                        <i class="fas fa-hospital" style="font-size:40px;color:var(--border);"></i>
                    <?php endif; ?>
                </div>
                <div style="padding:20px;flex:1;">
                    <div style="font-family:'Syne',sans-serif;font-size:20px;font-weight:800;color:#fff;margin-bottom:8px;"><?= htmlspecialchars($rs['nama']) ?></div>
                    <div style="font-size:13px;color:var(--muted);margin-bottom:4px;"><i class="fas fa-map-marker-alt" style="margin-right:6px;"></i><?= htmlspecialchars($rs['alamat']) ?></div>
                    <div style="font-size:13px;color:var(--muted);margin-bottom:16px;"><i class="fas fa-phone" style="margin-right:6px;"></i><?= htmlspecialchars($rs['telepon']) ?></div>
                    <div style="display:flex;gap:8px;">
                        <button class="btn btn-blue btn-sm" onclick="openEditModal()"><i class="fas fa-edit" style="margin-right:4px;"></i>Edit RS</button>
                        <?php if ($foto_rs): ?>
                        <form method="post" action="admin-panel1.php" style="margin:0;">
                            <input type="hidden" name="rs_id" value="<?= $rs['id'] ?>">
                            <button type="submit" name="rs_hapus_foto" class="btn btn-danger btn-sm" onclick="return confirm('Hapus foto?')">
                                <i class="fas fa-image" style="margin-right:4px;"></i>Hapus Foto
                            </button>
                        </form>
                        <?php endif; ?>
                        <form method="post" action="admin-panel1.php" style="margin:0;">
                            <input type="hidden" name="rs_id" value="<?= $rs['id'] ?>">
                            <button type="submit" name="rs_hapus" class="btn btn-danger btn-sm" onclick="return confirm('Hapus rumah sakit ini beserta semua data stoknya?')">
                                <i class="fas fa-trash" style="margin-right:4px;"></i>Hapus RS
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Stok darah RS ini -->
            <div class="section-title">Stok Darah - <?= htmlspecialchars($rs['nama']) ?></div>
            <form method="post" action="admin-panel1.php">
                <input type="hidden" name="rs_id" value="<?= $rs['id'] ?>">
                <div class="stok-grid">
                    <?php
                    $gol_list = ['A+','A-','B+','B-','O+','O-','AB+','AB-'];
                    foreach ($gol_list as $g):
                        $key = 'jml_' . str_replace(['+','-'], ['p','m'], $g);
                        $sd = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM stokdarah WHERE rs_id={$rs['id']} AND golongan='$g'"));
                        $jml = $sd ? $sd['jumlah'] : 0;
                        $sc  = $jml == 0 ? '#fc8181' : ($jml < 10 ? '#f59e0b' : '#34d399');
                        $st  = $jml == 0 ? 'Habis' : ($jml < 10 ? 'Menipis' : 'Tersedia');
                    ?>
                    <div class="stok-item">
                        <div class="stok-gol"><?= $g ?></div>
                        <input type="number" name="<?= $key ?>" value="<?= $jml ?>" min="0" class="stok-input">
                        <div style="font-size:11px;margin-top:6px;color:<?= $sc ?>;"><?= $st ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <button type="submit" name="stok_update" class="btn btn-primary">
                    <i class="fas fa-save" style="margin-right:6px;"></i>Simpan Stok Darah
                </button>
            </form>

            <!-- Modal Edit RS -->
            <div class="modal-overlay" id="editModal">
                <div class="modal-box">
                    <div class="modal-title">
                        Edit Rumah Sakit
                        <button class="modal-close" onclick="closeEditModal()"><i class="fas fa-times"></i></button>
                    </div>
                    <form method="post" action="admin-panel1.php" enctype="multipart/form-data">
                        <input type="hidden" name="rs_id" value="<?= $rs['id'] ?>">
                        <div class="form-group">
                            <label>Nama Rumah Sakit</label>
                            <input type="text" name="rs_nama" value="<?= htmlspecialchars($rs['nama']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Alamat</label>
                            <input type="text" name="rs_alamat" value="<?= htmlspecialchars($rs['alamat']) ?>">
                        </div>
                        <div class="form-group">
                            <label>Telepon</label>
                            <input type="text" name="rs_telepon" value="<?= htmlspecialchars($rs['telepon']) ?>">
                        </div>
                        <div class="form-group">
                            <label>Foto Baru (opsional)</label>
                            <label style="display:flex;align-items:center;gap:8px;background:var(--card2);border:1px solid var(--border);border-radius:8px;padding:10px 14px;cursor:pointer;">
                                <i class="fas fa-camera" style="color:var(--muted);"></i>
                                <span style="font-size:13px;color:var(--muted);" id="edit-foto-lbl">Pilih foto...</span>
                                <input type="file" name="rs_foto" accept="image/*" style="display:none;"
                                    onchange="document.getElementById('edit-foto-lbl').textContent=this.files[0].name">
                            </label>
                        </div>
                        <div style="display:flex;gap:10px;">
                            <button type="submit" name="rs_edit" class="btn btn-primary">Simpan Perubahan</button>
                            <button type="button" class="btn btn-danger" onclick="closeEditModal()">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
            <script>
            function openEditModal() { document.getElementById('editModal').classList.add('open'); }
            function closeEditModal() { document.getElementById('editModal').classList.remove('open'); }
            </script>

            <?php endif; else: ?>

            <!-- DAFTAR SEMUA RS -->
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                <div class="section-title" style="margin:0;">Daftar Rumah Sakit</div>
                <button class="btn btn-primary" onclick="document.getElementById('addRsModal').classList.add('open')">
                    <i class="fas fa-plus" style="margin-right:6px;"></i>Tambah Rumah Sakit
                </button>
            </div>

            <div class="rs-grid">
                <?php
                $rs_list = mysqli_query($con, "SELECT r.*, SUM(s.jumlah) as total_stok FROM rumahsakit r LEFT JOIN stokdarah s ON r.id=s.rs_id GROUP BY r.id ORDER BY r.id DESC");
                $has_rs = false;
                while ($r = mysqli_fetch_assoc($rs_list)):
                    $has_rs = true;
                    $foto = (!empty($r['foto']) && file_exists("uploads/rs/".$r['foto'])) ? "uploads/rs/".$r['foto'] : null;
                    $ts   = $r['total_stok'] ?? 0;
                ?>
                <div class="rs-card" onclick="window.location.href='admin-panel1.php?tab=stok&rs=<?= $r['id'] ?>'">
                    <div class="rs-foto">
                        <?php if ($foto): ?>
                            <img src="<?= $foto ?>" alt="">
                        <?php else: ?>
                            <i class="fas fa-hospital" style="font-size:40px;color:var(--border);"></i>
                        <?php endif; ?>
                    </div>
                    <div class="rs-body">
                        <div class="rs-nama"><?= htmlspecialchars($r['nama']) ?></div>
                        <div class="rs-info"><i class="fas fa-map-marker-alt" style="margin-right:4px;"></i><?= htmlspecialchars($r['alamat'] ?: '-') ?></div>
                        <div class="rs-info"><i class="fas fa-phone" style="margin-right:4px;"></i><?= htmlspecialchars($r['telepon'] ?: '-') ?></div>
                        <div style="margin-top:10px;padding-top:10px;border-top:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;">
                            <span style="font-size:12px;color:var(--muted);">Total Stok</span>
                            <span style="font-family:'Syne',sans-serif;font-size:16px;font-weight:700;color:var(--accent2);"><?= $ts ?> <span style="font-size:11px;font-weight:400;color:var(--muted);">kantong</span></span>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
                <?php if (!$has_rs): ?>
                <div style="grid-column:1/-1;text-align:center;padding:60px;color:var(--muted);">
                    <i class="fas fa-hospital" style="font-size:40px;opacity:.2;margin-bottom:12px;display:block;"></i>
                    Belum ada rumah sakit. Klik "Tambah Rumah Sakit" untuk memulai.
                </div>
                <?php endif; ?>
            </div>

            <!-- Modal Tambah RS -->
            <div class="modal-overlay" id="addRsModal">
                <div class="modal-box">
                    <div class="modal-title">
                        Tambah Rumah Sakit
                        <button class="modal-close" onclick="document.getElementById('addRsModal').classList.remove('open')"><i class="fas fa-times"></i></button>
                    </div>
                    <form method="post" action="admin-panel1.php" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Nama Rumah Sakit</label>
                            <input type="text" name="rs_nama" placeholder="Contoh: RS Umum Semarang" required>
                        </div>
                        <div class="form-group">
                            <label>Alamat</label>
                            <input type="text" name="rs_alamat" placeholder="Jl. ...">
                        </div>
                        <div class="form-group">
                            <label>Telepon</label>
                            <input type="text" name="rs_telepon" placeholder="024-xxxxxxx">
                        </div>
                        <div class="form-group">
                            <label>Foto Rumah Sakit</label>
                            <label style="display:flex;align-items:center;gap:8px;background:var(--card2);border:1px solid var(--border);border-radius:8px;padding:10px 14px;cursor:pointer;">
                                <i class="fas fa-camera" style="color:var(--muted);"></i>
                                <span style="font-size:13px;color:var(--muted);" id="add-foto-lbl">Pilih foto...</span>
                                <input type="file" name="rs_foto" accept="image/*" style="display:none;"
                                    onchange="document.getElementById('add-foto-lbl').textContent=this.files[0].name">
                            </label>
                        </div>
                        <button type="submit" name="rs_tambah" class="btn btn-primary" style="width:100%;">
                            <i class="fas fa-plus" style="margin-right:6px;"></i>Tambah Rumah Sakit
                        </button>
                    </form>
                </div>
            </div>

            <?php endif; ?>
        </div>

        <!-- ========== PERMINTAAN DARURAT ========== -->
        <div class="tab-pane <?= $active_tab=='darurat'?'active':'' ?>" id="tab-darurat">
            <div class="section-title">Permintaan Darurat</div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>ID Pasien</th><th>Nama</th><th>Golongan Darah</th><th>Jumlah</th><th>Status</th></tr></thead>
                    <tbody>
                        <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:32px;">Belum ada permintaan darurat</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ========== KELOLA STOK (DOKTER) ========== -->
        <div class="tab-pane <?= $active_tab=='kelola'?'active':'' ?>" id="tab-kelola">
            <div class="section-title">Tambah Dokter</div>
            <div class="form-card">
                <form method="post" action="admin-panel1.php">
                    <div class="form-group"><label>Nama Dokter</label><input type="text" name="doctor" placeholder="Nama dokter" required></div>
                    <div class="form-group">
                        <label>Spesialisasi</label>
                        <select name="special" required>
                            <option value="" disabled selected>Pilih Spesialisasi</option>
                            <option>General</option><option>Cardiologist</option><option>Neurologist</option><option>Pediatrician</option>
                        </select>
                    </div>
                    <div class="form-group"><label>Email</label><input type="email" name="demail" placeholder="email@contoh.com" required></div>
                    <div class="form-group"><label>Password</label><input type="password" name="dpassword" id="dpassword" onkeyup="checkPass()" placeholder="••••••••" required></div>
                    <div class="form-group">
                        <label>Konfirmasi Password</label>
                        <input type="password" name="cdpassword" id="cdpassword" onkeyup="checkPass()" placeholder="••••••••" required>
                        <div class="pw-match" id="pw-msg"></div>
                    </div>
                    <div class="form-group"><label>Biaya Konsultasi</label><input type="text" name="docFees" placeholder="150000" required></div>
                    <button type="submit" name="docsub" class="btn btn-primary"><i class="fas fa-plus" style="margin-right:6px;"></i>Tambah Dokter</button>
                </form>
            </div>
            <br>
            <div class="section-title">Hapus Dokter</div>
            <div class="form-card">
                <form method="post" action="admin-panel1.php">
                    <div class="form-group"><label>Email Dokter</label><input type="email" name="demail" placeholder="email@dokter.com" required></div>
                    <button type="submit" name="docsub1" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus dokter ini?')">
                        <i class="fas fa-trash" style="margin-right:6px;"></i>Hapus Dokter
                    </button>
                </form>
            </div>
        </div>

        <!-- ========== UMPAN BALIK ========== -->
        <div class="tab-pane <?= $active_tab=='feedback'?'active':'' ?>" id="tab-feedback">
            <div class="section-title">Umpan Balik</div>
            <div class="search-bar">
                <form method="post" action="messearch.php" style="display:flex;gap:10px;width:100%">
                    <input type="text" name="mes_contact" placeholder="Cari berdasarkan kontak...">
                    <button type="submit" name="mes_search_submit" class="btn btn-primary">Cari</button>
                </form>
            </div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Nama</th><th>Email</th><th>Kontak</th><th>Pesan</th></tr></thead>
                    <tbody>
                        <?php
                        $q = mysqli_query($con, "SELECT * FROM contact");
                        if (mysqli_num_rows($q) > 0) {
                            while ($row = mysqli_fetch_array($q)) {
                                echo "<tr><td>{$row['name']}</td><td>{$row['email']}</td><td>{$row['contact']}</td><td>{$row['message']}</td></tr>";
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
function checkPass() {
    const p1 = document.getElementById('dpassword').value;
    const p2 = document.getElementById('cdpassword').value;
    const msg = document.getElementById('pw-msg');
    if (!p2) { msg.textContent=''; return; }
    if (p1===p2) { msg.style.color='#34d399'; msg.textContent='✓ Password cocok'; }
    else { msg.style.color='#fc8181'; msg.textContent='✗ Password tidak cocok'; }
}
// Close modal on overlay click
document.querySelectorAll('.modal-overlay').forEach(m => {
    m.addEventListener('click', e => { if(e.target===m) m.classList.remove('open'); });
});
</script>

<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta/js/bootstrap.min.js"></script>
</body>
</html>